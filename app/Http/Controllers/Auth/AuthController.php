<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    // ====================== Tampilan login, register, dan lupa kata sandi ======================
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // ====================== Proses login, register, dan lupa kata sandi ======================
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->account_status === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Akun ini sedang ditangguhkan. Hubungi administrator.'])->onlyInput('email');
        }

        return $user->hasVerifiedEmail()
            ? $this->dashboardRedirect($user)
            : redirect()->route('verification.notice');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'account_type' => ['nullable', 'in:ormawa,sponsor'],
            'password' => ['required', 'confirmed', PasswordRule::min(10)->letters()->numbers()],
        ]);

        $role = $data['account_type'] ?? 'ormawa';
        unset($data['account_type']);
        $activeUser = $request->user();
        $user = User::create($data + ['account_status' => 'pending']);
        $user->assignRole($role);
        event(new Registered($user));

        if (! $activeUser) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('verification.notice')->with('status', 'Kami mengirim tautan verifikasi ke email Anda.');
        }

        return redirect()->route('register', ['account_type' => $role])
            ->with('status', 'Akun berhasil dibuat. Tautan verifikasi sudah dikirim ke email akun baru; sesi akun yang sedang dipakai tetap aman.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'Jika email terdaftar, tautan pemulihan akan segera dikirim.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(10)->letters()->numbers()],
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => str()->random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]])->withInput($request->only('email'));
    }

    public function verificationNotice(): View|RedirectResponse
    {
        return auth()->user()->hasVerifiedEmail()
            ? $this->dashboardRedirect(auth()->user())
            : view('auth.verify-email');
    }

    public function verifyEmail(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        if ($user->hasRole('sponsor') && $user->account_status === User::ACCOUNT_PENDING) {
            $user->update(['account_status' => User::ACCOUNT_ACTIVE]);
        }

        $user->syncSponsorSponsorshipRequests();

        if ($request->user()?->is($user)) {
            return $this->dashboardRedirect($user)->with('status', 'Email berhasil diverifikasi.');
        }

        if ($request->user()) {
            return redirect()->route('register', ['account_type' => 'sponsor'])
                ->with('status', 'Email akun Sponsor baru berhasil diverifikasi. Sesi akun yang sedang aktif tetap sama; akun Sponsor baru bisa dipakai setelah masuk menggunakan emailnya.');
        }

        return redirect()->route('login')->with('status', 'Email akun berhasil diverifikasi. Masuk menggunakan email akun tersebut untuk melanjutkan.');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->dashboardRedirect($request->user());
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Tautan verifikasi baru telah dikirim.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }

    private function dashboardRedirect(User $user): RedirectResponse
    {
        $route = match (true) {
            $user->hasRole('super_admin') => 'admin.dashboard',
            $user->hasRole('ormawa') => 'ormawa.dashboard',
            $user->hasRole('sponsor') => 'sponsor.dashboard',
            default => null,
        };

        abort_unless($route, 403, 'Akun belum memiliki role aplikasi.');

        return redirect()->route($route);
    }
}
