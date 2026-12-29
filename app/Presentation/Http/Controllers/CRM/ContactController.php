<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\Contact\Actions\CreateContactAction;
use App\Application\CRM\Contact\Actions\DeleteContactAction;
use App\Application\CRM\Contact\Actions\GetContactAction;
use App\Application\CRM\Contact\Actions\ListContactAction;
use App\Application\CRM\Contact\Actions\UpdateContactAction;
use App\Application\CRM\Contact\DTOs\ContactData;
use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Presentation\Http\Requests\CRM\Contact\StoreContactRequest;
use App\Presentation\Http\Requests\CRM\Contact\UpdateContactRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\ContactResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ContactController
{
    public function index(ListRequest $request, ListContactAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ContactResource::class,
        );
    }

    public function store(StoreContactRequest $request, CreateContactAction $action): JsonResponse
    {
        $entity = $action->handle(ContactData::fromArray($request->validated()));

        return ApiResponse::success(new ContactResource($entity), __(':name created.', ['name' => 'Contact']), 201);
    }

    public function show(ContactModel $record, GetContactAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ContactResource($entity));
    }

    public function update(ContactModel $record, UpdateContactRequest $request, UpdateContactAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ContactData::fromArray($request->validated()));

        return ApiResponse::success(new ContactResource($entity), __(':name updated.', ['name' => 'Contact']));
    }

    public function destroy(ContactModel $record, DeleteContactAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Contact']));
    }
}
