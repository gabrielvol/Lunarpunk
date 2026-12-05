<li>
    <a href="<?php echo htmlspecialchars(site_language_url($_SERVER['REQUEST_URI'] ?? ($dir_env . '/'), 'en_GB'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" hreflang="en-GB">
        <span>
            EN
        </span>
        <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>English (United Kingdom)<?php else: ?>Inglés (Reino Unido)<?php endif; ?></span>
    </a>
</li>