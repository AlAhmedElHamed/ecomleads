<?php

namespace Tests\Feature\Profile;

use App\Livewire\Profile\TwoFactorAuth;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_factor_authentication_can_be_enabled(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(TwoFactorAuth::class)
            ->call('enableTwoFactorAuth')
            ->assertSet('showingQrCode', true)
            ->assertSuccessful();

        $this->assertNotNull($user->fresh()->two_factor_secret);
    }

    public function test_two_factor_authentication_can_be_confirmed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $component = Livewire::test(TwoFactorAuth::class)
            ->call('enableTwoFactorAuth');

        // Get the secret key
        $secret = $user->fresh()->two_factor_secret;

        // Generate a valid code using the secret
        $validCode = app('pragmarx.google2fa')->getCurrentOtp($secret);

        $component->set('confirmationCode', $validCode)
            ->call('confirmTwoFactorAuth')
            ->assertSet('showingQrCode', false)
            ->assertSet('showingRecoveryCodes', true)
            ->assertSuccessful();

        $user = $user->fresh();
        $this->assertNotNull($user->two_factor_confirmed_at);
        $this->assertNotNull($user->two_factor_recovery_codes);
    }

    public function test_invalid_two_factor_authentication_code_shows_error(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(TwoFactorAuth::class)
            ->call('enableTwoFactorAuth')
            ->set('confirmationCode', '000000')
            ->call('confirmTwoFactorAuth')
            ->assertHasErrors(['confirmationCode']);
    }

    public function test_two_factor_authentication_can_be_disabled(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        Livewire::test(TwoFactorAuth::class)
            ->call('disableTwoFactorAuth')
            ->assertSuccessful();

        $user = $user->fresh();
        $this->assertNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_recovery_codes);
        $this->assertNull($user->two_factor_confirmed_at);
    }

    public function test_recovery_codes_can_be_regenerated(): void
    {
        $user = User::factory()->create([
            'two_factor_secret' => 'secret',
            'two_factor_recovery_codes' => encrypt(json_encode(['code1', 'code2'])),
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        $oldRecoveryCodes = decrypt($user->two_factor_recovery_codes);

        Livewire::test(TwoFactorAuth::class)
            ->call('regenerateRecoveryCodes')
            ->assertSuccessful();

        $newRecoveryCodes = decrypt($user->fresh()->two_factor_recovery_codes);

        $this->assertNotEquals($oldRecoveryCodes, $newRecoveryCodes);
    }
}
