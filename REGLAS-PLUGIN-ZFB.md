# Reglas Iniciales — Plugin `zfb-modules` (Grupo Zona Franca de Bogotá)

Documento de referencia técnica y de diseño para el desarrollo de módulos personalizados en WordPress + Elementor, basado en `UI Kit.pdf` y `Biblioteca de componentes.pdf`.

---

## 1. Entorno del Proyecto

- **Sitio:** `zona.dijumedia.net`
- **Ruta remota:** `/home/dijumedia-zona/htdocs/zona.dijumedia.net`
- **WordPress:** 7.2
- **PHP:** 8.4.28
- **Tema:** `hello-elementor` + `hello-theme-child-master`
- **Page Builder:** Elementor

---

## 2. Reglas de Arquitectura y Compatibilidad (Cero Interferencia con Actualizaciones)

1. **Plugin 100% independiente (`wp-content/plugins/zfb-modules/`):**
   - Nunca modificar archivos del core de WordPress, de Elementor ni del tema padre `hello-elementor`.
   - Toda la lógica, estilos, scripts y plantillas viven dentro del plugin `zfb-modules`.
2. **Integración segura con Elementor:**
   - Registrar widgets usando el hook oficial `elementor/widgets/register`.
   - Registrar una categoría propia (`zfb-modules` — *"Zona Franca de Bogotá"*) mediante `elementor/elements/categories_registered`.
   - Validar al iniciar (`plugins_loaded`) que Elementor esté activo y cumpla la versión mínima soportada. Si Elementor se desactiva o falla, el plugin se desactiva silenciosamente y muestra un aviso en el admin sin romper el sitio.
3. **Aislamiento total (PHP, CSS y JS):**
   - **PHP:** Namespace `ZFB_Modules\` y prefijo `zfb_` en funciones, constantes, hooks y opciones.
   - **CSS:** Prefijo obligatorio `.zfb-` en todas las clases y `--zfb-` en todas las variables CSS.
   - **Prohibido:** Escribir selectores globales (`body`, `h1`, `p`, `a`, `button`, `.elementor-*`) que puedan afectar otras secciones o futuras actualizaciones de Elementor.
4. **Carga condicional de recursos:**
   - Registrar estilos/scripts con `wp_register_style` / `wp_register_script` y declararlos en cada widget con `get_style_depends()` y `get_script_depends()`.
   - Solo se cargan los assets de los módulos presentes en la página actual.
5. **Seguridad, código limpio y anti-slop:**
   - Escapar toda salida (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
   - Sin dependencias externas innecesarias (HTML semántico, CSS moderno y JS vanilla).
   - **Regla anti-slop:** Mantener el código y los textos de la interfaz limpios y directos. Evitar guiones largos (`—`), guiones decorativos (`-`) y viñetas o adornos genéricos en títulos, etiquetas y copys.
6. **Regla de flujo de trabajo (Confirmación previa):**
   - Antes de editar código, crear un widget, modificar Elementor o desplegar cambios al servidor, explicar primero brevemente qué se va a hacer y esperar confirmación del usuario.
7. **Controles obligatorios por widget (Contenido y Estilo):**
   - Todo widget de `zfb-modules` debe incluir tanto la pestaña **Contenido (`TAB_CONTENT`)** como la pestaña **Estilo (`TAB_STYLE`)** completa (colores, tipografías, espaciados, bordes y tamaños responsive), manteniendo los tokens del UI Kit como valores por defecto cuando no se sobrescriban.

---

## 3. Sistema de Diseño (Tokens del `UI Kit.pdf`)

Todos los tokens se centralizarán en `assets/css/zfb-tokens.css` como CSS Custom Properties (`--zfb-*`).

### 3.1 Tipografía (Heredada de Fuentes Globales de Elementor)
- **Fuente única oficial:** `Montserrat` (`300`, `400`, `500`, `600`, `700`), controlada desde **Elementor → Ajustes del sitio → Fuentes globales → Principal** (`var(--e-global-typography-primary-font-family)`). Si se modifica en Elementor, todos los widgets del plugin se actualizan automáticamente.
- **Regla de unidades:** Toda la tipografía se define en `rem` y `clamp(mín_rem, vw, máx_rem)` (nunca `px` fijos ni `vw` sin tope). `line-height` sin unidad y `letter-spacing` en `em`.

| Token | 1. Móvil (`≤ 767px`) | 2. Tablet (`768px – 1024px`) | 3. Desktop (`1025px – 1919px`) *(Base UI Kit 1440)* | 4. Widescreen (`≥ 1920px`) *(Fluido con tope)* | Line-height |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `Display` | `2.25rem` *(36px)* | `2.75rem` *(44px)* | `clamp(2.75rem, 3.75vw, 3.375rem)` *(44–54px)* | `clamp(3.375rem, 2.8vw, 4.25rem)` *(54–68px)* | `1.2` |
| `Headline-L` | `1.75rem` *(28px)* | `2.125rem` *(34px)* | `clamp(2.125rem, 2.78vw, 2.5rem)` *(34–40px)* | `clamp(2.5rem, 2.1vw, 3.125rem)` *(40–50px)* | `1.2` |
| `Headline-M` | `1.625rem` *(26px)* | `1.75rem` *(28px)* | `2rem` *(32px)* | `clamp(2rem, 1.67vw, 2.5rem)` *(32–40px)* | `1.2` |
| `Headline-S` | `1.5rem` *(24px)* | `1.5rem` *(24px)* | `1.5rem` *(24px)* | `clamp(1.5rem, 1.25vw, 1.875rem)` *(24–30px)* | `1.33` |
| `Body-L` | `1.125rem` *(18px)* | `1.1875rem` *(19px)* | `1.25rem` *(20px)* | `clamp(1.25rem, 1.05vw, 1.5rem)` *(20–24px)* | `1.5` |
| `Body-M` | `1rem` *(16px)* | `1rem` *(16px)* | `1.0625rem` *(17px)* | `clamp(1.0625rem, 0.9vw, 1.25rem)` *(17–20px)* | `1.5` |
| `Body-S` | `0.875rem` *(14px)* | `0.875rem` *(14px)* | `0.9375rem` *(15px)* | `clamp(0.9375rem, 0.8vw, 1.125rem)` *(15–18px)* | `1.5` |
| `Eyebrow` (SemiBold) | `0.75rem` *(12px)* | `0.875rem` *(14px)* | `0.9375rem` *(15px)* | `clamp(0.9375rem, 0.8vw, 1.0625rem)` *(15–17px)* | `1.2` |
| `Stats-L` | `5rem` *(80px)* | `5.75rem` *(92px)* | `clamp(5.75rem, 7.5vw, 6.75rem)` *(92–108px)* | `clamp(6.75rem, 5.6vw, 8.25rem)` *(108–132px)* | `0.8` |
| `Stats-M` | `3.25rem` *(52px)* | `3.75rem` *(60px)* | `clamp(3.75rem, 5vw, 4.5rem)` *(60–72px)* | `clamp(4.5rem, 3.75vw, 5.5rem)` *(72–88px)* | `0.75` |
| `Stats-S` | `1.5rem` *(24px)* | `1.875rem` *(30px)* | `2.25rem` *(36px)* | `clamp(2.25rem, 1.9vw, 2.75rem)` *(36–44px)* | `0.75` |

### 3.2 Paleta de Colores

- **Verde ZF:** `100: #CCEDC8`, `200: #99D3B0`, `300: #66B588`, `400: #339260`, `500 (Principal): #006937`, `600: #004F29`, `700: #00351C`
- **Amarillo ZF:** `100: #FFFDEA`, `200: #FFF6BC`, `300: #FFEE90`, `400: #FBE467`, `500 (Principal): #F5D93F`
- **Grises ZF:** `100: #F3F3F4`, `200: #D8D9DA`, `300: #BEBEC1`, `400: #A3A4A7`, `500: #898A8D`, `600: #67686A`, `700: #454547`, `800: #2D2D2E`
- **Secundarios (Unidades de Negocio):**
  - Naranja `#F16805` | Naranja claro `#F6A03B`
  - Azul pizarra `#233145` | Azul noche `#010B18`
  - Gris claro `#CACACC` | Gris azulado `#849095`
  - Rojo anaranjado `#E84A27` | Ocre `#E7B35F`
  - Verde profundo `#002E23` | Verde petróleo `#01483E` | Verde esmeralda `#016C58` | Verde turquesa `#0E9982`

### 3.3 Temas por Unidad de Negocio (`data-zfb-unit`)
Cada widget que soporte tematización incluirá un selector en Elementor con los valores:
- `general` (Verde ZF + Amarillo ZF)
- `consultoria` (Naranja `#F16805` + Naranja claro)
- `operador` (Azul pizarra / Azul noche + acentos)
- `inmobiliario` (Verde ZF / Amarillo / Azul)
- `constructora` (Ocre `#E7B35F` / Rojo anaranjado `#E84A27`)

### 3.4 Tokens de Layout (en `rem` + `clamp()` por los 4 Breakpoints)

| Token | 1. Móvil (`≤ 767px`) | 2. Tablet (`768–1024px`) | 3. Desktop (`1025–1919px`) | 4. Widescreen (`≥ 1920px`) |
| :--- | :--- | :--- | :--- | :--- |
| **Margen horizontal (Default)** | `1.3125rem` *(21px)* | `2.5rem` *(40px)* | `4.25rem` *(68px)* | `clamp(4.25rem, 4.7vw, 7.5rem)` |
| **Margen horizontal (Wide)** | `0.6875rem` *(11px)* | `1.5rem` *(24px)* | `2.75rem` *(44px)* | `clamp(2.75rem, 3vw, 5rem)` |
| **Margen vertical (Default / Large)** | `2.5rem` / `2.5rem` | `2.5rem` / `3.5rem` | `2.5rem` / `5rem` | `3rem` / `clamp(5rem, 5.5vw, 7rem)` |
| **Padding (Tight / Default / Large)** | `0.75` / `1` / `1.5rem` | `0.875` / `1.25` / `2rem` | `1` / `1.5` / `3rem` | `1.125` / `1.75` / `clamp(3rem, 3.3vw, 4rem)` |
| **Gap (XS / S / M / L / XL / XXL)** | `0.5` / `1` / `1.5` / `2` / `3` / `3.5rem` | `0.5` / `1` / `1.5` / `2.25` / `3.5` / `4.5rem` | `0.5` / `1` / `1.5` / `2.5` / `4` / `5rem` | Escala `+15%` con `clamp()` en L/XL/XXL |
| **Radius (XS / S / M / L)** | `0.5` / `0.75` / `1.25` / `1.5rem` | `0.5` / `0.875` / `1.375` / `2rem` | `0.5` / `1` / `1.5` / `2.5rem` | `0.5` / `1.125` / `1.75` / `2.75rem` |

---

## 4. Reglas de Resoluciones, Breakpoints y Unidades CSS

1. **Enfoque Mobile-First alineado a los 4 Breakpoints activos de Elementor (`Kit ID: 8`):**
   - **1. Móvil (`viewport_mobile`):** `≤ 767px` (1 columna, `--zfb-margin-x: 1.3125rem`)
   - **2. Tablet (`viewport_tablet`):** `768px – 1024px` (transición a 2 columnas, `--zfb-margin-x: 2.5rem`)
   - **3. Desktop (base):** `1025px – 1919px` (escala base UI Kit `1440px`, `--zfb-margin-x: 4.25rem`)
   - **4. Widescreen (`viewport_widescreen`):** `≥ 1920px` (escala proporcional en **`vw`** dentro de `clamp()` con topes generosos para 2K/4K, sin efecto caja, manteniendo el 100% del ancho con `--zfb-margin-x: clamp(4.25rem, 4.7vw, 8.5rem)`)
2. **Tabla oficial de Unidades CSS:**

| Unidad | Significado | Tipo | Cuándo usarla en `zfb-modules` |
| :--- | :--- | :--- | :--- |
| **`PX`** | Píxeles | Fija | Bordes (`1px`–`2px`), divisores, sombras y grosores exactos que no deben cambiar. |
| **`%` / `fr`** | Porcentaje / Fracción | Relativa (al padre) | Anchos de contenedores, columnas, grids e imágenes dentro de una caja. |
| **`VH` / `DVH`** | Viewport Height | Relativa (pantalla) | Alturas mínimas de secciones Hero (`min-height: 80vh; min-height: 80dvh;` en desktop/widescreen; `70vh`/`70dvh` en tablet/móvil). |
| **`VW`** | Viewport Width | Relativa (pantalla) | Solo dentro de `clamp(mín_rem, vw, máx_rem)` o fondos/videos a ancho completo (`100vw`). Nunca `vw` puro en texto. |
| **`REM`** | Root EM | Relativa (raíz HTML) | Estándar para **tipografías, márgenes, paddings, gaps y border-radius** escalables y accesibles. |
| **`EM`** | Element | Relativa (al elemento) | Espaciados internos e íconos de botones/badges que crecen junto con su texto (`letter-spacing` en `em`). |
3. **Cero overflow horizontal:** Prohibido el scroll horizontal (`overflow-x`) en cualquier resolución entre `360px` y `2560px`.
4. **Áreas táctiles y accesibilidad:**
   - Botones y controles interactivos mínimo `44×44px` en móvil.
   - Contraste WCAG AA (`4.5:1` texto normal, `3:1` texto grande/botones) y estados visibles (`hover`, `focus-visible`, `active`).
5. **Verificación obligatoria por módulo:** Revisar visualmente cada módulo en **375px (móvil)**, **768px (tablet)**, **1440px (desktop)** y **1920px (widescreen)** antes de aprobarlo.

---

## 5. Inventario de Módulos (`Biblioteca de componentes.pdf`)

1. **Base:** Botones (primario, secundario, outline, con ícono), badges y etiquetas.
2. **Navegación:** Header (Top Bar + Navbar + Mega-menú de Unidades de Negocio + Drawer móvil multinivel) y Footer (Desktop y Mobile).
3. **Tarjetas:**
   - Tarjetas generales (variantes)
   - Tarjeta de artículo de blog
   - Testimonial
   - Tarjeta de equipo
   - Tarjeta de ecosistema
4. **Módulos de Estadísticas:**
   - Módulo general (Bento grid con stats + imagen)
   - Módulo para Unidades de negocio (variante temática)
5. **CTA:**
   - CTA general (Verde ZF)
   - CTA para Unidades de negocio (tematizable por unidad)

---

## 6. Estructura Base del Plugin

```text
zfb-modules/
├── zfb-modules.php               # Archivo principal, chequeo de Elementor y bootstrap
├── includes/
│   └── class-plugin.php          # Registro de categoría, assets y widgets
├── widgets/
│   └── (un archivo por módulo)   # Ej: class-zfb-cta-widget.php
└── assets/
    ├── css/
    │   ├── zfb-tokens.css        # Variables globales del UI Kit y unidades de negocio
    │   └── (un CSS por módulo)
    └── js/
        └── (un JS por módulo si requiere interactividad)
```

---

## 7. Estándares de Desarrollo de Widgets (Aprendizajes consolidados)

1. **Convivencia limpia con Elementor `Kit #8`:**
   - Heredar siempre Colores Globales (`--e-global-color-*`) y Tipografía Global (`--e-global-typography-primary-font-family`, `Montserrat 300–700`) desde Elementor + `zfb-tokens.css`.
   - Blindar `<button>` internos (hamburguesa, triggers, `< Volver`) contra el estilo global de botones del `Kit #8` usando `background: transparent !important; border: 0 !important; box-shadow: none !important;`, **pero nunca usar `!important` en `color`, `font-size` ni propiedades editables** desde la pestaña **Estilo**.
   - Blindar botones hechos con `<a>` usando especificidad `.zfb-* a.clase` para que el color global de enlaces (`a { color: #006937 }`) no pise el texto blanco.
2. **Controles completos (`Contenido` + `Estilo`) para Desktop y Móvil:**
   - Todo control de color, tipografía o espaciado en **Estilo** debe cubrir tanto la variante Desktop como la variante Móvil/Tablet.
   - Incluir controles de **velocidad de animación (ms)**, **espaciados móviles** y **tamaño de íconos** siempre que el módulo tenga micro-interacciones.
3. **Full-Width + Escalado Proporcional en Widescreen (`≥ 1920px`) y Control de Borde:**
   - Trabajar al `100%` del ancho sin efecto caja (usando `--zfb-margin-x` / `--zfb-margin-x-wide`).
   - Incluir en **Estilo** de cada widget un selector de **Margen lateral** (`Default UI Kit`, `Wide`, `Hasta el borde / 0`) más un control deslizante responsive (**Margen horizontal manual**) para ajustar hasta el borde cuando se desee.
   - En `@media (min-width: 1920px)`, escalar textos, logos, botones, íconos y paddings proporcionalmente con `clamp(mín_rem, vw, máx_rem)` para monitores 2K/4K.
4. **Micro-interacciones pulidas y Estándar Universal de Botones (Sección Base de `Biblioteca de componentes.pdf`):**
   - Curva estándar `cubic-bezier(0.22, 1, 0.36, 1)` y soporte a `@media (prefers-reduced-motion: reduce)`.
   - **Variantes oficiales de botón:** (a) Sólido Verde ZF (`#006937` + texto blanco), (b) Sólido Blanco (`#FFFFFF` + texto Verde ZF + círculo verde con flecha blanca `→`), (c) **Glassmorphism sobre foto** (`rgba(255,255,255,0.14)`, `backdrop-filter: blur(12px)`, borde `1px solid rgba(255,255,255,0.45)`, texto blanco + círculo blanco con flecha Verde ZF `→`).
   - **Íconos SVG:** vectoriales inline (`stroke-width: 1.6`, `stroke-linecap: round`, `stroke-linejoin: round`) escalados en `em` (`2.4em` círculo / `1.05em` flecha) para mantener proporción en los 4 breakpoints.
   - **Controles obligatorios en todo botón:** animación vertical *text-roll* recortada al borde de la píldora, **interruptor `Animación text-roll en móvil`** (apagado por defecto en `≤ 767px`), velocidad (ms), padding responsive, radio de borde, tipografía, colores Normal/Hover y tamaño del círculo + flecha.
5. **Despliegue y caché sin fricción:**
   - Usar `filemtime()` en `wp_register_style` y `wp_register_script` para cache-busting automático.
   - En cada cambio: validar sintaxis con `php -l`, limpiar caché (`wp elementor flush-css` + `wp cache flush`) y sincronizar con GitHub (`JuansaDigital/zonafrancabogota.com`).

## Estándar Global de Velocidad de Animaciones
- **Valor por defecto obligatorio:** todas las animaciones y transiciones configurables del plugin (*text-roll* de botones, cápsulas de entrada/scroll, transiciones de acordeones/tarjetas y menús móviles) deben establecerse en **`700ms`** por defecto, manteniendo siempre su control editable en Elementor.

## Estándar Widescreen (`≥ 1920px`) para Todos los Módulos
- En `@media (min-width: 1920px)`, **ningún elemento interno clave** (alturas de bloque, tarjetas, descripciones, cifras/etiquetas estadísticas, títulos verticales, íconos y botones) debe quedarse con tamaño fijo de desktop (`1440px`).
- Todo módulo nuevo debe escalar proporcionalmente en `clamp(rem, vw, rem)` tomando como referencia la proporción visual del **Hero** y sus botones (`font-size: clamp(1rem, 0.92vw, 1.45rem)`).
- **Checklist obligatorio Widescreen (`≥ 1920px`):** verificar explícitamente **flechas circulares + SVGs internos (`width: 42%` / `em`)**, subtítulos, años/etiquetas, steppers, espaciados entre columnas y márgenes verticales para que el módulo completo escale al unísono en 1920px, 2K y 4K.

## Etiquetas Dinámicas (Dynamic Tags) en Todos los Widgets
- Todo control de contenido tipo `TEXT`, `TEXTAREA`, `WYSIWYG`, `URL` y `MEDIA` en cualquier widget ZFB debe incluir `'dynamic' => [ 'active' => true ]` para permitir vincularlo a **ZFB Campos Dinámicos** y campos nativos de WordPress/Elementor.

## Gestión de Imágenes en Biblioteca de Medios (WordPress)
- Toda imagen por defecto de un módulo nuevo debe:
  1. Copiarse a `zfb-modules/assets/img/` en formato optimizado (`WebP`/`SVG`).
  2. Importarse automáticamente a la **Biblioteca de Medios** de WordPress (`zfb_modules_media_ids`) al desplegar.
  3. Preseleccionarse en el control `Controls_Manager::MEDIA` del widget usando `\ZFB_Modules\Plugin::get_default_media( 'archivo.webp' )` para que aparezca lista con su miniatura en Elementor y organizada en Medios.

## Estándar de Resoluciones *Above the Fold* (Laptop, Mac, 1920, 2K y 4K)
- **Altura de Heroes en pantallas Desktop/Laptop (`768px – 1919px`, incluyendo laptops 1366×768 y MacBook Retina 2560×1664):**
  - Usar `--zfb-hero-pad-y: 2.125rem` (`34px`) arriba y abajo con altura calculada `min-height: max(22rem, calc(100svh - 7.5rem - (var(--zfb-hero-pad-y) * 2)))` (piso bajo `22rem` para que en laptops con viewport de ~`640px` de alto las esquinas inferiores y el marco blanco siempre entren completos *above the fold*).
- **Altura de Heroes en pantallas Grandes (`≥ 1920px`: Windows 1920×1080 16:9, 2K 2560×1440 y 4K):**
  - Usar `--zfb-hero-pad-y: clamp(2rem, 1.9vw, 3rem)` y descontar la altura real fluida del header: `min-height: max(32rem, calc(100svh - clamp(8.375rem, 7vw, 10.5rem) - (var(--zfb-hero-pad-y) * 2)))`, garantizando el mismo aire arriba y abajo en todas las proporciones (`16:9` y `16:10`).
- **Móvil (`≤ 767px`):** usar siempre `svh` (nunca `dvh`) para evitar saltos al ocultarse la barra del navegador, y ocultar `<br>` manuales dentro de títulos/descripciones en `≤ 767px`.
- **Tarjeta de referencia en Elementor:** incluir al inicio de `TAB_STYLE` en cada widget un cuadro `RAW_HTML` (`zfb_res_reference`) mostrando las medidas por defecto en `rem`/`px` para Móvil, Tablet, Desktop y Widescreen (`≥ 1920px`).
- **Purga de CloudPanel Varnish Cache:** en cada despliegue a `zona.dijumedia.net`, ejecutar siempre `wp elementor flush-css && wp cache flush && curl -s -X PURGE https://zona.dijumedia.net/` para evitar HTML en caché en navegadores sin sesión de admin.

## Estándar Granular de Pestaña Estilo (`TAB_STYLE`) en Todos los Widgets
Todo widget nuevo (y actualización de existentes) debe estructurar la pestaña **Estilo** en subsecciones claras para que cada elemento sea editable sin tocar código:
1. **Contenedor y sección:** tarjeta de referencia `zfb_res_reference`, margen lateral (`Wide`, `Default UI Kit`, `Hasta el borde`), ancho máximo del contenedor, padding exterior (arriba/abajo), color de fondo y color principal/acento.
2. **Textos y tipografía:** color + `Group_Control_Typography` independiente para **cada** texto del módulo (título principal, eyebrow/subtítulo, descripción, títulos internos de tarjeta/ítem, descripciones internas, píldoras/badges y listas).
3. **Tarjetas e imágenes / bloques internos:** color de fondo, padding interno, `border-radius`, `gap` entre tarjetas, altura mínima de foto/mapa y color de líneas divisoras.
4. **Botones, flechas y barra de progreso (cuando aplique):** tamaño y colores de flechas circulares, fondo/texto/tipografía de botones CTA, contador, barra inactiva/activa; y en módulos con cambio automático (`autoplay`), interruptores para **Cambio automático**, **Tiempo por diapositiva**, **Pausar al pasar el mouse** y **Animar progreso en la barra**.
