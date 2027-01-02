<?php

namespace App\Services;

use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AuthService
{
    /**
     * Create the account, its donor profile and role as one operation.
     *
     * @param  array<string, mixed>  $data  Validated registration data.
     * @return array{user: User, token: string}
     */
    public function registerDonor(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $user = User::create(Arr::only($data, ['name', 'email', 'phone', 'password']));

            $user->donorProfile()->create(Arr::only($data, [
                'city_id', 'blood_type', 'birth_date', 'gender', 'weight', 'last_donation_date',
            ]));

            $user->assignRole('donor');

            return $this->withToken($user);
        });
    }

    /**
     * @return array{user: User, token: string}
     *
     * @throws InvalidCredentialsException when the credentials are wrong
     * @throws AccessDeniedHttpException when the account is not a donor
     */
    public function loginDonor(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new InvalidCredentialsException;
        }

        if (! $user->hasRole('donor')) {
            throw new AccessDeniedHttpException;
        }

        return $this->withToken($user);
    }

    /**
     * Revoke only the token used by the current device.
     */
    public function logoutDonor(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * Session login for the dashboard; donors are refused.
     *
     * @param  array{email: string, password: string}  $credentials
     */
    public function loginToDashboard(array $credentials, bool $remember): bool
    {
        return Auth::guard('web')->attemptWhen(
            $credentials,
            fn (User $user): bool => $user->hasAnyRole(['admin', 'staff']),
            $remember,
        );
    }

    public function logoutFromDashboard(): void
    {
        Auth::guard('web')->logout();
    }

    /**
     * @return array{user: User, token: string}
     */
    private function withToken(User $user): array
    {
        return [
            'user' => $user->load(['donorProfile.city', 'roles']),
            'token' => $user->createToken('mobile')->plainTextToken,
        ];
    }
}
