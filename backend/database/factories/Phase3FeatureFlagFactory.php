<?php

namespace Database\Factories;

use App\Core\Shared\Features\Phase3FeatureCatalog;
use App\Core\Shared\Models\Phase3FeatureFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phase3FeatureFlag>
 */
class Phase3FeatureFlagFactory extends Factory
{
    protected $model = Phase3FeatureFlag::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'season_id' => null,
            'flag_key' => Phase3FeatureCatalog::FINANCE_ENABLED,
            'enabled' => false,
            'meta' => null,
            'updated_by' => null,
        ];
    }

    public function enabled(): static
    {
        return $this->state(fn (): array => ['enabled' => true]);
    }
}
