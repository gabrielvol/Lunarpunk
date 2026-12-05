<?php
// Project-specific login configuration is absent from the starter checkout.
if (!isset($site_lang_translation)) throw new RuntimeException('Login configuration needs language first');
$login_title_iniciarSesion = $site_lang_translation === 'en_GB' ? 'Sign in' : 'Iniciar sesión';
$login_title_recuperarContrasena = $site_lang_translation === 'en_GB' ? 'Recover password' : 'Recuperar contraseña';
$page_title_id = $nav_pageCurrent_id === 'page_login_iniciarSesion'
    ? $login_title_iniciarSesion : $login_title_recuperarContrasena;
$page_heading_id = $page_title_id;
$has_lightbox = $has_pop_video = $has_scrolling = $has_slider = 0;
$page_noTrack = !empty($dir_env);
