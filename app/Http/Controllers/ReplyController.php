<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Reply; 

class ReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        if ($ticket->status === 'closed') {
            return response()->json(['message'=>'Ticket closed'],403);
        }

        $reply = $ticket->replies()->create([
            'user_id'=>$request->user()->id,
            'message'=>$request->validate(['message'=>'required'])['message']
        ]);

        return response()->json($reply,201);
    }
}
