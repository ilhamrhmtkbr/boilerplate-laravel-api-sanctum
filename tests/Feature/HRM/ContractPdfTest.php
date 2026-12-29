<?php

declare(strict_types=1);

namespace Tests\Feature\HRM;

use App\Infrastructure\HRM\Contract\Models\ContractModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class ContractPdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.hrm.contracts.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.HRM.Contract') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF Contract tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['hrm.contracts.view', 'hrm.contracts.export']);
        $id = ContractModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
