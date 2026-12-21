<?php

namespace App\Core\Shared\Models;

use App\Core\Tenancy\TenantOwned;
use App\Core\Tenancy\UsesTenantScope;
use Database\Factories\Phase3FeatureFlagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int|null $season_id
 * @property string $flag_key
 * @property bool $enabled
 * @property array<string, mixed>|null $meta
 * @property int|null $updated_by
 * @property int $season_key
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Phase3FeatureFlag extends Model implements TenantOwned
{
    /** @use HasFactory<Phase3FeatureFlagFactory> */
    use HasFactory;

    use UsesTenantScope;

    protected $table = 'p3_feature_flags';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'season_id',
        'flag_key',
        'enabled',
        'meta',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'season_id' => 'integer',
            'enabled' => 'boolean',
            'meta' => 'array',
            'updated_by' => 'integer',
            'season_key' => 'integer',
        ];
    }

    protected static function newFactory(): Phase3FeatureFlagFactory
    {
        return Phase3FeatureFlagFactory::new();
    }
}
