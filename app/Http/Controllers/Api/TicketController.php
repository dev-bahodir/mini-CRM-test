<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService
    ) {}

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->ticketService->create($request->validated());

        return response()->json([
            'message' => 'Ariza muvaffaqiyatli yuborildi',
            'ticket_id' => $ticket->id,
            'status' => $ticket->status
        ], 201);
    }

    public function show($id)
    {
        $ticket = $this->ticketService->find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Topilmadi'], 404);
        }

        return response()->json($ticket);
    }
}
