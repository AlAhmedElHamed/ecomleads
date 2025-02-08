<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\TwoFactorAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoFactorAuthMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_unprotected_routes_can_be_accessed_without_2fa(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertSuccessful();
    }

    public function test_user_is_redirected_to_2fa_when_not_verified(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertRedirect(route('2fa.verify'));
    }

    public function test_user_can_access_protected_routes_after_2fa_verification(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        // Simulate 2FA verification
        $twoFactorAuth = app(TwoFactorAuthService::class);
        $code = google2fa()->getCurrentOtp($user->two_factor_secret);
        $twoFactorAuth->verify($user, $code);

        $response = $this->get('/dashboard');
        $response->assertSuccessful();
    }

    public function test_2fa_verification_with_valid_code(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        $code = google2fa()->getCurrentOtp($user->two_factor_secret);
        
        $response = $this->post(route('2fa.verify'), [
            'code' => $code,
        ]);

        $response->assertRedirect('/dashboard');
    }

    public function test_2fa_verification_with_invalid_code(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->post(route('2fa.verify'), [
            'code' => '000000',
        ]);

        $response->assertSessionHasErrors(['code']);
    }

    public function test_2fa_verification_with_recovery_code(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode(['RECOVERY-CODE-123'])),
        ]);

        $this->actingAs($user);

        $response = $this->post(route('2fa.verify'), [
            'code' => 'RECOVERY-CODE-123',
        ]);

        $response->assertRedirect('/dashboard');

        // Verify the recovery code was consumed
        $user->refresh();
        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes));
        $this->assertNotContains('RECOVERY-CODE-123', $recoveryCodes);
    }
}
