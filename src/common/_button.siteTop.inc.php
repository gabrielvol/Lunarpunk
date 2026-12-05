<?php
/* * NombreDeProyecto * ========================================================
   Button Site Top [/src/common/button.siteTop.inc.php]
   ========================================================================== *

// REF [18] Button SiteTop
// REF [31*] Nav Button Hamb Open .site_scrolled_js

<?php include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/button.siteTop.inc.php'); ?>
 * 
<?php include('button.siteTop.inc.php'); ?>
 * 
include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/button.siteTop.inc.php');
 * 
include('button.siteTop.inc.php');
 * 
 */ ?>

<a href="<?php echo $hash_body; ?>" class="button_siteTop" role="button" aria-pressed="false"><?php if($site_lang_translation === 'en_GB'): ?>Back to top<?php else: ?>Subir al inicio<?php endif; ?></a>