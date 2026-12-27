# Plugin mcmyadmin

Questo plugin consente di collegare un server Minecraft utilizzando il pannello mcmyadmin.

Il pannello mcmyadmin è gratuito per 10 giocatori e può essere scaricato dal sito ufficiale: https://mcmyadmin.com/. È disponibile anche un'immagine su DockerHub: tekgator/docker-mcmyadmin:latest

Il plugin consente a Jeedom di eseguire azioni di base quali:
- Avvio, arresto o riavvio del server.
- La postazione di messaggistica o di comando nella console del server.
- L'elenco degli utenti connessi, gli ultimi messaggi della chat e la configurazione del server.

## 1. Configurazione

In questa pagina è possibile scegliere il numero di messaggi della chat da recuperare da ciascun server.

![Configurazione del plugin](capture/configplugin.PNG)

## 2. Configurazione dell'account su mcmyadmin

Crea un account sul server mcmyadmin. (Questo account deve essere utilizzato esclusivamente per la comunicazione con Jeedom). Per farlo, vai su Configurazione > Utenti di accesso. L'account deve disporre almeno dei diritti selezionati nell'immagine qui sotto.

![Diritti mcmyadmin](capture/droitsmcmyadmin.PNG)

## 3. Configurazione del server su Jeedom

Inserisci i dati di accesso:
- IP o nome di dominio se il server si trova al di fuori della rete Jeedom
- Porta del server
- nome utente su mcmyadmin
- Password utente su mcmyadmin
- Selezione HTTP o HTTPS

![Configurazione dell'oggetto](capture/configobjet.PNG)

## 4. Widget

Nella dashboard, nella parte inferiore del riquadro del tuo oggetto, sono presenti diverse icone cliccabili che consentono di navigare tra le diverse visualizzazioni del riquadro (menu, giocatori, chat, backup, configurazione).

### 4.1. Menu

Nel menu (pagina predefinita) è possibile accedere ai comandi del server e ad altre informazioni generali.

![Visualizza menu](capture/menu.PNG)

### 4.2. Attori

L'elenco dei giocatori connessi con la possibilità di espellerli dal server.

![Panoramica giocatori](capture/joueurs.PNG)

### 4.3. Chat

Pubblica messaggi nella chat oppure usa "/" all'inizio per inviare un comando nella console.

![Vista Chat](capture/chat.PNG)

### 4.4. Backup

Elenco dei backup (al momento non sono disponibili azioni).

![Visualizza backup](capture/backup.PNG)

### 4.5. Configurazione

Elenco delle configurazioni del server Minecraft e del pannello di controllo (al momento non sono disponibili azioni).

![Schermata Configurazione](capture/config.PNG)
