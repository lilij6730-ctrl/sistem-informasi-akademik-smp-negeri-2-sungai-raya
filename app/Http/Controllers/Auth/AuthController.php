<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\AuthServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private readonly AuthServiceInterface $auth) {}

    /**
     * Tampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $remember = (bool) $request->boolean('remember');

        if ($this->auth->login($credentials['username'], $credentials['password'], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['username' => 'Kredensial tidak valid. Periksa nama pengguna atau kata sandi Anda.'])
            ->onlyInput('username');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->auth->logout();
        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }
}
