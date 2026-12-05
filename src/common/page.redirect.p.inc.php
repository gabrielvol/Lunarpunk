<?php
/* * NombreDeProyecto * ========================================================
   Redirect <p> [/src/common/page.redirect.p.inc.php]
   ============================================================================= 

// REF [53*] Page redirect
*/
?>

<p lang="<?php echo $site_lang_HTML_attr; ?>">Si la página no se redirige automaticamente puede hacer clic en <a href="<?php echo htmlspecialchars($page_redirect_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">este vínculo</a>.</p>