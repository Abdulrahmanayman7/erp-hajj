<?php

namespace App\Core\Shared\Models;

use App\Core\Tenancy\TenantOwned;
use App\Core\Tenancy\UsesTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $tenant_id
 * @property string $key
 * @property string $request_hash
 * @property string $route
 * @property int $response_code
 * @property array<string, mixed>|null $response_body
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property int|null $created_by
 */
class Phase3IdempotencyKey extends Model implements TenantOwned
{
    use UsesTenantScope;

    public const UPDATED_AT = null;

    protected $table = 'p3_idempotency_keys';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'request_hash',
        'route',
        'response_code',
        'response_body',
        'expires_at',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'response_code' => 'integer',
            'response_body' => 'array',
            'expires_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
