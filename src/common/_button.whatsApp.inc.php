<?php
/* * NombreDeProyecto * ========================================================
   Button Site Top [/src/common/button.whatsApp.inc.php]
   ========================================================================== *

// REF [18] Button SiteTop
// REF [31*] Nav Button Hamb Open .site_scrolled_js

<?php include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/button.whatsApp.inc.php'); ?>
 * 
<?php include('button.whatsApp.inc.php'); ?>
 * 
include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/button.whatsApp.inc.php');
 * 
include('button.whatsApp.inc.php');
 * 
 */ ?>

<a href="<?php echo $site_tel_XXXX_whatsApp_chatOpen; ?>" class="button_whatsApp_anchor" role="button" aria-pressed="false"><span class="button_whatsApp_nFormatted"><?php echo $site_tel_XXXX_whatsApp_formatted; ?></span><span class="button_whatsApp_msg visuallyHidden"><?php echo $site_lang_translation === 'en_GB' ? 'Open a chat.' : 'Abrir un chat.'; ?></span></a>