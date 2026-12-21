<?php

namespace App\Modules\Notifications\Support;

use App\Core\Tenancy\TenantContext;
use App\Modules\Notifications\Contracts\NotificationPort;
use App\Modules\Notifications\Enums\NotificationType;
use App\Modules\Notifications\Models\Notification;
use Illuminate\Support\Str;
use Throwable;

/**
 * In-app channel reuses NotificationDispatcher. SMS / Web Push remain stubs.
 */
final class LaravelNotificationPort implements NotificationPort
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly NotificationDispatcher $dispatcher,
    ) {}

    public function notify(NotificationMessage $message): NotificationSubmission
    {
        return $this->submit($message);
    }

    public function submit(NotificationMessage $message): NotificationSubmission
    {
        $contextTenantId = $this->tenantContext->require()->id;
        $results = [];
        $anySubmitted = false;
        $anyFailed = false;

        if ($contextTenantId !== $message->tenantId) {
            return new NotificationSubmission((string) Str::ulid(), 'failed', [[
                'channel' => 'in_app',
                'status' => 'failed',
                'detail' => 'tenant_mismatch',
            ]]);
        }

        foreach ($message->channels as $channel) {
            if ($channel === 'in_app') {
                $results[] = $this->submitInApp($message);
            } elseif (in_array($channel, ['sms', 'web_push'], true)) {
                $results[] = [
                    'channel' => $channel,
                    'status' => 'failed',
                    'detail' => 'channel_not_activated',
                ];
            } else {
                $results[] = [
                    'channel' => $channel,
                    'status' => 'failed',
                    'detail' => 'unknown_channel',
                ];
            }
        }

        foreach ($results as $result) {
            if (($result['status'] ?? '') === 'submitted' || ($result['status'] ?? '') === 'queued') {
                $anySubmitted = true;
            }
            if (($result['status'] ?? '') === 'failed') {
                $anyFailed = true;
            }
        }

        $status = $anySubmitted ? 'submitted' : ($anyFailed ? 'failed' : 'failed');

        return new NotificationSubmission((string) Str::ulid(), $status, $results);
    }

    /**
     * @return array{channel: string, status: string, detail?: string|null}
     */
    private function submitInApp(NotificationMessage $message): array
    {
        if ($message->recipientUserId === null) {
            return [
                'channel' => 'in_app',
                'status' => 'failed',
                'detail' => 'recipient_required',
            ];
        }

        try {
            $before = Notification::query()
                ->where('recipient_user_id', $message->recipientUserId)
                ->count();

            $this->dispatcher->notify(
                type: NotificationType::Phase3Generic,
                recipientUsers: [$message->recipientUserId],
                title: $message->title,
                body: $message->body,
                severity: $message->severity,
                entityType: null,
                entityId: null,
                dedupeBucket: $message->dedupeKey,
                occurrenceKey: $message->dedupeKey,
                context: [],
                allowQueue: false,
            );

            $after = Notification::query()
                ->where('recipient_user_id', $message->recipientUserId)
                ->count();

            return [
                'channel' => 'in_app',
                'status' => $after >= $before ? 'submitted' : 'failed',
                'detail' => $after > $before ? null : 'deduped_or_filtered',
            ];
        } catch (Throwable) {
            return [
                'channel' => 'in_app',
                'status' => 'failed',
                'detail' => 'dispatch_failed',
            ];
        }
    }
}
