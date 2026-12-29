<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\Shared;

use App\Application\Shared\DTOs\ListCriteria;
use Illuminate\Foundation\Http\FormRequest;

final class ListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dilakukan oleh middleware can: pada route
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'sort_by' => ['nullable', 'string', 'max:64'],
            'sort_direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function criteria(): ListCriteria
    {
        return new ListCriteria(
            search: $this->filled('search') ? (string) $this->input('search') : null,
            sortBy: (string) ($this->input('sort_by') ?: 'created_at'),
            sortDirection: (string) ($this->input('sort_direction') ?: 'desc'),
            perPage: (int) ($this->input('per_page') ?: 15),
            page: (int) ($this->input('page') ?: 1),
        );
    }
}
