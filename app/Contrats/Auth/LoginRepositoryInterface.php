<?php

namespace App\Contrats\Auth;

interface LoginRepositoryInterface
{
    /**
     * Attempt to log the user in with the given credentials.
     * @param  array  $credentials
     * @return bool
     */
    public function login(array $credentials): bool;
}
