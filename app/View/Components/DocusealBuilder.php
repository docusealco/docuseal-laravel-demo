<?php

namespace App\View\Components;

use App\Models\Account;
use App\Models\DocusealTemplate;
use App\Services\Docuseal;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class DocusealBuilder extends Component
{
    private const array FIELD_TYPES = [
        'text', 'signature', 'initials', 'date', 'number', 'image', 'checkbox', 'multiple', 'file', 'radio', 'select', 'cells',
    ];

    public string $token;

    public string $scriptUrl;

    public string $customCss;

    public function __construct(
        Docuseal $docuseal,
        #[CurrentUser] Account $account,
        public DocusealTemplate $template,
        public bool $preview = false,
        public bool $autosave = true,
        public bool $withTitle = false,
        public bool $withRevisions = false,
        public ?string $roles = null,
        public array $fieldTypes = self::FIELD_TYPES,
        public ?string $redirectUrl = null,
        public ?string $customButtonTitle = null,
        public ?string $customButtonUrl = null,
    ) {
        $this->token = $docuseal->builderToken($account, $template);
        $this->scriptUrl = $docuseal->builderScriptUrl();
        $this->customCss = File::get(resource_path('docuseal/builder.css'));
    }

    public function render(): View
    {
        return view('components.docuseal-builder');
    }
}
