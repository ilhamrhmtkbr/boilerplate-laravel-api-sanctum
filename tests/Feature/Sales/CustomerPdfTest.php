<?php

declare(strict_types=1);

namespace Tests\Feature\Sales;

use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class CustomerPdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.sales.customers.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Sales.Customer') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF Customer tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['sales.customers.view', 'sales.customers.export']);
        $id = CustomerModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
