<?php

namespace App\Services\Auth;

use App\Contrats\Auth\LoginRepositoryInterface;
use App\Http\Requests\Auth\Login\StoreRequest;
use App\Services\Utilities\ResponseService;

class LoginService
{
    public function __construct(private LoginRepositoryInterface $loginRepository)
    {
        //
    }

    /**
     * Attempt to log in the user with the given credentials.
     * @param  StoreRequest  $data
     * @return mixed
     */
    public function login(StoreRequest $data)
    {
        try {
            $validated = $data->validated();
            
            $loginSuccess = $this->loginRepository->login($validated);
            
            if ($loginSuccess) {
                return ResponseService::success(
                    message: 'User logged in successfully', 
                    data: ['redirect_url' => '/dashboard'],
                    code: 200
                );
            } else {
                return ResponseService::error(
                    message: 'Invalid email or password. Please check your credentials and try again.',
                    code: 401
                );
            }
        } catch (\Exception $e) {
            return ResponseService::error(
                message: 'User login failed. Please try again later.',
                code: 500
            );
        }
    }
}