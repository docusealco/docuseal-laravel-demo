<?php

namespace App\View\Components;

use App\Models\Account;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class AccountMenu extends Component
{
    public Collection $demoAccounts;

    public function __construct(#[CurrentUser] public Account $account)
    {
        $this->demoAccounts = Account::demo()->whereKeyNot($account)->orderBy('id')->get();
    }

    public function render(): View
    {
        return view('components.account-menu');
    }
}
