<?php
/* * NombreDeProyecto * ========================================================
   Social [/src/common/social.inc.php]
   ========================================================================== */
?>



<ul class="social unstyled displayFlex">
    <li class="social_em">
        <a <?php echo $site_email_CONTACTO_href; ?> class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Contact us by email<?php else: ?>Cont&aacute;ctenos por Correo Electr&oacute;nico<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Email<?php else: ?>Correo Electr&oacute;nico<?php endif; ?>:</span>
            <img src="<?php echo $dir_env; ?>/img/social_em.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Contact us by email<?php else: ?>Cont&aacute;ctenos por Correo Electr&oacute;nico<?php endif; ?>.">
        </a>
    </li>
    <li class="social_em">
        <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>"><?php if($site_lang_translation === 'en_GB'): ?>Email<?php else: ?>Correo Electr&oacute;nico<?php endif; ?>:</span>
        <a <?php echo $site_email_CONTACTO_href; ?>><?php echo $site_email_CONTACTO_address; ?></a>
    </li>
    <li class="social_fb">
        <a href="<?php echo $social_facebook_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Follow us on Facebook<?php else: ?>Seguinos en Facebook<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Facebook:</span>
            <img src="<?php echo $dir_env; ?>/img/social_fb.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Facebook profile<?php else: ?>Ir a nuestro perfil en Facebook<?php endif; ?>.">
        </a>
    </li>
    <li class="social_ig">
        <a href="<?php echo $social_instagram_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Follow us on Instagram<?php else: ?>Seguinos en Instagram<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Instagram:</span>
            <img src="<?php echo $dir_env; ?>/img/social_ig.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Instagram profile<?php else: ?>Ir a nuestro perfil en Instagram<?php endif; ?>.">
        </a>
    </li>    
    <li class="social_li">
        <a href="<?php echo $social_linkedin_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>View our LinkedIn profile<?php else: ?>Mir&aacute; nuestro perfil en LinkedIn<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">LinkedIn:</span>
            <img src="<?php echo $dir_env; ?>/img/social_li.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our LinkedIn profile<?php else: ?>Ir a nuestro perfil en LinkedIn<?php endif; ?>.">
        </a>
    </li>
    <li class="social_pi">
        <a href="<?php echo $social_pinterest_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Follow us on Pinterest<?php else: ?>Seguinos en Pinterest<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Pinterest:</span>
            <img src="<?php echo $dir_env; ?>/img/social_pi.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Pinterest profile<?php else: ?>Ir a nuestro perfil en Pinterest<?php endif; ?>.">
        </a>
    </li>
    <li class="social_sk">
        <a href="<?php echo $social_skype_user; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Contact us on Skype<?php else: ?>Contactanos en Skype<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Skype:</span>
            <img src="<?php echo $dir_env; ?>/img/social_sk.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Get in touch with us on Skype<?php else: ?>Comunicate con nosotros por Skype<?php endif; ?>.">
        </a>
    </li>
    <li class="social_sc">
        <a href="<?php echo $social_snapchat_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Our Snapchat profile<?php else: ?>Nuestro perfil en Snapchat<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Snapchat:</span>
            <img src="<?php echo $dir_env; ?>/img/social_sc.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Snapchat profile<?php else: ?>Ir a nuestro perfil en Snapchat<?php endif; ?>.">
        </a>
    </li>
    <li class="social_sp">
        <a href="<?php echo $social_spotify_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Listen to us on Spotify<?php else: ?>Escuchanos en Spotify<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Spotify:</span>
            <img src="<?php echo $dir_env; ?>/img/social_sp.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Spotify profile<?php else: ?>Ir a nuestro perfil en Spotify<?php endif; ?>.">
        </a>
    </li>
    <li class="social_x">
        <a href="<?php echo $social_x_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Follow us on X<?php else: ?>Seguinos en X<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">X:</span>
            <img src="<?php echo $dir_env; ?>/img/social_x.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our X profile<?php else: ?>Ir a nuestro perfil en X<?php endif; ?>.">
        </a>
    </li>
    <li class="social_vi">
        <a href="<?php echo $social_vimeo_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Watch our Vimeo channel<?php else: ?>Mir&aacute; Nuestro Canal en Vimeo<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Vimeo:</span>
            <img src="<?php echo $dir_env; ?>/img/social_vi.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our Vimeo channel<?php else: ?>Ir a nuestro canal de Vimeo<?php endif; ?>.">
        </a>
    </li>
    <li class="social_wa" lang="<?php echo $site_lang_HTML_attr; ?>">
        <?php include('button.whatsApp.inc.php'); ?>
    </li>
    <li class="social_yt">
        <a href="<?php echo $social_youTube_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            <?php if($site_lang_translation === 'en_GB'): ?>Watch our YouTube channel<?php else: ?>Mir&aacute; Nuestro Canal en YouTube<?php endif; ?>.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">YouTube:</span>
            <img src="<?php echo $dir_env; ?>/img/social_yt.svg" alt="<?php if($site_lang_translation === 'en_GB'): ?>Go to our YouTube channel<?php else: ?>Ir a nuestro canal de YouTube<?php endif; ?>.">
        </a>
    </li>
    <li class="social_tk">
        <a href="<?php echo $social_tikTok_url; ?>" class="hover_grow_L_ani" target="_blank" lang="<?php echo $site_lang_HTML_attr; ?>">
            Tik Tok.
            <span class="visuallyHidden" lang="<?php echo $site_lang_HTML_attr; ?>">Tik Tok:</span>
            <img src="<?php echo $dir_env; ?>/img/social_tk.svg" alt="Tik Tok.">
        </a>
    </li>
</ul>