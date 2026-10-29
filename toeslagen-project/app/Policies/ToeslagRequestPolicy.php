<?php

namespace App\Policies;

use App\Models\ToeslagRequest;
use App\Models\User;

class ToeslagRequestPolicy
{
    public function view(User $user, ToeslagRequest $toeslagRequest): bool
    {
        return $toeslagRequest->user_id === $user->id || $user->isMedewerker() || $user->isAdmin();
    }

    public function review(User $user, ToeslagRequest $toeslagRequest): bool
    {
        return ($user->isMedewerker() || $user->isAdmin()) && ! in_array($toeslagRequest->status, [ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, ToeslagRequest::STATUS_GOEDGEKEURD, ToeslagRequest::STATUS_AFGEWEZEN], true);
    }

    public function respond(User $user, ToeslagRequest $toeslagRequest): bool
    {
        return $toeslagRequest->user_id === $user->id && $toeslagRequest->status === ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE;
    }
}
