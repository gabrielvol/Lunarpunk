<?php
/* * NombreDeProyecto * ========================================================
   Redirect <p> [/src/common/page.redirect.p.inc.php]
   ============================================================================= 

// REF [53*] Page redirect
*/
?>

<p lang="<?php echo $site_lang_HTML_attr; ?>"><?php if ($site_lang_translation === 'en_GB'): ?>If this page does not redirect automatically, follow <a href="<?php echo htmlspecialchars($page_redirect_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">this link</a><?php else: ?>Si la página no se redirige automáticamente puede hacer clic en <a href="<?php echo htmlspecialchars($page_redirect_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">este vínculo</a><?php endif; ?>.</p>
