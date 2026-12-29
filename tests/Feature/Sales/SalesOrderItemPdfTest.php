<?php

declare(strict_types=1);

namespace Tests\Feature\Sales;

use App\Infrastructure\Sales\SalesOrderItem\Models\SalesOrderItemModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class SalesOrderItemPdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.sales.sales-order-items.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Sales.SalesOrderItem') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF SalesOrderItem tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['sales.sales-order-items.view', 'sales.sales-order-items.export']);
        $id = SalesOrderItemModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
