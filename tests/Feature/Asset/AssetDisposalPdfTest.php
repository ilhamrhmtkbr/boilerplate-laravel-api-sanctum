<?php

declare(strict_types=1);

namespace Tests\Feature\Asset;

use App\Infrastructure\Asset\AssetDisposal\Models\AssetDisposalModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class AssetDisposalPdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.asset.asset-disposals.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Asset.AssetDisposal') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF AssetDisposal tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['asset.asset-disposals.view', 'asset.asset-disposals.export']);
        $id = AssetDisposalModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
