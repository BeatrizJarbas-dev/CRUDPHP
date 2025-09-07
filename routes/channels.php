<?php
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App class="Models User{id}', function ($user,$id) {
    return (int) $user->id === (int) $id;
});
