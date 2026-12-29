<?php

declare(strict_types=1);

namespace Tests\Feature\Project;

use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class ProjectMilestonePdfTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const ROUTE = 'api.v1.project.project-milestones.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Project.ProjectMilestone') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF ProjectMilestone tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['project.project-milestones.view', 'project.project-milestones.export']);
        $id = ProjectMilestoneModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
