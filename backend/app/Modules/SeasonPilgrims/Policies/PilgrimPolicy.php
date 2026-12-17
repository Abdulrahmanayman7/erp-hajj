<?php

namespace App\Modules\SeasonPilgrims\Policies;

use App\Models\User;
use App\Modules\SeasonPilgrims\Models\Pilgrim;

class PilgrimPolicy extends TenantPermissionPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->allows($actor, 'pilgrims.view');
    }

    public function view(User $actor, Pilgrim $pilgrim): bool
    {
        return $this->allows($actor, 'pilgrims.view', $pilgrim);
    }

    public function create(User $actor): bool
    {
        return $this->allows($actor, 'pilgrims.create');
    }

    public function update(User $actor, Pilgrim $pilgrim): bool
    {
        return $this->allows($actor, 'pilgrims.update', $pilgrim);
    }

    public function delete(User $actor, Pilgrim $pilgrim): bool
    {
        return $this->allows($actor, 'pilgrims.delete', $pilgrim);
    }

    public function manageIdentityDocuments(User $actor, Pilgrim $pilgrim): bool
    {
        return $this->allows($actor, 'pilgrims.manage_identity_documents', $pilgrim);
    }

    public function import(User $actor): bool
    {
        return $this->allows($actor, 'pilgrims.import')
            && $this->allows($actor, 'season_pilgrims.register')
            && $this->allows($actor, 'season_family_groups.manage')
            && $this->allows($actor, 'season_family_groups.assign_members')
            && $this->allows($actor, 'season_pilgrim_groups.manage')
            && $this->allows($actor, 'season_pilgrim_groups.assign_members')
            && $this->allows($actor, 'pilgrims.create')
            && $this->allows($actor, 'pilgrims.update')
            && $this->allows($actor, 'pilgrims.manage_identity_documents');
    }
}
