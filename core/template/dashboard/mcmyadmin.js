/* Contrôleur du widget McMyAdmin.
 *
 * Fichier statique : chargé une seule fois par page (voir la fin de mcmyadmin.html) et mis en
 * cache par le navigateur. Il initialise chaque widget présent dans la page qui ne l'est pas
 * encore. Le balisage et les styles de chaque onglet sont dans parts/.
 *
 * JavaScript natif uniquement : doit fonctionner sans jQuery ni Bootstrap.
 */
(function () {
	'use strict';

	if (window.mcmyadminWidget) {
		window.mcmyadminWidget.init();
		return;
	}

	/* Widgets affichés, indexés par data-eqLogic_uid */
	var widgets = {};
	var TRUE_VALUES = ['1', 'true', 'on', 'yes'];

	function find(uid) {
		return document.querySelector('.mcmyadmin-widget[data-eqLogic_uid="' + uid + '"]');
	}

	/* Une seule fonction pour toutes les commandes et tous les affichages : le core ne l'abonne
	   qu'une fois par commande, même après de nombreux ré-affichages */
	function dispatch(_options) {
		Object.keys(widgets).forEach(function (uid) {
			var mc = widgets[uid];
			var logicalId = mc.logicalIds[_options.cmd_id];
			if (logicalId && mc.root()) {
				mc.set(logicalId, _options.display_value, _options);
			}
		});
	}

	/* ====================================================================== Socle */
	function createWidget(element) {
		var uid = element.getAttribute('data-eqLogic_uid');
		var data = {};
		try {
			data = JSON.parse(element.querySelector('.mc-data').getAttribute('data-json'));
		} catch (error) {
			console.error('mcmyadmin : données du widget invalides', error);
		}
		data.cmds = data.cmds || {};
		var handlers = {};

		var mc = {
			data: data,
			state: {},
			logicalIds: {},
			/* Rendu de cellule personnalisé : mc.cells['<logicalId du tableau>.<colonne>'] = function (ligne) { return Element } */
			cells: {},
			// La racine est recherchée à chaque fois : le core peut la remplacer lors d'un rafraîchissement.
			root: function () {
				return find(uid);
			},
			q: function (selector) {
				var root = mc.root();
				return root ? root.querySelector(selector) : null;
			},
			qa: function (selector) {
				var root = mc.root();
				return root ? Array.prototype.slice.call(root.querySelectorAll(selector)) : [];
			},
			text: function (key) {
				var node = mc.q('.mc-i18n [data-mc-text="' + key + '"]');
				return node ? node.textContent.trim() : key;
			},
			/* Exécute une commande action de l'équipement (message optionnel) */
			exec: function (logicalId, message) {
				var cmd = data.cmds[logicalId];
				if (!cmd) {
					console.warn('mcmyadmin : commande inconnue ' + logicalId);
					return false;
				}
				var options = {id: cmd.id};
				if (message !== undefined && message !== null) {
					options.value = {message: String(message)};
				}
				jeedom.cmd.execute(options);
				return true;
			},
			/* Abonnement à la valeur d'une commande info ('*' : toute modification) */
			on: function (logicalId, callback) {
				(handlers[logicalId] = handlers[logicalId] || []).push(callback);
			},
			set: function (logicalId, value, options) {
				options = options || {};
				mc.state[logicalId] = value;
				mc.qa('[data-mc-value="' + logicalId + '"]').forEach(function (node) {
					node.textContent = mc.format(value, node.getAttribute('data-mc-format'));
					if (options.collectDate) {
						node.setAttribute('title', mc.text('valueOf') + ' ' + options.collectDate);
					}
				});
				mc.qa('[data-mc-table="' + logicalId + '"]').forEach(function (table) {
					table.mcDirty = true;
				});
				renderVisibleTables(mc);
				(handlers[logicalId] || []).concat(handlers['*'] || []).forEach(function (callback) {
					try {
						callback(value, options, logicalId);
					} catch (error) {
						console.error('mcmyadmin : ' + logicalId, error);
					}
				});
			},
			/* Attribut d'état posé sur la racine (data-mc-<nom>), utilisé par le CSS */
			flag: function (name, value) {
				var root = mc.root();
				if (root) {
					root.setAttribute('data-mc-' + name, value === undefined || value === null ? '' : String(value));
				}
			},
			isShown: function (name) {
				var root = mc.root();
				return !!root && root.getAttribute('data-mc-' + name) === '1';
			},
			truthy: function (value) {
				if (value === true) {
					return true;
				}
				var text = String(value === undefined || value === null ? '' : value).trim().toLowerCase();
				if (TRUE_VALUES.indexOf(text) !== -1) {
					return true;
				}
				var number = parseFloat(text);
				return !isNaN(number) && number > 0;
			},
			format: function (value, format) {
				if (format === 'bool') {
					return mc.truthy(value) ? mc.text('yes') : mc.text('no');
				}
				return (value === undefined || value === null || value === '') ? '-' : String(value);
			},
			confirm: function (message, callback) {
				if (typeof jeeDialog !== 'undefined' && typeof jeeDialog.confirm === 'function') {
					jeeDialog.confirm(message, function (result) {
						if (result) {
							callback();
						}
					});
				} else if (window.confirm(message)) {
					callback();
				}
			}
		};

		Object.keys(data.cmds).forEach(function (logicalId) {
			if (data.cmds[logicalId].type === 'info') {
				mc.logicalIds[data.cmds[logicalId].id] = logicalId;
			}
		});
		return mc;
	}

	/* ====================================================================== Tableaux
	   data-mc-table="<logicalId d'une commande JSON>", colonnes data-mc-col.
	   Les lignes ne sont construites que pour le panneau affiché. */
	function renderVisibleTables(mc) {
		var root = mc.root();
		if (!root) {
			return;
		}
		mc.qa('.mc-panel-' + root.getAttribute('data-mc-panel') + ' [data-mc-table]').forEach(function (table) {
			if (table.mcDirty) {
				table.mcDirty = false;
				renderTable(mc, table, mc.state[table.getAttribute('data-mc-table')]);
			}
		});
	}

	function parseRows(value) {
		if (value === undefined || value === null || String(value).trim() === '') {
			return [];
		}
		try {
			var rows = JSON.parse(String(value));
			return Array.isArray(rows) ? rows : [];
		} catch (error) {
			return [];
		}
	}

	function renderTable(mc, table, value) {
		var name = table.getAttribute('data-mc-table');
		var columns = Array.prototype.map.call(table.querySelectorAll('thead [data-mc-col]'), function (th) {
			return th.getAttribute('data-mc-col');
		});
		var tbody = table.querySelector('tbody');
		var rows = parseRows(value);
		tbody.textContent = '';
		if (rows.length === 0) {
			var emptyRow = document.createElement('tr');
			var emptyCell = document.createElement('td');
			emptyCell.colSpan = columns.length;
			emptyCell.className = 'mc-empty';
			emptyCell.textContent = mc.text('empty');
			emptyRow.appendChild(emptyCell);
			tbody.appendChild(emptyRow);
			return;
		}
		var fragment = document.createDocumentFragment();
		rows.forEach(function (row) {
			var tr = document.createElement('tr');
			columns.forEach(function (column) {
				var td = document.createElement('td');
				var renderer = mc.cells[name + '.' + column];
				if (typeof renderer === 'function') {
					var node = renderer(row || {});
					if (node) {
						td.appendChild(node);
					}
				} else {
					var cell = row ? row[column] : undefined;
					td.textContent = (cell === undefined || cell === null) ? '' : String(cell);
				}
				tr.appendChild(td);
			});
			fragment.appendChild(tr);
		});
		tbody.appendChild(fragment);
	}

	/* ====================================================================== Boutons, sections, panneaux */
	function setupControls(mc) {
		/* Repères des commandes action : le core anime l'icône "rafraîchir" du widget qui contient .cmd[data-cmd_id] */
		var markers = mc.q('.mc-data');
		Object.keys(mc.data.cmds).forEach(function (logicalId) {
			if (mc.data.cmds[logicalId].type === 'action' && logicalId !== 'refresh') {
				var marker = document.createElement('span');
				marker.className = 'cmd';
				marker.setAttribute('data-cmd_id', mc.data.cmds[logicalId].id);
				markers.appendChild(marker);
			}
		});

		/* Commande "rafraîchir" absente ou masquée : pas d'icône, comme sur les widgets standard */
		var refreshIcon = mc.q('.widget-name .cmd.refresh');
		if (refreshIcon && refreshIcon.getAttribute('data-cmd_id') === '') {
			refreshIcon.remove();
		}

		/* Boutons d'action : data-mc-exec (logicalId), data-mc-confirm (clé du texte de confirmation) */
		mc.qa('[data-mc-exec]').forEach(function (button) {
			button.addEventListener('click', function () {
				var run = function () { mc.exec(button.getAttribute('data-mc-exec')); };
				if (button.getAttribute('data-mc-confirm')) {
					mc.confirm(mc.text(button.getAttribute('data-mc-confirm')), run);
				} else {
					run();
				}
			});
		});

		/* Sections repliables et changement de panneau */
		mc.qa('.mc-section-title').forEach(function (title) {
			title.addEventListener('click', function () {
				title.closest('.mc-section').classList.toggle('mc-collapsed');
			});
		});
		mc.qa('[data-mc-show-panel]').forEach(function (button) {
			button.addEventListener('click', function () {
				mc.flag('panel', button.getAttribute('data-mc-show-panel'));
				renderVisibleTables(mc);
			});
		});
	}

	/* ====================================================================== Onglet menu */
	function setupMenu(mc) {
		/* Commandes proposées selon le statut renvoyé par McMyAdmin (statut absent de la liste : toutes) */
		var ACTIONS = {
			'-1': [],
			'0': ['startserver'],
			'10': ['restartserver', 'reload', 'killserver'],
			'20': ['stopserver', 'sleepserver', 'restartserver', 'reload', 'killserver'],
			'40': ['stopserver', 'killserver'],
			'50': ['startserver', 'stopserver', 'restartserver', 'reload', 'killserver'],
			'100': ['stopserver', 'restartserver', 'reload', 'killserver']
		};
		mc.on('state', function (value) {
			var state = String(value === undefined || value === null ? '' : value).trim();
			var allowed = ACTIONS.hasOwnProperty(state) ? ACTIONS[state] : null;
			mc.qa('.mc-actions [data-mc-exec]').forEach(function (button) {
				var visible = allowed === null || allowed.indexOf(button.getAttribute('data-mc-exec')) !== -1;
				button.style.display = visible ? '' : 'none';
			});
		});

		/* RAM utilisée en pourcentage */
		function updateRam() {
			var ram = parseFloat(mc.state.ram);
			var max = parseFloat(mc.state.rammax);
			var percent = (max > 0 && !isNaN(ram)) ? String(Math.round(ram * 100 / max)) : '-';
			mc.qa('.mc-ram-percent').forEach(function (node) {
				node.textContent = percent;
			});
		}
		mc.on('ram', updateRam);
		mc.on('rammax', updateRam);

		/* Section "échec" affichée seulement si McMyAdmin signale un échec */
		function updateFailed() {
			var failed = mc.truthy(mc.state.failed) || String(mc.state.failmsg || '').trim() !== '';
			mc.flag('failed', failed ? '1' : '0');
		}
		mc.on('failed', updateFailed);
		mc.on('failmsg', updateFailed);
	}

	/* ====================================================================== Onglet joueurs : colonne "kick" */
	function setupPlayers(mc) {
		mc.cells['userlist.kick'] = function (row) {
			if (!row.name) {
				return null;
			}
			var button = document.createElement('a');
			button.className = 'btn btn-xs btn-warning';
			button.textContent = mc.text('kick');
			button.addEventListener('click', function () {
				mc.confirm(mc.text('confirmKick') + ' ' + row.name, function () {
					mc.exec('sendchat', '/kick ' + row.name);
					// laisse le temps au serveur de traiter la commande avant de relire la liste
					setTimeout(function () {
						mc.exec('refresh');
					}, 8000);
				});
			});
			return button;
		};
	}

	/* ====================================================================== Onglet tchat */
	function setupChat(mc) {
		/* Les derniers messages sont en bas : défilement à chaque mise à jour et à l'ouverture du panneau */
		function scrollToEnd() {
			var container = mc.q('.mc-chat-messages');
			if (container) {
				container.scrollTop = container.scrollHeight;
			}
		}
		mc.on('chat', scrollToEnd);
		mc.qa('[data-mc-show-panel="chat"]').forEach(function (button) {
			button.addEventListener('click', scrollToEnd);
		});

		var input = mc.q('.mc-chat-input');
		function send() {
			var message = input.value.trim();
			if (message === '') {
				return;
			}
			mc.exec('sendchat', message);
			input.value = '';
		}
		mc.q('.mc-chat-button').addEventListener('click', send);
		input.addEventListener('keydown', function (event) {
			if (event.key === 'Enter' && !event.shiftKey) {
				event.preventDefault();
				send();
			}
		});
	}

	/* ====================================================================== Mini onglet "Autres infos" */
	function setupInfo(mc) {
		/* Valeurs de l'affichage, puis relues seulement quand elles sont visibles (mini onglet
		   ouvert) ou en alerte (icône rouge) */
		function show(communication) {
			communication = communication || {};
			var tries = parseInt(communication.tries, 10) || 0;
			mc.qa('[data-mc-communication="last"]').forEach(function (node) {
				node.textContent = communication.last || '-';
			});
			mc.qa('[data-mc-communication="tries"]').forEach(function (node) {
				node.textContent = String(tries);
			});
			mc.flag('tries-warning', tries >= 3 ? '1' : '0');
		}

		function fetch() {
			var root = mc.root();
			if (!root) {
				return;
			}
			jeedom.eqLogic.byId({
				id: root.getAttribute('data-eqLogic_id'),
				noCache: true, // sans quoi le core renvoie indéfiniment la première réponse
				global: false, // lecture en arrière-plan : pas d'indicateur de chargement Jeedom
				noDisplayError: true,
				success: function (eqLogic) {
					var status = (eqLogic && eqLogic.status) || {};
					show({last: status.lastCommunication, tries: status.numberTryWithoutSuccess});
				}
			});
		}

		/* Fermeture au clic en dehors ; l'écouteur n'existe que pendant l'ouverture */
		function closeOnOutsideClick(event) {
			var box = mc.q('.mc-info');
			if (!box || !box.contains(event.target)) {
				close();
			}
		}
		function close() {
			mc.flag('info', '0');
			document.removeEventListener('click', closeOnOutsideClick, true);
		}

		show(mc.data.communication);
		mc.q('.mc-info > i').addEventListener('click', function () {
			if (mc.isShown('info')) {
				close();
				return;
			}
			mc.flag('info', '1');
			document.addEventListener('click', closeOnOutsideClick, true);
			fetch();
		});

		var timer = null;
		mc.on('*', function (value, options) {
			if (options.initial || !(mc.isShown('info') || mc.isShown('tries-warning'))) {
				return;
			}
			// Regroupe les mises à jour qui arrivent en rafale (une requête par série)
			clearTimeout(timer);
			timer = setTimeout(fetch, 1000);
		});
	}

	/* ====================================================================== Démarrage */
	function start(element) {
		var uid = element.getAttribute('data-eqLogic_uid');
		var mc = widgets[uid] = createWidget(element);
		element.mcStarted = true;
		[setupControls, setupMenu, setupPlayers, setupChat, setupInfo].forEach(function (setup) {
			try {
				setup(mc);
			} catch (error) {
				console.error('mcmyadmin', error);
			}
		});
		var infos = Object.keys(mc.logicalIds).map(function (cmdId) {
			return mc.logicalIds[cmdId];
		});
		infos.forEach(function (logicalId) {
			jeedom.cmd.addUpdateFunction(mc.data.cmds[logicalId].id, dispatch);
		});
		infos.forEach(function (logicalId) {
			var cmd = mc.data.cmds[logicalId];
			mc.set(logicalId, cmd.value, {collectDate: cmd.collectDate, initial: true});
		});
	}

	window.mcmyadminWidget = {
		init: function () {
			// Oublie les widgets qui ne sont plus affichés
			Object.keys(widgets).forEach(function (uid) {
				if (!find(uid)) {
					delete widgets[uid];
				}
			});
			document.querySelectorAll('.mcmyadmin-widget').forEach(function (element) {
				if (!element.mcStarted) {
					start(element);
				}
			});
		}
	};
	window.mcmyadminWidget.init();
})();
