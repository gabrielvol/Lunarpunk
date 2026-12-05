<?php
function site_language_state($locale) {
    $aliases = [
        'es' => 'es_AR', 'en' => 'en_GB', 'pt' => 'pt_BR', 'de' => 'de_DE',
        'fr' => 'fr_FR', 'ja' => 'ja_JP', 'zh' => 'zh_CN',
    ];
    $locale = is_string($locale) ? ($aliases[$locale] ?? $locale) : 'es_AR';
    if (!in_array($locale, array_merge(array_values($aliases), ['es_ES', 'es_UY', 'en_US']), true)) {
        $locale = 'es_AR';
    }
    // Keep the selected locale in URLs and selector state. Describe the actual
    // English/Spanish content in HTML and Open Graph, including fallback pages.
    $available = ['es_AR', 'es_ES', 'es_UY', 'en_GB', 'en_US'];
    $contentLocale = in_array($locale, $available, true) ? $locale : 'es_AR';
    [$language, $country] = explode('_', $contentLocale);
    return [
        'l' => $locale,
        'site_lang_translation' => $language === 'en' ? 'en_GB' : 'es_AR',
        'site_lang_locale' => $contentLocale,
        'site_lang_code' => $language,
        'site_lang_code_country' => $country,
        'site_lang_HTML_attr' => str_replace('_', '-', $contentLocale),
        'lang_url' => '?l=' . rawurlencode($locale),
        'lang_class' => 'lang_' . explode('_', $locale)[1],
        'lang_available_locales' => $available,
    ];
}

function site_language_url($url, $locale) {
    // Rebuild only the query, retaining the current path, environment and hash.
    [$address, $fragment] = array_pad(explode('#', $url, 2), 2, null);
    [$path, $query] = array_pad(explode('?', $address, 2), 2, '');
    parse_str($query, $parameters);
    $parameters['l'] = site_language_state($locale)['l'];
    return $path . '?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986)
        . ($fragment === null ? '' : '#' . $fragment);
}
