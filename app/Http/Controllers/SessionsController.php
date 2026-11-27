<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    public function new()
    {
        if (current_account()) {
            return redirect('/');
        }

        return Account::exists() ? view('sessions.new') : redirect('/accounts/new');
    }

    public function create(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');
        $account = Account::authenticateBy(is_string($email) ? $email : '', is_string($password) ? $password : '');

        if ($account) {
            $this->signIn($request, $account);

            return redirect('/');
        }

        return response()->view('sessions.new', ['alert' => 'The email or password is incorrect.'], 422);
    }

    public function destroy(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/session/new');
    }
}
