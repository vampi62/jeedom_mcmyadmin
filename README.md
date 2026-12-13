# jeedom_mcmyadmin

## Description

Plugin Jeedom pour connecter un serveur Minecraft géré par le panel [McMyAdmin](https://mcmyadmin.com/) à Jeedom.

Il permet de :

- suivre l'état du serveur (statut, joueurs, CPU, RAM, versions, échec éventuel) ;
- démarrer, redémarrer, recharger, mettre en veille, arrêter ou forcer l'arrêt du serveur ;
- lire le tchat, envoyer un message ou une commande console ;
- voir les joueurs connectés et les expulser ;
- consulter la liste des sauvegardes et la configuration du serveur.

Documentation : [Français](docs/fr_FR/index.md) · [English](docs/en_US/index.md) · [Español](docs/es_ES/index.md) · [Deutsch](docs/de_DE/index.md) · [Italiano](docs/it_IT/index.md) · [Português](docs/pt_PT/index.md)

Nouveautés : [changelog](docs/fr_FR/changelog.md)

## Prérequis

- Jeedom 4.2.0 ou plus récent ;
- un serveur McMyAdmin accessible depuis Jeedom (image Docker possible : `tekgator/docker-mcmyadmin`) ;
- un compte McMyAdmin dédié à Jeedom, avec les droits indiqués dans la [documentation](docs/fr_FR/index.md#2-configuration-du-compte-sur-mcmyadmin).

## Configuration

Dans la configuration du plugin, choisissez le nombre de lignes du tchat à afficher (5, 10, 15 ou 20).

Pour chaque équipement (un équipement par serveur), renseignez :

| Champ | Description | Valeur utilisée si le champ n'existe pas |
| :------ | :------------ | :------------- |
| Adresse du serveur | IP ou nom de domaine | `localhost` |
| Port du serveur | port de l'interface web de McMyAdmin | `8080` |
| Nom d'utilisateur | compte McMyAdmin dédié à Jeedom | `admin` |
| Mot de passe | mot de passe de ce compte (chiffré dans Jeedom) | `admin` |
| Protocole | `http` ou `https` | `http` |

Les données sont actualisées toutes les minutes.

## Widget

La tuile du dashboard comporte cinq vues, accessibles par les icônes en bas :

| Vue | Contenu |
| :---- | :-------- |
| Menu | statut, boutons de commande, versions, ressources, fonctionnement, échec, communication avec le serveur |
| Joueurs | joueurs connectés (nom, IP, date de connexion) avec un bouton d'expulsion |
| Tchat | derniers messages et envoi (touche Entrée) ; un message commençant par `/` est exécuté dans la console |
| Sauvegardes | nom, date et taille (consultation seule) |
| Configuration | paramètres renvoyés par McMyAdmin (consultation seule) |

- Les valeurs se mettent à jour en direct.
- Les boutons proposés dépendent du statut du serveur.
- Une confirmation est demandée avant d'arrêter, de forcer l'arrêt ou d'expulser un joueur.
- Ce widget concerne le dashboard ; la version mobile utilise le rendu standard de Jeedom.

## Commandes de l'équipement

Les commandes sont décrites dans [core/config/commands.json](core/config/commands.json). Celles qui manquent sont créées à la sauvegarde de l'équipement.

### Informations

| logicalId | Nom |
| :---------- | :---- |
| `state` | Statut (code) |
| `state_text` | Statut (texte) |
| `failed` | Échec |
| `failmsg` | Message d'échec |
| `users` | Joueurs connectés |
| `usermax` | Joueurs maximum |
| `userlist` | Liste des joueurs (JSON) |
| `cpuusage` | Charge CPU (%) |
| `ram` | RAM utilisée (Mo) |
| `rammax` | RAM maximum (Mo) |
| `starttime` | Démarré depuis |
| `time` | Heure du serveur |
| `backend` | Version McMyAdmin |
| `mc` | Version Minecraft |
| `chat` | Messages du tchat (JSON) |
| `chatoffset` | Position du tchat (masquée) |
| `backuplist` | Liste des sauvegardes (JSON) |
| `configlist` | Configuration du serveur (JSON) |

### Actions

| logicalId | Nom |
| :---------- | :---- |
| `refresh` | Rafraîchir (statut, puis versions, sauvegardes, configuration et tchat) |
| `refresh_chat` | Rafraîchir le tchat |
| `refresh_version` | Rafraîchir les versions |
| `refresh_config` | Rafraîchir la configuration |
| `refresh_backuplist` | Rafraîchir les sauvegardes |
| `startserver` | Démarrer |
| `stopserver` | Arrêter |
| `restartserver` | Redémarrer |
| `sleepserver` | Mettre en veille |
| `reload` | Recharger |
| `killserver` | Tuer |
| `sendchat` | Envoyer un message |

## API McMyAdmin

Un appel à l'API se fait de la manière ci-dessous :

```text
http(s)://<ip_ou_dns>:<port_interface_admin>/data.json?req=<requete>&<arguments_de_la_requete>&MCMASESSIONID=<session>
```

La commande `login` renvoie un `MCMASESSIONID`, à fournir à toutes les autres commandes. Elle attend les arguments `Username`, `Password` et `Token` (laissé vide par le plugin).

| req | arguments | pris en charge par le plugin |
| :---- | :---------- | :----------------------------: |
| login | Username(str), Password(str), Token(str) | X |
| logout | na | |
| gettokenauth | username(str) | |
| getstatus | na | X |
| getversions | na | X |
| getchat | since(int) | X |
| sendchat | message(str) | X |
| getbackuplist | na | X |
| getbackupstatus | na | |
| getfullconfig | na | X |
| getconfig | key(str) | |
| setconfig | key(str), value(str) | |
| startserver | na | X |
| stopserver | na | X |
| restartserver | na | X |
| sleepserver | na | X |
| reload | na | X |
| killserver | na | X |
| updatemc | na | |
| updatemcma | na | |
| getupdatestatus | na | |
| getdeletestatus | na | |
| getrestorestatus | na | |
| getserverinfo | na | |
| getproviderinfo | na | |
| getplugins | na | |
| getExtensions | na | |
| gettip | na | |
| dodiagnostics | na | |

## Développement

| Chemin | Rôle |
| :------- | :----- |
| `core/class/mcmyadmin.class.php` | appels à l'API, commandes, rendu du widget |
| `core/config/commands.json` | définition des commandes |
| `core/template/dashboard/mcmyadmin.html` | template du widget (vue Menu) |
| `core/template/dashboard/parts/` | fragments : socle (`core`), joueurs, tchat, sauvegardes, configuration, barre de navigation |
| `desktop/` | page de gestion des équipements |
| `plugin_info/` | métadonnées, configuration et installation du plugin |

Le français est la langue source. Le workflow [translations.yml](.github/workflows/translations.yml) traduit automatiquement les textes du code et la documentation en anglais, espagnol, allemand, italien et portugais.
