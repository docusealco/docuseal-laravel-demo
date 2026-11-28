<x-layout :title="$template->name" embed="builder">
<x-docuseal-builder :template="$template" with-title with-revisions :autosave="false" :redirect-url="route('templates.index')" custom-button-title="Preview" :custom-button-url="route('templates.preview', $template)" />
</x-layout>
