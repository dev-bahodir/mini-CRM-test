<?php

namespace App\Services;

use App\Repositories\Interfaces\CustomerRepositoryInterface;

class CustomerService
{
    public function __construct(
        protected CustomerRepositoryInterface $customers
    ) {}

    public function getOrCreate(array $data)
    {
        $existing = $this->customers->findByEmailOrPhone(
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null
        );

        return $existing ?: $this->customers->create($data);
    }
}
