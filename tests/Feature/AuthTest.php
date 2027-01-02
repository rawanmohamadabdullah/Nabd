<?php

use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    foreach (['admin', 'staff', 'donor'] as $role) {
        Role::create(['name' => $role, 'guard_name' => 'web']);
    }
});

function userWithRole(string $role): User
{
    // UserFactory does not set the required phone column yet.
    return User::factory()->create(['phone' => fake()->unique()->numerify('09########')])->assignRole($role);
}

function donorData(): array
{
    return [
        'name' => 'علي',
        'email' => 'ali@nabd.test',
        'phone' => '0991234567',
        'password' => 'password123',
        'city_id' => City::create(['name' => 'دمشق'])->id,
        'blood_type' => 'O-',
        'birth_date' => '2000-05-01',
        'gender' => 'male',
        'weight' => 75,
    ];
}

it('registers a donor with a profile, role and token', function (): void {
    $this->postJson('/api/v1/register', donorData())
        ->assertCreated()
        ->assertJsonPath('status', true)
        ->assertJsonPath('data.user.role', 'donor')
        ->assertJsonPath('data.user.donor_profile.blood_type', 'O-')
        ->assertJsonMissingPath('data.user.password')
        ->assertJsonStructure(['data' => ['token']]);

    $this->assertDatabaseHas('donor_profiles', ['blood_type' => 'O-']);
});

it('returns validation errors in the unified shape', function (): void {
    $this->postJson('/api/v1/register', [])
        ->assertUnprocessable()
        ->assertJsonPath('status', false)
        ->assertJsonStructure(['message', 'data' => ['errors' => ['email', 'blood_type']]]);
});

it('returns 401 for wrong credentials', function (): void {
    $donor = userWithRole('donor');

    $this->postJson('/api/v1/login', ['email' => $donor->email, 'password' => 'wrong'])
        ->assertUnauthorized()
        ->assertJsonPath('status', false)
        ->assertJsonPath('message', 'بيانات الدخول غير صحيحة.');
});

it('refuses staff on the donor API', function (): void {
    $staff = userWithRole('staff');

    $this->postJson('/api/v1/login', ['email' => $staff->email, 'password' => 'password'])
        ->assertForbidden();
});

it('revokes the token on logout', function (): void {
    $donor = userWithRole('donor');
    $token = $this->postJson('/api/v1/login', ['email' => $donor->email, 'password' => 'password'])
        ->assertOk()
        ->json('data.token');

    $this->withToken($token)->postJson('/api/v1/logout')->assertOk();

    $this->app['auth']->forgetGuards();
    $this->withToken($token)->postJson('/api/v1/logout')->assertUnauthorized();
});

it('returns JSON 401 even without an Accept header', function (): void {
    $this->post('/api/v1/logout')
        ->assertUnauthorized()
        ->assertJsonPath('status', false);
});

it('returns JSON 404 for an unknown endpoint', function (): void {
    $this->get('/api/v1/unknown')
        ->assertNotFound()
        ->assertJsonPath('status', false);
});

it('hides internal details on server errors', function (): void {
    Route::get('api/v1/boom', fn () => throw new RuntimeException('secret detail'));

    $this->getJson('/api/v1/boom')
        ->assertInternalServerError()
        ->assertJsonPath('status', false)
        ->assertDontSee('secret detail');
});

it('lets staff log in to the dashboard', function (): void {
    $staff = userWithRole('staff');

    $this->post('/login', ['email' => $staff->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($staff);
    $this->get('/dashboard')->assertOk();
});

it('keeps donors out of the dashboard', function (): void {
    $donor = userWithRole('donor');

    $this->post('/login', ['email' => $donor->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
