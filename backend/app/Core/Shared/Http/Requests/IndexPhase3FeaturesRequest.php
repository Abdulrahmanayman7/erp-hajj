<?php

namespace App\Core\Shared\Http\Requests;

use App\Core\Tenancy\Validation\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class IndexPhase3FeaturesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'season_id' => ['sometimes', 'nullable', 'integer', new TenantExists('seasons')],
        ];
    }
}
