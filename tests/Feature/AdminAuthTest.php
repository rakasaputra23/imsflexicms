<?php

namespace Tests\Feature;

use App\Filament\Auth\Login;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel('admin');
    }

    public function test_guest_is_redirected_to_branded_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Admin')
            ->assertSee('css/corporate-theme-admin.css', false);
    }

    public function test_admin_can_log_in_with_valid_credentials(): void
    {
        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@flexicms.test', 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticated();
    }

    public function test_wrong_password_is_rejected(): void
    {
        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@flexicms.test', 'password' => 'salah'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_repeated_failures(): void
    {
        $component = Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@flexicms.test', 'password' => 'salah']);

        foreach (range(1, 5) as $_) {
            $component->call('authenticate');
        }

        // Setelah 5 kali gagal, bahkan password yang benar ditolak sementara (dibatasi).
        $component->fillForm(['email' => 'admin@flexicms.test', 'password' => 'password'])
            ->call('authenticate');

        $this->assertGuest();
    }

    public function test_user_with_two_factor_must_enter_a_valid_code(): void
    {
        $google2fa = new Google2FA;
        $secret = $google2fa->generateSecretKey();

        $user = User::where('email', 'admin@flexicms.test')->firstOrFail();
        $user->saveAppAuthenticationSecret($secret);

        // Secret tersimpan terenkripsi, bukan teks biasa.
        $this->assertNotSame($secret, $user->getRawOriginal('app_authentication_secret'));

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@flexicms.test', 'password' => 'password'])
            ->call('authenticate');

        // Password benar saja belum cukup: belum login sebelum kode 2FA diisi.
        $this->assertGuest();
    }

    public function test_seeded_admin_password_is_not_overwritten_on_reseed(): void
    {
        $user = User::where('email', 'admin@flexicms.test')->firstOrFail();
        $user->update(['password' => 'password-baru-123']);

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(\Hash::check('password-baru-123', $user->fresh()->password));
    }
}
