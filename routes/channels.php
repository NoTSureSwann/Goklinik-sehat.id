<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Channel antrean publik untuk layar antrean atau Flutter app tanpa login
Broadcast::channel('puskesmas.antrean', function () {
    return true; // Public channel
});
