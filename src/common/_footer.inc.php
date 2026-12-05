<?php /* // REF [13] [/src/var/date.var.inc.php] */ ?>

<footer id="footer" <?php echo $classes_footer; ?>>
    <?php include('button.siteTop.inc.php'); ?>
        
    <img src="<?php echo $dir_env; ?>/img/logo_footer.svg" class="logo_footer" alt="<?php echo $site_name_full; ?>." />
    
    <div class="logo_footer_container"> <?php /* // REF [20] [/etc/css/custom/act/footer_act.scss] */ ?>
        <img src="<?php echo $dir_env; ?>/img/logo_footer.svg" class="logo_footer" alt="<?php echo $site_name_full; ?>." />
    </div>
    <div class="footer_txt"> <?php /* // REF [20] */ ?>
        <p lang="<?php echo $site_lang_HTML_attr; ?>" class="footer_address"><?php if($site_lang_translation === 'en_GB'): ?>Address<?php else: ?>Direcci&oacute;n<?php endif; ?>: <a href="<?php echo $site_address_ADDRESSA_map_url; ?>" target="_blank"><?php echo $site_address_ADDRESSA; ?></a></p>
        <p lang="<?php echo $site_lang_HTML_attr; ?>" class="footer_tel"><?php if($site_lang_translation === 'en_GB'): ?>Phone<?php else: ?>Tel&eacute;fono<?php endif; ?>: <a <?php echo $site_tel_XXXX_call_href; ?>><?php echo $site_tel_XXXX_formatted; ?></a></p>
        <p lang="<?php echo $site_lang_HTML_attr; ?>" class="footer_mail"><?php if($site_lang_translation === 'en_GB'): ?>Email<?php else: ?>Correo electr&oacute;nico<?php endif; ?>: <a <?php echo $site_email_CONTACTO_href; ?>><?php echo $site_email_CONTACTO_address; ?></a></p>
    </div>  
    
    <nav class="nav_footer" aria-label="<?php if($site_lang_translation === 'en_GB'): ?>Site main menu<?php else: ?>Men&uacute; principal del sitio<?php endif; ?>.">
        <ul class="nav_main_ul unstyled clearfix">
            <?php include('nav.main.list.inc.php'); ?>                
        </ul>
    </nav>
    
    <?php include('social.inc.php'); ?>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>" class="footer_address">
        <a href="<?php echo $site_address_ADDRESSA_map_url ?>" target="_blank"><?php echo $site_address_ADDRESSA; ?></a>
    </p>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Phone<?php else: ?>Tel&eacute;fono<?php endif; ?>: <a <?php echo $site_tel_XXXX_call_href; ?>><?php echo $site_tel_XXXX_formatted; ?></a></p>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Email<?php else: ?>Correo electr&oacute;nico<?php endif; ?>: <a <?php echo $site_email_CONTACTO_href; ?>><?php echo $site_email_CONTACTO_address; ?></a></p>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>" class="copy_footer">&copy; Copyright <?php echo $date_year_actual ." - ". $site_name_full; ?></p>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>" class="copy_footer">&copy; Copyright <?php echo $date_year_from . (($date_year_from != $date_year_actual) ? " - ". $date_year_actual : "") .' '. $site_name_full; ?></p>
    
    <p lang="<?php echo $site_lang_HTML_attr; ?>" class="copy_footer">&copy; Copyright <?php echo $date_year_from . (($date_year_from != $date_year_actual) ? " - ". $date_year_actual : ""); ?> <span class="dash">&mdash;</span> <span class="copy_footer copy_footer_span"><?php echo $site_name_tag; ?> · <?php echo $site_lang_translation === 'en_GB' ? 'City, Province' : 'Ciudad, Provincia'; ?>.</span></p>
    
    <div class="legal_footer">
        <ul class="horizontal clearfix containerAT">
            <li lang="<?php echo $site_lang_HTML_attr; ?>" class="legal_copy">&copy; Copyright <?php echo $date_year_actual ." - ". $site_name_full; ?></li>
            <li lang="<?php echo $site_lang_HTML_attr; ?>" class="legal_tos"><a lang="<?php echo $site_lang_HTML_attr; ?>" href="<?php echo htmlspecialchars($url_copyright, ENT_QUOTES, 'UTF-8'); ?>" class="displayBlock"><?php if($site_lang_translation === 'en_GB'): ?>License<?php else: ?>Licencia<?php endif; ?></a></li>
            <li lang="<?php echo $site_lang_HTML_attr; ?>" class="legal_studio"><?php if($site_lang_translation === 'en_GB'): ?>Web Design By<?php else: ?>Diseño web por<?php endif; ?><a lang="<?php echo $site_lang_HTML_attr; ?>" href="https://www.instagram.com/xxxxxx/" class="displayBlock txAlignCenterBT"><?php echo $site_lang_translation === 'en_GB' ? 'Design Studio' : 'Estudio De Diseño'; ?></a></li>
        </ul>
    </div> 
</footer>
<?php
if(!$page_subdomain){ /* // REF [54] */
    include('footer.pop.inc.php');
    include('footer.js.inc.php');
    
    /* // REF [47] Topbar.js */    
    $browser_userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    $browser_keywords_mobile = [
        'Android', 'BlackBerry', 'iPad', 'iPhone', 'iPod', 
        'Mobile', 'webOS', 'Tablet'
    ];

    $browser_isMobile = false;
    
    foreach ($browser_keywords_mobile as $keyword_browserForEach) {
        if (stripos($browser_userAgent, $keyword_browserForEach) !== false) {
            $browser_isMobile = true;
            break;
        }
    }
    
    if($topbar_hide_mobile){
        if ($browser_isMobile) {
            echo '<div class="pretopbar"></div>';
        }
    }
}
?>