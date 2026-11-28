<?php

namespace App\View\Components;

use App\Models\DocusealSubmitter;
use App\Models\DocusealTemplate;
use App\Services\Docuseal;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class DocusealForm extends Component
{
    public string $src;

    public ?string $token;

    public string $scriptUrl;

    public string $customCss;

    public function __construct(
        Docuseal $docuseal,
        ?DocusealSubmitter $submitter = null,
        ?DocusealTemplate $template = null,
        public bool $preview = false,
        public bool $dryRun = false,
        public ?string $role = null,
        public ?string $email = null,
        public ?string $completedRedirectUrl = null,
    ) {
        $this->src = $submitter ? $docuseal->formUrl($submitter) : $docuseal->templateFormUrl($template);
        $this->token = match (true) {
            $submitter && $preview => $docuseal->formToken($submitter),
            $template !== null => $docuseal->templatePreviewToken($template, $role),
            default => null,
        };
        $this->scriptUrl = $docuseal->formScriptUrl();
        $this->customCss = File::get(resource_path('docuseal/form.css'));
    }

    public function render(): View
    {
        return view('components.docuseal-form');
    }
}
