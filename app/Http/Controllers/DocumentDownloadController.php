<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\Docuseal;
use Illuminate\Http\JsonResponse;

class DocumentDownloadController extends Controller
{
    public function __invoke(Document $document, Docuseal $docuseal): JsonResponse
    {
        abort_if($document->isDraft(), 404);

        return response()->json(['url' => $docuseal->signedDocumentUrl($document->docusealSubmission)]);
    }
}
