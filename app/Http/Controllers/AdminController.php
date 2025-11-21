<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function allTickets(){
        if(Auth::user()->role != 'admin'){
            return response()->json(['message'=>'Unauthorized'],403);
        }

        return response()->json(Ticket::with('replies')->get());
    }

    public function updateStatus(Request $request, Ticket $ticket){
        if(Auth::user()->role != 'admin'){
            return response()->json(['message'=>'Unauthorized'],403);
        }

        $request->validate([
            'status'=>'required|in:open,in_progress,closed'
        ]);

        $ticket->update(['status'=>$request->status]);

        return response()->json($ticket);
    }
}
