<?php

declare(strict_types=1);

namespace Tests\Feature\Finance;

use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class JournalEntryApiTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.finance.journal-entries.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Finance.JournalEntry') === null) {
            $this->markTestSkipped('JournalEntry tidak lagi dideklarasikan di MODULES.');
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
        $this->actingAsUser(['finance.journal-entries.view']);
        JournalEntryModel::query()->create(['name' => 'Alpha']);
        JournalEntryModel::query()->create(['name' => 'Beta']);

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
        $this->actingAsUser(['finance.journal-entries.create']);

        $this->postJson(route(self::ROUTE.'store'), ['name' => '  Gamma  '])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Gamma');

        $this->assertDatabaseHas('journal_entries', ['name' => 'Gamma']);
    }

    public function test_it_validates_input(): void
    {
        $this->actingAsUser(['finance.journal-entries.create']);

        $this->postJson(route(self::ROUTE.'store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');

        $this->assertDatabaseCount('journal_entries', 0);
    }

    public function test_it_shows_updates_and_soft_deletes_a_record(): void
    {
        $this->actingAsUser([
            'finance.journal-entries.view',
            'finance.journal-entries.update',
            'finance.journal-entries.delete',
        ]);
        $id = JournalEntryModel::query()->create(['name' => 'Delta'])->getKey();

        $this->getJson(route(self::ROUTE.'show', $id))
            ->assertOk()
            ->assertJsonPath('data.name', 'Delta');

        $this->putJson(route(self::ROUTE.'update', $id), ['name' => 'Epsilon'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Epsilon');

        $this->patchJson(route(self::ROUTE.'update', $id), [])
            ->assertOk()
            ->assertJsonPath('data.name', 'Epsilon');

        $this->assertDatabaseCount('journal_entries', 1);

        $this->deleteJson(route(self::ROUTE.'destroy', $id))->assertOk();

        $this->assertSoftDeleted('journal_entries', ['id' => $id]);
        $this->getJson(route(self::ROUTE.'show', $id))->assertNotFound();
    }
}
