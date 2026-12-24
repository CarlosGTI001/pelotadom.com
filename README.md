# PelotaDom.com

Portal informativo rápido en **PHP** enfocado en torneos, franquicias, campeonatos y estadios del béisbol dominicano e internacional (**LIDOM**, **Serie del Caribe** y **Clásico Mundial de Béisbol**), preparado para **SEO técnico**, **Google AdSense** y futura expansión a resultados en vivo.

## Estructura del Proyecto

- `index.php` — Front controller y enrutador con HTTP 404 real.
- `.htaccess` — Redirección HTTPS/non-www, protección de carpetas internas, cabeceras de seguridad, compresión y URLs limpias para Apache.
- `router.php` — Router para desarrollo local con el servidor integrado de PHP.
- `config/app.php` — Configuración general, Google AdSense, GA4 y *feature flags* para Fase 2.
- `data/` — Datos estructurados en PHP (`tournaments.php`, `teams.php`, `stadiums.php`).
- `includes/` — Helpers SEO/JSON-LD, encabezado, pie de página y componente de anuncios (`ad-slot.php`).
- `views/` — Vistas de portada, torneos, equipos, estadios, comparador, páginas legales, 404 y `sitemap.xml` dinámico.
- `assets/` — CSS editorial responsive, JavaScript vanilla sin dependencias e íconos SVG.

## Cómo ejecutarlo localmente

Con PHP 8.0+ instalado:

```bash
php -S localhost:8000 router.php
```

Luego abre `http://localhost:8000` en tu navegador.

## Activación de Google AdSense y GA4

1. Edita `config/app.php` y completa:
   - `ads.adsense_client` (ej. `ca-pub-XXXXXXXXXXXXXXXX`)
   - Los IDs de cada bloque en `ads.slots` (`top_banner`, `in_article_1`, `sidebar_rect`, `footer_banner`)
   - `analytics.ga4_id` (ej. `G-XXXXXXXXXX`)
2. Agrega tu archivo `/ads.txt` en la raíz con tu línea oficial de AdSense.
3. Si deseas previsualizar la ubicación de los anuncios antes de conectar AdSense, cambia `ads.show_placeholders` a `true`.

## Despliegue en Nginx (referencia)

```nginx
location ~ ^/(config|data|includes|views)(/|$) {
    deny all;
}

location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```
