<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\TestCase;
use App\Livewire\Auth\TwoFactorVerify;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TwoFactorVerifyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function two_factor_verify_page_can_be_rendered()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/2fa');
        $response->assertStatus(200);
    }

    /** @test */
    public function users_can_verify_2fa_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Mock the 2FA validation
        $this->mock(User::class, function ($mock) {
            $mock->shouldReceive('validateTwoFactorCode')
                ->once()
                ->with('123456')
                ->andReturn(true);
        });

        Livewire::test(TwoFactorVerify::class)
            ->set('code', '123456')
            ->call('verify')
            ->assertRedirect();

        $this->assertTrue(session()->has('auth.2fa.verified'));
    }

    /** @test */
    public function users_can_not_verify_with_invalid_2fa_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Mock the 2FA validation
        $this->mock(User::class, function ($mock) {
            $mock->shouldReceive('validateTwoFactorCode')
                ->once()
                ->with('123456')
                ->andReturn(false);
        });

        Livewire::test(TwoFactorVerify::class)
            ->set('code', '123456')
            ->call('verify')
            ->assertHasErrors(['code']);
    }

    /** @test */
    public function users_can_switch_between_2fa_and_recovery_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(TwoFactorVerify::class)
            ->assertSet('recovery', false)
            ->call('useRecoveryCode')
            ->assertSet('recovery', true)
            ->call('useAuthenticator')
            ->assertSet('recovery', false);
    }

    /** @test */
    public function users_can_verify_with_recovery_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Mock the recovery code validation
        $user->recoveryCodes()->create(['code' => 'ABCD1234']);

        Livewire::test(TwoFactorVerify::class)
            ->set('recovery', true)
            ->set('code', 'ABCD1234')
            ->call('verify')
            ->assertRedirect();

        $this->assertTrue(session()->has('auth.2fa.verified'));
        $this->assertDatabaseMissing('recovery_codes', ['code' => 'ABCD1234']);
    }
}
