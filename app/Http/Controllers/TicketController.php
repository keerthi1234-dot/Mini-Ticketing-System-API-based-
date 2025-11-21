<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index() {
        $tickets = Auth::user()->tickets()->with('replies')->get();
        return response()->json($tickets);
    }

    public function store(Request $request){
        $request->validate([
            'title'=>'required',
            'description'=>'required'
        ]);

        $ticket = Ticket::create([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'description'=>$request->description
        ]);

        return response()->json($ticket);
    }

    public function update(Request $request, Ticket $ticket){
        if(Auth::id() != $ticket->user_id){
            return response()->json(['message'=>'Unauthorized'],403);
        }

        $ticket->update($request->only('title','description'));

        return response()->json($ticket);
    }

    public function close(Ticket $ticket){
        if(Auth::id() != $ticket->user_id){
            return response()->json(['message'=>'Unauthorized'],403);
        }

        $ticket->update(['status'=>'closed']);

        return response()->json($ticket);
    }
}
