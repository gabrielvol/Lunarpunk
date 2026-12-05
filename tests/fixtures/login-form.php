<?php // Inert project form: authentication and recovery services are not called. ?>
<form method="post" id="<?php echo $form_id; ?>">
    <label><?php echo $site_lang_translation === 'en_GB' ? 'Email' : 'Correo electrónico'; ?>
        <input name="email" type="email">
    </label>
    <button type="submit"><?php echo $page_heading_id; ?></button>
</form>
