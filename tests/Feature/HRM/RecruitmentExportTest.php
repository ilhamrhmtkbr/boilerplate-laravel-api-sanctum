<?php

declare(strict_types=1);

namespace Tests\Feature\HRM;

use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class RecruitmentExportTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.hrm.recruitments.export.excel';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.HRM.Recruitment') === null
            || ! in_array('excel', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('Export Excel Recruitment tidak aktif.');
        }
    }

    public function test_export_requires_permission(): void
    {
        $this->actingAsUser(['hrm.recruitments.view']);

        $this->getJson(route(self::ROUTE))->assertForbidden();
    }

    public function test_download_is_a_spreadsheet_with_values_stored_as_text(): void
    {
        $this->actingAsUser(['hrm.recruitments.export']);
        RecruitmentModel::query()->create(['name' => '=1+1']);

        $file = $this->get(route(self::ROUTE))->assertOk()->baseResponse->getFile()->getPathname();
        $cell = IOFactory::load($file)->getActiveSheet()->getCell('B2');

        $this->assertSame('=1+1', $cell->getValue());
        $this->assertSame(DataType::TYPE_STRING, $cell->getDataType());

        unlink($file);
    }
}
