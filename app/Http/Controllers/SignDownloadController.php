<?php

namespace App\Http\Controllers;

use App\Models\DocusealSubmitter;
use App\Services\Docuseal;
use Illuminate\Http\JsonResponse;

class SignDownloadController extends Controller
{
    public function __invoke(DocusealSubmitter $submitter, Docuseal $docuseal): JsonResponse
    {
        return response()->json(['url' => $docuseal->signedDocumentUrl($submitter->docusealSubmission)]);
    }
}
