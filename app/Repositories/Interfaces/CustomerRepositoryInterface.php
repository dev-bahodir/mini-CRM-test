<?php

namespace App\Repositories\Interfaces;

interface CustomerRepositoryInterface
{
    public function findByEmailOrPhone(string $email = null, string $phone = null);
    public function create(array $data);
}
