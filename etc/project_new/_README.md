# NombreDelProyecto
#### Agencia  

### Versiones
1.0.0 Project ini

### Traducciones

Las traducciones se escriben directamente con `$l`, definido en
`src/var/lang.var.inc.php`. Inglés usa `en_GB`; español es la alternativa.
Se puede asignar `$l` antes de cargar las variables o usar `?l=en` / `?l=es`.
Los nombres con `_` inicial siguen siendo plantillas pendientes de editar.
Los enlaces definidos en `src/var/url.var.inc.php` conservan el idioma con
`$lang_url`, antes de cualquier hash. Para agregar otro parámetro en HTML,
usar `&amp;`, por ejemplo `<?php echo $url_contacto; ?>&amp;consulta=servicioA`.
`$lang_class` conserva las clases del selector, como `lang_AR` y `lang_GB`.

```php
<?php if($l == 'en_GB'): ?>
    English translation
<?php else: ?>
    Traducción en español
<?php endif; ?>
```

Los textos guardados en variables o listas usan la misma condición antes de
asignarlos. Para verificar las traducciones sin extensiones opcionales de PHP:
`php -n tests/translations.test.php`.

#### Licencia
CC BY-NC-ND 4.0  
Reconocimiento-NoComercial-SinObraDerivada 4.0 Internacional  

Español  
https://creativecommons.org/licenses/by-nc-nd/4.0/deed.es  

Inglés  
https://creativecommons.org/licenses/by-nc-nd/4.0/  
https://creativecommons.org/licenses/by-nc-nd/4.0/legalcode  