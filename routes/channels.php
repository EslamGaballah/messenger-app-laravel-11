<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| هنا بنعرف كل القنوات اللي Laravel هيستخدمها للبث.
|
*/

Broadcast::channel('App.models.User.{id}', function ($user, $id) {
    // السماح فقط للمستخدمين المسجلين
    return (int) $user->id === (int) $id;
});

 Broadcast::channel('messenger.{id}' , function( $user, $id) {
        dd($user, $id);
        if ($user->id == $id) {
                return $user;
        }
 });