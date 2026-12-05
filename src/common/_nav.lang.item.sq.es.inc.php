<li>
    <a href="<?php echo htmlspecialchars(site_language_url($_SERVER['REQUEST_URI'] ?? ($dir_env . '/'), 'es_AR'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" hreflang="es-AR">
        <span>
            ES
        </span>
        <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Spanish (Argentina)<?php else: ?>Español (Argentina)<?php endif; ?></span>
    </a>
</li>