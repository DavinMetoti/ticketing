<?php

namespace App\Repositories\Auth;

use App\Contrats\Auth\LoginRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginRepository implements LoginRepositoryInterface
{
    public function __construct(private User $user)
    {
        //
    }

    /**
     * Attempt to log the user in with the given credentials.
     * @param  array  $credentials
     * @return bool
     */
    public function login(array $credentials): bool
    {
        $remember = $credentials['remember'] ?? false;
        
        $loginCredentials = collect($credentials)->except(['remember'])->toArray();
        
        return Auth::attempt($loginCredentials, $remember);
    }

}