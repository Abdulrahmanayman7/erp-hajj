<?php

namespace App\Modules\SeasonPilgrims\Requests;

use App\Core\Tenancy\Validation\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class ImportPilgrimsRequest extends FormRequest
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
            'season_id' => ['required', 'integer', new TenantExists('seasons')],
            'file' => [
                'required',
                'file',
                'max:10240',
                'mimes:xlsx,xls',
            ],
        ];
    }
}
