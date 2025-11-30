<?php

namespace App\Repositories\Interfaces;

interface TicketRepositoryInterface
{
    public function create(array $data);
    public function find(int $id);
}
