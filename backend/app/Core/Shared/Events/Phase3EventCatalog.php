<?php

namespace App\Core\Shared\Events;

/**
 * Minimal required `data` keys for catalogued Phase 3 events (GAP-001).
 * S01 does not register module-specific producers.
 */
final class Phase3EventCatalog
{
    public const SPEC_VERSION = 'p3.evt.v1';

    /**
     * @return array<string, list<string>>
     */
    public static function requiredDataKeys(): array
    {
        return [
            'p3.config.version.published' => ['version_id', 'namespace'],
            'p3.finance.commitment.posted' => ['commitment_id', 'amount', 'currency_code'],
            'p3.finance.payment.approved' => ['payment_id', 'amount', 'currency_code'],
            'p3.emergency.incident.reported' => ['incident_id', 'severity'],
            'p3.emergency.sos.received' => ['sos_id'],
            'p3.emergency.sos.acked' => ['sos_id', 'acked_at', 'acked_by'],
            'p3.ops.dispatch.created' => ['dispatch_id', 'incident_id'],
            'p3.ops.dispatch.acked' => ['dispatch_id', 'acked_at'],
            'p3.pilgrim.activated' => ['pilgrim_account_id'],
            'p3.offline.sync.accepted' => ['receipt_id', 'op_count'],
            'p3.intel.recommendation.created' => ['recommendation_id'],
            'p3.intel.recommendation.reviewed' => ['recommendation_id', 'decision'],
        ];
    }

    public static function isCatalogued(string $type): bool
    {
        return array_key_exists($type, self::requiredDataKeys());
    }
}
