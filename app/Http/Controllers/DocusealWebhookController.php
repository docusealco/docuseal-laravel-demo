<?php

namespace App\Http\Controllers;

use App\Models\DocusealSubmission;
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
        DocusealSubmission::firstWhere('docuseal_id', $request->integer('data.id'))
            ?->update(['expired_at' => $this->timestamp($request, 'data.expire_at')]);
    }

    private function recordSubmitterEvent(Request $request, string $column): void
    {
        $submitter = DocusealSubmitter::firstWhere('docuseal_id', $request->integer('data.id'));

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
