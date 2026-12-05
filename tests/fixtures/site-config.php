<?php
// Only project configuration missing from this starter repository belongs here.
// Do not infer variables from tokens: missing runtime variables must fail tests.
if (!isset($l, $site_lang_locale, $lang_url)) {
    throw new RuntimeException('Language must be initialized before site configuration');
}
$fixture_bootstrap_locale = $l;
$ENV_captcha_key_secret = '';
$has_captcha = 0;
$page_subdomain = $page_subdomain ?? 0;
$nav_pageCurrent_id = $nav_pageCurrent_id ?? '';
$page_redirect = $page_redirect ?? 0;
$url_PAGEINT_full = $http_protocol . $domain_main . $dir_env . '/contacto.php' . $lang_url;
$url_to_redirect_full = 'https://example.test/?a=1&b="quoted"';
include __DIR__ . '/_address.var.inc.php';
include __DIR__ . '/_tel.var.inc.php';
include __DIR__ . '/_social.var.inc.php';
include __DIR__ . '/_date.var.inc.php';
$social_instagram_url = $social_instagram_COMPANY_url;
$href_PAGEINT = $href_PAGEINT_noLink = $href_PAGEINT_lang = 'href="' . $dir_env . '/example.php' . $lang_url . '"';
$url_PAGEINT_full_lang = $http_protocol . $domain_main . $dir_env . '/example.php' . $lang_url;
$href_nuestraHistoria = $href_PAGEINT;
$nav_main_item_PAGEINT = $nav_main_item_PAGEID = 'Example';
$nav_main_item_nosotros = $nav_main_item_nosotros_home = 'About';
$nav_main_item_historia_home = $nav_main_item_comienzos = $nav_main_item_nuestraHistoria = 'History';
$page_title_home_PAGEINT = $site_lang_translation === 'en_GB' ? 'Example' : 'Ejemplo';

// The starter footer expects a project-specific telephone identifier.
$site_tel_XXXX_call_href = 'href="tel:+541100000000"';
$site_tel_XXXX_formatted = '+54 11 0000 0000';
$site_tel_XXXX_whatsApp_chatOpen = 'https://wa.me/541100000000';
$site_tel_XXXX_whatsApp_formatted = $site_tel_XXXX_formatted;
