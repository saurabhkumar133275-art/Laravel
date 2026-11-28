<?php

namespace Tests\Feature;

use App\Models\Sprint;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_pages_are_available_to_guests(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Sign in to Sprintboard');
        $this->get(route('register'))->assertOk()->assertSee('Create your account');
        $this->get(route('password.request'))->assertOk()->assertSee('Reset your password');
        $this->get(route('password.reset', ['token' => 'sample-token']))
            ->assertOk()
            ->assertSee('Choose a new password');
    }

    public function test_guests_are_redirected_from_dashboard_and_sprint_management(): void
    {
        $sprint = Sprint::create([
            'name' => 'Protected sprint',
            'goal' => null,
            'starts_on' => '2026-10-12',
            'ends_on' => '2026-10-23',
            'status' => 'planned',
        ]);

        $urls = [
            route('dashboard'),
            route('sprints.index'),
            route('sprints.create'),
            route('sprints.show', $sprint),
            route('sprints.edit', $sprint),
            route('reports'),
            route('settings'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post(route('sprints.store'), [])->assertRedirect(route('login'));
        $this->put(route('sprints.update', $sprint), [])->assertRedirect(route('login'));
        $this->delete(route('sprints.destroy', $sprint))->assertRedirect(route('login'));
    }

    public function test_registration_validates_input_hashes_password_and_signs_in(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sprint Planner',
            'email' => 'Planner@Example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'planner@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('secure-password', $user->password));
        $this->assertNotSame('secure-password', $user->password);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'planner@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Another Planner',
                'email' => 'planner@example.com',
                'password' => 'secure-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_rejects_bad_credentials_and_remembered_login_succeeds(): void
    {
        $user = User::factory()->create([
            'email' => 'planner@example.com',
            'password' => 'secure-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->post(route('login.store'), [
            'email' => 'PLANNER@EXAMPLE.COM',
            'password' => 'secure-password',
            'remember' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty($user->fresh()->remember_token);
    }

    public function test_logout_clears_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_password_reset_link_can_be_requested_and_used(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'planner@example.com']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->assertNotNull($token);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }
}
