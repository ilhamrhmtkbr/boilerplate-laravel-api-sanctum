<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\Currency\Actions\CreateCurrencyAction;
use App\Application\Finance\Currency\Actions\DeleteCurrencyAction;
use App\Application\Finance\Currency\Actions\GetCurrencyAction;
use App\Application\Finance\Currency\Actions\ListCurrencyAction;
use App\Application\Finance\Currency\Actions\UpdateCurrencyAction;
use App\Application\Finance\Currency\DTOs\CurrencyData;
use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Presentation\Http\Requests\Finance\Currency\StoreCurrencyRequest;
use App\Presentation\Http\Requests\Finance\Currency\UpdateCurrencyRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\CurrencyResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class CurrencyController
{
    public function index(ListRequest $request, ListCurrencyAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            CurrencyResource::class,
        );
    }

    public function store(StoreCurrencyRequest $request, CreateCurrencyAction $action): JsonResponse
    {
        $entity = $action->handle(CurrencyData::fromArray($request->validated()));

        return ApiResponse::success(new CurrencyResource($entity), __(':name created.', ['name' => 'Currency']), 201);
    }

    public function show(CurrencyModel $record, GetCurrencyAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new CurrencyResource($entity));
    }

    public function update(CurrencyModel $record, UpdateCurrencyRequest $request, UpdateCurrencyAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), CurrencyData::fromArray($request->validated()));

        return ApiResponse::success(new CurrencyResource($entity), __(':name updated.', ['name' => 'Currency']));
    }

    public function destroy(CurrencyModel $record, DeleteCurrencyAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Currency']));
    }
}
