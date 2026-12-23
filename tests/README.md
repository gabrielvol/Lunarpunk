For CSS build regression checks, use Node 20.19.0 or newer and run from the
repository root:

```sh
npm ci --engine-strict
npm run test:css
npm run build
```

The project and new-project template use cssnano 7 to retain Node 20 support.
SVGO's `css-select` and `css-what` dependencies are overridden to patched major
versions; those also pull in patched `domutils`. The SVG regression checks
exercise child, class, and attribute selector matching through the actual
PostCSS/SVGO pipeline. Color fallbacks, custom properties, and external SVG URL
parameters and fragments are also covered. Recheck these overrides when
upgrading SVGO or moving to a newer cssnano major.

Run the PHP suites from the repository root with PHP 8.0 or newer:

```sh
php -n tests/translations.test.php
php -n tests/pages.test.php
```

The translation suite checks fragments, URL helpers, locale refreshes, compact
selectors, and breadcrumbs. The page suite renders index, home, contact, subdomain
redirect, internal, legal, thank-you, construction, both login pages, and every
error-page template in fresh PHP processes. PHP warnings and notices fail the
request. The full matrix covers `en_GB`, `en_US`, `es_AR`, and the `pt_BR` Spanish
fallback across production, `/stage`, and `/test`; additional cases cover the
regional and Chinese selectors. It verifies language initialization before page
configuration, Open Graph initialization before the head, and form configuration
before form assets. Head alternates and selector links retain the current page,
environment, and other query parameters. License links and breadcrumbs retain
the selected locale. English pages are checked for known untranslated copy.

Fixtures are created under a unique system temporary directory and removed in a
`finally` block. They copy PHP templates, materialize the starter underscore names,
provide explicit missing site configuration, and create placeholder asset files.
They enable the existing language selector and search form in full-page output.
The internal-page fixture enables the documented page-variable include. Login
configuration and inert login-form fragments stand in for project-specific files
absent from this starter; authentication and recovery services are not exercised.
Override fixtures set `$l` after entry-point initialization to verify the main
loader and localized page-variable loader refresh derived values. No production
configuration or source files are rewritten. `_form.var.data.php` is a
code-storage reference, is not executed, and is excluded from these fixtures and
runtime lint checks.

Form coverage includes missing and nested-array fields, quotes and HTML payloads,
invalid UTF-8, leading textarea newlines, zero values, datalist text, all select
types, each localized radio value, checkboxes, both textarea alternatives, and
foreign province text. The
fixture activates the existing non-CAPTCHA mail and PHPMailer senders only for
failed name validation, with inert PHPMailer dependency fixtures. Each child
process disables `mail`, socket connections, and URL streams; no email or CAPTCHA
request is sent. ICU data is simulated to cover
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
  unconfigured starter page is deployable.

Language behavior:

- `$l` is the normalized selected locale, retained in URLs and selector state.
  `$site_lang_translation` chooses the available English (`en_GB`) or Spanish
  (`es_AR`) copy. Both `en_GB` and `en_US` use English; the Spanish regional locales
  use Spanish. Other selector choices retain Spanish as their explicit fallback.
- `$site_lang_locale` and `$site_lang_HTML_attr` describe the rendered content.
  An untranslated `zh_CN` selection, for example, retains `?l=zh_CN` while using
  `es_AR` / `es-AR` metadata. Its selector label announces the Spanish fallback.
  Only the five English and Spanish regional locales are advertised as alternate
  translations, each with its own regional `hreflang`.
- Set `$l` before the early include when possible. The main loader and the
  localized page-variable template refresh language state if a page overrides
  `$l` later. Custom page-variable files that read derived language values before
  the main loader should refresh them first:

  ```php
  $l = 'en_US';
  include __DIR__ . '/var/lang.var.inc.php';
  // Use $site_lang_translation for copy and $l for selector state / URLs.
  ```

  Use `include`, not `include_once`, for an explicit refresh. Nested page files
  should use `dirname(__DIR__)` for the site-root path. Helpers are loaded with
  `require_once`, so refreshing the variables does not redefine functions.
- The removed `src/locale/` catalogs are not required. Translation copy lives in
  the PHP templates; the unused Portuguese status template has also been removed.
