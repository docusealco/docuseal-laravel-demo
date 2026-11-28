@pushOnce('head')
  <script src="{{ $scriptUrl }}"></script>
@endPushOnce
<div class="relative flex min-h-0 flex-1 flex-col overflow-y-auto md:overflow-visible">
  <x-embed-loading />
  <docuseal-builder
    id="docusealBuilder"
    class="block min-h-0 flex-1"
    data-token="{{ $token }}"
    data-roles="{{ $roles }}"
    data-preview="{{ $preview ? 'true' : 'false' }}"
    data-language="en"
    data-autosave="{{ $autosave ? 'true' : 'false' }}"
    @if ($customButtonUrl) data-custom-button-title="{{ $customButtonTitle }}" data-custom-button-url="{{ $customButtonUrl }}" @endif
    data-input-mode="false"
    data-only-defined-fields="false"
    data-draw-field-type="text"
    data-fields="[]"
    data-submitters="[]"
    data-required-fields="[]"
    data-field-types="{{ implode(',', $fieldTypes) }}"
    data-date-formats="MM/DD/YYYY,DD/MM/YYYY,YYYY-MM-DD,D MMMM YYYY"
    data-i18n="{}"
    data-with-title="{{ $withTitle ? 'true' : 'false' }}"
    data-with-logo="false"
    data-with-upload-button="true"
    data-with-send-button="false"
    data-with-sign-yourself-button="false"
    data-with-documents-list="true"
    data-with-dynamic-documents="true"
    data-with-fields-list="true"
    data-with-fields-detection="true"
    data-with-prefillable="false"
    data-with-custom-fields-tab="false"
    data-with-search="false"
    data-with-field-placeholder="false"
    data-with-revisions="{{ $withRevisions ? 'true' : 'false' }}"
    data-background-color="#ffffff"
    data-custom-css="{{ $customCss }}">
  </docuseal-builder>
</div>
@unless ($preview)
  <sync-template hidden data-url="{{ route('templates.update', $template) }}" data-redirect-url="{{ $redirectUrl }}"></sync-template>
@endunless
