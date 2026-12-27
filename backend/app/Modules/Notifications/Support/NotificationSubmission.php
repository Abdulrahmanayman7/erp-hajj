<?php

namespace App\Modules\Notifications\Support;

final class NotificationSubmission
{
    /**
     * @param  list<array{channel: string, status: string, detail?: string|null}>  $channelResults
     */
    public function __construct(
        public readonly string $id,
        public readonly string $status,
        public readonly array $channelResults,
    ) {}

    /**
     * @return array{id: string, status: string, channel_results: list<array{channel: string, status: string, detail?: string|null}>}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'channel_results' => $this->channelResults,
        ];
    }
}
