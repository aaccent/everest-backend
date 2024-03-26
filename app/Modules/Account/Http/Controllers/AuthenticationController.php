<?php

namespace App\Modules\Account\Http\Controllers;

use App\Modules\Account\Http\Requests\Authentication\AuthenticationRequest;
use App\Modules\Account\Http\Requests\Authentication\RegistrationRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class AuthenticationController extends Controller
{
    public function authentication(AuthenticationRequest $request): JsonResponse
    {
        return $this->successResponse();
    }

    public function logout(): JsonResponse
    {
        return $this->successResponse();
    }

    public function registration(RegistrationRequest $request): JsonResponse
    {
        return $this->successResponse();
    }
}
