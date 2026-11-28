<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Event;

class EventPolicy
{
    public function view(Account $account, Event $event): bool
    {
        return $event->account()->is($account);
    }

    public function update(Account $account, Event $event): bool
    {
        return $this->view($account, $event) && ! $event->isArchived();
    }

    public function delete(Account $account, Event $event): bool
    {
        return $this->update($account, $event);
    }

    public function join(?Account $account, Event $event): bool
    {
        return ! $event->isArchived();
    }
}
