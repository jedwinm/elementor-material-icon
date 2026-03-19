# 🎨 Material Icons for Elementor

> Widget nativo de **Google Material Symbols** para Elementor — con selector visual, virtual scroll, variantes y favoritos.

**Autor:** [@Yolehagolaweb](https://github.com/Yolehagolaweb)  
**Versión actual:** `2.0`  
**Licencia:** MIT

---

## 📌 Descripción

**Material Icons for Elementor** es un plugin de WordPress que integra los más de **3.500 iconos de Google Material Symbols** directamente en el editor de Elementor como un widget nativo.

Permite a los diseñadores seleccionar, personalizar y colocar iconos sin salir del editor, con soporte para las tres variantes oficiales de Google, control de grosor, relleno y un sistema de favoritos persistente por usuario.

---

## ✨ Características principales

- 🔍 **Selector visual con búsqueda** por nombre y etiquetas
- ⚡ **Virtual scroll** — renderiza miles de iconos sin lag
- 🎭 **3 variantes:** Outlined, Rounded, Sharp
- 🖌️ **Control de estilo avanzado:** tamaño, color, grosor (100–700), relleno (filled/outline)
- ⭐ **Favoritos persistentes** por usuario (guardados en base de datos)
- 📡 **Carga desde la API pública de Google** con caché de 24 horas
- 👁️ **Preview en tiempo real** dentro del editor de Elementor
- 🔗 **Soporte de enlace** en el icono
- 🛡️ **Sanitización completa** contra XSS
- 📱 **Modal responsive** para pantallas pequeñas

---

## 🔧 Requisitos

| Dependencia | Versión mínima |
|---|---|
| WordPress | 5.8+ |
| PHP | 7.4+ |
| Elementor | 3.0+ |
| Elementor Pro | Recomendado (para Loop Grid) |

---

## 📦 Instalación

```bash
# 1. Clonar el repositorio dentro de la carpeta de plugins
cd wp-content/plugins/
git clone https://github.com/Yolehagolaweb/material-icons-elementor.git

# 2. Activar desde el panel de WordPress
# Plugins → Plugins instalados → Material Icons for Elementor → Activar
```

O bien, descarga el `.zip` desde [Releases](../../releases) y súbelo desde **Plugins → Añadir nuevo → Subir plugin**.

---

## 🚀 Uso rápido

1. Abre el editor de **Elementor**
2. Busca el widget **"Material Icons Pro"** en el panel (categoría *Material Icons*)
3. Arrástralo al canvas
4. Haz clic en **"🔍 Abrir selector de iconos"**
5. Busca, filtra por variante y selecciona el icono
6. Personaliza tamaño, color, grosor y relleno desde la pestaña **Estilo**

---

## 📁 Estructura del proyecto

```
material-icons-elementor/
│
├── material-icons-elementor.php   ← Núcleo del plugin, hooks, AJAX favoritos
├── widgets/
│   └── material-icons-widget.php  ← Widget Elementor (controls + render + preview)
├── assets/
│   ├── style.css                  ← Estilos del icono en el frontend
│   ├── editor-style.css           ← Estilos del modal picker (solo en el editor)
│   └── script.js                  ← Picker, virtual scroll, API, favoritos
└── README.md
```

> El archivo `data/icons.json` fue **eliminado en v2.0**. Los iconos se obtienen directamente de la API pública de Google Fonts.

---

## 📋 Controles del widget

### Pestaña — Contenido

| Control | Descripción |
|---|---|
| Nombre del icono | Nombre en `snake_case` (ej: `shopping_cart`) |
| Abrir selector | Lanza el modal con todos los iconos de Google |
| Variante | `Outlined` / `Rounded` / `Sharp` |
| URL | Opcional — envuelve el icono en un `<a>` |

### Pestaña — Estilo

| Control | Descripción |
|---|---|
| Tamaño | Slider responsivo en `px`, `em` o `rem` |
| Color | Color picker completo |
| Relleno (filled) | Toggle para icono sólido o de contorno |
| Grosor | De 100 (thin) a 700 (bold) vía `font-variation-settings` |
| Alineación | Izquierda / Centro / Derecha |

---

## 📡 API utilizada

Los iconos se obtienen de la API pública de Google Material Symbols:

```
https://fonts.google.com/metadata/icons?incomplete=1&key=material_symbols
```

- Sin autenticación ni API key requerida
- Más de 3.500 iconos disponibles
- Caché automático en `localStorage` por **24 horas**

---

## 🗂️ Changelog

### v2.0 — _Refactorización completa_

#### 🆕 Nuevas funcionalidades
- **API de Google Fonts** reemplaza el `icons.json` estático — de 15 a más de 3.500 iconos
- **Virtual scroll** en el modal del picker para renderizado eficiente
- **Variantes de icono:** Outlined, Rounded y Sharp con switch en tiempo real
- **Control de relleno (filled)** — alterna entre icono de contorno y sólido
- **Control de grosor (weight)** — de 100 (thin) a 700 (bold)
- **Sistema de favoritos** — persistidos por usuario en `user_meta` de WordPress
- **Preview en tiempo real** en el editor mediante `content_template()`
- **Soporte de enlace** — el icono puede envolver un `<a>` con control de target
- **Tamaño responsivo** — el slider de tamaño acepta `px`, `em` y `rem`
- **Alineación del icono** — izquierda, centro o derecha desde el editor
- **Caché de iconos** en `localStorage` con TTL de 24 horas
- **Modal responsive** — se adapta como bottom sheet en pantallas pequeñas
- **Búsqueda por tags** — no solo por nombre de icono
- **Doble clic para confirmar** selección de icono

#### 🐛 Bugs corregidos
- **XSS en `render()`** — `icon_name` e `icon_color` ahora están correctamente sanitizados con `esc_html()` y `esc_attr()`
- **Modal no centrado** — `display:none` con `flexbox` fallaba en jQuery `.show()`; reemplazado por `opacity` + `pointer-events` + `transform` para animación correcta
- **Evento duplicado en el picker** — el listener de selección de icono se registraba múltiples veces al reabrir el modal
- **`$post->ID` poco confiable en loops** — reemplazado por `get_the_ID()`
- **Assets cargados en todos los contextos** — separados entre frontend (`wp_enqueue_scripts`) y editor (`elementor/editor/before_enqueue_scripts`)
- **Sin verificación de Elementor activo** — el plugin ahora verifica que Elementor esté cargado antes de registrar el widget, evitando fatal errors
- **Modal sin forma de cerrarse** — añadidos botón ✕, clic en overlay y tecla `Escape`
- **Sin control de versiones en assets** — añadido `MIE_VERSION` como parámetro `$ver` en todos los `wp_enqueue_*`

#### ♻️ Cambios y mejoras
- Añadidas constantes `MIE_VERSION`, `MIE_PATH` y `MIE_URL` para centralizar referencias
- Eliminado `data/icons.json` (ya no necesario)
- CSS del editor (`editor-style.css`) separado del CSS del frontend (`style.css`)
- Uso de `font-variation-settings` para controlar `FILL` y `wght` de los iconos variables
- Favoritos protegidos con `wp_create_nonce()` y `check_ajax_referer()`
- Keywords añadidas al widget para facilitar su búsqueda en el panel de Elementor

---

### v1.1 — _Versión inicial_

- Widget básico de Elementor con icono de Material Symbols
- Modal de selección con 15 iconos hardcodeados en `icons.json`
- Controles de tamaño y color
- Búsqueda básica por nombre en el modal

---

## 🤝 Contribuciones

¿Encontraste un bug o quieres proponer una mejora? Abre un [Issue](../../issues) o envía un Pull Request.

Por favor, sigue la convención de commits:

```
feat: descripción de nueva funcionalidad
fix: descripción del bug corregido
docs: cambios en documentación
refactor: mejora de código sin cambiar comportamiento
```

---

## 📄 Licencia

Distribuido bajo licencia **MIT**. Consulta el archivo [`LICENSE`](./LICENSE) para más detalles.
