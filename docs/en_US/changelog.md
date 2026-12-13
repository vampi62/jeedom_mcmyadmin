# mcmyadmin plugin changelog

>**IMPORTANT**
>
>If there is no information about the update, it means that the update only involves documentation, translations, or text.

# 12/08/2026 (beta)
- widget rebuilt based on the Snapmaker plugin model: template `mcmyadmin.html` and components (home screen, players, chat, saves, settings, navigation bar); all values update in real time
- translations: all text goes through the Jeedom mechanism; the server status was recorded with its curly braces `{{ }}` and was never translated
- commands described in `core/config/commands.json` ; new devices have command names in French, which have been translated (the names of existing commands remain unchanged)
- Confirmation before shutting down, forcing the server to shut down, or kicking a player; sending a chat message by pressing the Enter key
- "Failure" section displayed only if McMyAdmin reports a failure
- The tables (players, chat, settings) display values as text: HTML injection is no longer possible
- The password no longer appears in the debug logs
- deleting the file `core/template/dashboard/mcmyadmin.css`, which wasn't loaded anywhere

# 01/09/2024
- Remove the latest jQuery commands and replace them with JavaScript commands
- automatic translation available in 6 languages (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
Removing jQuery commands and replacing them with JavaScript commands

# 26/03/2023
plugin release
