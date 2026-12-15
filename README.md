# Cootransmosquera — Sitio Web WordPress

Código fuente propio del sitio web de **Cootransmosquera Ltda.** para `wp-content/`.

## Estructura

- `plugins/cootransmosquera-core/`: Plugin de lógica de negocio, datos e integraciones.
  - Panel de información institucional (**Cootransmosquera** en el escritorio).
  - CPT `cm_ruta` y taxonomía `cm_servicio`.
  - Formularios (`contacto`, `pqrsf`, `empleo`, `cotizacion`) y visor de **Solicitudes** con exportación CSV.
  - Plantillas de correo HTML, Google Sheets (Apps Script), Cloudflare Turnstile / Google reCAPTCHA, roles (`cm_consulta`), Google OAuth 2.0 y datos estructurados SEO (OpenGraph + JSON-LD).
- `themes/cootrans-child/`: Tema hijo de **Hello Elementor**.
  - Sistema de diseño de marca, plantillas (`header.php`, `footer.php`, `single-cm_ruta.php`), bloques/shortcodes visuales, diseño de `wp-login.php` e instalador inicial de páginas en Elementor.

## Requisitos e instalación

1. Contar con una instalación de WordPress con el tema padre **Hello Elementor** y el plugin **Elementor** instalados.
2. Copiar o desplegar `plugins/cootransmosquera-core` y `themes/cootrans-child` dentro de `wp-content/`.
3. Activar primero el plugin **Cootransmosquera Core** y luego el tema **Cootransmosquera** (`cootrans-child`).
4. Al entrar como administrador a `/wp-admin/`, el instalador del tema configura automáticamente páginas, menús, rutas iniciales y kit de estilos en Elementor (si aún no se han instalado). Para regenerar páginas generadas: `/wp-admin/?cm_reinstalar=1`.
