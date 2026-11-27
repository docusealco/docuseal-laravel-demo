<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use App\Models\DocusealSubmitter;

class SignDownloadsController extends Controller
{
    public function show(string $slug)
    {
        $submitter = DocusealSubmitter::where('slug', $slug)->firstOrFail();

        return response()->json(['url' => DocusealUtils::signedDocumentUrl($submitter->docusealSubmission)]);
    }
}
