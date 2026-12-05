<?php
// Run with php -n tests/pages.test.php. Each request runs in a fresh PHP process.
error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
$root = dirname(__DIR__);
require_once $root . '/src/var/language.helpers.inc.php';
$checks = 0;
function check($condition, $message) {
    global $checks;
    if (!$condition) throw new RuntimeException($message);
    $checks++;
}
function writeFixture($file, $contents) {
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0700, true);
    file_put_contents($file, $contents);
}
function removeFixture($directory) {
    // Only called with the unique temporary root created below.
    global $temporary;
    $resolved = realpath($directory);
    $base = realpath($temporary);
    if ($resolved === false || $base === false || ($resolved !== $base && !str_starts_with($resolved, $base . DIRECTORY_SEPARATOR))) {
        throw new RuntimeException('Refusing cleanup outside the temporary fixture');
    }
    foreach (new FilesystemIterator($directory) as $file) {
        if ($file->isDir() && !$file->isLink()) removeFixture($file->getPathname());
        else unlink($file->getPathname());
    }
    rmdir($directory);
}
function renderPage($directory, $page, $request = []) {
    global $root;
    $command = [PHP_BINARY, '-n', '-d', 'allow_url_fopen=0', '-d',
        'disable_functions=mail,fsockopen,pfsockopen,stream_socket_client',
        $root . '/tests/fixtures/render-page.php', $directory,
        $directory . ($request['environment'] ?? '') . '/' . $page,
        base64_encode(json_encode($request, JSON_THROW_ON_ERROR))];
    $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    $errors = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);
    check($status === 0 && $errors === '', $page . ': ' . $errors . $output);
    return json_decode($output, true, 512, JSON_THROW_ON_ERROR);
}
function inputTags($html, $name) {
    preg_match_all('~<input\b[^>]*\bname="' . preg_quote($name, '~') . '"[^>]*>~', $html, $matches);
    return $matches[0];
}
function selectedValue($html, $name) {
    preg_match('~<select\b[^>]*name="' . preg_quote($name, '~') . '"[^>]*>(.*?)</select>~s', $html, $select);
    preg_match('~<option\b[^>]*value="([^"]*)"[^>]*\bselected\b~', $select[1] ?? '', $option);
    return html_entity_decode($option[1] ?? '', ENT_QUOTES, 'UTF-8');
}
function checkedRadios($html) {
    return array_values(array_filter(inputTags($html, 'data_newsletter__mainForm'), static function ($tag) {
        return (bool) preg_match('~\bchecked\b~', $tag);
    }));
}
function includedBefore($files, $first, $second) {
    $firstPosition = strpos($files, $first);
    $secondPosition = strpos($files, $second);
    return $firstPosition !== false && $secondPosition !== false && $firstPosition < $secondPosition;
}
function checkLanguageLinks($html, $page, $environment, $locale) {
    $state = site_language_state($locale);
    check(str_contains($html, '<html lang="' . $state['site_lang_HTML_attr'] . '">'), 'Document describes rendered language');
    check(str_contains($html, 'property="og:locale" content="' . $state['site_lang_locale'] . '"'), 'Open Graph describes rendered language');
    preg_match_all('~<link rel="alternate" href="([^"]+)" hreflang="([^"]+)">~', $html, $alternates, PREG_SET_ORDER);
    check(count($alternates) === count($state['lang_available_locales']), 'Only available translations advertised');
    $seen = [];
    foreach ($alternates as $alternate) {
        $url = html_entity_decode($alternate[1], ENT_QUOTES, 'UTF-8');
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $query);
        check(parse_url($url, PHP_URL_PATH) === $environment . '/' . $page, 'Alternate retains page and environment');
        check(isset($query['l']) && in_array($query['l'], $state['lang_available_locales'], true), 'Alternate uses canonical available locale');
        check($alternate[2] === str_replace('_', '-', $query['l']), 'Alternate has regional hreflang');
        $seen[] = $alternate[2];
    }
    check(count(array_unique($seen)) === count($seen), 'No duplicate alternate language tags');
    $license = htmlspecialchars($environment . '/legal/copyright.php?l=' . $locale, ENT_QUOTES, 'UTF-8');
    check(str_contains($html, 'rel="license" href="' . $license . '"'), 'Head license retains language and environment');
    check(str_contains($html, 'href="' . $license . '" class="displayBlock"'), 'Footer license retains language and environment');
    check(substr_count($html, '/img/flag_zh.svg') === 1, 'Exactly one Chinese selector entry');
    check(substr_count($html, 'aria-current="true"') === 1, 'Exactly one selected locale');
    if ($state['site_lang_translation'] === 'en_GB') {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
        foreach (['Quiero el servicio A', 'Cantidad de integrantes', 'Acepto los términos y condiciones', 'Si la página no se redirige', 'El contenido de este sitio', 'La lista incluye sugerencias', 'Ciudad, Provincia', 'Abrir un chat'] as $spanish) {
            check(!str_contains($text, $spanish), 'No untranslated English-page copy: ' . $spanish);
        }
    }
}

$temporary = sys_get_temp_dir() . '/frameworkgv-pages-' . bin2hex(random_bytes(8));
mkdir($temporary, 0700);
try {
    foreach (['', '/stage', '/test'] as $environment) {
        $destination = $temporary . $environment;
        // Materialize starter filenames as a project would, without editing src.
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src', FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php' || str_contains($file->getFilename(), 'secrets') || $file->getFilename() === '_form.var.data.php') continue;
            $relative = substr($file->getPathname(), strlen($root . '/src') + 1);
            $contents = file_get_contents($file->getPathname());
            // Environment scripts normally rewrite this assignment on deploy.
            $contents = str_replace("\$dir_env = '';", '$dir_env = ' . var_export($environment, true) . ';', $contents);
            writeFixture($destination . '/' . $relative, $contents);
            if (str_starts_with($file->getFilename(), '_') && !str_starts_with($file->getFilename(), '__')) {
                $alias = dirname($relative) . '/' . substr($file->getFilename(), 1);
                writeFixture($destination . '/' . $alias, $contents);
            }
        }
        writeFixture($destination . '/var/secrets.var.inc.php', file_get_contents(__DIR__ . '/fixtures/site-config.php'));
        writeFixture($destination . '/var/page.login.var.inc.php', file_get_contents(__DIR__ . '/fixtures/login-config.php'));
        foreach (['iniciarSesion', 'recuperarContrasena'] as $loginForm) {
            writeFixture($destination . '/common/form.login.' . $loginForm . '.inc.php', file_get_contents(__DIR__ . '/fixtures/login-form.php'));
        }
        foreach (['css/styles_main.css', 'css/styles_zh.css', 'js/topbar.min.js', 'js/_global.stage.js', 'js/_global.produ.js', 'js/_global.all.js', 'js/_nav_drawer.js', 'js/_scrolling.js', 'js/scrollKeep.js', 'js/_form.js'] as $asset) {
            writeFixture($destination . '/' . $asset, '/* fixture asset */');
        }
        // Enable the existing selector in full pages, as projects do via nav settings.
        file_put_contents($destination . '/common/nav.main.inc.php', "\n<?php include __DIR__ . '/nav.lang.ul.inc.php'; ?>", FILE_APPEND);
        // Render search in the header so main + search share one real request scope.
        file_put_contents($destination . '/common/header.inc.php', "\n<?php include __DIR__ . '/form.search.inc.php'; ?>", FILE_APPEND);
        // Exercise the documented page-variable-before-main-loader arrangement.
        $internal = file_get_contents($destination . '/int.php');
        $internal = str_replace("//    \$nav_pageCurrent_id", '      $nav_pageCurrent_id', $internal);
        $internal = str_replace("//    include(\$_SERVER['DOCUMENT_ROOT'] . \$dir_env . '/var/page.PAGEINT.var.inc.php');", "include(\$_SERVER['DOCUMENT_ROOT'] . \$dir_env . '/var/page.PAGEINT.var.inc.php');", $internal);
        writeFixture($destination . '/int.php', $internal);
        // Simulate a project overriding $l after the early entry-point include.
        $indexOverride = file_get_contents($destination . '/index.php');
        $indexOverride = str_replace("    \$page_int      = 0;", "    \$l = 'en_US';\n    \$page_int      = 0;", $indexOverride);
        writeFixture($destination . '/override.php', $indexOverride);
        $internal = str_replace("    \$page_int               = 1;", "    \$l = 'en_US';\n    \$page_int               = 1;", $internal);
        writeFixture($destination . '/int-override.php', $internal);
    }

    foreach (['', '/stage', '/test'] as $environment) {
        foreach (['en_GB', 'en_US', 'es_AR', 'pt_BR'] as $locale) {
            $pages = ['index.php', 'home.php', 'contacto.php', 'index.SUBDOMAIN.php', 'gracias.php', 'construccion.php', 'legal/copyright.php', 'login/index.php', 'login/recuperar-contrasena.php'];
            foreach (glob($root . '/src/error/*.php') as $errorPage) $pages[] = 'error/' . basename($errorPage);
            foreach ($pages as $page) {
                $result = renderPage($temporary, $page, ['environment' => $environment, 'query' => ['l' => $locale]]);
                $html = $result['html'];
                check($result['locale'] === $locale && $result['bootstrapLocale'] === $locale, 'Locale initialized before config');
                checkLanguageLinks($html, $page, $environment, $locale);
                foreach (['<!doctype html>', '<head>', '</head>', '<body', 'id="header"', 'id="main"', 'id="footer"', '</body>', '</html>'] as $marker) {
                    check(str_contains($html, $marker), $page . ' complete rendering: ' . $marker);
                }
                check(str_contains($html, in_array($locale, ['en_GB', 'en_US'], true) ? 'Back to top' : 'Subir al inicio'), 'Full-page translation fallback');
                check(str_contains($html, 'href="' . $environment . '/?l=' . $locale . '"'), 'Navigation preserves locale and environment');
                check(str_contains($html, 'content="' . ($environment ? 'noindex,nofollow' : 'index,follow') . '"'), 'Environment robots policy');
                check(!str_contains($html, 'recaptcha/api.js'), 'No CAPTCHA bootstrap');
                $included = implode("\n", $result['includes']);
                check(includedBefore($included, '/lang.var.inc.php', '/__main.var.inc.php'), 'Entry point initializes language before main loader');
                check(includedBefore($included, '/lang.var.inc.php', '/secrets.var.inc.php'), 'Bootstrap include order');
                if ($page === 'index.php' || $page === 'home.php') {
                    check(includedBefore($included, '/lang.var.inc.php', '/page.index.var.inc.php'), 'Entry point initializes language before page variables');
                }
                check(!preg_match('~/form\.main\.send\.[^\n]+~', $included), 'Default page does not execute senders');
                if ($page === 'contacto.php') {
                    check(str_contains($html, '<form') && str_contains($html, '</form>'), 'Complete contact form');
                    check(str_contains($html, 'value="AR"') && str_contains($html, 'value="UY"'), 'Country fallback without intl');
                    check(includedBefore($included, '/form.var.inc.php', '/common/head.inc.php'), 'Form configuration loads before head');
                    $submitLabels = [];
                    foreach (inputTags($html, 'button_form_submit__mainForm') as $submit) {
                        preg_match('~value="([^"]*)"~', $submit, $value);
                        $submitLabels[] = $value[1];
                    }
                    check(count(array_unique($submitLabels)) === 1, 'All submit alternatives use the same language');
                }
                if (str_starts_with($page, 'error/')) check(includedBefore($included, '/meta.openGraph.var.inc.php', '/common/head.inc.php'), 'Error metadata loads before head');
                if (str_starts_with($page, 'login/')) check(includedBefore($included, '/lang.var.inc.php', '/page.login.var.inc.php'), 'Login language loads before project configuration');
                if ($page === 'gracias.php') check(str_contains($html, in_array($locale, ['en_GB', 'en_US'], true) ? 'Your message has been successfully delivered' : 'Su mensaje fue enviado'), 'Localized thank-you message');
                if ($page === 'legal/copyright.php') check(str_contains($html, in_array($locale, ['en_GB', 'en_US'], true) ? 'Under the following terms:' : 'Bajo los siguientes términos:'), 'Legal content uses selected translation');
                if ($page === 'index.SUBDOMAIN.php') {
                    check($result['subdomainMetadata'] === ['SiteNameFull', 'SiteNameTitle', 'SiteNameShort', 'SiteNameTag'], 'Subdomain metadata defined');
                    check(str_contains($html, 'href="https://example.test/?a=1&amp;b=&quot;quoted&quot;"'), 'Redirect fallback attribute escaping');
                }
            }
        }
    }

    // Test the rendered controls themselves, without token-based variable stubs.
    $empty = renderPage($temporary, 'contacto.php', ['query' => ['l' => 'en_GB']]);
    preg_match_all('~<(?:input|select|textarea)\b[^>]*\bname="([^"]+)"~', $empty['html'], $names);
    $fieldNames = array_unique($names[1]);
    $payload = "  O'Reilly \" & <tag>\n</textarea><script>alert(1)</script>  ";
    $escaped = htmlspecialchars($payload, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $post = array_fill_keys($fieldNames, $payload);
    $post = array_merge($post, [
        'data_genero__mainForm' => 'Femenino',
        'data_pais__mainForm' => 'AR',
        'data_provincia__mainForm' => 'CABA',
        'data_comoQueres__mainForm' => 'Instagram',
        'data_GENERICSELECT__mainForm' => 'BBBBBBBBBBBBB',
        'data_newsletter__mainForm' => 'Yes',
        'data_aceptoTOU__mainForm' => 'accepted',
        'data_cantidad__mainForm' => '0',
    ]);
    $result = renderPage($temporary, 'contacto.php', ['query' => ['l' => 'en_GB'], 'post' => $post]);
    $html = $result['html'];
    preg_match_all('~<input\b[^>]*\btype="(?:text|email|tel|password|number|date|search)"[^>]*>~', $html, $inputs);
    foreach ($inputs[0] as $tag) {
        preg_match('~\bname="([^"]+)"~', $tag, $name);
        if (!isset($post[$name[1]])) continue;
        $expected = htmlspecialchars($post[$name[1]], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        check(str_contains($tag, 'value="' . $expected . '"'), 'Escaped input retains text: ' . $name[1]);
    }
    check(substr_count($html, ">\n" . $escaped . '</textarea>') === 2, 'Both textarea alternatives retain escaped text');
    check(!str_contains($html, '</textarea><script>alert(1)'), 'Textarea breakout prevented');
    check(!str_contains($html, '<pre>') && !str_contains($html, 'input_data_holder'), 'No submitted-data debug dump');
    foreach (['genero', 'pais', 'provincia', 'comoQueres', 'GENERICSELECT'] as $field) {
        $name = 'data_' . $field . '__mainForm';
        check(selectedValue($html, $name) === $post[$name], 'Retains selected value: ' . $field);
    }
    check(count(checkedRadios($html)) === 1 && str_contains(checkedRadios($html)[0], 'value="Yes"'), 'Retains exactly the selected radio');
    check(str_contains(inputTags($html, 'data_aceptoTOU__mainForm')[0], 'checked'), 'Retains checkbox');
    check($result['post'] === $post, 'Rendering never rewrites submitted data');
    // HTML strips one LF immediately after a textarea start tag. The template
    // supplies that LF so a submitted leading newline is retained by browsers.
    $leadingNewlines = "\n\nFirst line\nSecond line";
    $result = renderPage($temporary, 'contacto.php', ['post' => ['data_mensaje__mainForm' => $leadingNewlines]]);
    preg_match_all('~<textarea\b[^>]*>(.*?)</textarea>~s', $result['html'], $textareas);
    foreach ($textareas[1] as $text) {
        check(html_entity_decode(substr($text, 1), ENT_QUOTES, 'UTF-8') === $leadingNewlines, 'Textarea preserves leading newlines after HTML parsing');
    }

    $arrays = array_fill_keys($fieldNames, ['nested' => ['untrusted']]);
    $result = renderPage($temporary, 'contacto.php', ['query' => ['l' => ['en_GB']], 'post' => $arrays]);
    check($result['locale'] === 'es_AR', 'Array locale safely falls back on complete page');
    foreach (['genero', 'pais', 'provincia', 'comoQueres', 'GENERICSELECT'] as $field) {
        check(selectedValue($result['html'], 'data_' . $field . '__mainForm') === '', 'Array select falls back: ' . $field);
    }
    check(count(checkedRadios($result['html'])) === 0, 'Array radios are unchecked');
    check(!str_contains(inputTags($result['html'], 'data_aceptoTOU__mainForm')[0], 'checked'), 'Array checkbox is unchecked');
    check($result['post'] === $arrays, 'Unexpected arrays are not mutated');

    // Activate only the existing non-CAPTCHA validation branch in the fixture.
    $formPath = $temporary . '/test/common/form.main.inc.php';
    file_put_contents($formPath, str_replace("// include('form.main.send.mail.inc.php');", "include('form.main.send.mail.inc.php');", file_get_contents($formPath)));
    foreach (['en_GB' => 'Please, complete your name.', 'es_AR' => 'Por favor'] as $locale => $validationLabel) {
        foreach (['Yes', 'Si', 'No', $locale === 'en_GB' ? "I don't know" : 'No Sé'] as $radio) {
            $failedPost = array_merge($post, ['data_nombre__mainForm' => '', 'data_newsletter__mainForm' => $radio]);
            $result = renderPage($temporary, 'contacto.php', ['environment' => '/test', 'query' => ['l' => $locale], 'post' => $failedPost]);
            $html = $result['html'];
            check(str_contains($html, 'form_validation_input_invalid') && str_contains($html, 'autofocus'), 'Real validation failure renders');
            check(str_contains($html, $validationLabel), 'Localized validation text');
            check(substr_count($html, ">\n" . $escaped . '</textarea>') === 2, 'Validation failure retains message');
            check(str_contains(inputTags($html, 'data_apellido__mainForm')[0], 'value="' . $escaped . '"'), 'Validation failure retains attribute text');
            check(selectedValue($html, 'data_pais__mainForm') === 'AR' && selectedValue($html, 'data_provincia__mainForm') === 'CABA', 'Validation failure retains selections');
            check(str_contains(inputTags($html, 'data_aceptoTOU__mainForm')[0], 'checked'), 'Validation failure retains checkbox');
            $radios = checkedRadios($html);
            $expectedRadio = in_array($radio, [$locale === 'en_GB' ? 'Yes' : 'Si', 'No', $locale === 'en_GB' ? "I don't know" : 'No Sé'], true);
            check(count($radios) === ($expectedRadio ? 1 : 0), 'Radio matching follows existing translated values: ' . $locale . ': ' . $radio);
            if ($expectedRadio) {
                preg_match('~\bvalue="([^"]*)"~', $radios[0], $value);
                check(html_entity_decode($value[1], ENT_QUOTES, 'UTF-8') === $radio, 'Correct radio restored');
            }
            check($result['post'] === $failedPost, 'Validation failure preserves POST');
        }
        foreach ([[], ['data_nombre__mainForm' => []]] as $missing) {
            $result = renderPage($temporary, 'contacto.php', ['environment' => '/test', 'query' => ['l' => $locale], 'post' => array_merge($missing, ['button_form_submit__mainForm' => 'Send'])]);
            check(str_contains($result['html'], 'form_validation_input_invalid'), 'Missing and array names fail validation without warnings');
        }
    }
    // PHPMailer remains optional, but its failed-validation path must also render.
    file_put_contents($formPath, str_replace("include('form.main.send.mail.inc.php');", "include('form.main.send.PHPMailer.inc.php');", file_get_contents($formPath)));
    foreach (['Exception', 'SMTP', 'PHPMailer'] as $class) {
        writeFixture($temporary . '/PHPMailer/src/' . $class . '.php', '<?php namespace PHPMailer\\PHPMailer; class ' . $class . ' { public function send() { throw new \\RuntimeException("Email must not be sent by tests"); } }');
    }
    foreach (['en_GB', 'es_AR'] as $locale) {
        foreach ([null, ['nested']] as $name) {
            $failedPost = ['button_form_submit__mainForm' => 'Send', 'data_mensaje__mainForm' => $payload];
            if ($name !== null) $failedPost['data_nombre__mainForm'] = $name;
            $result = renderPage($temporary, 'contacto.php', ['environment' => '/test', 'query' => ['l' => $locale], 'post' => $failedPost]);
            check(str_contains($result['html'], '<!doctype html>') && str_contains($result['html'], '</html>'), 'PHPMailer validation retains complete document');
            check(str_contains($result['html'], 'form_validation_input_invalid'), 'PHPMailer missing and array names fail validation without warnings');
            check(substr_count($result['html'], ">\n" . $escaped . '</textarea>') === 2, 'PHPMailer validation retains escaped message');
        }
    }
    $result = renderPage($temporary, 'contacto.php', ['invalidUtf8' => base64_encode("invalid \xC3 text")]);
    check(str_contains($result['html'], "invalid \xEF\xBF\xBD text</textarea>"), 'Invalid UTF-8 is substituted safely');

    foreach (['missing-data', 'available'] as $icu) {
        $result = renderPage($temporary, 'contacto.php', ['icu' => $icu, 'post' => ['data_pais__mainForm' => 'UY', 'data_provincia__mainForm' => $payload]]);
        check(selectedValue($result['html'], 'data_pais__mainForm') === 'UY', 'Country selection retained with ICU state: ' . $icu);
        check(str_contains(inputTags($result['html'], 'data_provincia__mainForm')[0], 'value="' . $escaped . '"'), 'Foreign province retains text');
        check(!str_contains(inputTags($result['html'], 'data_provincia__mainForm')[0], 'disabled'), 'Foreign province text control is enabled');
        if ($icu === 'available') check(str_contains($result['html'], 'Uruguay &amp; &lt;test&gt;'), 'ICU labels are escaped');
    }

    foreach (['es_ES', 'es_UY', 'en_US', 'zh_CN'] as $locale) {
        foreach (['', '/stage', '/test'] as $environment) {
            $result = renderPage($temporary, 'index.php', ['environment' => $environment, 'query' => ['l' => $locale]]);
            $language = site_language_state($locale)['site_lang_HTML_attr'];
            $anchor = '~<a href="' . preg_quote($environment, '~') . '/index.php\?l=' . $locale . '" hreflang="' . $language . '" class="[^"]*nav_lang_anchor_current[^"]*" aria-current="true">~';
            check((bool) preg_match($anchor, $result['html']), 'Regional selector destination and active state: ' . $locale);
            check(!str_contains($result['html'], '/zh"'), 'No legacy Chinese path');
            if ($locale === 'en_US') {
                check(!preg_match('~href="[^"]*l=zh_CN"[^>]*nav_lang_anchor_current~', $result['html']), 'Chinese selector inactive for en_US');
            }
        }
    }
    $contextUri = '/stage/contacto.php?consulta=service%26A&l=en_US&filters%5B%5D=one&filters%5B%5D=two';
    $result = renderPage($temporary, 'contacto.php', ['environment' => '/stage', 'query' => ['l' => 'en_US'], 'uri' => $contextUri]);
    preg_match_all('~<(?:a|link)\b[^>]*href="([^"]+)"[^>]*hreflang="[^"]+"~', $result['html'], $contextLinks);
    check(count($contextLinks[1]) === 15, 'Five alternates and ten unique selector choices');
    foreach ($contextLinks[1] as $href) {
        $href = html_entity_decode($href, ENT_QUOTES, 'UTF-8');
        parse_str(parse_url($href, PHP_URL_QUERY) ?? '', $query);
        check(parse_url($href, PHP_URL_PATH) === '/stage/contacto.php', 'Language change retains current page');
        check(($query['consulta'] ?? '') === 'service&A' && ($query['filters'] ?? []) === ['one', 'two'], 'Language change retains other query parameters');
    }
    check(str_contains($result['html'], 'hreflang="en-US"'), 'US English is advertised explicitly');
    foreach (['pt-BR', 'de-DE', 'fr-FR', 'ja-JP', 'zh-CN'] as $untranslated) {
        check(!preg_match('~<link rel="alternate"[^>]*hreflang="' . $untranslated . '"~', $result['html']), 'Untranslated locale is not advertised as a translation');
    }
    $result = renderPage($temporary, 'index.php', ['locale' => 'en_GB', 'query' => ['l' => 'es_AR']]);
    check($result['locale'] === 'en_GB', 'Explicit locale retains precedence on full page');
    foreach (['override.php', 'int-override.php'] as $page) {
        $result = renderPage($temporary, $page, ['environment' => '/stage', 'query' => ['l' => 'es_AR']]);
        check($result['locale'] === 'en_US' && $result['contentLocale'] === 'en_US', 'Page-level override refreshes selected and rendered locale');
        check(str_contains($result['html'], '<html lang="en-US">') && str_contains($result['html'], 'href="/stage/?l=en_US"'), 'Page-level override refreshes metadata and navigation');
        if ($page === 'int-override.php') check($result['heading'] === 'TituloPageID_GB', 'Page-level override refreshes localized page variables');
    }
    foreach (['en_GB' => 'TituloPageID_GB', 'es_AR' => 'TituloPageID', 'pt_BR' => 'TituloPageID'] as $locale => $heading) {
        $result = renderPage($temporary, 'int.php', ['query' => ['l' => $locale]]);
        check($result['heading'] === $heading && $result['locale'] === $locale, 'Page variables initialize language before main bootstrap');
        $included = implode("\n", $result['includes']);
        check(includedBefore($included, '/lang.var.inc.php', '/page.PAGEINT.var.inc.php'), 'Entry point initializes language before localized page variables');
        check(includedBefore($included, '/page.PAGEINT.var.inc.php', '/__main.var.inc.php'), 'Real page variables loaded before main');
    }

    echo "OK: $checks page checks passed.\n";
} finally {
    removeFixture($temporary);
}
