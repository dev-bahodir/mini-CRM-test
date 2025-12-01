<?php

namespace App\Services;

use App\Repositories\Interfaces\TicketRepositoryInterface;

class TicketService
{
    public function __construct(
        protected TicketRepositoryInterface $tickets,
        protected CustomerService $customerService
    ) {}

    public function create(array $data)
    {
        // Customer
        $customer = $this->customerService->getOrCreate($data['customer']);

        // Ticket
        $ticket = $this->tickets->create([
            'customer_id' => $customer->id,
            'subject' => $data['subject'],
            'body' => $data['body'],
        ]);

        // File
        if (isset($data['files'])) {
            foreach ($data['files'] as $file) {
                $path = $file->store("tickets/{$ticket->id}", 'public');
                $ticket->files()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        return $ticket;
    }

    public function find(int $id)
    {
        return $this->tickets->find($id);
    }
}
