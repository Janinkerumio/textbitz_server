<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Blast;
use App\Models\Recipients;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('user.{remoteId}', function ($user, $remoteId) {
    return (int) $user->id === (int) $remoteId;
});
