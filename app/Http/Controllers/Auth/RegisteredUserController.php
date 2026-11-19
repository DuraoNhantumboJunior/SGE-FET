<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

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
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'nacionalidade' => ['required', 'string', 'max:255'],
            'bi' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'student_id' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'curso' => ['required', 'string'],
            'contacto' => ['required', 'numeric', 'regex:/^(82|83|84|85|86|87)\d{7}$/'],
            'habilitacoes' => ['required', 'string', 'max:255'],
            'regime' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nacionalidade' => $request->nacionalidade,
            'bi' => $request->bi,
            'student_id' => $request->student_id,
            'curso' => $request->curso,
            'regime' => $request->regime,
            'contacto' => $request->contacto,
            'habilitacoes' => $request->habilitacoes,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
