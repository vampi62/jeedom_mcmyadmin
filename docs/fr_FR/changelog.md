# Changelog plugin mcmyadmin

>**IMPORTANT**
>
>S'il n'y a pas d'information sur la mise à jour, c'est que celle-ci concerne uniquement de la mise à jour de documentation, de traduction ou de texte.

# 08/12/2026 (beta)
- widget reconstruit sur le modèle du plugin snapmaker : template `mcmyadmin.html` et fragments (socle, joueurs, tchat, sauvegardes, configuration, barre de navigation) ; toutes les valeurs se mettent à jour en direct
- traductions : tous les textes passent par le mécanisme de Jeedom ; le statut du serveur était enregistré avec ses accolades `{{ }}` et n'était jamais traduit
- commandes décrites dans `core/config/commands.json` ; les nouveaux équipements ont des noms de commandes en français, traduits (les noms des commandes existantes ne changent pas)
- confirmation avant l'arrêt, l'arrêt forcé du serveur et l'expulsion d'un joueur ; envoi d'un message du tchat avec la touche Entrée
- section "échec" affichée seulement si McMyAdmin signale un échec
- les tableaux (joueurs, tchat, configuration) affichent les valeurs comme du texte : plus d'injection HTML possible
- le mot de passe n'apparaît plus dans les logs debug
- suppression du fichier `core/template/dashboard/mcmyadmin.css`, qui n'était chargé nulle part

# 01/09/2024
- suppression des dernières commandes jquery remplacer par des commandes javascript
- traduction automatique 6 langues disponible (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
suppression des commandes jquery et remplacement par des commandes javascript

# 26/03/2023
publication du plugin