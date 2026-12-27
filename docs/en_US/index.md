# mcmyadmin plugin

This plugin allows you to connect to a Minecraft server using the mcmyadmin panel.

The mcmyadmin panel is free for up to 10 players and can be downloaded from the official website: https://mcmyadmin.com/. There is also an image on Docker Hub: tekgator/docker-mcmyadmin:latest

The plugin allows Jeedom to perform basic actions such as:
- Starting, stopping, or restarting the server.
- The message or command field in the server console.
- The list of logged-in users, the latest chat messages, and the server configuration.

## 1. Setup

On this page, you can choose the number of chat messages to retrieve from each server.

![Plugin Configuration](capture/configplugin.PNG)

## 2. Setting up your account on mcmyadmin

Create an account on the mcmyadmin server. (This account should be used solely for communication with Jeedom.) To do this, go to Configuration > Login Users. The account must have at least the permissions selected in the image below.

![mcmyadmin Permissions](capture/droitsmcmyadmin.PNG)

## 3. Server Configuration on Jeedom

Enter your login information:
- IP address or domain name if the server is located outside the Jeedom network
- Server port
- user's username on mcmyadmin
- User password on mcmyadmin
- Select HTTP or HTTPS

![Object Configuration](capture/configobjet.PNG)

## 4. Widget

In the dashboard, at the bottom of your device's tile, there are several clickable icons that let you navigate between the tile's views (menu, players, chat, backup, settings).

### 4.1. Menu

From the menu (default page), you can access server commands and other general information.

![Menu View](capture/menu.PNG)

### 4.2. Key Players

A list of connected players, with the option to kick them from the server.

![Player View](capture/joueurs.PNG)

### 4.3. Chat

Post messages in the chat or use "/" at the beginning to send a command in the console.

![Chat View](capture/chat.PNG)

### 4.4. Backups

List of backups (no actions available at this time).

![View Backups](capture/backup.PNG)

### 4.5. Configuration

List of Minecraft server and control panel configurations (no actions available at this time).

![Config View](capture/config.PNG)
