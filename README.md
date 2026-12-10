# Lystral

Tema de bloques para WordPress construido alrededor de componentes *liquid glass*: una cabecera que se convierte en píldora de cristal al hacer scroll, tarjetas esmeriladas, fondos de aurora, un carrusel y estilos de cristal para los bloques nativos. Oscuro por defecto, con una variación clara.

Todo se edita desde el editor del sitio. No hay maquetador, ni jQuery, ni opciones en el Personalizador.

![Portada de la demo con el tema oscuro](docs/screenshots/home-hero.jpg)

## Contenido

- [Capturas](#capturas)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Qué incluye](#qué-incluye)
- [Bloques propios](#bloques-propios)
- [Estilos de cristal para bloques nativos](#estilos-de-cristal-para-bloques-nativos)
- [Plantillas, partes y patrones](#plantillas-partes-y-patrones)
- [Personalización](#personalización)
- [Accesibilidad y compatibilidad](#accesibilidad-y-compatibilidad)
- [Desarrollo](#desarrollo)
- [Traducciones](#traducciones)
- [Estructura del repositorio](#estructura-del-repositorio)
- [Limitaciones conocidas](#limitaciones-conocidas)
- [Licencia](#licencia)

## Capturas

Todas salen de la demo local del repositorio (`npm run playground`) y se regeneran con `npm run screenshots`.

| | |
|---|---|
| ![Cabecera encogida en píldora de cristal](docs/screenshots/glass-cards.jpg) **Cabecera al hacer scroll.** Se estrecha y pasa a cristal. | ![Variación clara](docs/screenshots/light-hero.jpg) **Variación clara.** Mismos componentes, otros tokens. |
| ![Carrusel de cristal](docs/screenshots/slider.jpg) **Carrusel de cristal.** Flechas, puntos y pausa. | ![Estilos de cristal en bloques nativos](docs/screenshots/core-blocks.jpg) **Bloques nativos.** Botones, columnas y tarjetas con estilo de cristal. |
| ![Testimonios en paneles de cristal](docs/screenshots/testimonials.jpg) **Testimonios.** Bloque Cita con estilo Cristal. | ![Preguntas frecuentes](docs/screenshots/faq.jpg) **Preguntas.** Bloque Detalles con estilo Cristal. |
| ![Llamada a la acción y pie](docs/screenshots/cta-footer.jpg) **Llamada a la acción y pie.** | ![Variación clara, tarjetas](docs/screenshots/light-glass-cards.jpg) **Variación clara al hacer scroll.** |

El editor muestra el mismo cristal que el sitio, con los ajustes de cada bloque en el panel lateral:

![Editor de bloques con la tarjeta de cristal seleccionada](docs/screenshots/editor.jpg)

En móvil:

<p>
  <img src="docs/screenshots/mobile.jpg" alt="Portada en móvil" width="300">
  <img src="docs/screenshots/mobile-menu.jpg" alt="Menú móvil abierto" width="300">
</p>

## Requisitos

- WordPress 6.7 o superior.
- PHP 8.0 o superior.
- Para desarrollar: Node.js 20 o superior.

## Instalación

### Desde un zip

1. Descarga `lystral.zip` de la sección *Releases* del repositorio, o genéralo tú con `npm run zip` (ver [Desarrollo](#desarrollo)).
2. En WordPress ve a **Apariencia → Temas → Añadir tema → Subir tema** y sube el zip.
3. Activa **Lystral**.

### Desde el código

El tema instalable es la carpeta `lystral/`. La carpeta `lystral/build/` no está en el repositorio, así que hay que compilar antes de copiarla:

```bash
npm install
npm run build
```

Después copia `lystral/` a `wp-content/themes/` y activa el tema.

## Qué incluye

- **`theme.json` v3 completo**: paleta, degradados, duotonos, tipografía fluida, escala de espaciado, sombras y estilos para elementos y bloques nativos.
- **Cuatro bloques propios**: Cabecera de cristal, Tarjeta de cristal, Fondo de aurora y Carrusel de cristal.
- **Estilos de cristal** para 24 bloques nativos, seleccionables desde el panel *Estilos* de cada bloque.
- **11 plantillas, 5 partes de plantilla y 24 patrones.**
- **Variación de estilo clara**, además de la oscura por defecto.
- **Fuentes locales**: Outfit para titulares y Manrope para texto, variables y servidas desde el propio tema. No se carga nada de terceros.
- **Traducción al español** (`es_ES`) de todas las cadenas, incluidos los controles de los bloques en el editor.

## Bloques propios

Aparecen en el insertador dentro de la categoría **Lystral**.

### Cabecera de cristal (`lystral/glass-header`)

Contenedor para el logo, la navegación y los botones. Arriba del todo es ancho y transparente; al hacer scroll se estrecha en una píldora de cristal. En móvil, el menú se abre a pantalla completa sobre un panel de cristal.

| Ajuste | Qué hace | Por defecto |
|---|---|---|
| Encoger al hacer scroll | Activa el paso de barra ancha a píldora | Sí |
| Ancho al inicio | Ancho máximo de la barra arriba del todo | 1280 px |
| Ancho de la píldora | Ancho una vez encogida | 980 px |
| Distancia al borde superior | Separación respecto al borde de la ventana | 12 px |
| Desenfoque | Intensidad del desenfoque del cristal | 14 px |

Se queda fija tanto dentro de la parte de plantilla *Cabecera* como colocada directamente en el contenido de una página (útil con la plantilla *Página en blanco*). Si va justo antes de un bloque Fondo, flota sobre él en lugar de empujarlo, de modo que un Fondo con alto `100vh` ocupa la pantalla entera.

Sin JavaScript la cabecera se muestra siempre en su estado de cristal.

### Tarjeta de cristal (`lystral/glass-card`)

Contenedor esmerilado para cualquier bloque.

| Ajuste | Qué hace | Por defecto |
|---|---|---|
| Desenfoque | Intensidad del desenfoque | 16 px |
| Tinte e intensidad del tinte | Tiñe el cristal con un color de la paleta o uno libre | Sin tinte |
| Foco que sigue al cursor | Una luz suave sigue al puntero sobre la tarjeta | No |
| Elevar al pasar el cursor | La tarjeta sube ligeramente | No |
| Enlace de la tarjeta | Hace clicable toda la tarjeta, con etiqueta accesible y opción de abrir en pestaña nueva | Sin enlace |

Admite además color de texto y de enlaces, tipografía, relleno, margen, alto mínimo, radio del borde y alineación ancha o completa.

### Fondo de aurora (`lystral/aurora`)

Sección con orbes de luz difuminados que se mueven despacio por detrás del contenido. El cristal necesita algo que refractar, y este bloque se lo da.

| Ajuste | Qué hace | Por defecto |
|---|---|---|
| Colores de la aurora | Color de cada una de las tres luces | Los tres acentos de la paleta |
| Intensidad | Opacidad de los orbes | 55 % |
| Animar | Deriva lenta de los orbes | Sí |
| Fijar a la ventana | Las luces no se desplazan con la página | No |

### Carrusel de cristal (`lystral/slider`)

Carrusel en el que cada diapositiva es un bloque normal: Imagen, Vídeo, Fondo o Grupo. Se añaden con el botón **Añadir diapositiva** de la barra del bloque y se recorren en el editor con las flechas de esa misma barra.

| Ajuste | Qué hace | Por defecto |
|---|---|---|
| Rotar automáticamente | Pasa de diapositiva solo | Sí |
| Segundos en cada diapositiva | Entre 2 y 15 | 5 |
| Transición | Deslizar o fundido | Deslizar |
| Forma | 16:9, 21:9, 3:2, 4:3, 1:1, 4:5 o seguir el alto del contenido | 16:9 |
| Mostrar flechas / Mostrar puntos | Controles de cristal sobre el carrusel | Sí |
| Nombre accesible | Texto que leen los lectores de pantalla | «Diapositivas» |

Comportamiento:

- Se maneja con flechas, puntos, deslizando con el dedo y con las teclas de flecha.
- La rotación se detiene al pasar el ratón, al enfocar con el teclado, cuando el carrusel no está en pantalla y para quien prefiere movimiento reducido. Incluye un botón de pausa.
- Mientras se reproduce un vídeo que no está en bucle, el carrusel espera a que termine.
- El pie de foto de una imagen o un vídeo se muestra como etiqueta de cristal sobre la diapositiva.
- Sin JavaScript queda como una tira que se desplaza en horizontal.

## Estilos de cristal para bloques nativos

Se eligen en el panel **Estilos** del bloque.

| Estilo | Bloques |
|---|---|
| **Cristal** | Grupo, Columnas, Columna, Botón, Navegación, Cita, Cita destacada, Detalles, Tabla, Buscar, Medios y texto, Iconos sociales, Código, Preformateado, Lista, Paginación de consulta |
| **Cristal tintado** | Grupo, Columna, Botón |
| **Contorno de cristal** | Grupo, Columna |
| **Panel de cristal** | Fondo |
| **Marco de cristal** | Imagen |
| **Tarjetas de cristal** | Plantilla de entradas |
| **Píldoras de cristal** | Nube de etiquetas, Términos de la entrada |
| **Píldora de cristal** | Párrafo |
| **Texto degradado** | Encabezado |
| **Marcas de verificación**, **Sin viñetas** | Lista |
| **Resplandor** | Separador |

El CSS de cada bloque nativo vive en su propio archivo y solo se carga en las páginas donde ese bloque aparece.

## Plantillas, partes y patrones

**Plantillas**

| Plantilla | Uso |
|---|---|
| `index`, `home`, `archive`, `search`, `404` | Listados, blog, búsqueda y página no encontrada |
| `page`, `single` | Página y entrada estándar |
| `single-with-sidebar` | Entrada con barra lateral |
| `page-no-title` | Página sin título visible |
| `page-landing` | Lienzo a todo el ancho con cabecera y pie, para páginas de aterrizaje |
| `page-blank` | Sin cabecera ni pie; la página lo trae todo |

No hay `front-page.html` a propósito: así la portada es la página que elijas en **Ajustes → Lectura**, con la plantilla que prefieras.

**Partes de plantilla**: `header`, `header-minimal`, `footer`, `footer-minimal`, `sidebar`.

**Patrones** (categorías *Lystral*, *Lystral: cabeceras de página*, *Lystral: secciones* y *Lystral: entradas*):

- Cabeceras de página: centrada y partida con tarjeta de cristal.
- Secciones: logotipos, características, pasos, cifras, carrusel, testimonios, precios, preguntas, llamada a la acción, contacto y equipo.
- Entradas: rejilla, lista, encabezado del blog, comentarios y formulario de búsqueda.
- Estructura: cabecera, cabecera mínima, pie, pie mínimo, barra lateral y 404.

Los textos de los patrones son de relleno, pensados para sustituirlos.

## Personalización

### Desde el editor

En **Apariencia → Editor → Estilos** se cambian la paleta, la tipografía y el espaciado, y se elige entre la variación oscura y la clara. Cambiar los colores `accent`, `accent-2` y `accent-3` basta para darle al tema otra identidad: botones, enlaces, degradados y auroras salen de ellos.

### Tokens del cristal

Todo el cristal sale de `settings.custom.glass` en `lystral/theme.json`, expuesto como variables CSS `--wp--custom--glass--*`:

| Token | Qué controla |
|---|---|
| `fill` | Relleno del cristal (degradado translúcido) |
| `tint` | Tinte de base |
| `edge` | Color del borde de los elementos pequeños |
| `border` | Degradado del borde de 1 px de los paneles |
| `sheen` | Brillo superior |
| `shadow` | Sombra exterior y brillos interiores |
| `blur`, `saturate`, `brightness` | Filtro que se aplica a lo que hay detrás |
| `solid` | Color opaco que sustituye al cristal en los *fallbacks* |
| `highlight` | Color del foco que sigue al cursor |

Una variación de estilo solo tiene que redefinir estos tokens y la paleta; `lystral/styles/light.json` es el ejemplo.

### Cómo está hecho el cristal

Hay dos recetas en `lystral/assets/css/glass.css`:

- **Paneles** (tarjetas, grupos, cabecera): el desenfoque va en un `::before` y el borde con degradado en un `::after` recortado con una máscara. El propio elemento no lleva `backdrop-filter`, así que se puede anidar cristal dentro de cristal y usar hijos con `position: fixed`.
- **Elementos** (botones, píldoras, controles): fondo, borde y filtro directamente sobre el elemento.

## Accesibilidad y compatibilidad

- Si el navegador no soporta `backdrop-filter`, el cristal pasa a una superficie casi opaca.
- Con `prefers-reduced-transparency` las superficies son opacas.
- Con `prefers-reduced-motion` se desactivan las animaciones, la rotación del carrusel y el movimiento de la aurora.
- Con `forced-colors` (alto contraste) los bordes usan los colores del sistema.
- Los controles del carrusel y el enlace de tarjeta completa tienen etiquetas accesibles, y el foco del teclado es visible.

## Desarrollo

```bash
npm install
npm run build
npm run playground
```

`npm run playground` arranca un WordPress desechable en `http://127.0.0.1:9400` con [WordPress Playground](https://wordpress.github.io/wordpress-playground/), sin PHP ni base de datos instalados. Monta el tema, lo activa, pone el sitio en español e importa el contenido de `demo/`: una portada hecha con patrones, una página con todos los patrones, un *kitchen sink* con los bloques nativos y varias entradas. Cada arranque empieza de cero.

| Comando | Qué hace |
|---|---|
| `npm run build` | Compila los bloques de `src/blocks` en `lystral/build/blocks`. |
| `npm run start` | Igual, pero recompila al guardar. |
| `npm run playground` | Arranca el WordPress local de demostración. |
| `npm run lint:js` | Revisa el JavaScript de los bloques. |
| `npm run lint:css` | Revisa el SCSS de los bloques y el CSS del tema. |
| `npm run i18n` | Regenera `lystral/languages` a partir de `i18n/es_ES.json`. |
| `npm run fonts` | Copia las fuentes variables desde `@fontsource` a `lystral/assets/fonts`. |
| `npm run screenshots` | Rehace las capturas de `docs/screenshots` (con la demo arrancada). |
| `npm run zip` | Genera `lystral.zip`, listo para subir a WordPress. |

Para publicar una versión: `npm run build`, `npm run i18n` y `npm run zip`, en ese orden.

`npm run screenshots` usa un Chrome o Edge ya instalado. Si no está en una ruta habitual, indícala con la variable de entorno `CHROME_PATH`.

La carpeta `demo/local/` está ignorada por git. Si existe `demo/local/setup.php`, la demo lo ejecuta al arrancar; sirve para tener páginas de prueba propias sin subirlas al repositorio.

## Traducciones

El código fuente está en inglés y el *text domain* es `lystral`. La traducción al español se mantiene en un único archivo, `i18n/es_ES.json`, con el texto original como clave (o `contexto|texto` cuando lleva contexto).

`npm run i18n` recorre el tema, avisa de las cadenas sin traducir y genera en `lystral/languages` los archivos `.po`, `.mo`, `.l10n.php` y los JSON que carga el editor de bloques. Para añadir otro idioma, crea `i18n/<locale>.json` con las mismas claves.

## Estructura del repositorio

```
lystral/                 El tema instalable
├─ style.css             Cabecera del tema
├─ theme.json            Paleta, tipografía, espaciado, tokens del cristal y estilos de bloques
├─ functions.php         Carga inc/*
├─ inc/                  Configuración, registro de bloques, estilos de bloque y categorías de patrones
├─ assets/css/           base.css, glass.css y un CSS por bloque nativo en blocks/
├─ assets/fonts/         Fuentes variables locales
├─ templates/  parts/    Plantillas y partes de plantilla
├─ patterns/             Patrones en PHP, con textos traducibles
├─ styles/               Variaciones de estilo (light.json)
└─ languages/            Traducciones generadas
src/blocks/              Fuentes de los bloques propios
src/shared/              Utilidades compartidas entre bloques
demo/                    Contenido de la demo local
i18n/                    Traducciones fuente
scripts/                 Fuentes, traducciones, capturas y empaquetado
docs/screenshots/        Capturas de este README
blueprint.json           Receta de WordPress Playground
```

## Limitaciones conocidas

- **Los bloques propios viven en el tema.** Si cambias de tema, el contenido creado con ellos deja de mostrarse. Por el mismo motivo, el directorio de temas de wordpress.org no lo aceptaría tal cual: allí exigen que los bloques vayan en un plugin. La carpeta `src/blocks` está separada para que moverlos a un plugin sea sencillo.
- **No hay bloque de formulario.** WordPress tampoco trae uno; para formularios de contacto hace falta un plugin.
- **`backdrop-filter` tiene coste de pintado.** Muchas superficies de cristal grandes sobre fondos animados pueden notarse en equipos modestos.
- **Las diapositivas de vídeo del carrusel no se han probado** con archivos reales; sí las de imagen y las de Fondo.
- Los *fallbacks* de accesibilidad están implementados, pero no se han comprobado con emulación en navegador.

## Licencia

GPL-2.0-or-later. Consulta [LICENSE](LICENSE).

Las fuentes [Outfit](https://github.com/Outfitio/Outfit-Fonts) y [Manrope](https://github.com/sharanda/manrope) se distribuyen bajo la SIL Open Font License 1.1; los detalles están en `lystral/readme.txt`.
