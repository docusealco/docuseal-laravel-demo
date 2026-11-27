<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use App\Models\DocusealSubmission;
use App\Models\DocusealSubmitter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DocusealWebhooksController extends Controller
{
    const COLUMNS = [
        'form.viewed' => 'opened_at',
        'form.started' => 'started_at',
        'form.declined' => 'declined_at',
        'form.completed' => 'completed_at',
    ];

    public function create(Request $request)
    {
        $secret = DocusealUtils::webhookSecret();

        if (blank($secret) || ! hash_equals($secret, (string) $request->header('X-Webhook-Secret'))) {
            return response('', 401);
        }

        $eventType = $request->input('event_type');

        if ($eventType === 'submission.expired') {
            $this->expireSubmission($request);
        } elseif (is_string($eventType) && isset(self::COLUMNS[$eventType])) {
            $this->updateSubmitter($request, self::COLUMNS[$eventType]);
        }

        return response('', 200);
    }

    private function expireSubmission(Request $request): void
    {
        $submission = $this->findByDocusealId(DocusealSubmission::class, $request->input('data.id'));

        $submission?->update(['expired_at' => $this->time($request->input('data.expire_at'))]);
    }

    private function updateSubmitter(Request $request, string $column): void
    {
        $submitter = $this->findByDocusealId(DocusealSubmitter::class, $request->input('data.id'));

        if (! $submitter || $submitter->$column !== null) {
            return;
        }

        $submitter->update([$column => $this->time($request->input("data.$column"))]);

        $submission = $submitter->docusealSubmission;

        if ($submission->docusealSubmitters->every(fn (DocusealSubmitter $item) => $item->completed())) {
            $submission->update(['completed_at' => $submitter->completed_at]);
        }
    }

    private function findByDocusealId(string $model, mixed $id): DocusealSubmission|DocusealSubmitter|null
    {
        return is_int($id) || (is_string($id) && ctype_digit($id) && strlen($id) < 10)
            ? $model::where('docuseal_id', $id)->first()
            : null;
    }

    private function time(mixed $value): Carbon
    {
        return is_string($value) && filled($value) ? Carbon::parse($value)->utc() : now();
    }
}
