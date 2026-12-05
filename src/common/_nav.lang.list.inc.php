<?php
/* * NombreDeProyecto * ========================================================
   Nav Language List [/src/common/nav.lang.list.inc.php]
   ========================================================================== */

// Nav para cambiar idioma del sitio
//
// REF [14a] // Idioma Chino ZH, MingLiu font
// REF [33] // Activador, nav_lang
// REF [37] // Nav language square

// Los textos de idioma usan $l, definido en [/src/var/lang.var.inc.php].
?>

<li>
    <a href="<?php echo $dir_env; ?>/?l=es" hreflang="es" class="hover_grow_M_ani <?php if($l == 'es_AR'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_ar.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Spanish (Argentina)<?php else: ?>Cambiar idioma a Español (Argentina)<?php endif; ?>." />
        <span class="visuallyHidden" lang="es-AR"><?php if($l == 'en_GB'): ?>Spanish (Argentina)<?php else: ?>Español (Argentina)<?php endif; ?></span>
    </a>
</li>
<li>
    <a href="<?php echo $dir_env; ?>/?l=pt" hreflang="pt" class="hover_grow_M_ani <?php if($l == 'pt_BR'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_br.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Portuguese (Brazil)<?php else: ?>Cambiar idioma a Portugués (Brasil)<?php endif; ?>." />
        <span class="visuallyHidden" lang="pt-BR"><?php if($l == 'en_GB'): ?>Portuguese (Brazil)<?php else: ?>Portugués (Brasil)<?php endif; ?></span>
    </a>
</li>
<li>
    <a href="<?php echo $dir_env; ?>/?l=de" hreflang="de" class="hover_grow_M_ani <?php if($l == 'de_DE'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_de.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to German<?php else: ?>Cambiar idioma a Alemán<?php endif; ?>." />
        <span class="visuallyHidden" lang="de-DE"><?php if($l == 'en_GB'): ?>German<?php else: ?>Alemán<?php endif; ?></span>
    </a>
</li>
<li class="flag_alignedLeft">
    <a href="<?php echo $dir_env; ?>/?l=es_ES" hreflang="es" class="hover_grow_M_ani <?php if($l == 'es_ES'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_es.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Spanish (Spain)<?php else: ?>Cambiar idioma a Español (España)<?php endif; ?>." />
        <span class="visuallyHidden" lang="es-ES"><?php if($l == 'en_GB'): ?>Spanish (Spain)<?php else: ?>Español (España)<?php endif; ?></span>
    </a>
</li>
<li>
    <a href="<?php echo $dir_env; ?>/?l=fr" hreflang="fr" class="hover_grow_M_ani <?php if($l == 'fr_FR'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_fr.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to French<?php else: ?>Cambiar idioma a Francés<?php endif; ?>." />
        <span class="visuallyHidden" lang="fr-FR"><?php if($l == 'en_GB'): ?>French<?php else: ?>Francés<?php endif; ?></span>
    </a>
</li>
<li>
    <a href="<?php echo $dir_env; ?>/?l=en" hreflang="en" class="hover_grow_M_ani <?php if($l == 'en_GB'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_gb.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to English (United Kingdom)<?php else: ?>Cambiar idioma a Inglés (Reino Unido)<?php endif; ?>." />
        <span class="visuallyHidden" lang="en-GB"><?php if($l == 'en_GB'): ?>English (United Kingdom)<?php else: ?>Inglés (Reino Unido)<?php endif; ?></span>
    </a>
</li>
<li>
    <a href="<?php echo $dir_env; ?>/?l=ja" hreflang="ja" class="hover_grow_M_ani <?php if($l == 'ja_JP'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_jp.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Japanese<?php else: ?>Cambiar idioma a Japonés<?php endif; ?>." />
        <span class="visuallyHidden" lang="ja-JP"><?php if($l == 'en_GB'): ?>Japanese<?php else: ?>Japonés<?php endif; ?></span>
    </a>
</li>
<li class="flag_alignedLeft">
    <a href="<?php echo $dir_env; ?>/?l=en_US" hreflang="en" class="hover_grow_M_ani <?php if($l == 'en_US'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_us.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to English (United States)<?php else: ?>Cambiar idioma a Inglés (Estados Unidos)<?php endif; ?>." />
        <span class="visuallyHidden" lang="en-US"><?php if($l == 'en_GB'): ?>English (United States)<?php else: ?>Inglés (Estados Unidos)<?php endif; ?></span>
    </a>
</li>
<li class="flag_alignedLeft">
    <a href="<?php echo $dir_env; ?>/?l=es_UY" hreflang="es" class="hover_grow_M_ani <?php if($l == 'es_UY'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_uy.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Spanish (Uruguay)<?php else: ?>Cambiar idioma a Español (Uruguay)<?php endif; ?>." />
        <span class="visuallyHidden" lang="es-UY"><?php if($l == 'en_GB'): ?>Spanish (Uruguay)<?php else: ?>Español (Uruguay)<?php endif; ?></span>
    </a>
</li>
<li class="flag_alignedLeft"><?php /* // REF [14a] */ ?>
    <a href="<?php echo $dir_env; ?>/?l=zh_CN" hreflang="zh" class="hover_grow_M_ani <?php if($l == 'zh_CN'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_zh.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Chinese<?php else: ?>Cambiar idioma a Chino<?php endif; ?>." />
        <span class="visuallyHidden" lang="zh-CN"><?php if($l == 'en_GB'): ?>Chinese<?php else: ?>Chino<?php endif; ?></span>
    </a>
</li>
<li class="flag_alignedLeft"><?php /* // REF [14a] */ ?>
    <a href="<?php echo $dir_env; ?>/?l=zh" hreflang="zh" class="hover_grow_M_ani <?php if($l == 'zh_CN'){ echo ' nav_lang_anchor_current'; } ?>">
        <img src="<?php echo $dir_env; ?>/img/flag_zh.svg" alt="<?php if($l == 'en_GB'): ?>Switch language to Chinese<?php else: ?>Cambiar idioma a Chino<?php endif; ?>." />
        <span class="visuallyHidden" lang="zh-CN"><?php if($l == 'en_GB'): ?>Chinese<?php else: ?>Chino<?php endif; ?></span>
    </a>
</li>

<?php /* // REF [37]
if($l == 'en_GB'):
    include ('nav.lang.item.sq.es.inc.php');

elseif($l == 'es_AR'):
    include ('nav.lang.item.sq.en.inc.php');

endif; */ ?>