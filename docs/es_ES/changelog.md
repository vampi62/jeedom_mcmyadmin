# Registro de cambios del complemento mcmyadmin

>**IMPORTANTE**
>
>Si no hay información sobre la actualización, es porque esta se refiere únicamente a cambios en la documentación, la traducción o el texto.

# 08/12/2026 (beta)
- widget rediseñado siguiendo el modelo del plugin Snapmaker: plantilla `mcmyadmin.html` y componentes (base, reproductores, chat, copias de seguridad, configuración, barra de navegación); todos los valores se actualizan en tiempo real
- traducciones: todos los textos pasan por el mecanismo de Jeedom; el estado del servidor se guardaba con sus llaves `{{ }}` y nunca se tradujo
- comandos descritos en `core/config/commands.json` ; los nuevos dispositivos tienen nombres de comandos en francés, traducidos (los nombres de los comandos existentes no cambian)
- confirmación antes de salir, cierre forzado del servidor y expulsión de un jugador; envío de un mensaje en el chat pulsando la tecla Intro
- La sección «Error» solo se muestra si McMyAdmin indica un error
- Las tablas (jugadores, chat, configuración) muestran los valores como texto: ya no es posible inyectar código HTML
- la contraseña ya no aparece en los registros de depuración
- eliminación del archivo `core/template/dashboard/mcmyadmin.css`, que no estaba cargado en ningún sitio

# 01/09/2024
- Eliminación de los últimos comandos jQuery y sustitución por comandos JavaScript
- Traducción automática disponible en 6 idiomas (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
Eliminación de los comandos jQuery y sustitución por comandos JavaScript

# 26/03/2023
publicación del complemento
