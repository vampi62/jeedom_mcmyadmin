# Änderungsprotokoll des mcmyadmin-Plugins

>**WICHTIG**
>
>Wenn keine Informationen zum Update vorhanden sind, bedeutet dies, dass es sich ausschließlich um eine Aktualisierung der Dokumentation, der Übersetzung oder des Textes handelt.

# 08.12.2026 (Beta)
- Widget, das nach dem Vorbild des Snapmaker-Plugins neu erstellt wurde: Vorlage `mcmyadmin.html` und Komponenten (Basis, Spieler, Chat, Speicherstände, Einstellungen, Navigationsleiste); alle Werte werden in Echtzeit aktualisiert
- Übersetzungen: Alle Texte durchlaufen den Jeedom-Mechanismus; der Serverstatus wurde mit den geschweiften Klammern gespeichert `{{ }}` und wurde nie übersetzt
- Befehle, die in `core/config/commands.json` ; die neuen Geräte haben Befehlsnamen auf Französisch, die übersetzt wurden (die Namen der bestehenden Befehle bleiben unverändert)
- Bestätigung vor dem Beenden, dem erzwungenen Beenden des Servers und dem Ausschluss eines Spielers; Senden einer Chat-Nachricht mit der Eingabetaste
- Der Abschnitt „Fehler“ wird nur angezeigt, wenn McMyAdmin einen Fehler meldet
- Die Tabellen (Spieler, Chat, Einstellungen) zeigen die Werte als Text an: HTML-Einschleusung ist nicht mehr möglich
- Das Passwort erscheint nicht mehr in den Debug-Protokollen
- Datei löschen `core/template/dashboard/mcmyadmin.css`, das nirgendwo geladen war

# 01/09/2024
- Entfernen der letzten jQuery-Befehle und Ersetzen durch JavaScript-Befehle
- Automatische Übersetzung in 6 Sprachen verfügbar (fr_FR, en_US, es_ES, de_DE, it_IT, pt_PT)

# 19/04/2024
Entfernung der jQuery-Befehle und Ersetzung durch JavaScript-Befehle

# 26/03/2023
Veröffentlichung des Plugins
