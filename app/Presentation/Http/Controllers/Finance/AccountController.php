<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\Account\Actions\CreateAccountAction;
use App\Application\Finance\Account\Actions\DeleteAccountAction;
use App\Application\Finance\Account\Actions\GetAccountAction;
use App\Application\Finance\Account\Actions\ListAccountAction;
use App\Application\Finance\Account\Actions\UpdateAccountAction;
use App\Application\Finance\Account\DTOs\AccountData;
use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Presentation\Http\Requests\Finance\Account\StoreAccountRequest;
use App\Presentation\Http\Requests\Finance\Account\UpdateAccountRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\AccountResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AccountController
{
    public function index(ListRequest $request, ListAccountAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AccountResource::class,
        );
    }

    public function store(StoreAccountRequest $request, CreateAccountAction $action): JsonResponse
    {
        $entity = $action->handle(AccountData::fromArray($request->validated()));

        return ApiResponse::success(new AccountResource($entity), __(':name created.', ['name' => 'Account']), 201);
    }

    public function show(AccountModel $record, GetAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AccountResource($entity));
    }

    public function update(AccountModel $record, UpdateAccountRequest $request, UpdateAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AccountData::fromArray($request->validated()));

        return ApiResponse::success(new AccountResource($entity), __(':name updated.', ['name' => 'Account']));
    }

    public function destroy(AccountModel $record, DeleteAccountAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Account']));
    }
}
