<?php

use Illuminate\Support\Facades\Broadcast;

// This ensures User #1 can only listen to the "user.1" channel
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});