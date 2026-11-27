<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller
{
    public function new()
    {
        return view('accounts.new', ['account' => new Account]);
    }

    public function create(Request $request)
    {
        $params = $this->permitted($request, 'account', ['name', 'email', 'password']);
        $account = new Account(['name' => $params['name'] ?? null, 'email' => $params['email'] ?? null]);
        $account->setPassword($params['password'] ?? null);

        if ($account->validate()) {
            $account->save();
            $this->signIn($request, $account);

            return redirect('/')->with('notice', "Welcome, {$account->name}! Your account is ready.");
        }

        return response()->view('accounts.new', ['account' => $account], 422);
    }
}
