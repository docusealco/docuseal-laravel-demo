<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function create(): View
    {
        return view('auth.register', ['canSignIn' => Account::exists()]);
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $account = Account::create($request->validated());

        Auth::login($account);

        $request->session()->regenerate();

        return to_route('events.index')->with('status', "Welcome, {$account->name}! Your account is ready.");
    }
}
