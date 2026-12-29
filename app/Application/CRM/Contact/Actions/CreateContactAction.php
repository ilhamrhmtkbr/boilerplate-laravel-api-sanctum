<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Actions;

use App\Application\CRM\Contact\DTOs\ContactData;
use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;
use App\Domain\CRM\Contact\Services\ContactDomainService;

class CreateContactAction
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository,
        private readonly ContactDomainService $service,
    ) {}

    public function handle(ContactData $data): Contact
    {
        // CRUD satu tabel tidak butuh transaksi. Kalau nanti Action ini menulis ke
        // beberapa tabel, bungkus supaya semuanya tersimpan atau batal bersama:
        //
        //   return DB::transaction(function () use ($data) {
        //       $header = $this->repository->save(...);   // tabel 1
        //       $this->details->saveFor($header, ...);    // tabel 2
        //       return $header;
        //   });
        //
        // (tambahkan: use Illuminate\Support\Facades\DB;)
        $entity = Contact::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
