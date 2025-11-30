<?php

namespace App\Repositories\Implementations;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;

class CustomerRepository implements CustomerRepositoryInterface
{

    public function findByEmailOrPhone(string $email = null, string $phone = null)
    {
        return Customer::when($email, fn($q) => $q->where('email', $email))
            ->when($phone, fn($q) => $q->orWhere('phone', $phone))
            ->first();
    }

    public function create(array $data)
    {
        return Customer::create($data);
    }
}
