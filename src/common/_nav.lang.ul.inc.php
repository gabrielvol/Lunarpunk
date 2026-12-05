<?php
/* * NombreDeProyecto * ========================================================
   Nav Language UL [/src/common/nav.lang.ul.inc.php]
   ========================================================================== */

// Nav para cambiar idioma del sitio
// REF [14] Idiomas con $l
// REF [33]

?>

<ul class="nav_lang_ul unstyled displayFlex <?php /* // REF [33] */ echo ($lang_class ?? ''); ?>">
    <?php include('nav.lang.list.inc.php'); ?>
</ul>