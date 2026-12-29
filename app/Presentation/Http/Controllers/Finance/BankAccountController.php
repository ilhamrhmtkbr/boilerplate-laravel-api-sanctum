<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\BankAccount\Actions\CreateBankAccountAction;
use App\Application\Finance\BankAccount\Actions\DeleteBankAccountAction;
use App\Application\Finance\BankAccount\Actions\GetBankAccountAction;
use App\Application\Finance\BankAccount\Actions\ListBankAccountAction;
use App\Application\Finance\BankAccount\Actions\UpdateBankAccountAction;
use App\Application\Finance\BankAccount\DTOs\BankAccountData;
use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Presentation\Http\Requests\Finance\BankAccount\StoreBankAccountRequest;
use App\Presentation\Http\Requests\Finance\BankAccount\UpdateBankAccountRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\BankAccountResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class BankAccountController
{
    public function index(ListRequest $request, ListBankAccountAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            BankAccountResource::class,
        );
    }

    public function store(StoreBankAccountRequest $request, CreateBankAccountAction $action): JsonResponse
    {
        $entity = $action->handle(BankAccountData::fromArray($request->validated()));

        return ApiResponse::success(new BankAccountResource($entity), __(':name created.', ['name' => 'Bank Account']), 201);
    }

    public function show(BankAccountModel $record, GetBankAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new BankAccountResource($entity));
    }

    public function update(BankAccountModel $record, UpdateBankAccountRequest $request, UpdateBankAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), BankAccountData::fromArray($request->validated()));

        return ApiResponse::success(new BankAccountResource($entity), __(':name updated.', ['name' => 'Bank Account']));
    }

    public function destroy(BankAccountModel $record, DeleteBankAccountAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Bank Account']));
    }
}
