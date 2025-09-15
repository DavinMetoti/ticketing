<?php

namespace App\Contrats\Auth;

interface RegisterRepositoryInterface
{
    /**
     * Create a new user instance after a valid registration.
     * @param  array  $data
     * @return \App\Models\User
     */
    public function create(array $data);
}
