<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class BankAccountApiTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.finance.bank-accounts.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Finance.BankAccount') === null) {
            $this->markTestSkipped('BankAccount tidak lagi dideklarasikan di MODULES.');
        }
    }

    public function test_guests_are_rejected(): void
    {
        $this->getJson(route(self::ROUTE.'index'))->assertUnauthorized();
        $this->getJson(route(self::ROUTE.'show', 999))->assertUnauthorized();
    }

    public function test_users_without_permission_are_forbidden(): void
    {
        $this->actingAsUser([]);

        $this->getJson(route(self::ROUTE.'index'))->assertForbidden();
        $this->postJson(route(self::ROUTE.'store'), ['name' => 'Alpha'])->assertForbidden();
    }

    public function test_it_lists_searches_and_paginates(): void
    {
        $this->actingAsUser(['finance.bank-accounts.view']);
        BankAccountModel::query()->create(['name' => 'Alpha']);
        BankAccountModel::query()->create(['name' => 'Beta']);

        $this->getJson(route(self::ROUTE.'index', ['per_page' => 1]))
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonCount(1, 'data');

        $this->getJson(route(self::ROUTE.'index', ['search' => 'alp']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Alpha');
    }

    public function test_it_creates_a_record(): void
    {
        $this->actingAsUser(['finance.bank-accounts.create']);

        $this->postJson(route(self::ROUTE.'store'), ['name' => '  Gamma  '])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Gamma');

        $this->assertDatabaseHas('bank_accounts', ['name' => 'Gamma']);
    }

    public function test_it_validates_input(): void
    {
        $this->actingAsUser(['finance.bank-accounts.create']);

        $this->postJson(route(self::ROUTE.'store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');

        $this->assertDatabaseCount('bank_accounts', 0);
    }

    public function test_it_shows_updates_and_soft_deletes_a_record(): void
    {
        $this->actingAsUser([
            'finance.bank-accounts.view',
            'finance.bank-accounts.update',
            'finance.bank-accounts.delete',
        ]);
        $id = BankAccountModel::query()->create(['name' => 'Delta'])->getKey();

        $this->getJson(route(self::ROUTE.'show', $id))
            ->assertOk()
            ->assertJsonPath('data.name', 'Delta');

        $this->putJson(route(self::ROUTE.'update', $id), ['name' => 'Epsilon'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Epsilon');

        $this->patchJson(route(self::ROUTE.'update', $id), [])
            ->assertOk()
            ->assertJsonPath('data.name', 'Epsilon');

        $this->assertDatabaseCount('bank_accounts', 1);

        $this->deleteJson(route(self::ROUTE.'destroy', $id))->assertOk();

        $this->assertSoftDeleted('bank_accounts', ['id' => $id]);
        $this->getJson(route(self::ROUTE.'show', $id))->assertNotFound();
    }
}
