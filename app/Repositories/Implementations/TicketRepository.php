<?php

namespace App\Repositories\Implementations;

use App\Models\Ticket;
use App\Repositories\Interfaces\TicketRepositoryInterface;

class TicketRepository implements TicketRepositoryInterface
{

    public function create(array $data)
    {
        return Ticket::create($data);
    }

    public function find(int $id)
    {
        return Ticket::with(['customer', 'files', 'manager'])->find($id);
    }
}
