<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\Eloquent\ChartOfAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\AuthenticatesWithSanctumCookie;
use Tests\TestCase;

class ChartOfAccountControllerTest extends TestCase
{
    use RefreshDatabase;
    use AuthenticatesWithSanctumCookie;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsSanctumUser();
    }

    public function test_can_list_chart_of_accounts(): void
    {
        ChartOfAccount::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/accounting/chart-of-accounts');

        $response->assertOk()->assertJsonCount(3, 'data.data');
    }

    public function test_can_create_a_chart_of_accounts_record(): void
    {
        $response = $this->postJson('/api/v1/accounting/chart-of-accounts', ['name' => 'Sample ChartOfAccount']);

        $response->assertCreated()->assertJsonPath('data.name', 'Sample ChartOfAccount');
        $this->assertDatabaseHas('chart_of_accounts', ['name' => 'Sample ChartOfAccount']);
    }

    public function test_create_fails_validation_without_name(): void
    {
        $response = $this->postJson('/api/v1/accounting/chart-of-accounts', []);

        $response->assertStatus(422)->assertJsonValidationErrors('name');
    }

    public function test_can_show_a_chart_of_accounts_record(): void
    {
        $record = ChartOfAccount::factory()->create(['name' => 'Sample ChartOfAccount']);

        $response = $this->getJson("/api/v1/accounting/chart-of-accounts/{$record->id}");

        $response->assertOk()->assertJsonPath('data.name', 'Sample ChartOfAccount');
    }

    public function test_show_returns_404_for_missing_record(): void
    {
        $response = $this->getJson('/api/v1/accounting/chart-of-accounts/999999');

        $response->assertStatus(404);
    }

    public function test_can_update_a_chart_of_accounts_record(): void
    {
        $record = ChartOfAccount::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson("/api/v1/accounting/chart-of-accounts/{$record->id}", ['name' => 'New Name']);

        $response->assertOk()->assertJsonPath('data.name', 'New Name');
        $this->assertDatabaseHas('chart_of_accounts', ['id' => $record->id, 'name' => 'New Name']);
    }

    public function test_can_delete_a_chart_of_accounts_record(): void
    {
        $record = ChartOfAccount::factory()->create();

        $response = $this->deleteJson("/api/v1/accounting/chart-of-accounts/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('chart_of_accounts', ['id' => $record->id]);
    }

    public function test_requests_without_a_valid_token_are_rejected(): void
    {
        $this->withCookie('sanctum_token', 'invalid-token');

        $response = $this->getJson('/api/v1/accounting/chart-of-accounts');

        $response->assertStatus(401);
    }
}
