<?php

namespace App\Core\Shared\Http\Controllers;

use App\Core\Authorization\Events\AuthorizationSecurityEvent;
use App\Core\Authorization\Support\AuthorizationSecurity;
use App\Core\Shared\ApiResponse;
use App\Core\Shared\Exceptions\Phase3DomainException;
use App\Core\Shared\Features\Phase3Feature;
use App\Core\Shared\Features\Phase3FeatureCatalog;
use App\Core\Shared\Http\Requests\IndexPhase3FeaturesRequest;
use App\Core\Shared\Http\Requests\UpdatePhase3FeatureRequest;
use App\Core\Shared\Models\Phase3FeatureFlag;
use App\Core\Tenancy\TenantContext;
use App\Modules\SeasonPilgrims\Models\Season;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class Phase3FeatureController
{
    use AuthorizesRequests;

    public function index(
        IndexPhase3FeaturesRequest $request,
        Phase3Feature $features,
        TenantContext $tenantContext,
    ): JsonResponse {
        $this->authorize('viewPhase3Features');
        $tenantContext->require();

        $seasonId = $request->validated('season_id');
        $seasonId = $seasonId !== null ? (int) $seasonId : null;

        if ($seasonId !== null) {
            Season::query()->whereKey($seasonId)->firstOrFail();
        }

        return ApiResponse::success($features->list($seasonId));
    }

    public function update(
        UpdatePhase3FeatureRequest $request,
        string $flagKey,
        TenantContext $tenantContext,
        AuthorizationSecurity $security,
    ): JsonResponse {
        $this->authorize('managePhase3Features');
        $tenant = $tenantContext->require();

        if (! Phase3FeatureCatalog::isRegistered($flagKey) || ! Phase3FeatureCatalog::isValidName($flagKey)) {
            throw Phase3DomainException::featureFlagUnknown();
        }

        $enabled = (bool) $request->validated('enabled');
        $seasonId = $request->validated('season_id');
        $seasonId = $seasonId !== null ? (int) $seasonId : null;

        if ($seasonId !== null) {
            Season::query()->whereKey($seasonId)->firstOrFail();
        }

        $flag = DB::transaction(function () use ($flagKey, $seasonId, $enabled, $request, $security, $tenant): Phase3FeatureFlag {
            $query = Phase3FeatureFlag::query()->where('flag_key', $flagKey);
            if ($seasonId === null) {
                $query->whereNull('season_id');
            } else {
                $query->where('season_id', $seasonId);
            }

            /** @var Phase3FeatureFlag|null $existing */
            $existing = $query->lockForUpdate()->first();
            $before = $existing?->enabled;

            if ($existing === null) {
                $existing = new Phase3FeatureFlag;
                $existing->forceFill([
                    'season_id' => $seasonId,
                    'flag_key' => $flagKey,
                    'enabled' => $enabled,
                    'meta' => null,
                    'updated_by' => $request->user()?->id,
                ]);
                $existing->save();
            } else {
                $existing->forceFill([
                    'enabled' => $enabled,
                    'updated_by' => $request->user()?->id,
                ]);
                $existing->save();
            }

            $security->record(AuthorizationSecurityEvent::PHASE3_FEATURE_FLAG_UPDATED, [
                'actor_id' => $request->user()?->id,
                'entity_type' => 'phase3_feature_flag',
                'entity_id' => $existing->id,
                'entity_label' => $flagKey,
                'before_values' => ['enabled' => $before, 'season_id' => $seasonId, 'flag_key' => $flagKey],
                'after_values' => ['enabled' => $enabled, 'season_id' => $seasonId, 'flag_key' => $flagKey],
                'season_id' => $seasonId,
                'flag_key' => $flagKey,
                'tenant_id' => $tenant->id,
            ], $request);

            return $existing;
        });

        return ApiResponse::success([
            'flag_key' => $flag->flag_key,
            'enabled' => (bool) $flag->enabled,
            'season_id' => $flag->season_id,
        ]);
    }
}
