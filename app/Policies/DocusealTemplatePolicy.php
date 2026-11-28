<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\DocusealTemplate;

class DocusealTemplatePolicy
{
    public function view(Account $account, DocusealTemplate $template): bool
    {
        return $template->account()->is($account) && ! $template->isArchived();
    }

    public function update(Account $account, DocusealTemplate $template): bool
    {
        return $this->view($account, $template);
    }

    public function delete(Account $account, DocusealTemplate $template): bool
    {
        return $this->view($account, $template);
    }
}
