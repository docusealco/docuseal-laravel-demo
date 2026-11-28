<?php

namespace App\Http\Controllers;

use App\Models\DocusealSubmitter;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class DocusealWebhookController extends Controller
{
    private const array SUBMITTER_TIMESTAMPS = [
        'form.viewed' => 'opened_at',
        'form.started' => 'started_at',
        'form.declined' => 'declined_at',
        'form.completed' => 'completed_at',
    ];

    public function __invoke(Request $request): Response
    {
        $event = $request->string('event_type')->value();

        if ($event === 'submission.expired') {
            $this->expireSubmission($request);
        } elseif (isset(self::SUBMITTER_TIMESTAMPS[$event])) {
            $this->recordSubmitterEvent($request, self::SUBMITTER_TIMESTAMPS[$event]);
        }

        return response()->noContent();
    }

    private function expireSubmission(Request $request): void
    {
        $externalIds = collect($request->array('data.submitters'))
            ->filter(fn ($submitter) => is_array($submitter))
            ->pluck('external_id')
            ->filter(fn ($externalId) => is_string($externalId) && $externalId !== '')
            ->values();

        $submission = DocusealSubmitter::whereIn('external_id', $externalIds)->first()?->docusealSubmission;

        if (! $submission || (string) $submission->docuseal_id !== (string) $request->input('data.id')) {
            return;
        }

        $submission->update(['expired_at' => $this->timestamp($request, 'data.expire_at')]);
    }

    private function recordSubmitterEvent(Request $request, string $column): void
    {
        $externalId = $request->input('data.external_id');

        if (! is_string($externalId) || $externalId === '') {
            return;
        }

        $submitter = DocusealSubmitter::where('external_id', $externalId)
            ->where('docuseal_id', $request->integer('data.id'))
            ->first();

        if (! $submitter || $submitter->$column) {
            return;
        }

        DB::transaction(function () use ($request, $submitter, $column) {
            $submitter->update([$column => $this->timestamp($request, "data.{$column}")]);

            $submission = $submitter->docusealSubmission;

            if ($submission->docusealSubmitters->every->isCompleted()) {
                $submission->update(['completed_at' => $submitter->completed_at]);
            }
        });
    }

    private function timestamp(Request $request, string $key): CarbonInterface
    {
        return $request->date($key)?->utc() ?? now();
    }
}
