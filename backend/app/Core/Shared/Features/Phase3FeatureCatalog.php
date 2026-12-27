<?php

namespace App\Core\Shared\Features;

/**
 * Reserved Phase 3 flag keys. Presence in this registry does not expose module routes.
 */
final class Phase3FeatureCatalog
{
    public const FINANCE_ENABLED = 'p3.finance.enabled';

    public const EMERGENCY_SOS = 'p3.emergency.sos';

    public const PILGRIM_PORTAL = 'p3.pilgrim.portal';

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            self::FINANCE_ENABLED,
            self::EMERGENCY_SOS,
            self::PILGRIM_PORTAL,
        ];
    }

    public static function isRegistered(string $flagKey): bool
    {
        return in_array($flagKey, self::keys(), true);
    }

    public static function isValidName(string $flagKey): bool
    {
        return preg_match('/^p3\.[a-z0-9_]+\.[a-z0-9_.]+$/', $flagKey) === 1;
    }
}
