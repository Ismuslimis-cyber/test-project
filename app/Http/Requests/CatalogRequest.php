<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogRequest extends FormRequest
{
    const array SORT_PARAMS = [
        'name',
        'price'
    ];

    const array SORT_DIR = [
        'asc',
        'desc'
    ];

    const array PAGE_SIZE = [6, 12, 18, 24];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sort' => ['sometimes', 'string', Rule::in(self::SORT_PARAMS)],
            'dir' => ['sometimes', 'string', Rule::in(self::SORT_DIR)],
            'per_page' => ['sometimes', 'integer', Rule::in(self::PAGE_SIZE)],

        ];
    }

    public function getValidatedData(): array
    {
        return [
            'sort' => $this->string('sort', 'name')->toString(),
            'dir' => $this->string('dir', 'asc')->toString(),
            'per_page' => $this->integer('per_page', 12),
        ];
    }
}
