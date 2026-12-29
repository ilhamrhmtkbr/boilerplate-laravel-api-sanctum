<?php

declare(strict_types=1);

namespace Tests\Feature\Project;

use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class ProjectTimesheetPdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.project.project-timesheets.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Project.ProjectTimesheet') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF ProjectTimesheet tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['project.project-timesheets.view', 'project.project-timesheets.export']);
        $id = ProjectTimesheetModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
