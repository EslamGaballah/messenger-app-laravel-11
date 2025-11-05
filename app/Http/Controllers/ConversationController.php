<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\conversation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // return last conversation in user model
        // return $user->conversations;
        return $user->conversations()->paginate();
    }
    public function show(conversation $conversation) 
    {
        return $conversation->load('participants'); // return conversation with participants
    }

    public function addParticipant(Request $request, conversation $conversation)
    {
        $request->validate([
            'user_id' => ['required', 'int', 'exists:users,id'],
            
        ]);

        // add participant and time of joining the chat
        $conversation->participants()->attach($request->post('user_id'),[
            'join_at' => Carbon::now(),

        ]);
    }
     public function removeParticipant(Request $request, conversation $conversation)
    {
        $request->validate([
            'user_id' => ['required', 'int', 'exists:users,id'],
            
        ]);

        // remove participant 
        $conversation->participants()->detach($request->post('user_id'));
    }
}
