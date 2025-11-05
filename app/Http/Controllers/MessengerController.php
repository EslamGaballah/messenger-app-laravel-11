<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessengerController extends Controller
{
    public function index($id = null)
     {
        $user = Auth::user();
        $friends = User::where('id', '<>', $user->id)
            ->OrderBy('name')
            ->paginate();

        $chats = $user->conversations()->with([
            'lastMessage',
             'participants' => function($builder) use ($user) {
                // return all chat members except current user
                $builder->where('id', '<>' , $user->id);
             }])->get();   
        
        // return $chats;
        $messages = [];
        $activeChat = new conversation();
        if ($id) {
         $activeChat = $chats->where('id', $id)->first();
         $messages = $activeChat->messages()->with('user')->paginate();
        }

        return view('messenger', [
            'friends'  => $friends,
            'chats'    => $chats,
            'activeChat'    => $activeChat,
            'messages' => $messages,
        ]);
    }
}
