<?php

declare(strict_types=1);

namespace Tests\Unit\Accounting;

use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountDetailQuery;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountListQuery;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use PHPUnit\Framework\TestCase;

class ChartOfAccountTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    // ── Entity ──────────────────────────────────────────────────

    public function test_entity_reconstitutes_from_array_and_round_trips_to_array(): void
    {
        $data = [
            'id'         => 1,
            'name'       => 'Sample ChartOfAccount',
            'created_at' => '2026-01-01 10:00:00',
            'updated_at' => '2026-01-02 10:00:00',
        ];

        $entity = ChartOfAccount::reconstitute($data);

        $this->assertSame(1, $entity->id);
        $this->assertSame('Sample ChartOfAccount', $entity->name);
        $this->assertSame($data, $entity->toArray());
    }

    // ── Commands (write side → Domain repository, no fake DomainService) ──

    public function test_create_command_delegates_to_repository_and_returns_entity(): void
    {
        $expected = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Sample ChartOfAccount']);

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('create')
            ->once()
            ->with(['name' => 'Sample ChartOfAccount'])
            ->andReturn($expected);

        $command = new CreateChartOfAccountCommand($repository);
        $result  = $command(ChartOfAccountDTO::fromArray(['name' => 'Sample ChartOfAccount']));

        $this->assertSame($expected, $result);
    }

    public function test_update_command_checks_existence_then_updates(): void
    {
        $existing = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Old Name']);
        $updated  = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'New Name']);

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('findOrFail')->once()->with(1)->andReturn($existing);
        $repository->shouldReceive('update')->once()->with(1, ['name' => 'New Name'])->andReturn($updated);

        $command = new UpdateChartOfAccountCommand($repository);
        $result  = $command(1, ChartOfAccountDTO::fromArray(['name' => 'New Name']));

        $this->assertSame($updated, $result);
    }

    public function test_update_command_propagates_not_found(): void
    {
        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('findOrFail')->once()->with(999)->andThrow(new \DomainException('not found', 404));
        $repository->shouldNotReceive('update');

        $command = new UpdateChartOfAccountCommand($repository);

        $this->expectException(\DomainException::class);
        $command(999, ChartOfAccountDTO::fromArray(['name' => 'New Name']));
    }

    public function test_delete_command_checks_existence_then_deletes(): void
    {
        $existing = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Sample ChartOfAccount']);

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('findOrFail')->once()->with(1)->andReturn($existing);
        $repository->shouldReceive('delete')->once()->with(1)->andReturn(true);

        $command = new DeleteChartOfAccountCommand($repository);

        $this->assertTrue($command(1));
    }

    // ── Queries (read side → Query repository, Domain not involved) ──────

    public function test_list_query_delegates_to_query_repository(): void
    {
        $paginator = new LengthAwarePaginator([['id' => 1, 'name' => 'Sample ChartOfAccount']], 1, 15);

        $queryRepository = Mockery::mock(ChartOfAccountQueryRepositoryInterface::class);
        $queryRepository->shouldReceive('paginate')
            ->once()
            ->with(['search' => 'sample'], 15)
            ->andReturn($paginator);

        $query  = new GetChartOfAccountListQuery($queryRepository);
        $result = $query(['search' => 'sample'], 15);

        $this->assertSame($paginator, $result);
    }

    public function test_detail_query_delegates_to_query_repository(): void
    {
        $row = ['id' => 1, 'name' => 'Sample ChartOfAccount'];

        $queryRepository = Mockery::mock(ChartOfAccountQueryRepositoryInterface::class);
        $queryRepository->shouldReceive('findOrFail')->once()->with(1)->andReturn($row);

        $query = new GetChartOfAccountDetailQuery($queryRepository);

        $this->assertSame($row, $query(1));
    }
}
