<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemplateRequest;
use App\Models\Event;
use App\Services\Docuseal;
use Illuminate\Http\RedirectResponse;

class EventTemplateController extends Controller
{
    public function store(StoreTemplateRequest $request, Event $event, Docuseal $docuseal): RedirectResponse
    {
        $template = $docuseal->createTemplate($request->user(), $request->validated('files'), $request->validated('name'));

        $event->docusealTemplate()->associate($template)->save();

        return to_route('events.fields', ['event' => $event, 'setup' => $request->boolean('setup') ?: null]);
    }
}
