@php
  $token ??= null;
  $preview ??= false;
  $dryRun ??= false;
  $role ??= null;
  $email ??= null;
  $completedRedirectUrl ??= null;
@endphp
<docuseal-form
  id="docusealForm"
  class="{{ $class }}"
  data-src="{{ $src }}"
  @if ($token) data-token="{{ $token }}" @endif
  @if ($email) data-email="{{ $email }}" @endif
  @if ($role) data-role="{{ $role }}" @endif
  @if ($completedRedirectUrl) data-completed-redirect-url="{{ $completedRedirectUrl }}" @endif
  data-preview="{{ $preview ? 'true' : 'false' }}"
  data-dry-run="{{ $dryRun ? 'true' : 'false' }}"
  data-logo="{{ url('/icon.svg') }}"
  data-fields="[]"
  data-values="{}"
  data-metadata="{}"
  data-readonly-fields=""
  data-with-title="false"
  data-with-field-names="true"
  data-with-field-placeholder="false"
  data-with-download-button="true"
  data-with-complete-button="false"
  data-with-send-copy-button="true"
  data-with-decline="false"
  data-with-search="false"
  data-send-copy-email="false"
  data-allow-to-resubmit="true"
  data-allow-typed-signature="true"
  data-reuse-signature="true"
  data-remember-signature="false"
  data-autoscroll-fields="true"
  data-order-as-on-page="false"
  data-go-to-last="true"
  data-skip-fields="false"
  data-only-required-fields="false"
  data-minimize="false"
  data-background-color="#ffffff"
  data-custom-css="{{ \App\DocusealUtils::formCss() }}">
</docuseal-form>
