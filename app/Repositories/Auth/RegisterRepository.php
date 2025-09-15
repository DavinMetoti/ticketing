<?php

namespace App\Repositories\Auth;

use App\Contrats\Auth\RegisterRepositoryInterface;
use App\Models\User;

class RegisterRepository implements RegisterRepositoryInterface
{
    public function __construct(private User $user)
    {
        //
    }

    /**
     * Create a new user instance after a valid registration.
     * @param  array  $data
     * @return \App\Models\User
     */
    public function create(array $data): User
    {
        return $this->user->create($data);
    }

}