<?php
    $dir_env = '';
    include_once(dirname(__DIR__) . '/var/lang.var.inc.php');
     
    include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/var/page.error.var.inc.php');
    
    $page_header_classes = '';
    $page_main_classes = '';
    
    include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/var/__main.var.inc.php');
       
    $page_title             = "Error | " . $site_name_title;
       
    $page_desc          = $page_desc_global;
    
    $page_url_full = $url_main . $dir_env . '/error/' . basename(__FILE__) . $lang_url;
    include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/var/meta.openGraph.var.inc.php');
    include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/head.inc.php');
?>
<body id="body" class="body_page_error">
    <?php include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/header.inc.php'); ?>
    <div id="main" <?php echo $classes_main; ?> role="main">
        <h1 lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Page Not Found<?php else: ?>P&aacute;gina no encontrada<?php endif; ?>.</h1>
        <p lang="<?php echo $site_lang_HTML_attr; ?>" class="errorType">Error 416.</p>
        <?php include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/page.error.p.inc.php'); ?>
    </div>
    <?php include($_SERVER['DOCUMENT_ROOT'] . $dir_env . '/common/footer.inc.php'); ?>
</body>
</html>
