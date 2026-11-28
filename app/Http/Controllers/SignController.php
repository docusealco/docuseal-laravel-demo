<?php

namespace App\Http\Controllers;

use App\Models\DocusealSubmitter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SignController extends Controller
{
    public function __invoke(Request $request, DocusealSubmitter $submitter): View
    {
        return view('sign.show', [
            'submitter' => $submitter,
            'submission' => $submitter->docusealSubmission,
            'event' => $submitter->attendee?->event,
            'completed' => $submitter->isCompleted() || $request->has('completed'),
        ]);
    }
}
