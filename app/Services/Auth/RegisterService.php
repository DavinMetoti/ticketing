<?php

namespace App\Services\Auth;

use App\Contrats\Auth\RegisterRepositoryInterface;
use App\Http\Requests\Auth\Register\StoreRequest;
use App\Services\Utilities\ResponseService;

class RegisterService
{
    public function __construct(private RegisterRepositoryInterface $registerRepository)
    {
        //
    }

    /**
     * Create a new user instance after a valid registration.
     * @param  StoreRequest  $data
     * @return \App\Models\User
     */
    public function create(StoreRequest $data)
    {
        try {
            $validated = $data->validated();
            $this->registerRepository->create($validated);
            return ResponseService::success(message: 'User registered successfully', code: 201);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'User registration failed', code: 500);
        }
    }
}