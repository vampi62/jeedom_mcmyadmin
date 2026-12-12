# Complemento mcmyadmin

Este complemento permite conectar un servidor de Minecraft mediante el panel mcmyadmin.

El panel mcmyadmin es gratuito para 10 jugadores y se puede descargar desde la página web oficial: https://mcmyadmin.com/. También hay una imagen en DockerHub: tekgator/docker-mcmyadmin:latest

El complemento permite a Jeedom realizar acciones básicas como:
- El inicio, la parada o el reinicio del servidor.
- El puesto de mensajes o de control en la consola del servidor.
- La lista de usuarios conectados, los últimos mensajes del chat y la configuración del servidor.

## 1. Configuración

En esta página puedes elegir el número de mensajes del chat que quieres recuperar de cada servidor.

![Configuración del complemento](capture/configplugin.PNG)

## 2. Configuración de la cuenta en mcmyadmin

Crea una cuenta en el servidor mcmyadmin. (Esta cuenta solo debe utilizarse para la comunicación con Jeedom). Para ello, ve a Configuración > Usuarios de inicio de sesión. La cuenta debe tener, como mínimo, los permisos seleccionados en la imagen siguiente.

![Derechos de mcmyadmin](capture/droitsmcmyadmin.PNG)

## 3. Configuración del servidor en Jeedom

Introduce tus datos de acceso:
- Dirección IP o nombre de dominio si el servidor se encuentra fuera de la red de Jeedom
- Puerto del servidor
- nombre de usuario en mcmyadmin
- Contraseña de usuario en mcmyadmin
- Selección de HTTP o HTTPS

![Configuración del objeto](capture/configobjet.PNG)

## 4. Widget

En el panel de control, en la parte inferior del mosaico de tu objeto, hay varios iconos en los que puedes hacer clic para navegar entre las vistas del mosaico (menú, jugadores, chat, copia de seguridad, configuración).

### 4.1. Menú

En el menú (página predeterminada), puedes acceder a los controles del servidor y a otra información general.

![Ver menú](capture/menu.PNG)

### 4.2. Actores

La lista de jugadores conectados, con la posibilidad de expulsarlos del servidor.

![Vista de los jugadores](capture/joueurs.PNG)

### 4.3. Chat

Publica mensajes en el chat o utiliza «/» al principio para enviar un comando en la consola.

![Vista del chat](capture/chat.PNG)

### 4.4. Copias de seguridad

Lista de copias de seguridad (por el momento no hay ninguna acción disponible).

![Vista de copias de seguridad](capture/backup.PNG)

### 4.5. Configuración

Lista de configuraciones del servidor de Minecraft y del panel (por el momento no hay ninguna acción disponible).

![Vista de configuración](capture/config.PNG)
