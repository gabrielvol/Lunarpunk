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
// Set $l before the entry-point include, or select it with ?l=en / ?l=es.
// To change it before the main loader, assign $l and include this file again
// with include (not include_once) so every derived language variable refreshes.
require_once __DIR__ . '/language.helpers.inc.php';
extract(site_language_state($l ?? ($_GET['l'] ?? 'es_AR')), EXTR_OVERWRITE);

?>
