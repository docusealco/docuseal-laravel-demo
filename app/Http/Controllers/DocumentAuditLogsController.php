<?php

namespace App\Http\Controllers;

use App\DocusealUtils;

class DocumentAuditLogsController extends Controller
{
    public function show(string $documentId)
    {
        $document = $this->find(current_account()->documents(), $documentId);

        return response()->json(['url' => DocusealUtils::auditLogUrl($document->docusealSubmission)]);
    }
}
