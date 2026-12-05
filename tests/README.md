Run from the repository root with PHP 8.0 or newer:

```sh
php -n tests/translations.test.php
php -n tests/pages.test.php
```

The translation suite retains its fragment checks. The page suite renders real
index, home, contact, subdomain redirect, and configured internal-page templates
in fresh PHP processes. PHP warnings and notices fail the request. It covers
English, Spanish, the existing Spanish fallback for other locales, canonical
regional selectors, explicit locale precedence, and production, `/stage`, and
`/test` prefixes. It also verifies language initialization in the entry point before page variables and configuration,
page variables before the main loader, and contact-form configuration before the
head renders.

Fixtures are created under a unique system temporary directory and removed in a
`finally` block. They copy PHP templates, materialize the starter underscore names,
provide explicit missing site configuration, and create placeholder asset files.
They enable the existing language selector and search form in full-page output.
The internal-page fixture enables the documented page-variable include. No
production configuration or source files are rewritten. `_form.var.data.php` is a
code-storage reference, is not executed, and is excluded from these fixtures and
runtime lint checks.

Form coverage includes missing and nested-array fields, quotes and HTML payloads,
invalid UTF-8, leading textarea newlines, zero values, datalist text, all select types, each localized radio
value, checkboxes, both textarea alternatives, and foreign province text. The
fixture activates the existing non-CAPTCHA mail and PHPMailer senders only for
failed name validation, with inert PHPMailer dependency fixtures. Each child process disables `mail`, socket connections, and URL
streams; no email or CAPTCHA request is sent. ICU data is simulated to cover
available and missing region data, while ordinary requests run without `intl`.

Remaining limitations:

- Without ICU country names, the selector displays ISO country codes (and
  Argentina), preserving all ISO choices and submitted selections. Native ICU
  versions and their translated country labels are not exercised by this suite.
- This is server-rendering coverage. It does not run browser JavaScript, validate
  CSS layout, or exercise successful delivery, SMTP, CAPTCHA responses, or uploads.
  Sender examples still require project-specific integration and validation.
- The starter form intentionally contains alternative controls with duplicate
  names and IDs, including gender, quantity, message, and submit controls. A live
  project should choose its intended alternatives. Existing password repopulation
  is retained and escaped; projects should decide whether to clear password
  controls on failed submissions.
- A bare checkout still needs site configuration and starter-template activation.
  Fixtures supply those gaps explicitly; these tests do not claim that every
  unconfigured starter page is deployable. Other page families, including login
  and error-page metadata bootstrap, are outside this full-page matrix.
- Existing translation semantics remain: only `en_GB` selects English copy;
  other supported locales retain the Spanish fallback. Changing a selector to
  `en_US` does not introduce new English translations.
