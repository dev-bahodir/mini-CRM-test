<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class AdminTicketController extends Controller
{
    public function index()
    {
        return Ticket::with(['customer', 'manager', 'files'])
            ->orderBy('id', 'desc')
            ->get();
    }

    public function updateStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,processed'
        ]);

        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Topilmadi'], 404);
        }

        $ticket->status = $request->status;
        $ticket->manager_id = auth()->id();
        $ticket->manager_response_at = now();
        $ticket->save();

        return response()->json([
            'message' => 'Status o‘zgartirildi',
            'ticket' => $ticket
        ]);
    }
}
