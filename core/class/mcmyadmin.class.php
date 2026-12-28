<?php
/* This file is part of Jeedom.
*
* Jeedom is free software: you can redistribute it and/or modify
* it under the terms of the GNU General Public License as published by
* the Free Software Foundation, either version 2 of the License, or
* (at your option) any later version.
*
* Jeedom is distributed in the hope that it will be useful,
* but WITHOUT ANY WARRANTY; without even the implied warranty of
* MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
* GNU General Public License for more details.
*
* You should have received a copy of the GNU General Public License
* along with Jeedom. If not, see <http://www.gnu.org/licenses/>.
*/

/* * ***************************Includes********************************* */
require_once __DIR__  . '/../../../../core/php/core.inc.php';

class mcmyadmin extends eqLogic {
  /*     * *************************Attributs****************************** */

  /** @var array|null définitions des commandes (cache) */
  private static $_commandDefinitions = null;

  /*     * ***********************Methode static*************************** */

  /** Fonction exécutée automatiquement toutes les minutes par Jeedom */
  public static function cron() {
    foreach (self::byType(__CLASS__, true) as $eqLogic) {
      $cmd = $eqLogic->getCmd('action', 'refresh');
      if (!is_object($cmd)) {
        continue;
      }
      try {
        $cmd->execCmd();
      } catch (Exception $e) {
        log::add(__CLASS__, 'error', $eqLogic->getHumanName() . ' : ' . $e->getMessage());
      }
    }
  }

  /**
   * Commandes de l'équipement, lues dans core/config/commands.json et indexées par logicalId.
   * Les noms y sont écrits {{ainsi}} : le workflow de traduction les extrait sous la clé
   * du fichier JSON, et ils sont traduits ici avec cette même clé.
   *
   * @return array logicalId => définition (nom traduit)
   */
  public static function getCommandDefinitions() {
    if (self::$_commandDefinitions === null) {
      self::$_commandDefinitions = array();
      $file = __DIR__ . '/../config/commands.json';
      $config = json_decode(file_get_contents($file), true);
      if (!is_array($config) || !isset($config['commands'])) {
        log::add(__CLASS__, 'error', __('Définition des commandes invalide :', __FILE__) . ' ' . $file);
        return self::$_commandDefinitions;
      }
      foreach ($config['commands'] as $command) {
        $command['name'] = translate::exec($command['name'], 'plugins/' . __CLASS__ . '/core/config/commands.json');
        self::$_commandDefinitions[$command['logicalId']] = $command;
      }
    }
    return self::$_commandDefinitions;
  }

  /*     * *********************Méthodes d'instance************************* */

  // Fonction exécutée automatiquement avant la création de l'équipement
  public function preInsert() {
    $this->setDisplay('height', '402px');
    $this->setDisplay('width', '458px');
    $this->setIsEnable(1);
    $this->setIsVisible(1);
  }

  // Fonction exécutée automatiquement après la sauvegarde (création ou mise à jour) de l'équipement
  public function postSave() {
    $this->createCommands();
  }

  /**
   * Crée les commandes manquantes et met à jour type / sous-type des existantes.
   * Le nom, la visibilité, l'unité et l'affichage ne sont fixés qu'à la création :
   * les choix de l'utilisateur sont ensuite conservés.
   */
  public function createCommands() {
    $order = count($this->getCmd());
    foreach (self::getCommandDefinitions() as $logicalId => $definition) {
      $cmd = $this->getCmd(null, $logicalId);
      if (!is_object($cmd)) {
        $cmd = new mcmyadminCmd();
        $cmd->setEqLogic_id($this->getId());
        $cmd->setLogicalId($logicalId);
        $name = $definition['name'];
        if (is_object(cmd::byEqLogicIdCmdName($this->getId(), $name))) {
          $name .= ' (' . $logicalId . ')';
        }
        $cmd->setName($name);
        $cmd->setOrder($order++);
        $cmd->setIsVisible((isset($definition['visible']) && !$definition['visible']) ? 0 : 1);
        if (isset($definition['unit'])) {
          $cmd->setUnite($definition['unit']);
        }
        if (isset($definition['display']) && is_array($definition['display'])) {
          foreach ($definition['display'] as $key => $value) {
            $cmd->setDisplay($key, $value);
          }
        }
      }
      $cmd->setType($definition['type']);
      $cmd->setSubType($definition['subType']);
      $cmd->setGeneric_type($definition['type'] == 'info' ? 'GENERIC_INFO' : 'GENERIC_ACTION');
      $cmd->save();
    }
  }

  /*
  * Permet de crypter/décrypter automatiquement des champs de configuration des équipements
  * Exemple avec le champ "Mot de passe" (password)
  */
  public function decrypt() {
    $this->setConfiguration('password', utils::decrypt($this->getConfiguration('password')));
  }
  public function encrypt() {
    $this->setConfiguration('password', utils::encrypt($this->getConfiguration('password')));
  }

  /*     * **********************API McMyAdmin*************************** */

  public function getmcstatus($url = "") {
    return $this->request($url . "&req=getstatus");
  }
  public function getmcversion($url = "") {
    return $this->request($url . "&req=getversions");
  }
  public function getfullconfig($url = "") {
    return $this->request($url . "&req=getfullconfig");
  }
  public function getbackuplist($url = "") {
    return $this->request($url . "&req=getbackuplist");
  }
  public function getChat($url = "", $since = 0) {
    if ($since >= 0) {
      return $this->request($url . "&req=getchat&since=" . $since);
    }
    return array();
  }
  public function sendChat($url, $message) {
    if ($message) {
      return $this->request($url . "&req=sendchat&message=" . urlencode($message));
    }
    return array();
  }

  public function login($url) {
    return $this->request($url . "&req=login" . "&Token=");
  }

  /**
   * Appel de l'API McMyAdmin.
   * @return array réponse décodée (tableau vide si le serveur ne répond pas)
   */
  public function request($url = "") {
    $request_http = new com_http($url);
    $request_http->setNoReportError(true);
    $request_http->setHeader(array('Content-type: application/json', 'Accept: application/json'));
    $result = $request_http->exec();
    // le mot de passe est passé dans l'URL : il n'apparaît pas dans les logs
    log::add(__CLASS__, 'debug', preg_replace('/([?&]Password=)[^&]*/', '$1***', $url));
    if ($result == "") {
      return array();
    }
    log::add(__CLASS__, 'debug', $result);
    $decoded = json_decode($result, true);
    return is_array($decoded) ? $decoded : array();
  }

  /*     * **********************Widget*************************** */

  /**
   * Charge le template du widget et y insère les fragments
   * (#part:nom# => core/template/<version>/parts/nom.html), chacun traduit
   * avec son propre chemin.
   */
  private static function loadWidgetTemplate($_version, $_name) {
    $html = getTemplate('core', $_version, $_name, __CLASS__);
    if ($html == '') {
      return '';
    }
    $html = translate::exec($html, 'plugins/' . __CLASS__ . '/core/template/' . $_version . '/' . $_name . '.html');
    return preg_replace_callback('/#part:([a-z0-9_]+)#/', function ($_matches) use ($_version) {
      $file = __DIR__ . '/../template/' . $_version . '/parts/' . $_matches[1] . '.html';
      if (!file_exists($file)) {
        return '';
      }
      return translate::exec(file_get_contents($file), 'plugins/' . __CLASS__ . '/core/template/' . $_version . '/parts/' . $_matches[1] . '.html');
    }, $html);
  }

  /** Données injectées dans le widget (commandes et valeurs, état de la communication). */
  public function getWidgetData() {
    $cmds = array();
    foreach ($this->getCmd() as $cmd) {
      if ($cmd->getLogicalId() == '') {
        continue;
      }
      $entry = array('id' => $cmd->getId(), 'type' => $cmd->getType());
      if ($cmd->getType() == 'info') {
        $entry['value'] = $cmd->execCmd();
        $entry['collectDate'] = $cmd->getCollectDate();
      }
      $cmds[$cmd->getLogicalId()] = $entry;
    }
    return array(
      'eqId' => $this->getId(),
      'cmds' => $cmds,
      'communication' => array(
        'last' => $this->getStatus('lastCommunication', ''),
        'tries' => intval($this->getStatus('numberTryWithoutSuccess', 0)),
      ),
    );
  }

  /**
   * Adresse du contrôleur JS du widget, servi par le core comme les autres JS de plugin.
   * L'empreinte du fichier dans l'adresse renouvelle le cache du navigateur après une mise à jour.
   */
  private static function getWidgetScriptUrl($_version) {
    $file = 'plugins/' . __CLASS__ . '/core/template/' . $_version . '/' . __CLASS__ . '.js';
    $path = __DIR__ . '/../template/' . $_version . '/' . __CLASS__ . '.js';
    if (!file_exists($path)) {
      return '';
    }
    return 'core/php/getResource.php?file=' . $file . '&md5=' . md5_file($path) . '&lang=' . translate::getLanguage();
  }

  public function toHtml($_version = 'dashboard') {
    $replace = $this->preToHtml($_version);
    if (!is_array($replace)) {
      return $replace;
    }
    $version = jeedom::versionAlias($_version);
    // template vide (version mobile...) : template_replace bascule sur le rendu standard du core
    $template = self::loadWidgetTemplate($version, 'mcmyadmin');
    $replace['#eqLogic_class#'] = 'eqLogic_layout_default';
    $replace['#mc_js#'] = self::getWidgetScriptUrl($version);
    // en dernier : le contenu des données n'est plus modifié par les autres remplacements
    $replace['#mc_data#'] = htmlspecialchars(json_encode($this->getWidgetData(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES, 'UTF-8');
    return $this->postToHtml($_version, template_replace($replace, $template));
  }
}

class mcmyadminCmd extends cmd {
  /*     * *********************Methode d'instance************************* */

  /** Libellé du statut renvoyé par McMyAdmin. */
  public static function getStateText($_state) {
    switch ((string) $_state) {
      case '0':
        return __('arrêté', __FILE__);
      case '10':
        return __('démarrage', __FILE__);
      case '20':
        return __('démarré', __FILE__);
      case '30':
        return __('arrêt', __FILE__);
      case '40':
        return __('redémarrage', __FILE__);
      case '50':
        return __('mise à jour', __FILE__);
      default:
        return __('inconnu', __FILE__);
    }
  }

  // Exécution d'une commande
  public function execute($_options = array()) {
    /** @var mcmyadmin $eqlogic */
    $eqlogic = $this->getEqLogic();
    $adresse = $eqlogic->getConfiguration("adresse", "localhost");
    $port = $eqlogic->getConfiguration("port", "8080");
    $utilisateur = $eqlogic->getConfiguration("utilisateur", "admin");
    $password = $eqlogic->getConfiguration("password", "admin");
    $protocol = $eqlogic->getConfiguration("protocol", "http");

    $cmd = $eqlogic->getCmd(null, 'chatoffset');
    if (is_object($cmd)) {
      $chatoffset = intval($cmd->execCmd());
    } else {
      $chatoffset = 0;
    }
    $args = array();
    $args['Username'] = $utilisateur;
    $args['Password'] = $password;
    $param = http_build_query($args);
    $url = $protocol . '://' . $adresse . ':' . $port . '/data.json?' . $param;
    $MCMASESSIONID = "";
    if (isset($_options['MCMASESSIONID'])) {
      $MCMASESSIONID = $_options['MCMASESSIONID'];
    } else {
      $resultLogin = $eqlogic->login($url); // login si pas de token
      if (empty($resultLogin) || !isset($resultLogin["status"]) || $resultLogin["status"] == "500") {
        $eqlogic->checkAndUpdateCmd('state', "-1");
        $eqlogic->checkAndUpdateCmd('state_text', __('hors ligne', __FILE__));
        $eqlogic->checkAndUpdateCmd('users', 0);
        $eqlogic->checkAndUpdateCmd('userlist', "");
        $eqlogic->checkAndUpdateCmd('ram', 0);
        $eqlogic->checkAndUpdateCmd('starttime', __('inconnu', __FILE__));
        $eqlogic->checkAndUpdateCmd('cpuusage', 0);
        $eqlogic->checkAndUpdateCmd('chat', "");
        $eqlogic->checkAndUpdateCmd('failed', "");
        $eqlogic->checkAndUpdateCmd('failmsg', "");
        return false;
      }
      if ($resultLogin["status"] == "403" || $resultLogin["status"] == "429") {
        $eqlogic->checkAndUpdateCmd('state', "-1");
        $eqlogic->checkAndUpdateCmd('state_text', __('identifiants incorrects', __FILE__));
        return false;
      }
      $MCMASESSIONID = $resultLogin["MCMASESSIONID"] ?? "";
      if ($MCMASESSIONID == "") {
        $eqlogic->checkAndUpdateCmd('state', "-1");
        $eqlogic->checkAndUpdateCmd('state_text', __('erreur de connexion', __FILE__));
        return false;
      }
    }
    switch ($this->getLogicalId()) { //vérifie le logicalid de la commande
      default:
        $info = $eqlogic->request($url . "&MCMASESSIONID=" . $MCMASESSIONID . "&req=" . $this->getLogicalId());
        if (($info['status'] ?? 0) != 200) {
          break;
        }
        sleep(5); // on attend 5 secondes pour laisser le temps au serveur de traiter la commande
      //break; // pas de break pour executer refresh
      case 'refresh':
        $info = $eqlogic->getmcStatus($url . "&MCMASESSIONID=" . $MCMASESSIONID);
        if (($info['status'] ?? 0) != 200) {
          break;
        }
        $playerList = array();
        if (isset($info['userinfo']) && is_array($info['userinfo']) && count($info['userinfo']) > 0) {
          $eqlogic->checkAndUpdateCmd('users', count($info['userinfo']));
          foreach ($info['userinfo'] as $values) {
            $playerList[] = ['name' => $values['Name'], 'ip' => $values['IP'], 'time' => date("Y-m-d H:i:s", substr($values['ConnectTime'], 6, -5))];
          }
          $playerList = json_encode($playerList);
        } else {
          $eqlogic->checkAndUpdateCmd('users', 0);
          $playerList = "";
        }
        $eqlogic->checkAndUpdateCmd('state', $info['state']);
        $eqlogic->checkAndUpdateCmd('state_text', self::getStateText($info['state']));
        $eqlogic->checkAndUpdateCmd('failed', $info['failed']);
        $eqlogic->checkAndUpdateCmd('failmsg', $info['failmsg']);
        $eqlogic->checkAndUpdateCmd('usermax', $info['maxusers']);
        $eqlogic->checkAndUpdateCmd('userlist', $playerList);
        $eqlogic->checkAndUpdateCmd('time', $info['time']);
        $eqlogic->checkAndUpdateCmd('ram', $info['ram']);
        $eqlogic->checkAndUpdateCmd('rammax', $info['maxram']);
        $eqlogic->checkAndUpdateCmd('starttime', $info['starttime']);
        $eqlogic->checkAndUpdateCmd('cpuusage', $info['cpuusage']);
        foreach (array('refresh_version', 'refresh_backuplist', 'refresh_config', 'refresh_chat') as $logicalId) {
          $cmd = $eqlogic->getCmd(null, $logicalId);
          if (is_object($cmd)) {
            $cmd->execCmd(['MCMASESSIONID' => $MCMASESSIONID]);
          }
        }
        break;
      case 'refresh_version':
        $info = $eqlogic->getmcVersion($url . "&MCMASESSIONID=" . $MCMASESSIONID);
        $status = $info['status'] ?? 0;
        if ($status != 200 && $status != 500) { // 500 = ?bug api mais retour data
          break;
        }
        $eqlogic->checkAndUpdateCmd('backend', $info['backend'] ?? '');
        $eqlogic->checkAndUpdateCmd('mc', $info['mc'] ?? '');
        break;
      case 'refresh_backuplist': // exec commande si refresh_chat ou refresh
        $info = $eqlogic->getbackuplist($url . "&MCMASESSIONID=" . $MCMASESSIONID);
        if (($info['status'] ?? 0) != 200) {
          break;
        }
        $backupList = array();
        if (isset($info['backuplist']) && is_array($info['backuplist']) && count($info['backuplist']) > 0) {
          foreach ($info['backuplist'] as $values) {
            $backupList[] = ['name' => $values['Name'], 'date' => date("Y-m-d H:i:s", substr($values['Date'], 6, -5)), 'size' => $values['Size']];
          }
          $backupList = json_encode($backupList);
        } else {
          $backupList = "";
        }
        $eqlogic->checkAndUpdateCmd('backuplist', $backupList);
        break;
      case 'refresh_config': // exec commande si refresh_chat ou refresh
        $info = $eqlogic->getfullconfig($url . "&MCMASESSIONID=" . $MCMASESSIONID);
        if (($info['status'] ?? 0) != 200) {
          break;
        }
        $configList = array();
        if (isset($info['settings']) && is_array($info['settings']) && count($info['settings']) > 0) {
          foreach ($info['settings'] as $name => $value) {
            $configList[] = ['name' => $name, 'value' => $value];
          }
          $configList = json_encode($configList);
        } else {
          $configList = "";
        }
        $eqlogic->checkAndUpdateCmd('configlist', $configList);
        break;
      case 'refresh_chat': // exec commande si refresh_chat ou refresh
        $info = $eqlogic->getChat($url . "&MCMASESSIONID=" . $MCMASESSIONID, $chatoffset);
        if (($info['status'] ?? 0) != 200) {
          break;
        }
        $chatList = array();
        if (isset($info['chatdata']) && is_array($info['chatdata']) && count($info['chatdata']) > 0) {
          $nbr_chat_impr = 0;
          $nbr_ligne_max = config::byKey('nbrchatlineshow', 'mcmyadmin');
          foreach (array_reverse($info['chatdata']) as $values) { // reverse pour afficher les derniers messages en premier
            if ($values['isChat']) {
              $chatList[] = ['user' => $values['user'], 'message' => $values['message'], 'time' => date("Y-m-d H:i:s", substr($values['time'], 6, -5))];
              $nbr_chat_impr++;
              if ($nbr_chat_impr >= $nbr_ligne_max) {
                $eqlogic->checkAndUpdateCmd("chatoffset", intval($values["timestamp"] - 1));
                break;
              }
            }
          }
          $chatList = array_reverse($chatList);
          if ($nbr_chat_impr < $nbr_ligne_max) {
            $eqlogic->checkAndUpdateCmd("chatoffset", 0);
          }
        }
        $chatList = json_encode($chatList);
        $eqlogic->checkAndUpdateCmd('chat', $chatList);
        if (intval($info["timestamp"] ?? 0) < $chatoffset) {
          $eqlogic->checkAndUpdateCmd("chatoffset", 0);
          $cmd = $eqlogic->getCmd(null, 'refresh_chat');
          if (is_object($cmd)) {
            $cmd->execCmd(['MCMASESSIONID' => $MCMASESSIONID]);
          }
        }
        break;
      case 'sendchat':
        $eqlogic->sendChat($url . "&MCMASESSIONID=" . $MCMASESSIONID, $_options['message'] ?? '');
        sleep(1); // on attend 1 seconde pour laisser le temps au serveur de traiter la commande
        $cmd = $eqlogic->getCmd(null, 'refresh_chat');
        if (is_object($cmd)) {
          $cmd->execCmd(['MCMASESSIONID' => $MCMASESSIONID]);
        }
        break;
    }
  }
}
