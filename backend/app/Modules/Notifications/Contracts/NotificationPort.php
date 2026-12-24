<?php

namespace App\Modules\Notifications\Contracts;

use App\Modules\Notifications\Support\NotificationMessage;
use App\Modules\Notifications\Support\NotificationSubmission;

interface NotificationPort
{
    public function submit(NotificationMessage $message): NotificationSubmission;

    public function notify(NotificationMessage $message): NotificationSubmission;
}
