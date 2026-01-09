<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $ticket = $request->user()->tickets()->create(
            $request->validate([
                'title'=>'required',
                'description'=>'required'
            ])
        );

        return response()->json($ticket,201);
    }

    public function update(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== $request->user()->id) {
            return response()->json(['message'=>'Unauthorized'],403);
        }

        $ticket->update($request->only('title','description'));
        return response()->json($ticket);
    }

    public function close(Ticket $ticket)
    {
        $ticket->update(['status'=>'closed']);
        return response()->json(['message'=>'Ticket closed']);
    }

    // Admin
    public function index()
    {
        return Ticket::with('user','replies')->get();
    }

    public function changeStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status'=>'required|in:open,in_progress,closed'
        ]);

        $ticket->update(['status'=>$request->status]);
        return response()->json($ticket);
    }
}
