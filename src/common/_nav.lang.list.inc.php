<?php
// One entry per selected locale; untranslated choices explicitly show fallback.
$lang_selector_options = [
    'es_AR' => ['ar', 'Spanish (Argentina)', 'Español (Argentina)'],
    'pt_BR' => ['br', 'Portuguese (Brazil)', 'Portugués (Brasil)'],
    'de_DE' => ['de', 'German', 'Alemán'],
    'es_ES' => ['es', 'Spanish (Spain)', 'Español (España)'],
    'fr_FR' => ['fr', 'French', 'Francés'],
    'en_GB' => ['gb', 'English (United Kingdom)', 'Inglés (Reino Unido)'],
    'ja_JP' => ['jp', 'Japanese', 'Japonés'],
    'en_US' => ['us', 'English (United States)', 'Inglés (Estados Unidos)'],
    'es_UY' => ['uy', 'Spanish (Uruguay)', 'Español (Uruguay)'],
    'zh_CN' => ['zh', 'Chinese', 'Chino'],
];
$lang_selector_page = $_SERVER['REQUEST_URI'] ?? ($page_url_full ?? ($dir_env . '/'));
foreach ($lang_selector_options as $lang_selector_locale => [$lang_flag, $lang_name_en, $lang_name_es]):
    $lang_selector_state = site_language_state($lang_selector_locale);
    $lang_selector_name = $site_lang_translation === 'en_GB' ? $lang_name_en : $lang_name_es;
    if ($lang_selector_state['site_lang_locale'] !== $lang_selector_locale) {
        $lang_selector_name .= $site_lang_translation === 'en_GB' ? ' — Spanish content' : ' — contenido en español';
    }
?>
<li<?php echo in_array($lang_flag, ['es', 'us', 'uy', 'zh'], true) ? ' class="flag_alignedLeft"' : ''; ?>>
    <a href="<?php echo htmlspecialchars(site_language_url($lang_selector_page, $lang_selector_locale), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" hreflang="<?php echo $lang_selector_state['site_lang_HTML_attr']; ?>" class="hover_grow_M_ani <?php echo $l === $lang_selector_locale ? ' nav_lang_anchor_current' : ''; ?>"<?php echo $l === $lang_selector_locale ? ' aria-current="true"' : ''; ?>>
        <img src="<?php echo $dir_env; ?>/img/flag_<?php echo $lang_flag; ?>.svg" alt="<?php echo htmlspecialchars(($site_lang_translation === 'en_GB' ? 'Switch language to ' : 'Cambiar idioma a ') . $lang_selector_name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>." />
        <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>"><?php echo htmlspecialchars($lang_selector_name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
    </a>
</li>
<?php endforeach; ?>
