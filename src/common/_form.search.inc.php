<?php require_once __DIR__ . '/form.values.inc.php'; ?>
<form method="post" class="mha" id="searchForm">
    <label lang="<?php echo $site_lang_HTML_attr; ?>" for="data_busqueda__searchForm">
        <span class="form_label_name" lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Search<?php else: ?>B&uacute;squeda<?php endif; ?></span>
        <input type="search" name="data_busqueda__searchForm" id="data_busqueda__searchForm" class="busqueda <?php echo $form_validation_input_class_data_busqueda__searchForm ?? ''; ?>" value="<?php echo form_html(form_post_text('data_busqueda__searchForm')); ?>" form="searchForm" enterkeyhint="search" lang="<?php echo $site_lang_HTML_attr; ?>" <?php echo $form_input_autofocus_data_busqueda__searchForm ?? ''; ?>>
        <span class="form_validation_span <?php echo $form_validation_span_class_data_busqueda__searchForm ?? ''; ?>" lang="<?php echo $site_lang_HTML_attr; ?>"><?php echo $form_validation_span_msg_data_busqueda__searchForm ?? ''; ?></span>
    </label>

    <input type="submit" value="<?php if($site_lang_translation === 'en_GB'): ?>Search<?php else: ?>Buscar<?php endif; ?>" form="searchForm" enterkeyhint="search" name="button_form_submit__searchForm" class="button_form_submit button_form_submit__searchForm" lang="<?php echo $site_lang_HTML_attr; ?>">
</form>