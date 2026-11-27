<?php

namespace App\Http\Controllers;

use App\Models\DocusealSubmitter;

class SignController extends Controller
{
    public function show(string $slug)
    {
        $submitter = DocusealSubmitter::where('slug', $slug)->firstOrFail();
        $submission = $submitter->docusealSubmission;
        $event = $submitter->attendee?->event;

        return view('sign.show', compact('submitter', 'submission', 'event'));
    }
}
