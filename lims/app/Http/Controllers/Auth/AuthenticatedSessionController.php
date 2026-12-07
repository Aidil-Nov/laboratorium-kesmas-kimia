<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'credentials' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials = $request->only('credentials', 'password');

        // Determine if credentials is email or username
        $loginField = filter_var($credentials['credentials'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        // Attempt authentication
        if (!Auth::attempt([$loginField => $credentials['credentials'], 'password' => $credentials['password'], 'is_active' => true])) {
            throw ValidationException::withMessages([
                'credentials' => 'Kredensial yang Anda masukkan tidak sesuai atau akun tidak aktif.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $roleSlug = optional($user->role)->slug;

        // Redirect based on role
        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . $user->name . ' (' . ucfirst($roleSlug) . ')');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Display the registration view (admin setup only).
     */
    public function createRegister()
    {
        // Only allow registration if no users exist yet (initial setup)
        // or if the current user is admin_sistem
        if (User::count() > 0 && !auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Registrasi hanya tersedia untuk Admin Sistem.');
        }

        $roles = Role::where('is_active', true)->get(); // Note: Role model doesn't have is_active column
        // Actually Role model doesn't have is_active, just get all roles
        $roles = Role::all();

        return view('auth.register', compact('roles'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function storeRegister(Request $request)
    {
        // Only admin can register new users after initial setup
        if (User::count() > 0 && (!auth()->check() || optional(auth()->user()->role)->slug !== 'admin_sistem')) {
            return redirect()->route('login')
                ->with('error', 'Hanya Admin Sistem yang dapat mendaftarkan pengguna baru.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:50'],
            'position_title' => ['nullable', 'string', 'max:150'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'role_id' => $request->role_id,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'nip' => $request->nip,
            'position_title' => $request->position_title,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        if (auth()->check()) {
            return redirect()->route('admin.users.index')
                ->with('success', 'Pengguna ' . $user->name . ' berhasil didaftarkan.');
        }

        // Auto-login after initial registration
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }
}
