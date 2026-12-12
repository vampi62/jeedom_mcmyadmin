# Registro delle modifiche del plugin mcmyadmin

>**IMPORTANTE**
>
>Se non sono presenti informazioni sull'aggiornamento, significa che si tratta esclusivamente di un aggiornamento della documentazione, della traduzione o del testo.

# 08/12/2026 (beta)
- widget ricostruito sul modello del plugin Snapmaker: template `mcmyadmin.html` e componenti (base, lettori, chat, salvataggi, configurazione, barra di navigazione); tutti i valori si aggiornano in tempo reale
- traduzioni: tutti i testi passano attraverso il meccanismo di Jeedom; lo stato del server è stato registrato con le relative parentesi graffe `{{ }}` e non era mai stato tradotto
- comandi descritti in `core/config/commands.json` ; i nuovi dispositivi hanno nomi dei comandi in francese, tradotti (i nomi dei comandi esistenti non cambiano)
- conferma prima dell'arresto, dell'arresto forzato del server e dell'espulsione di un giocatore; invio di un messaggio nella chat premendo il tasto Invio
- la sezione "errore" viene visualizzata solo se McMyAdmin segnala un errore
- le tabelle (giocatori, chat, configurazione) visualizzano i valori come testo: non è più possibile l'iniezione di codice HTML
- la password non compare più nei log di debug
- eliminazione del file `core/template/dashboard/mcmyadmin.css`, che non era caricato da nessuna parte

# 01/09/2024
- eliminazione degli ultimi comandi jQuery e sostituzione con comandi JavaScript
- traduzione automatica disponibile in 6 lingue (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
eliminazione dei comandi jQuery e sostituzione con comandi JavaScript

# 26/03/2023
pubblicazione del plugin
