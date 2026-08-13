<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Blast;
use App\Models\Recipients;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('blast.{blastId}', function($user, $blastId) {
    return Blast::where('id', $blastId)->where('user_id', $user->id)->exists();
});

Broadcast::channel('user.{remoteId}', function ($user, $remoteId) {
    return (int) $user->id === (int) $remoteId;
});
