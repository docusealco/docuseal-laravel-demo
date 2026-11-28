<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Account;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Account::doesntExist()) {
            return to_route('register');
        }

        return view('auth.login', [
            'demoAccounts' => Account::demo()->orderBy('id')->get(),
            'demoEvent' => Event::active()
                ->whereHas('account', fn (Builder $query) => $query->demo())
                ->whereNotNull('docuseal_template_id')
                ->whereDate('starts_on', '>=', today())
                ->orderBy('starts_on')
                ->first(),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->credentials())) {
            return back()->with('error', 'The email or password is incorrect.')->onlyInput('email');
        }

        $request->session()->regenerate();

        return to_route('events.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
