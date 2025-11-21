<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reply;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class ReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket){
        $request->validate(['message'=>'required']);

        $reply = Reply::create([
            'ticket_id'=>$ticket->id,
            'user_id'=>Auth::id(),
            'message'=>$request->message
        ]);

        return response()->json($reply);
    }
}
