<?php

namespace App\Core\Shared\Features;

use App\Core\Shared\Models\Phase3FeatureFlag;
use App\Core\Tenancy\TenantContext;
use App\Modules\SeasonPilgrims\Models\Season;

/**
 * Fail-closed Phase 3 feature resolver.
 * Order: tenant+season override → tenant-wide → deny.
 */
final class Phase3Feature
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function enabled(string $flagKey, ?int $seasonId = null): bool
    {
        if (! $this->tenantContext->has()) {
            return false;
        }

        if (! Phase3FeatureCatalog::isRegistered($flagKey)) {
            return false;
        }

        if ($seasonId !== null) {
            $season = Season::query()->whereKey($seasonId)->first();
            if ($season === null) {
                return false;
            }

            $override = Phase3FeatureFlag::query()
                ->where('flag_key', $flagKey)
                ->where('season_id', $seasonId)
                ->first();

            if ($override !== null) {
                return (bool) $override->enabled;
            }
        }

        $tenantWide = Phase3FeatureFlag::query()
            ->where('flag_key', $flagKey)
            ->whereNull('season_id')
            ->first();

        return $tenantWide !== null && (bool) $tenantWide->enabled;
    }

    /**
     * @return list<array{flag_key: string, enabled: bool, season_id: int|null}>
     */
    public function list(?int $seasonId = null): array
    {
        $rows = [];

        foreach (Phase3FeatureCatalog::keys() as $flagKey) {
            $rows[] = [
                'flag_key' => $flagKey,
                'enabled' => $this->enabled($flagKey, $seasonId),
                'season_id' => $seasonId,
            ];
        }

        return $rows;
    }
}
