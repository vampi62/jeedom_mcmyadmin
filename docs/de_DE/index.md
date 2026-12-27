# mcmyadmin-Plugin

Mit diesem Plugin lässt sich ein Minecraft-Server über das mcmyadmin-Panel verbinden.

Das mcmyadmin-Panel ist für 10 Spieler kostenlos und kann auf der offiziellen Website heruntergeladen werden: https://mcmyadmin.com/. Es gibt auch ein Image auf DockerHub: tekgator/docker-mcmyadmin:latest

Das Plugin ermöglicht es Jeedom, grundlegende Aktionen auszuführen, wie zum Beispiel:
- Das Starten, Beenden oder Neustarten des Servers.
- Die Meldungs- oder Befehlszeile in der Serverkonsole.
- Die Liste der angemeldeten Benutzer, die neuesten Chat-Nachrichten und die Serverkonfiguration.

## 1. Konfiguration

Auf dieser Seite können Sie festlegen, wie viele Chat-Nachrichten von jedem Server abgerufen werden sollen.

![Einrichtung des Plugins](capture/configplugin.PNG)

## 2. Einrichtung des Kontos bei mcmyadmin

Erstellen Sie ein Konto auf dem mcmyadmin-Server. (Dieses Konto darf ausschließlich für die Kommunikation mit Jeedom verwendet werden.) Gehen Sie dazu auf „Konfiguration“ > „Benutzeranmeldung“. Das Konto muss mindestens über die in der Abbildung unten ausgewählten Rechte verfügen.

![Rechte für mcmyadmin](capture/droitsmcmyadmin.PNG)

## 3. Serverkonfiguration auf Jeedom

Geben Sie Ihre Anmeldedaten ein:
- IP-Adresse oder Domainname, wenn sich der Server außerhalb des Jeedom-Netzwerks befindet
- Server-Port
- Benutzername bei mcmyadmin
- Benutzerpasswort für mcmyadmin
- Auswahl zwischen HTTP und HTTPS

![Objektkonfiguration](capture/configobjet.PNG)

## 4. Widget

Im Dashboard befinden sich unten auf der Kachel Ihres Objekts mehrere anklickbare Symbole, mit denen Sie zwischen den Ansichten der Kachel wechseln können (Menü, Spieler, Chat, Backup, Konfiguration).

### 4.1. Menü

Im Menü (Standardseite) können Sie auf die Serverbefehle und weitere allgemeine Informationen zugreifen.

![Menüansicht](capture/menu.PNG)

### 4.2. Spieler

Die Liste der verbundenen Spieler mit der Möglichkeit, sie vom Server zu entfernen.

![Spielerübersicht](capture/joueurs.PNG)

### 4.3. Chat

Verfassen Sie Nachrichten im Chat oder verwenden Sie „/“ am Anfang, um einen Befehl an die Konsole zu senden.

![Chat-Ansicht](capture/chat.PNG)

### 4.4. Backups

Liste der Sicherungen (derzeit sind keine Aktionen verfügbar).

![Übersicht „Backups“](capture/backup.PNG)

### 4.5. Konfiguration

Liste der Konfigurationen für den Minecraft-Server und das Panel (derzeit sind keine Aktionen verfügbar).

![Konfigurationsansicht](capture/config.PNG)
