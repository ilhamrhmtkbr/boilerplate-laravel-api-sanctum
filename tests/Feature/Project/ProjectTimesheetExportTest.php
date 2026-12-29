<?php

declare(strict_types=1);

namespace Tests\Feature\Project;

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class ProjectTimesheetExportTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.project.project-timesheets.export.excel';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Project.ProjectTimesheet') === null
            || ! in_array('excel', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('Export Excel ProjectTimesheet tidak aktif.');
        }
    }

    public function test_export_requires_permission(): void
    {
        $this->actingAsUser(['project.project-timesheets.view']);

        $this->getJson(route(self::ROUTE))->assertForbidden();
    }

    public function test_download_is_a_spreadsheet_with_values_stored_as_text(): void
    {
        $this->actingAsUser(['project.project-timesheets.export']);
        ProjectTimesheetModel::query()->create(['name' => '=1+1']);

        $file = $this->get(route(self::ROUTE))->assertOk()->baseResponse->getFile()->getPathname();
        $cell = IOFactory::load($file)->getActiveSheet()->getCell('B2');

        $this->assertSame('=1+1', $cell->getValue());
        $this->assertSame(DataType::TYPE_STRING, $cell->getDataType());

        unlink($file);
    }
}
