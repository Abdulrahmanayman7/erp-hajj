<?php

namespace App\Core\Shared\Http\Requests;

use App\Core\Tenancy\Validation\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePhase3FeatureRequest extends FormRequest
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
            'enabled' => ['required', 'boolean'],
            'season_id' => ['sometimes', 'nullable', 'integer', new TenantExists('seasons')],
            'tenant_id' => ['prohibited'],
        ];
    }
}
