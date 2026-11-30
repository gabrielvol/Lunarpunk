<?php
/* * Monotributo Libre * =======================================================
   Entorno privado [/src/var/entorno.privado.inc.php]
   ========================================================================== */

/* // Descripcion -----------------------------------------------------------
   /stage y /test no se indexan.

   - Este archivo define `$entorno_privado` (lo usa `head.inc.php` para el
     meta robots) y envia el header `X-Robots-Tag: noindex, nofollow`.
   - Se activa por la URL (/stage, /test) o si `$dir_env` no esta vacio
     (sitio preparado para stage/test con `env_cambiar.ps1`).
   - El `noindex` de archivos estaticos (img, css, js) lo pone el `.htaccess`.
   - Se carga antes de cualquier salida: desde `[/src/var/__main.var.inc.php]`
     y, en paginas que no usan ese archivo, con
     `include(__DIR__ . '/../var/entorno.privado.inc.php');`.
*/

if (!isset($entorno_privado)) {
    $entorno_privado_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';

    $entorno_privado = (!empty($dir_env))
        || (bool) preg_match('#^/(stage|test)(/|$)#i', $entorno_privado_uri);

    if ($entorno_privado && PHP_SAPI !== 'cli' && !headers_sent()) {
        header('X-Robots-Tag: noindex, nofollow', true);
    }

    unset($entorno_privado_uri);
}
?>
