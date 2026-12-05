<?php
// Run with php -n tests/translations.test.php (no optional PHP extensions).
error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$root = dirname(__DIR__);
require_once $root . '/src/common/form.values.inc.php';
require_once $root . '/src/var/language.helpers.inc.php';
$checks = 0;
function check($condition, $message) {
    global $checks;
    if (!$condition) throw new RuntimeException($message);
    $checks++;
}

function renderMarkup($markup, $locale, $variables = []) {
    global $root;
    $markup = str_replace("__DIR__ . '/form.values.inc.php'", var_export($root . '/src/common/form.values.inc.php', true), $markup);
    $scope = array_merge(site_language_state($locale), [
        'l' => $locale,
        'dir_env' => '',
        'hash_body' => '#body',
        'href_root' => 'href="/"',
        'href_contacto' => 'href="/contacto.php"',
    ], $variables);
    // Unfinished templates contain application-specific variables. Stub their
    // unrelated string values while treating PHP warnings as test failures.
    foreach (token_get_all($markup) as $token) {
        if (is_array($token) && $token[0] === T_VARIABLE) {
            $name = substr($token[1], 1);
            if (!in_array($name, ['_GET', '_POST', '_SERVER'], true) && !array_key_exists($name, $scope)) {
                $scope[$name] = '';
            }
        }
    }
    return (static function ($template, $data) {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            eval('?>' . $template);
            return ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    })($markup, $scope);
}

function languageState($query = [], $selected = null) {
    global $root;
    $previous = $_GET;
    $_GET = $query;
    try {
        return (static function ($path, $value) {
            if ($value !== null) $l = $value;
            include $path;
            return [$l, $site_lang_HTML_attr, $lang_url];
        })($root . '/src/var/lang.var.inc.php', $selected);
    } finally {
        $_GET = $previous;
    }
}

check(languageState() === ['es_AR', 'es-AR', '?l=es_AR'], 'Spanish is the default');
check(languageState(['l' => 'en']) === ['en_GB', 'en-GB', '?l=en_GB'], 'English query alias');
check(languageState(['l' => 'en_GB'])[0] === 'en_GB', 'Full locale query');
check(languageState(['l' => 'es'], 'en_GB')[0] === 'en_GB', 'Explicit $l takes priority');
check(languageState(['l' => 'invalid'])[0] === 'es_AR', 'Unknown locale fallback');
check(languageState(['l' => ['en_GB']])[0] === 'es_AR', 'Array query fallback');
check(languageState(['l' => 'en_US']) === ['en_US', 'en-US', '?l=en_US'], 'US English uses English metadata');
check(languageState(['l' => 'zh_CN']) === ['zh_CN', 'es-AR', '?l=zh_CN'], 'Untranslated selection describes Spanish content');
$refreshed = (static function ($directory) {
    $l = 'en_GB';
    include $directory . '/lang.var.inc.php';
    $l = 'es_UY';
    include $directory . '/lang.var.inc.php';
    return [$l, $site_lang_locale, $site_lang_translation, $site_lang_HTML_attr, $lang_url, $lang_class];
})($root . '/src/var');
check($refreshed === ['es_UY', 'es_UY', 'es_AR', 'es-UY', '?l=es_UY', 'lang_UY'], 'Explicit override refreshes every derived language value');
check(site_language_url('/test/contacto.php?consulta=A%26B&l=en#message', 'es_ES') === '/test/contacto.php?consulta=A%26B&l=es_ES#message', 'URL locale replacement retains environment, query and fragment');

// Load the actual language and URL variables together, without template stubs.
function navigationState($query, $environment, $currentPage) {
    global $root;
    $previous = $_GET;
    $_GET = $query;
    try {
        return (static function ($directory, $dir_env, $nav_pageCurrent_int) {
            $http_protocol = 'https://';
            $domain_main = $domain_wip = $domain_sec = $domain_custom = 'example.test';
            $domain_sub_SUBDOMAIN = 'sub.';
            include $directory . '/lang.var.inc.php';
            include $directory . '/url.var.inc.php';
            return get_defined_vars();
        })($root . '/src/var', $environment, $currentPage);
    } finally {
        $_GET = $previous;
    }
}

foreach (['' => 'page_index_index', '/stage' => 'page_contacto', '/test' => 'page_contacto'] as $environment => $currentPage) {
    foreach (['en' => 'en_GB', 'es' => 'es_AR'] as $alias => $locale) {
        $state = navigationState(['l' => $alias], $environment, $currentPage);
        check($state['lang_class'] === ($alias === 'en' ? 'lang_GB' : 'lang_AR'), 'Selector class: ' . $locale);
        foreach (['url_root', 'url_index', 'url_home', 'url_contacto', 'url_iniciarSesion', 'url_recuperarContrasena', 'url_top_hs', 'url_main_hs', 'url_top_hs_HOME', 'url_main_hs_HOME', 'url_contacto_full'] as $name) {
            $parts = parse_url($state[$name]);
            parse_str($parts['query'] ?? '', $query);
            check(($query['l'] ?? null) === $locale, 'Language retained in ' . $name . ': ' . $environment);
            check(str_starts_with($parts['path'], $environment . '/'), 'Environment retained in ' . $name);
        }
        check(parse_url($state['url_main_hs'], PHP_URL_FRAGMENT) === 'main', 'Root fragment stays after language query');
        check(parse_url($state['url_top_hs_HOME'], PHP_URL_FRAGMENT) === 'header', 'Home fragment stays after language query');

        $list = file_get_contents($root . '/src/common/_nav.main.list.inc.php');
        $html = renderMarkup($list, $locale, array_merge($state, [
            'page_int' => 1,
            'nav_pageCurrent' => 'page_contacto',
        ]));
        preg_match_all('~<a\b[^>]*href="([^"]+)"~', $html, $links);
        check(count($links[1]) >= 5, 'Main navigation renders its configured links');
        $serviceLinkFound = false;
        foreach ($links[1] as $href) {
            $href = html_entity_decode($href, ENT_QUOTES, 'UTF-8');
            parse_str(parse_url($href, PHP_URL_QUERY) ?? '', $query);
            check(languageState($query)[0] === $locale, 'Following navigation preserves language: ' . $href);
            if (($query['consulta'] ?? null) === 'servicioA') $serviceLinkFound = true;
        }
        check($serviceLinkFound, 'Contact link retains both language and consulta parameters');
        check($state['href_contacto_noLink'] === $state['href_contacto'], 'Contact link works without optional hash configuration');

        $selector = file_get_contents($root . '/src/common/_nav.lang.ul.inc.php');
        $selector = str_replace("<?php include('nav.lang.list.inc.php'); ?>", file_get_contents($root . '/src/common/_nav.lang.list.inc.php'), $selector);
        $html = renderMarkup($selector, $locale, $state);
        check(str_contains($html, 'displayFlex ' . $state['lang_class'] . '"'), 'Selector renders its language class');
    }
}

$_POST['data_busqueda__searchForm'] = '';

foreach (['en_GB', 'en_US', 'es_AR', 'es_ES', 'es_UY', 'pt_BR', 'zh_CN'] as $locale) {
    $english = in_array($locale, ['en_GB', 'en_US'], true);
    $state = (static function ($directory, $value) {
        $l = $value;
        include $directory . '/lang.var.inc.php';
        include $directory . '/meta.titlesDesc.var.inc.php';
        include $directory . '/_address.var.inc.php';
        $nav_pageCurrent_id = 'page_PAGEINT_ID';
        include $directory . '/_page.PAGEINT.var.inc.php';
        return [$page_title_home_contacto, $site_address_ADDRESSA, $page_heading_id];
    })($root . '/src/var', $locale);
    check($state[0] === ($english ? 'Contact' : 'Contacto'), 'Metadata fallback: ' . $locale);
    check(str_contains($state[1], $english ? 'Autonomous City' : 'aaaaaaaa'), 'Address fallback: ' . $locale);
    check($state[2] === ($english ? 'TituloPageID_GB' : 'TituloPageID'), 'Page heading fallback: ' . $locale);

    foreach ([
        '_button.siteTop.inc.php' => ['Back to top', 'Subir al inicio'],
        '_button.download.inc.php' => ['text', 'texto'],
        '_form.search.inc.php' => ['Search', 'Buscar'],
        '_social.inc.php' => ['Follow us on Facebook', 'Seguinos en Facebook'],
        '_page.error.p.inc.php' => ['site homepage', 'p&aacute;gina inicial del sitio'],
        '_nav.lang.list.inc.php' => ['Switch language to', 'Cambiar idioma a'],
    ] as $file => [$en, $es]) {
        $markup = file_get_contents($root . '/src/common/' . $file);
        // This unrelated include is still an underscored starter template.
        $markup = str_replace("<?php include('button.whatsApp.inc.php'); ?>", '', $markup);
        $html = renderMarkup($markup, $locale);
        check(str_contains($html, $english ? $en : $es), $file . ': ' . $locale);
        $other = preg_quote($english ? $es : $en, '~');
        check(!preg_match('~(?<![\pL\pN])' . $other . '(?![\pL\pN])~u', $html), 'No mixed translation: ' . $file . ': ' . $locale);
    }

    foreach (glob($root . '/src/error/*.php') as $file) {
        preg_match('~<h1\b.*?</h1>~s', file_get_contents($file), $match);
        $html = renderMarkup($match[0], $locale);
        check(str_contains($html, $english ? 'Page Not Found' : 'P&aacute;gina no encontrada'), basename($file) . ': ' . $locale);
    }

    $form = file_get_contents($root . '/src/common/_form.main.inc.php');
    $position = strpos($form, '$data_genero_list =');
    $start = strrpos(substr($form, 0, $position), '<?php');
    $end = strpos($form, '</label>', $position);
    $previous = $_POST;
    $_POST = ['data_genero__mainForm' => 'Femenino'];
    try {
        $html = renderMarkup(substr($form, $start, $end - $start), $locale);
    } finally {
        $_POST = $previous;
    }
    check(str_contains($html, '<select'), 'Gender select renders: ' . $locale);
    check((bool) preg_match('~value="Femenino"\s+selected~', $html), 'Submitted gender value stays unchanged');
    check(str_contains($html, $english ? 'Female' : 'Femenino'), 'Localized gender label: ' . $locale);
    $breadcrumbs = renderMarkup(file_get_contents($root . '/src/common/_breadcrumbs.inc.php'), $locale, [
        'dir_env' => '/test', 'lang_url' => '?l=' . $locale,
        'nav_itemCurrent_intA' => 1100, 'nav_itemCurrent_intB' => 1110, 'nav_itemCurrent_intC' => 1111,
    ]);
    check(str_contains($breadcrumbs, $english ? 'Products' : 'Productos'), 'Breadcrumb translation');
    preg_match_all('~href="([^"]+)"~', $breadcrumbs, $breadcrumbLinks);
    check(count($breadcrumbLinks[1]) === 2, 'Configured breadcrumb trail renders');
    foreach ($breadcrumbLinks[1] as $href) {
        check(str_starts_with($href, '/test/') && str_ends_with($href, '?l=' . $locale), 'Breadcrumb retains environment and locale');
    }
    foreach (['_nav.lang.item.sq.es.inc.php' => 'es_AR', '_nav.lang.item.sq.en.inc.php' => 'en_GB'] as $file => $target) {
        $compactSelector = renderMarkup(file_get_contents($root . '/src/common/' . $file), $locale, ['dir_env' => '/stage']);
        check(str_contains($compactSelector, '/stage/?l=' . $target), 'Compact selector uses a canonical locale');
    }

    // Render only popup assignments, without running captcha or sending email.
    $mail = file_get_contents($root . '/src/common/_form.main.send.mail.captcha.inc.php');
    $labels = substr($mail, 0, strpos($mail, 'endif;') + strlen('endif;'));
    preg_match_all('~\$form_status_pop__mainForm = \'<div.*?;~s', $mail, $popups);
    check(count($popups[0]) >= 2, 'Success and failure popup variants covered');
    foreach (array_slice($popups[0], 0, 2) as $popup) {
        $html = renderMarkup($labels . "\n" . $popup . "\necho \$form_status_pop__mainForm;", $locale, [
            'form_status_ok_globalA__mainForm' => 'Localized success',
            'form_status_error_globalA__mainForm' => 'Localized error',
        ]);
        check(str_contains($html, $english ? '>Close<' : '>Cerrar<'), 'Popup close label: ' . $locale);
        check(str_contains($html, 'Localized'), 'Already-localized status text preserved');
    }
}

echo "OK: $checks translation checks passed.\n";
