<?php

namespace App\Core\Shared\Policies;

use App\Models\User;

class Phase3FeaturePolicy
{
    public function view(User $actor): bool
    {
        return $actor->tenant_id !== null
            && $actor->isActive()
            && $actor->hasPermission('phase3.features.view');
    }

    public function manage(User $actor): bool
    {
        return $actor->tenant_id !== null
            && $actor->isActive()
            && $actor->hasPermission('phase3.features.manage');
    }
}
