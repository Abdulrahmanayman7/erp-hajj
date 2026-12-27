<?php

namespace Database\Factories;

use App\Core\Shared\Models\Phase3IdempotencyKey;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phase3IdempotencyKey>
 */
class Phase3IdempotencyKeyFactory extends Factory
{
    protected $model = Phase3IdempotencyKey::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->regexify('[A-Za-z0-9-]{16}'),
            'request_hash' => hash('sha256', fake()->uuid()),
            'route' => 'PUT api/v1/phase3/features/p3.finance.enabled',
            'response_code' => 200,
            'response_body' => ['success' => true, 'message' => '', 'data' => []],
            'expires_at' => now()->addHours(72),
            'created_by' => null,
        ];
    }

    public function expired(): static
    {
        return $this->state(fn (): array => [
            'expires_at' => now()->subMinute(),
        ]);
    }
}
