<?php

/**
 * The ai module en lang file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Wenrui LI <liwenrui@easycorp.ltd>
 * @package     ai
 * @link        https://www.zentao.net
 */
$lang->aiapp->common           = 'AI';
$lang->aiapp->squareCategories = array('collection' => 'My collection', 'discovery' => 'Discovery', 'latest' => 'Latest');
$lang->aiapp->newVersionTip    = 'The mini-program has been updated on %s. The above is the past record.';
$lang->aiapp->noMiniProgram    = 'The mini program you visited does not exist.';
$lang->aiapp->title            = 'Mini Programs';
$lang->aiapp->unpublishedTip   = 'The mini program you are using is not published.';
$lang->aiapp->noModelError     = 'No language model is configured, please contact the administrator.';
$lang->aiapp->chatNoResponse   = 'Something went wrong.';
$lang->aiapp->more             = 'More';
$lang->aiapp->collect          = 'Collect';
$lang->aiapp->deleted          = 'Deleted';
$lang->aiapp->clear            = 'Reset';
$lang->aiapp->modelCurrent     = 'Current Model';
$lang->aiapp->categoryList     = array('work' => 'Work', 'personal' => 'Personal', 'life' => 'Life', 'creative' => 'Creative', 'others' => 'Others');
$lang->aiapp->generate         = 'Generate';
$lang->aiapp->regenerate       = 'Regenerate';
$lang->aiapp->emptyNameWarning = '「%s」 cannot be empty';
$lang->aiapp->chatTip          = 'Please enter the field content on the left and try generating the results.';
$lang->aiapp->noModel          = array('The language model has not been configured yet. Please contact the administrator or go to the backend to configure <a id="to-language-model"> the language model.</a>。', 'If the relevant configuration has been completed, please try <a id="reload-current">reloading</a> the page.');
$lang->aiapp->clearContext     = 'The context content has been cleared.';
$lang->aiapp->newChatTip       = 'Please enter the fields on the left to start a new conversation.';
$lang->aiapp->disabledTip      = 'The current mini program is disabled.';
$lang->aiapp->continueasking   = 'Continue asking';

$lang->aiapp->miniProgramSquare  = 'Browse General Agent List';
$lang->aiapp->collectMiniProgram = 'Collect General Agent';
$lang->aiapp->miniProgramChat    = 'Execute General Agent';
$lang->aiapp->view               = 'View General Agent Details';
$lang->aiapp->browseConversation = 'Browse Conversation';
$lang->aiapp->manageGeneralAgent = 'Manage General Agent';
$lang->aiapp->models             = 'Browse Model List';
$lang->aiapp->toolkit            = 'AI Toolkit';
$lang->aiapp->viewAiToolkit      = 'View AI Toolkit';

$lang->aiapp->id                 = 'ID';
$lang->aiapp->model              = 'Model Name';
$lang->aiapp->modelID            = 'Modell-ID';
$lang->aiapp->abilities          = 'Fähigkeiten';
$lang->aiapp->converse           = 'Converse';
$lang->aiapp->pageSummary        = 'Total %s items.';
$lang->aiapp->searchModels       = 'Modelle suchen';
$lang->aiapp->abilityTypes       = [];

$lang->aiapp->abilityTypes['chat']             = 'Chat';
$lang->aiapp->abilityTypes['function-calling'] = 'Funktionsaufruf';
$lang->aiapp->abilityTypes['reasoning']        = 'Reasoning';
$lang->aiapp->abilityTypes['embedding']        = 'Embedding';

$lang->aiapp->tips = new stdClass();
$lang->aiapp->tips->noData = 'No data';

$lang->aiapp->langData                     = new stdClass();
$lang->aiapp->langData->name               = 'ZenTao';
$lang->aiapp->langData->storyReview        = 'Story-Bewertung';
$lang->aiapp->langData->storyReviewHint    = 'Story auf der aktuellen Seite bewerten';
$lang->aiapp->langData->storyReviewMessage = "Hier ist die zu bewertende Story:\n\n### Story-Titel\n\n{title}\n\n### Story-Beschreibung\n\n{spec}\n\n### Akzeptanzkriterien\n\n{verify}";
$lang->aiapp->langData->aiReview           = 'KI-Bewertung';
$lang->aiapp->langData->currentPage        = 'Aktuelle Seite';
$lang->aiapp->langData->story              = 'Story';
$lang->aiapp->langData->demand             = 'Anforderungspool-Story';
$lang->aiapp->langData->bug                = 'Fehler';
$lang->aiapp->langData->doc                = 'Dokument';
$lang->aiapp->langData->design             = 'Design';
$lang->aiapp->langData->feedback           = 'Rückmeldung';
$lang->aiapp->langData->currentDocContent  = 'Aktuelles Dokument';
$lang->aiapp->langData->globalMemoryTitle  = 'All';
$lang->aiapp->langData->zaiConfigNotValid  = 'ZAI-Konfiguration wurde noch nicht eingerichtet. Bitte wenden Sie sich an den Administrator, um <a href="{zaiConfigUrl}">ZAI zu konfigurieren</a>.<br>Falls die Konfiguration bereits abgeschlossen wurde, versuchen Sie bitte, die Seite neu zu laden.';
$lang->aiapp->langData->unauthorizedError  = 'Autorisierung fehlgeschlagen, ungültiger API-Schlüssel. Bitte wenden Sie sich an den Administrator, um <a href="{zaiConfigUrl}">ZAI zu konfigurieren</a>.<br>Falls die Konfiguration bereits abgeschlossen wurde, versuchen Sie bitte, die Seite neu zu laden.';
$lang->aiapp->langData->processDataPrefix  = "Die zu verarbeitenden Daten lauten wie folgt:\n{data}";
$lang->aiapp->langData->processedDataResult= "Die verarbeiteten Daten lauten wie folgt:\n```json\n{data}\n```";
$lang->aiapp->langData->agentResultSummary = 'Erklären Sie die Datenänderungen in der Lösung in einem kurzen, leicht verständlichen Satz. Verwenden Sie keine Zeilenumbrüche.';
$lang->aiapp->langData->promptResultTitle  = 'Lösungstitel, wenn kein geeigneter Titel angegeben werden kann';
$lang->aiapp->langData->promptExtraLimit   = 'Normalerweise muss das Werkzeug `{toolName}` nur einmal aufgerufen werden, es sei denn, der Benutzer fordert mehrere Lösungen an.';
$lang->aiapp->langData->promptResultReturn = 'Die verarbeiteten Daten wurden auf der Oberfläche angezeigt. Keine Wiederholung der Anzeige erforderlich, auch keine weitere Beschreibung oder Erklärung. Zeigen Sie dem Benutzer nicht die rohen JSON-Daten des verarbeiteten Ergebnisses. Erinnern Sie mich lediglich daran, dass ich diese Daten verwenden kann, indem ich auf die Schaltfläche „Auf {formName}-Formular anwenden" klicke.';
$lang->aiapp->langData->goTesting          = 'Zum Testen';
$lang->aiapp->langData->notSupportPreview  = 'Vorschau für diesen Inhalt nicht unterstützt';
$lang->aiapp->langData->dataListSizeInfo   = 'Insgesamt %s Einträge';
$lang->aiapp->langData->promptTestDataIntro= 'Hier ist das Beispiel {type} von {name}:';
$lang->aiapp->langData->searchingKLibs     = 'Suche nach Wissensdatenbanken...';
$lang->aiapp->langData->knowledgeLibsPrompt = 'Diese Unterhaltung verweist auf die Wissensdatenbanken `{knowledgeLibs}`. Rufen Sie bei Bedarf `{toolName}` auf und antworten Sie anhand der zurückgegebenen Titel, Inhalte und Quellen. Die gespeicherten Datenbanken und Objekttypen bestimmen den Suchbereich; Werkzeugparameter können ihn nicht ändern. Objekt-IDs können Suchbegriffe sein, sind aber keine ID-Filter. Fehlende Treffer beweisen nicht, dass keine passenden Inhalte vorhanden sind; ein Suchfehler ist kein leeres Ergebnis. Stellen Sie dies korrekt dar und erfinden Sie keine Inhalte.';
$lang->aiapp->langData->searchZentaoKnowledges     = 'ZenTao-Wissen durchsuchen';
$lang->aiapp->langData->searchZentaoKnowledgesDesc = 'Durchsucht die referenzierten ZenTao-Wissensdatenbanken mit semantischen Vektoren oder wörtlichen Schlüsselwörtern in Titel und Inhalt. Liefert Titel, Inhalte und Quellenattribute. Die Unterhaltung legt Datenbanken und Objekttypfilter fest.';
$lang->aiapp->langData->knowledgeSearchStrategy   = 'Für bekannte Titelfragmente, Namen, Kennungen oder Fehlermeldungen verwenden Sie bevorzugt type=keyword mit keywords für wörtliche Teilzeichenfolgen. Für Konzepte, Synonyme oder natürlichsprachliche Fragen verwenden Sie type=chunk mit prompt zur semantischen Vektorsuche; für vollständige Inhalte type=content mit prompt. Standard ist chunk. Im Modus keyword eignet sich matchMode=any (Standard) für alternative Begriffe; all verlangt jeden Begriff im selben Wissenseintrag. Verschiedene Begriffe dürfen getrennt in dessen Titel und Text vorkommen; Treffer verschiedener Einträge dürfen nicht kombiniert und Titel und Text nicht zur Suche zusammengefügt werden. Bei leeren oder unpassenden Ergebnissen reduzieren Sie Begriffe, wechseln von all zu any, formulieren die Frage um oder wechseln den verfügbaren Modus. Beenden Sie die Suche bei ausreichenden Belegen; beide Modi sind nicht immer nötig. keyword liefert den vollständig gespeicherten Text mit similarity=null und absteigender Wissens-ID, ohne semantische Relevanzsortierung.';
$lang->aiapp->langData->knowledgeSearchPrompt     = 'Nur für die Vektormodi chunk/content erforderlich: eine passende natürlichsprachliche Frage oder semantische Suchbeschreibung. keyword verwendet keywords und benötigt keinen prompt.';
$lang->aiapp->langData->knowledgeSearchKeywords   = 'Nur für keyword erforderlich: durch Leerzeichen getrennte wörtliche Schlüsselwörter, z. B. "Anmeldung Passwort", kein Array. Höchstens 20 unterschiedliche Begriffe mit jeweils höchstens 200 Unicode-Zeichen. Leerzeichen trennen Begriffe; Prozentzeichen und Unterstriche sind keine Platzhalter.';
$lang->aiapp->langData->knowledgeSearchType       = 'chunk: semantische Vektorsuche mit Auszügen (Standard); content: semantische Vektorsuche mit vollständigem Inhalt; keyword: wörtliche Suche in Titel und gespeichertem Text konkreter Wissensdatenbanken mit vollständigem Inhalt, ohne global.';
$lang->aiapp->langData->knowledgeSearchMatchMode  = 'Nur für keyword. any (Standard): OR zwischen Begriffen, mindestens einer muss passen. all: AND zwischen Begriffen, jeder muss im selben Wissenseintrag passen. Titel und Text getrennt prüfen; weder Felder zusammenfügen noch Treffer verschiedener Einträge kombinieren.';
$lang->aiapp->langData->knowledgeSearchLimit      = 'Maximale Ergebnisanzahl als ganze Zahl von 1 bis 100. Standard: 5.';
$lang->aiapp->langData->knowledgeSearchInvalidArgs= 'type muss chunk, content oder keyword sein; limit eine ganze Zahl von 1 bis 100. chunk/content benötigen einen nicht leeren prompt. keyword benötigt nicht leere, durch Leerzeichen getrennte keywords mit höchstens 20 unterschiedlichen Begriffen zu je höchstens 200 Zeichen; matchMode muss any oder all sein (Standard any).';
$lang->aiapp->langData->knowledgeSearchVectorOnly = 'Die aktuellen Referenzen enthalten global; keyword ist daher nicht verfügbar. Verwenden Sie type=chunk oder type=content mit prompt und behalten Sie den Suchbereich der Unterhaltung bei.';
$lang->aiapp->langData->knowledgeSearchNoReferences = 'Diese Unterhaltung enthält keine Wissensreferenzen. Wählen Sie zuerst eine Wissensdatenbank aus.';
$lang->aiapp->langData->knowledgeReferencesInvalid  = 'Die Wissensfilter dieser Unterhaltung konnten nicht erkannt werden. Wählen Sie die Wissensdatenbanken erneut aus und erstellen Sie eine neue Unterhaltung.';
$lang->aiapp->langData->knowledgeSearchEmpty      = 'In den referenzierten Wissensdatenbanken wurden keine zugänglichen Treffer gefunden.';
$lang->aiapp->langData->knowledgeSearchFailed     = 'Die Wissenssuche ist fehlgeschlagen. Bitte versuchen Sie es später erneut.';
$lang->aiapp->langData->codingKnowledgeUnavailable = 'Die aktuelle Programmierkomponente kann Wissensreferenzen noch nicht speichern. Aktualisieren Sie die Komponente und versuchen Sie es erneut oder verwenden Sie eine normale Unterhaltung.';
$lang->aiapp->langData->recentChats        = 'Letzte Chats';
$lang->aiapp->langData->coding             = 'Programmieren';
$lang->aiapp->langData->codingWorkspaceName        = 'ZenTao-Programmierung · {scope}';
$lang->aiapp->langData->codingWorkspaceProduct     = 'Produkt #{id}';
$lang->aiapp->langData->codingWorkspaceProject     = 'Projekt #{id}';
$lang->aiapp->langData->codingWorkspaceExecution   = 'Execution #{id}';
$lang->aiapp->langData->codingUnavailable          = 'Die Programmierfunktion ist nicht verfügbar. Bitte prüfen Sie die Version des ZAI-Dienstes und die Frontend-Komponenten.';
$lang->aiapp->langData->codingAgentUnavailable     = 'Kein Programmieragent verfügbar. Bitte prüfen Sie die ZAI-Konfiguration.';
$lang->aiapp->langData->codingContextChanged       = 'Der Programmierdienst oder der Benutzer wurde gewechselt. Bitte führen Sie den Agenten erneut aus.';
$lang->aiapp->langData->codingWorkspaceUnavailable = 'Der Programmierarbeitsbereich ist nicht verfügbar. Bitte versuchen Sie es erneut oder prüfen Sie den Status des Arbeitsbereichs.';
$lang->aiapp->langData->codingStartFailed          = 'Die Programmiersitzung konnte nicht gestartet werden. Bitte versuchen Sie es später erneut.';
$lang->aiapp->langData->aiTeammateTasks    = 'Digitale Mitarbeiter-Aufgaben';

$lang->aiapp->langData->searchTasks         = 'Suche nach digitalen Mitarbeiter-Aufgaben';
$lang->aiapp->langData->noTasksTip          = 'Keine digitalen Mitarbeiter-Aufgaben';
$lang->aiapp->langData->noSelectChatTip     = 'Bitte wählen Sie eine digitale Mitarbeiter-Aufgabe';
$lang->aiapp->langData->formFillTitle       = 'Formularausfüllung';
$lang->aiapp->langData->formFillUserMessage = 'Bitte füllen Sie das Formular basierend auf den aktuellen Seiteninformationen aus';
$lang->aiapp->langData->formPageContext     = 'Aktueller Seitenkontext';
$lang->aiapp->langData->formCurrentData     = 'Aktuelle Formulardaten';
$lang->aiapp->langData->formFillableFields  = 'Ausfüllbare Felder';
$lang->aiapp->langData->formFieldDefinition = 'Felddefinitionen';
$lang->aiapp->langData->formRequiredField   = 'Pflichtfeld';
$lang->aiapp->langData->formReturnJSONArray = 'Bitte geben Sie ein JSON-Array zurück, jedes Array-Element entspricht einer Datenzeile, die Schlüssel entsprechen den ausfüllbaren Feldnamen. Pflichtfelder müssen Werte haben.';
$lang->aiapp->langData->formZentaoAPITip    = "Bitte verwenden Sie zuerst das zentao-api-readonly-Tool, um die erforderlichen Kontextdaten abzurufen, und verwenden Sie dann das submitFormData-Tool, um die ausgefüllten Formulardaten zurückzugeben. Pflichtfelder müssen Werte haben.\nNormalerweise muss submitFormData nur einmal aufgerufen werden, es sei denn, der Benutzer benötigt mehrere Lösungen.";
$lang->aiapp->langData->formResultGenerated = 'Formulardaten wurden generiert.';
$lang->aiapp->langData->formCurrentTarget   = 'Aktuelles';
$lang->aiapp->langData->stepDescription     = 'Schrittbeschreibung';
$lang->aiapp->langData->expectDescription   = 'Erwartetes Ergebnis';

$lang->aiapp->langData->submitFormDisplayName = 'Formulardaten einreichen';
$lang->aiapp->langData->submitFormDescription = 'Die ausgefüllten Formulardaten an den Benutzer zurückgeben';
$lang->aiapp->langData->vectorizedData        = 'Vektorisierte Daten';

$lang->aiapp->langData->processTextFailed     = 'Die KI-Textverarbeitung ist fehlgeschlagen. Bitte versuchen Sie es später erneut.';
$lang->aiapp->langData->processTextCommands   = [];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'translate', 'text' => 'Übersetzen', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'polish', 'text' => 'Überarbeiten', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'continue', 'text' => 'Weiterschreiben', 'edit' => 'insertAfter'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'extend', 'text' => 'Erweitern', 'edit' => 'replace'];

$lang->aiapp->toolkitTitle = 'ZenTao Toolkit';
$lang->aiapp->toolkitItems = array();
$lang->aiapp->toolkitItems['cli']    = array('title' => 'CLI Skill');
$lang->aiapp->toolkitItems['mcp']    = array('title' => 'MCP Service');
$lang->aiapp->toolkitItems['cli']['image']    = 'static/images/zentao-cli.png';
$lang->aiapp->toolkitItems['cli']['subtitle'] = 'Agents-Tools über die Kommandozeile ZenTao nutzen lassen';
$lang->aiapp->toolkitItems['cli']['intro']    = <<<'MARKDOWN'
Mit dem ZenTao-CLI-Skill können Agents Produkte, Anforderungen, Aufgaben und Bugs über die Kommandozeile abfragen sowie nach Ihrer Bestätigung Daten erstellen oder aktualisieren. Der Skill verwendet die ZenTao API 2.0. Für alle Aktionen gelten die ZenTao-Berechtigungen des aktuellen Kontos.

#### Voraussetzungen

* Installieren Sie Node.js 18 oder neuer in der Umgebung, in der Ihr Agent Befehle ausführt. Diese Umgebung muss Ihre ZenTao-Instanz erreichen können.
* Erforderlich ist mindestens ZenTao Open Source 22.0, Enterprise 13.0, Max 8.0 oder IPD 5.0. Manche Aktionen benötigen neuere Versionen; Einzelheiten finden Sie mit `--help` beim jeweiligen Befehl.
* Die folgenden Befehle gelten für zentao-cli ab Version 0.4.4.

#### Schnellstart

##### Schritt 1: CLI und Skills installieren

Führen Sie diese Befehle im Terminal aus und wählen Sie bei der Abfrage Ihren Agent aus:

```sh
npm install -g zentao-cli
zentao skill install
```

Das Installationsprogramm unterstützt Claude Code, Cursor, Cherry Studio, Codex, OpenCode, VS Code, Antigravity und Gemini. Sie können das Ziel auch direkt angeben, zum Beispiel mit `zentao skill install codex`.

Installiert werden der Skill `zentao-cli` für alltägliche Aktionen und der Skill `zentao-tour` für eine geführte Einführung. Für andere Agents mit Skill-Unterstützung können Sie die Skills mit `zentao skill export ./skills` exportieren und anschließend nach dem Verfahren des jeweiligen Agents importieren.

##### Schritt 2: Im Browser anmelden

Führen Sie selbst oder über Ihren Agent folgenden Befehl aus:

```sh
zentao login --web
```

Geben Sie auf der geöffneten Seite Ihre ZenTao-Adresse, Ihren Kontonamen und Ihr Passwort ein. Die CLI speichert Adresse, Konto und Token, jedoch kein Passwort, und wählt das angemeldete Konto als aktuelles Konto aus. Startet ein Agent die Anmeldung, sollte er den Prozess bis zum Abschluss der Anmeldung weiterlaufen lassen.

Öffnet sich der Browser nicht automatisch, rufen Sie den vom Befehl ausgegebenen lokalen Link auf. Läuft die CLI auf einem entfernten Server oder in einem Container, verweist dieser Link auf den CLI-Host. Alternativ können Sie in einem Terminal derselben Ausführungsumgebung `zentao login --no-browser` ausführen und den Anweisungen folgen.

##### Schritt 3: Zugriff prüfen und Gespräch beginnen

```sh
zentao auth status --format=json
zentao product list --fields=id,name --page-size=5
```

Der erste Befehl zeigt die tatsächlich verwendete Authentifizierungsquelle, das Konto und den Konfigurationspfad an. Er gibt weder Token noch Passwort aus und führt keine Online-Prüfung durch. Der zweite Befehl fragt eine Seite der Produktliste in ZenTao ab, um Verbindung und Berechtigungen zu prüfen.

Nach einer erfolgreichen Abfrage können Sie Ihren Agent beispielsweise bitten:

* „Prüfe die Anforderungen in Entwicklung für Produkt 1, nenne die wichtigsten Risiken und gib den Umfang der Abfrage an.“
* „Analysiere die Reproduktionsschritte und möglichen Ursachen von Bug 329 und schlage Schritte zur Untersuchung vor.“
* „Entwirf Aufgaben für Ausführung 10. Zeige mir zuerst die geplanten Inhalte und warte auf meine Bestätigung, bevor du sie in ZenTao anlegst.“

Ersetzen Sie die Beispiel-IDs durch tatsächliche IDs. Für den Einstieg können Sie auch sagen: „Führe mich mit zentao-tour in ZenTao ein und beginne mit dem Anzeigen von Produkten.“

#### Häufige Befehle und Abfrageumfang

Das Befehlsformat lautet `zentao <resource> <action> [target] [options]`. `list` zeigt Listen, `get` zeigt Details. Ohne Angabe einer Aktion erscheint die Hilfe.

| Zweck | Befehl |
| --- | --- |
| Produktnamen und IDs anzeigen | `zentao product list --fields=id,name` |
| Aktive Bugs in Produkt 1 filtern | `zentao bug list --product=1 --filter 'status=active'` |
| Bug-Details lesen und Rich Text in Markdown umwandeln | `zentao bug get 329 --format=markdown --html-to-markdown` |
| Strukturiertes JSON ausgeben | `zentao product list --format=json` |

Listen rufen standardmäßig nur eine Seite ab. `--filter`, `--search` und `--sort` verarbeiten ausschließlich die abgerufenen Daten. Grenzen Sie für vollständige Ergebnisse zunächst den Umfang über serverseitige Kriterien wie Produkt oder Projekt ein. Verwenden Sie dann `--all` bei Befehlen, die Seitennavigation unterstützen. Das Abrufen aller Seiten erhöht die Anzahl der Anfragen und die Wartezeit.

Im Terminal wird standardmäßig eine kompakte Tabelle ausgegeben. `--format=markdown` erhält vollständige Texte; `--format=json` liefert `{ok,data,meta}` mit ursprünglichen Feldtypen und HTML. Fügen Sie `--html-to-markdown` ausdrücklich hinzu, wenn Rich Text umgewandelt werden soll.

Lassen Sie sich vor dem Erstellen, Ändern oder Löschen die betroffenen Objekte und geplanten Änderungen zur Bestätigung anzeigen. Prüfen Sie nach einer Zeitüberschreitung oder dem Abbruch einer Schreibanfrage zunächst das Ergebnis, bevor Sie die Aktion wiederholen, um doppelte Übermittlungen zu vermeiden.

#### Mehrere Konten und Automatisierung

```sh
zentao profile list
zentao profile use '<key>'
```

Ersetzen Sie `<key>` durch die vollständige Kontokennung aus der Liste. `--profile <key>` wählt ein Konto nur für den aktuellen Befehl aus. Fachliche Befehle wählen die Zugangsdaten in dieser Reihenfolge: explizites `--profile`, vollständige Umgebungszugangsdaten, gespeichertes aktuelles Konto.

Für CI oder Container können Sie `ZENTAO_URL`, `ZENTAO_ACCOUNT` und `ZENTAO_TOKEN` (oder `ZENTAO_PASSWORD`) über die Secret-Konfiguration der Umgebung bereitstellen. Anmeldung und Agent-Aufrufe sollten in derselben Ausführungsumgebung erfolgen. Verwenden Sie bei einer eigenen Konfiguration durchgehend dieselbe Einstellung für `--config` oder `ZENTAO_CONFIG_FILE`.

#### Aktualisierung und Hilfe

Installieren Sie nach dem Aktualisieren der CLI die Skills erneut, um deren Inhalte zu aktualisieren:

```sh
zentao self update
zentao skill install
```

Unterstützte Befehle, Parameter und Mindestversionen von ZenTao können Sie direkt im Terminal nachschlagen:

```sh
zentao help
zentao bug --help
zentao bug resolve --help
```

#### Häufige Fragen

* **Der Agent findet den Befehl oder Skill nicht:** Prüfen Sie, ob die CLI in der Ausführungsumgebung des Agents installiert ist, ob `zentao` über PATH erreichbar ist und ob die Skills für diesen Agent installiert und geladen sind.
* **Nicht angemeldet (`E1006`) oder Token abgelaufen (`E1004`):** Prüfen Sie die Authentifizierungsquelle mit `zentao auth status --format=json`. Melden Sie sich bei einem gespeicherten Konto mit demselben Konfigurationspfad erneut an. Aktualisieren Sie bei Umgebungszugangsdaten die entsprechenden Werte in der Laufzeitumgebung.
* **Keine Berechtigung (`E2006`) oder nicht unterstützte Version (`E2010`):** Prüfen Sie die ZenTao-Berechtigungen des aktuellen Kontos und die Mindestversion in der Hilfe der Aktion (`--help`).
* **Verbindung ohne lokale CLI-Installation gewünscht?** Wenn Ihre Administration einen entfernten MCP-Dienst bereitgestellt hat, folgen Sie links den Anweisungen unter „MCP Service“, um einen kompatiblen Agent mit der Dienstadresse und Ihrem persönlichen Token zu verbinden.
MARKDOWN;

$lang->aiapp->toolkitItems['mcp']['image']    = 'static/images/zentao-mcp.png';
$lang->aiapp->toolkitItems['mcp']['subtitle'] = 'Agents-Tools über das MCP-Protokoll ZenTao nutzen lassen';
$lang->aiapp->toolkitItems['mcp']['intro']    = <<<'MARKDOWN'
Der ZenTao-MCP-Dienst wird von ZenTao CLI bereitgestellt. Der Befehl `zentao mcp-server` stellt die ZenTao API 2.0 über MCP (Model Context Protocol) für Agenten bereit. Ein Administrator richtet den Dienst einmal ein. Anschließend verbinden Benutzer ihre Agenten mit der Dienst-URL und ihrem persönlichen Token, ohne zentao-cli lokal installieren zu müssen. Der Dienst speichert weder Konten noch Passwörter oder Tokens. Jede Anfrage wird mit den eigenen Berechtigungen des Benutzers in ZenTao ausgeführt.

#### Kernfunktionen

* **Zentrale Bereitstellung**: Stellt ZenTao-Tools über Streamable HTTP für Agenten bereit, die entfernte MCP-Dienste unterstützen.
* **Persönliche Berechtigungen**: Jede Anfrage enthält das eigene ZenTao-Token des Benutzers und berücksichtigt dessen Zugriffsrechte.
* **Konfigurierbarer Umfang**: Beschränken Sie den Dienst auf Lesezugriffe oder ausgewählte Module, oder trennen Sie Lese- und Schreibtools, um sie einzeln zu autorisieren.
* **Geführte Einrichtung**: Die integrierte Seite `/start` hilft Benutzern, ein Token abzurufen und die Konfiguration für ihre Agenten zu erstellen.

#### Bereitstellung durch Administratoren

Der Server muss die ZenTao-Website erreichen können. Node.js 18.14.1 oder neuer muss installiert sein (Bun wird ebenfalls unterstützt). Die Agenten müssen die HTTPS-Adresse des Dienstes erreichen können. Agenten, die in der Cloud eines Anbieters laufen, können einen ausschließlich im internen Netzwerk bereitgestellten Dienst nicht erreichen.

Die Beispiele verwenden `https://zentao.example.com` für die ZenTao-Website und `https://mcp.example.com` für den MCP-Dienst. Ersetzen Sie diese durch Ihre tatsächlichen Adressen. Wenn ZenTao in einem Unterverzeichnis installiert ist, muss dieses in der Website-URL enthalten sein.

##### Schritt 1: Installieren und testen

```sh
npm install -g zentao-cli
zentao mcp-server https://zentao.example.com
```

Der Dienst läuft standardmäßig im Vordergrund auf `127.0.0.1:9090`. Auf dem Server sind weder `zentao login` noch ein Administratorkonto oder ein gemeinsames Token erforderlich. Prüfen Sie den Prozess in einem weiteren Terminal:

```sh
curl http://127.0.0.1:9090/healthz
```

Die Antwort `{"status":"ok"}` bestätigt nur, dass der Prozess läuft. Sie prüft weder die Verbindung zu ZenTao noch ein Token.

| Option | Zweck |
| --- | --- |
| `--host <host>`, `--port <port>` | Adresse und Port ändern; Standard ist `127.0.0.1:9090` |
| `--read-only` | Nur Abfragen bereitstellen |
| `--modules product,story,task,bug` | Nur ausgewählte Module bereitstellen; standardmäßig sind alle Module aktiviert |
| `--split-tools` | Jedes Modul in `_read`- und `_write`-Tools zur getrennten Autorisierung aufteilen |

Globale Optionen müssen vor `mcp-server` stehen. Nach Änderungen an den Startoptionen muss der Dienst neu gestartet werden. Beispiel für ein Anfragezeitlimit und eingeschränkte Funktionen:

```sh
zentao --timeout 20000 mcp-server https://zentao.example.com --read-only --modules product,story,task,bug
```

##### Schritt 2: Dauerbetrieb einrichten

Richten Sie nach einem erfolgreichen Test mit einem Prozessmanager wie systemd den Start beim Hochfahren und den Neustart bei Fehlern ein. Das Dienstkonto muss zentao und Node.js ausführen können. Ein Beispiel für die systemd-Konfiguration finden Sie in der [Bereitstellungsanleitung](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md).

##### Schritt 3: HTTPS-Reverse-Proxy konfigurieren

Lassen Sie den MCP-Prozess auf localhost lauschen und stellen Sie den HTTPS-Zugang über einen Reverse-Proxy wie Nginx bereit. Leiten Sie `/mcp`, `/start` und `/start/token` weiter.

* Behalten Sie die Anfrage-Header `token`, `Authorization`, `Host`, `Origin` und `X-Zentao-Start` bei. Hinterlegen Sie kein festes Token im Proxy und protokollieren Sie weder Authentifizierungs-Header noch Anfrage- oder Antwortinhalte.
* `/mcp` liefert Ergebnisse als SSE-Stream. Deaktivieren Sie die Proxy-Pufferung und setzen Sie das Lesezeitlimit höher als 60 Sekunden und den Wert von `--timeout`.
* `/start/token` ruft mit dem übermittelten Konto und Passwort ein Token ab. Begrenzen Sie die Anfragerate pro IP-Adresse.
* Bei einem URL-Präfix leiten Sie alle Pfade unter diesem Präfix weiter und entfernen es dabei. Bei mehreren Instanzen für dieselbe Website müssen `/start` und `/start/token` dieselbe Instanz erreichen. Betreiben Sie für jede ZenTao-Website eine eigene Dienstinstanz.

Die vollständige Nginx-Konfiguration finden Sie in der Bereitstellungsanleitung. Verwendet ZenTao ein selbstsigniertes Zertifikat oder eine interne Zertifizierungsstelle, geben Sie mit `NODE_EXTRA_CA_CERTS` die CA-Zertifikatsdatei an.

##### Schritt 4: Prüfen und bekanntgeben

Öffnen Sie `https://mcp.example.com/start` aus einem externen Netzwerk, prüfen Sie die ZenTao-Adresse und rufen Sie mit einem normalen Benutzerkonto ein Token ab. Führen Sie mit einem Agenten eine Abfrage wie unter „Einrichtung für Benutzer“ beschrieben aus. Sobald tatsächliche Geschäftsdaten zurückgegeben werden, teilen Sie den Benutzern die Einrichtungsseite, die MCP-URL, die Netzwerkanforderungen und die verfügbaren Funktionen mit.

##### Schritt 5: Aktualisieren und warten

Ersetzen Sie `<version>` durch die gewünschte Versionsnummer:

```sh
npm install -g zentao-cli@<version>
sudo systemctl restart zentao-mcp
curl http://127.0.0.1:9090/healthz
```

Der obige Neustartbefehl gilt für den systemd-Dienst aus der Bereitstellungsanleitung. Prüfen Sie nach einer Aktualisierung oder Konfigurationsänderung erneut einen Lesezugriff. Benutzer müssen nach einem Neustart bereits geöffnete Einrichtungsseiten neu laden.

#### Einrichtung für Benutzer

##### Schritt 1: Einrichtungsseite öffnen

Öffnen Sie die vom Administrator bereitgestellte Adresse `https://mcp.example.com/start` und folgen Sie den Anweisungen, um mit Ihrem eigenen ZenTao-Konto ein Token abzurufen. Die Seite erzeugt die Agentenkonfiguration oder Einrichtungsanweisungen, die Sie direkt an Ihren Agenten senden können. Eine lokale CLI-Installation ist nicht erforderlich.

Behandeln Sie Ihr Token wie Ihr ZenTao-Passwort. Tragen Sie es nur in die lokale Agentenkonfiguration ein. Senden Sie es nicht an die KI und nehmen Sie es nicht in ein Projekt-Repository auf. Wenn das Token abläuft, rufen Sie auf der Einrichtungsseite ein neues ab und aktualisieren Sie die Konfiguration.

##### Schritt 2: Agenten konfigurieren

Wählen Sie **Streamable HTTP**, verwenden Sie eine Dienst-URL mit `/mcp` und authentifizieren Sie sich über den Anfrage-Header `token`. Ergänzen Sie für Cursor (`~/.cursor/mcp.json`) und Claude Code (`~/.claude.json`) die benutzerweite Konfigurationsdatei um Folgendes und ersetzen Sie Dienst-URL und Token:

```json
{
  "mcpServers": {
    "zentao-remote": {
      "type": "http",
      "url": "https://mcp.example.com/mcp",
      "headers": { "token": "<your-zentao-token>" }
    }
  }
}
```

Behalten Sie andere bereits konfigurierte Dienste bei. Konfigurationsformate für weitere Agenten finden Sie unter „Manuelle Konfiguration“ auf der Einrichtungsseite. Jede Anfrage darf entweder einen nicht leeren `token`-Header oder einen `Authorization: Bearer <token>`-Header enthalten, niemals beide.

##### Schritt 3: Abfrage prüfen

Laden Sie den Agenten neu und senden Sie:

```text
Liste über den MCP-Dienst zentao-remote die Produkte auf, auf die ich zugreifen darf. Zeige nur IDs und Namen.
```

Die Einrichtung ist erst erfolgreich, wenn der Agent ein ZenTao-Tool aufruft und tatsächliche Geschäftsdaten zurückgibt. Der Status „Verbunden“ oder eine Werkzeugliste bestätigt nicht die Gültigkeit des Tokens. Ist das Produktmodul nicht aktiviert, fragen Sie stattdessen ein verfügbares Modul ab.

Lassen Sie den Agenten vor dem Erstellen, Ändern oder Löschen von Daten die geplanten Änderungen anzeigen und auf Ihre Bestätigung warten. Prüfen Sie bei einem Zeitlimitfehler während eines Schreibvorgangs zuerst das Ergebnis, bevor Sie den Vorgang wiederholen. Der MCP-Dienst unterstützt das Hochladen lokaler Anhänge nicht. Verwenden Sie dafür bei Bedarf ZenTao CLI auf Ihrem Rechner.

#### Häufige Fragen

| Symptom | Maßnahme |
| --- | --- |
| Keine Verbindung oder HTTP 502 | Vollständige `/mcp`-URL, internes Netzwerk oder VPN, Dienstprozess und Reverse-Proxy prüfen |
| HTTP 401 | Nur einen Authentifizierungs-Header konfigurieren, zusätzliche Leerzeichen und URL-Abfrageparameter entfernen und die Weiterleitung des Headers durch den Proxy prüfen |
| HTTP 405 oder `/sse` liefert 404 | Streamable HTTP auswählen und `/mcp` verwenden; ein direkter Aufruf von `/mcp` im Browser liefert normalerweise 405 |
| Ein Tool liefert `E1004` | Das Token ist ungültig oder abgelaufen; auf der Einrichtungsseite ein neues abrufen |
| Ein Tool liefert `E2006` oder Tools fehlen | Kontoberechtigungen sowie die Einschränkungen durch `--read-only` und `--modules` prüfen |
| Ein Tool liefert `E2010` | Die aktuelle ZenTao-Version unterstützt den Vorgang nicht |
| Ein Tool liefert `E5001` oder `E5002` | Netzwerkverbindung vom Dienst zu ZenTao, Anfragezeitlimit oder CA-Zertifikatskonfiguration prüfen |
| Die Einrichtungsseite meldet einen falschen Ursprung oder einen Dienstneustart | Seite neu laden; besteht das Problem weiter, den Administrator um Prüfung der Proxy-Header und der Sitzungsbindung zwischen Instanzen bitten |

#### Weiterführende Links

* [Bereitstellungsanleitung für den ZenTao-MCP-Dienst](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md)
* [ZenTao-CLI-Quellcode](https://github.com/easysoft/zentao-cli)
MARKDOWN;
