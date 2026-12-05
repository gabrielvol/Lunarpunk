<?php
/* * NombreDeProyecto * ========================================================
   Redirect <meta> window.location.href [/src/common/page.redirect.script.inc.php]
   ============================================================================= 

// REF [53*] Page redirect
*/
?>

<meta http-equiv="refresh" content="0; url=<?php echo htmlspecialchars($page_redirect_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
<script type="text/javascript">
    window.location.href = <?php echo json_encode($page_redirect_url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
</script>
