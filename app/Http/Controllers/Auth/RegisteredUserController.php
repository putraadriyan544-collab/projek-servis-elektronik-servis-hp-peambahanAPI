<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterPelangganRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming customer registration request.
     * Role 'pelanggan' is always assigned server-side; any client role input is ignored.
     */
    public function store(RegisterPelangganRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'whatsapp' => $validated['whatsapp'],
                'password' => Hash::make($validated['password']),
                'must_change_password' => false,
            ]);

            $user->assignRole('pelanggan');

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('pelanggan.dashboard', absolute: false));
    }
}
