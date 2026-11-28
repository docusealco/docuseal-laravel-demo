<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Document;

class DocumentPolicy
{
    public function view(Account $account, Document $document): bool
    {
        return $document->account()->is($account);
    }

    public function update(Account $account, Document $document): bool
    {
        return $this->delete($account, $document) && $document->isDraft();
    }

    public function delete(Account $account, Document $document): bool
    {
        return $this->view($account, $document) && ! $document->isArchived();
    }
}
