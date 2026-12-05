<?php
/* * NombreDeProyecto * ========================================================
   Site Language Variables [/src/var/lang.var.inc.php]
   ========================================================================== */

/* // Descripcion ----------------------------------------------------------- *
   Variable para site lang, títulos y descripción de sitio

   // REF [13] Address / date_default_timezone_set
   // REF [27] Country Codes ISO 3166 / Language Codes ISO 639-1
   // REF [28] HTML lang attribute
 
   #locale #lang #meta #seo
*/

/* // Site language --------------------------------------------------------- */
// Se puede asignar $l antes de cargar este archivo o usar ?l=en / ?l=es.
// Los otros idiomas del selector se conservan como opciones de la plantilla.
$lang_aliases = [
    'es' => 'es_AR', 'en' => 'en_GB', 'pt' => 'pt_BR', 'de' => 'de_DE',
    'fr' => 'fr_FR', 'ja' => 'ja_JP', 'zh' => 'zh_CN',
];
$l = $l ?? ($_GET['l'] ?? 'es_AR');
$l = is_string($l) ? ($lang_aliases[$l] ?? $l) : 'es_AR';
if (!in_array($l, array_merge(array_values($lang_aliases), ['es_ES', 'es_UY', 'en_US']), true)) {
    $l = 'es_AR';
}

[$site_lang_code, $site_lang_code_country] = explode('_', $l); /* // REF [27] */
$site_lang_locale           = $l;
$site_lang_HTML_attr        = $site_lang_code . '-' . $site_lang_code_country; /* // REF [28] */
$lang_url                  = '?l=' . rawurlencode($l);
$lang_class                = 'lang_' . $site_lang_code_country;

?>