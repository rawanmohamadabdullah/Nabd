<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterDonorRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterDonorRequest $request): JsonResponse
    {
        $result = $this->authService->registerDonor($request->validated());

        return ApiResponse::success($this->payload($result), 'تم إنشاء الحساب بنجاح.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->loginDonor(
            $request->validated('email'),
            $request->validated('password'),
        );

        return ApiResponse::success($this->payload($result), 'تم تسجيل الدخول بنجاح.');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logoutDonor($request->user());

        return ApiResponse::success(message: 'تم تسجيل الخروج بنجاح.');
    }

    /**
     * @param  array{user: \App\Models\User, token: string}  $result
     * @return array{user: UserResource, token: string}
     */
    private function payload(array $result): array
    {
        return ['user' => new UserResource($result['user']), 'token' => $result['token']];
    }
}
