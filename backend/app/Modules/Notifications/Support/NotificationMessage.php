<?php

namespace App\Modules\Notifications\Support;

use App\Modules\Notifications\Enums\NotificationSeverity;

final class NotificationMessage
{
    /**
     * @param  list<string>  $channels
     */
    public function __construct(
        public readonly int $tenantId,
        public readonly ?int $recipientUserId,
        public readonly array $channels,
        public readonly string $title,
        public readonly ?string $body,
        public readonly NotificationSeverity $severity,
        public readonly ?string $dedupeKey,
        public readonly ?string $correlationId,
    ) {}
}
