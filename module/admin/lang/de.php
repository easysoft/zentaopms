<?php
/**
 * The admin module English file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     admin
 * @version     $Id: en.php 4460 2013-02-26 02:28:02Z chencongzhi520@gmail.com $
 * @link        https://www.zentao.net
 */
$lang->admin->index           = 'Admin Home';
$lang->admin->sso             = 'SSO';
$lang->admin->ssoAction       = 'Link Zdoo';
$lang->admin->safeIndex       = 'Password Security Setting';
$lang->admin->checkWeak       = 'Schwache Passwörter prüfen';
$lang->admin->register        = 'Register';
$lang->admin->resetPWDSetting = 'Reset password Setting';
$lang->admin->setModuleIndex  = 'Set Module';

/* Common data processing. */
$lang->admin->database     = 'Data Processing';
$lang->admin->startUpdate  = 'Start Update';
$lang->admin->noNeedUpdate = 'No database tables need updating.';

/* Table engine. */
$lang->admin->tableEngine     = 'Table Engine';
$lang->admin->tableEngineTips = 'Detected %s tables that need to be updated.';
$lang->admin->tableEngineFail = 'Failed to convert the engine of table %s.';
$lang->admin->changingTable   = 'Replacing data table %s engine...';
$lang->admin->changeSuccess   = 'The data table %s engine has been changed to InnoDB.';
$lang->admin->changeFail      = "Failed to replace table %s engine. Reason: <span class='text-red'>%s</span>。";
$lang->admin->changeFinished  = "Database engine conversion completed: %s succeeded, %s total.";
$lang->admin->errorInnodb     = 'Your MySQL does not support InnoDB data table engine.';
$lang->admin->engineSummary   = "There are %s tables that are not InnoDB engines";

$lang->admin->olap = new stdclass();
$lang->admin->olap->common                     = 'Analyse-Engine';
$lang->admin->olap->chooseEngine               = 'Analyse-Engine auswählen';
$lang->admin->olap->engineHint                 = 'Die Geschäfts Datenbank eignet sich für Echtzeitabfragen, DuckDB für Dashboards, Pivot-Tabellen und komplexe Analysen.';
$lang->admin->olap->enableQueued               = 'DuckDB ist jetzt aktiv. Trigger und die erste Datensynchronisierung werden im Hintergrund ausgeführt.';
$lang->admin->olap->enableQueuedReused         = 'Die DuckDB-Initialisierung läuft bereits. Die vorhandene Aufgabe wurde wiederverwendet.';
$lang->admin->olap->enableAlreadyActive        = 'Die DuckDB-Initialisierung ist bereits abgeschlossen.';
$lang->admin->olap->enableQueueFailed          = 'Die DuckDB-Aktivierung konnte nicht eingereiht werden. Die Geschäftsdatenbank bleibt aktiv.';
$lang->admin->olap->enableWorkerStartFailed    = 'Die Synchronisierungsaufgabe konnte nicht in die Hintergrundwarteschlange eingereiht werden. DuckDB wurde auf die Geschäftsdatenbank zurückgesetzt.';
$lang->admin->olap->disableQueued              = 'Abfragen verwenden wieder die Geschäftsdatenbank. Die Trigger-Bereinigung wurde eingereiht.';
$lang->admin->olap->disableQueueFailed         = 'Abfragen verwenden wieder die Geschäftsdatenbank, die Trigger-Bereinigung konnte jedoch nicht eingereiht werden.';
$lang->admin->olap->disableWorkerStartFailed   = 'Abfragen verwenden die Geschäftsdatenbank, aber die Bereinigungsaufgabe konnte nicht eingereiht werden. Prüfen Sie Hintergrunddienst und PHP-CLI-Konfiguration.';
$lang->admin->olap->disableCompleted           = 'Abfragen verwenden wieder die Geschäftsdatenbank und die Trigger-Bereinigung ist abgeschlossen.';
$lang->admin->olap->disableFailed              = 'Abfragen verwenden wieder die Geschäftsdatenbank, aber die Trigger-Bereinigung ist fehlgeschlagen. Prüfen Sie das letzte Ausführungsergebnis.';
$lang->admin->olap->workerStartFailed          = 'Die Synchronisierungsaufgabe wurde erstellt, konnte aber nicht eingereiht werden. Prüfen Sie Hintergrunddienst und PHP-CLI-Konfiguration.';
$lang->admin->olap->tablePolicy                = 'Tabellensynchronisierung';
$lang->admin->olap->enabledPolicy              = 'Aktivierungsrichtlinie';
$lang->admin->olap->triggerState               = 'Trigger-Status';
$lang->admin->olap->permissionGuidance         = 'DBA-Berechtigungshinweis';
$lang->admin->olap->invalidTable               = 'Ungültige Tabelle.';
$lang->admin->olap->invalidTablePolicy         = 'Ungültige Tabellenrichtlinie.';
$lang->admin->olap->saveTablePolicyFailed      = 'Die Tabellenrichtlinie konnte nicht gespeichert werden.';
$lang->admin->olap->tablePolicyPartial         = '%s Tabellen gespeichert; %s Tabellen fehlgeschlagen.';
$lang->admin->olap->tablePolicyTip             = 'Wählen Sie mehrere Tabellen aus, um dieselbe Richtlinie anzuwenden.';
$lang->admin->olap->enabledPolicyList          = array('core' => 'Kerntabelle', 'on_demand' => 'Bei Bedarf', 'disabled' => 'Deaktiviert', 'forbidden' => 'Verboten');
$lang->admin->olap->syncSettings               = 'Synchronisierungseinstellungen';
$lang->admin->olap->syncStatus                 = 'Synchronisierungsstatus';
$lang->admin->olap->tableSyncStateList         = array('notEnabled' => 'Nicht aktiviert', 'forbidden' => 'Nicht verfügbar', 'failed' => 'Synchronisierungsfehler', 'syncing' => 'Synchronisierung', 'pending' => 'Ausstehend', 'synced' => 'Synchronisiert', 'disabling' => 'Wird deaktiviert');
$lang->admin->olap->syncStatusOperationTip     = 'Wählen Sie Tabellen aus, um die Synchronisierung zu aktivieren oder zu deaktivieren. Nur synchronisierte Tabellen können neu aufgebaut werden.';
$lang->admin->olap->enableSyncTrigger          = 'Synchronisierung aktivieren';
$lang->admin->olap->disableSyncTrigger         = 'Synchronisierung deaktivieren';
$lang->admin->olap->syncEnabled                = 'Aktiviert';
$lang->admin->olap->syncDisabled               = 'Deaktiviert';
$lang->admin->olap->syncStatusSaving           = 'Synchronisierungsstatus wird gespeichert. Bitte warten...';
$lang->admin->olap->syncStatusSaveFailed       = 'Der Synchronisierungsstatus konnte nicht gespeichert werden. Bitte versuchen Sie es später erneut.';
$lang->admin->olap->syncActionTimeout           = 'Der Synchronisierungsvorgang dauert länger als erwartet und wird möglicherweise noch im Hintergrund ausgeführt. Prüfen Sie den Synchronisierungsstatus später.';
$lang->admin->olap->syncTriggerQueueFailed     = 'Die Trigger-Synchronisierungsaufgabe konnte nicht erstellt werden. Bitte versuchen Sie es später erneut.';
$lang->admin->olap->syncStatusSaved            = 'Synchronisierungseinstellungen gespeichert.';
$lang->admin->olap->statusRefreshFailed        = 'Der Status der Analyse-Engine konnte nicht aktualisiert werden. Bitte versuchen Sie es später erneut.';
$lang->admin->olap->triggerStateList           = array('absent' => 'Nicht installiert', 'requested' => 'Ausstehend', 'installed' => 'Installiert', 'removing' => 'Zu entfernen', 'error' => 'Fehlgeschlagen');
$lang->admin->olap->healthIssues               = 'Laufzeitprobleme';
$lang->admin->olap->estimatedRows              = 'Geschätzte Zeilen';
$lang->admin->olap->tableSize                  = 'Tabellengröße';
$lang->admin->olap->retryTriggerQueued         = 'Die Trigger-Installation wurde erneut eingereiht.';
$lang->admin->olap->retryTriggerFailed         = 'Die erneute Trigger-Installation konnte nicht eingereiht werden.';
$lang->admin->olap->retry                     = 'Erneut versuchen';
$lang->admin->olap->businessDatabase           = 'Aktuelle Geschäfts Datenbank';
$lang->admin->olap->businessDesc               = 'Geschäftsdaten direkt und in Echtzeit abfragen.';
$lang->admin->olap->duckdb                     = 'DuckDB';
$lang->admin->olap->duckdbDesc                 = 'Geschäftsdaten regelmäßig nach DuckDB synchronisieren und schneller abfragen.';
$lang->admin->olap->databaseType               = 'Datenbanktyp';
$lang->admin->olap->realtime                   = 'Echtzeitdaten';
$lang->admin->olap->analysisData               = 'Analysedaten';
$lang->admin->olap->ready                      = 'Bereit';
$lang->admin->olap->notReady                   = 'Synchronisierung ausstehend';
$lang->admin->olap->runtimeOverview            = 'Laufzeitstatus';
$lang->admin->olap->duckdbSettings             = 'DuckDB-Laufzeiteinstellungen';
$lang->admin->olap->duckdbStrictTip            = 'Wenn die DuckDB-Synchronisierung unvollständig ist oder SQL nicht ausgeführt werden kann, meldet die Abfrage einen Fehler und fällt nicht auf die Geschäfts Datenbank zurück.';
$lang->admin->olap->syncTables                 = 'Datensynchronisierung';
$lang->admin->olap->noRun                      = 'Keine Synchronisierungs Historie';
$lang->admin->olap->notRunning                 = 'Die Analyse-Engine läuft nicht. Prüfen Sie den ZenTao-Hintergrunddienst oder versuchen Sie es später erneut.';
$lang->admin->olap->queueNotRunning            = 'Die Hintergrund-Warteschlange läuft nicht. Prüfen Sie den ZenTao-Hintergrunddienst.';
$lang->admin->olap->invalidEngine              = 'Bitte eine gültige Analyse-Engine auswählen.';
$lang->admin->olap->enable                     = 'Enable DuckDB queries';
$lang->admin->olap->port                       = 'Port';
$lang->admin->olap->portDesc                   = 'Überwachungsport für Datensynchronisierung und Abfragedienste.';
$lang->admin->olap->dataRoot                   = 'Data directory';
$lang->admin->olap->syncInterval               = 'Synchronisierungsintervall';
$lang->admin->olap->syncIntervalList           = array(5 => '5 Minuten', 10 => '10 Minuten', 15 => '15 Minuten', 30 => '30 Minuten', 60 => '1 Stunde', 120 => '2 Stunden', 360 => '6 Stunden', 720 => '12 Stunden', 1440 => '24 Stunden');
$lang->admin->olap->duckdbSqlCoverage          = 'SQL-Abdeckung';
$lang->admin->olap->chartCoverage              = 'Diagramme';
$lang->admin->olap->pivotCoverage              = 'Pivot-Tabellen';
$lang->admin->olap->dataviewCoverage           = 'Datenansichten';
$lang->admin->olap->invalidSyncInterval        = 'Bitte ein gültiges Synchronisierungsintervall auswählen.';
$lang->admin->olap->syncCronUpdateFailed       = 'Die Prüfaufgabe der Analyse-Engine konnte nicht aktualisiert werden. Versuchen Sie es später erneut.';
$lang->admin->olap->generateDuckDBSQLFailed    = 'DuckDB-SQL konnte nicht generiert werden. Prüfen Sie die Konfiguration und versuchen Sie es erneut.';
$lang->admin->olap->binaryStatus               = 'Process';
$lang->admin->olap->runtimeStatus              = 'DuckDB status';
$lang->admin->olap->running                    = 'Running';
$lang->admin->olap->stopped                    = 'Stopped';
$lang->admin->olap->healthy                    = 'Healthy';
$lang->admin->olap->unhealthy                  = 'Unavailable';
$lang->admin->olap->version                    = 'Version';
$lang->admin->olap->manifestCount              = 'Dataset tables';
$lang->admin->olap->latestRun                  = 'Latest synchronization';
$lang->admin->olap->runResult                  = 'Letztes Ausführungsergebnis';
$lang->admin->olap->viewRunResult              = 'Letztes Ausführungsergebnis anzeigen';
$lang->admin->olap->runStatusList              = array('idle' => 'Inaktiv', 'queued' => 'Wartet', 'running' => 'Läuft', 'ready' => 'Bereit', 'success' => 'Erfolgreich', 'skipped' => 'Übersprungen', 'failed' => 'Fehlgeschlagen', 'disabled' => 'Deaktiviert');
$lang->admin->olap->runSuccess                 = 'Ausführung erfolgreich';
$lang->admin->olap->runFailed                  = 'Ausführung fehlgeschlagen';
$lang->admin->olap->runRunning                 = 'Ausführung läuft';
$lang->admin->olap->runQueued                  = 'Wartet auf Ausführung';
$lang->admin->olap->triggerType                = 'Auslöser';
$lang->admin->olap->triggerTypeList            = array('manual' => 'Manuell', 'cron' => 'Zeitplan', 'enable' => 'DuckDB aktivieren', 'disable' => 'Trigger bereinigen', 'on_demand' => 'Synchronisierung aktivieren', 'trigger_disable' => 'Synchronisierung deaktivieren');
$lang->admin->olap->executionTime              = 'Ausführungszeit';
$lang->admin->olap->duration                   = 'Dauer';
$lang->admin->olap->node                       = 'Knoten';
$lang->admin->olap->runID                      = 'Run ID';
$lang->admin->olap->startedBy                  = 'Gestartet von';
$lang->admin->olap->successTables              = 'Erfolgreiche Tabellen';
$lang->admin->olap->failedTables               = 'Fehlgeschlagene Tabellen';
$lang->admin->olap->tableResults               = 'Tabellenergebnisse';
$lang->admin->olap->noError                    = 'Bei dieser Ausführung sind keine Fehler aufgetreten.';
$lang->admin->olap->progress                   = 'Progress';
$lang->admin->olap->currentTable               = 'Current table';
$lang->admin->olap->processedRows              = 'Processed rows';
$lang->admin->olap->rebuildData                = 'Tabellendaten neu aufbauen';
$lang->admin->olap->rebuildTitle               = 'Tabellen zum Neuaufbau auswählen';
$lang->admin->olap->rebuild                    = 'Rebuild selected tables';
$lang->admin->olap->selectTable                = 'Select at least one table to rebuild.';
$lang->admin->olap->selectEnableTable          = 'Wählen Sie mindestens eine Tabelle aus, deren Synchronisierung aktiviert werden soll.';
$lang->admin->olap->selectDisableTable         = 'Wählen Sie mindestens eine Tabelle aus, deren Synchronisierung deaktiviert werden soll.';
$lang->admin->olap->rebuildDisabledTables      = 'Nur Tabellen mit aktivierter Synchronisierung können neu aufgebaut werden. Bei den folgenden Tabellen ist die Synchronisierung nicht aktiviert: %s. Aktivieren Sie die Synchronisierung oder heben Sie die Auswahl dieser Tabellen auf.';
$lang->admin->olap->rebuildDisabledCount       = 'Nur Tabellen mit aktivierter Synchronisierung können neu aufgebaut werden. Bei %d ausgewählten Tabellen ist die Synchronisierung nicht aktiviert. Aktivieren Sie die Synchronisierung oder heben Sie die Auswahl dieser Tabellen auf.';
$lang->admin->olap->rebuilding                 = 'Die Neuaufbau-Aufgabe wird übermittelt. Bitte warten...';
$lang->admin->olap->rebuildRequestFailed       = 'Die Neuaufbau-Anfrage ist fehlgeschlagen. Bitte versuchen Sie es später erneut.';
$lang->admin->olap->rebuildStarted             = 'Die Neuaufbau-Aufgabe wurde gestartet und synchronisiert jetzt die Daten.';
$lang->admin->olap->rebuildCompleted           = 'Der Daten-Neuaufbau wurde abgeschlossen.';
$lang->admin->olap->rebuildFailed              = 'Der Daten-Neuaufbau ist fehlgeschlagen. Bitte versuchen Sie es später erneut.';
$lang->admin->olap->invalidPort                = 'The port must be between 1 and 65535.';
$lang->admin->olap->invalidDataRoot            = 'The data directory is required.';
$lang->admin->olap->dataRootTip                = 'Speicherverzeichnis für DuckDB-Daten.';
$lang->admin->olap->dataRootMustBeAbsolute     = 'Das Datenverzeichnis muss einen absoluten Pfad verwenden.';
$lang->admin->olap->dataRootInvalid            = 'Das Datenverzeichnis ist ungültig. Wählen Sie ein anderes Verzeichnis.';
$lang->admin->olap->dataRootInWebRoot          = 'Das Datenverzeichnis darf nicht im Web-Root liegen, da Analysedaten und Zugriffstoken sonst direkt heruntergeladen werden könnten. Wählen Sie ein Verzeichnis außerhalb des Web-Roots.';
$lang->admin->olap->syncInProgress             = 'Die Analysedaten werden synchronisiert oder umgeschaltet. Warten Sie, bis die aktuelle Aufgabe beendet ist, und versuchen Sie es erneut.';
$lang->admin->olap->syncLeaseConflict          = 'Die Analyse-Engine wird bereits von einer anderen Anfrage umgeschaltet. Versuchen Sie es später erneut.';
$lang->admin->olap->syncLeaseUnavailable       = 'Der Synchronisierungsstatus konnte nicht gelesen werden. Prüfen Sie die Datenbankverbindung oder versuchen Sie es später erneut.';
$lang->admin->olap->syncStateResetFailed       = 'Das neue Datenverzeichnis wurde gestartet, aber der Synchronisierungsstatus konnte nicht zurückgesetzt werden. Versuchen Sie es später erneut.';
$lang->admin->olap->engineSwitchResetFailed    = 'Die bisherigen Synchronisierungsdatensätze und -einstellungen konnten nicht gelöscht werden. Der Wechsel wurde abgebrochen. Versuchen Sie es später erneut.';
$lang->admin->olap->resetIncomplete            = 'Die bisherigen Analyse-Manifeste wurden verworfen, der Wechsel ist aber unvollständig. Aktivieren Sie DuckDB erneut, um den Datensatz vollständig neu aufzubauen.';
$lang->admin->olap->dataRootChangedQueued      = 'Das Datenverzeichnis wurde aktualisiert; das alte Verzeichnis bleibt unverändert. Ein vollständiger Neuaufbau für das neue Verzeichnis wurde eingereiht.';
$lang->admin->olap->dataRootChangedQueueFailed = 'Das Datenverzeichnis wurde aktualisiert, aber der vollständige Neuaufbau konnte nicht eingereiht werden. Starten Sie ihn später manuell oder warten Sie auf den Zeitplan.';
$lang->admin->olap->binaryMissing              = 'Der ausführbare ZenTao-Hintergrunddienst wurde nicht gefunden. Prüfen Sie, ob bin/daemon vorhanden und ausführbar ist.';
$lang->admin->olap->runtimeStartFailed         = 'Die Analyse-Engine konnte nicht gestartet werden. Das System hat bereits versucht, sie automatisch wiederherzustellen. Prüfen Sie es später erneut; wenn das Problem weiterhin besteht, sehen Sie im Diagnoseprotokoll nach.';
$lang->admin->olap->runtimeStartDiagnosis      = 'Der Analyse-Engine-Dienst konnte nicht gestartet werden. Prüfen Sie, ob der ausgewählte Port bereits von einem anderen Programm verwendet wird und ob das Datenverzeichnis zugänglich ist, und versuchen Sie es erneut. Wenn der Fehler weiterhin auftritt, sehen Sie im Diagnoseprotokoll der Analyse-Engine nach.';
$lang->admin->olap->recheck                    = 'Erneut prüfen';
$lang->admin->olap->table                      = 'Table';
$lang->admin->olap->sourceType                 = 'Quelle';
$lang->admin->olap->builtinTable               = 'Integrierte Tabelle';
$lang->admin->olap->workflowTable              = 'Workflow-Tabelle';
$lang->admin->olap->workflowTag                = 'Workflow';
$lang->admin->olap->status                     = 'Status';
$lang->admin->olap->generation                 = 'Generation';
$lang->admin->olap->lastSuccess                = 'Last success';
$lang->admin->olap->lastError                  = 'Last error';
$lang->admin->olap->saveSettings               = 'Save';

/* Charset. */
$lang->admin->charset         = 'Charset';
$lang->admin->charsetHasDiff  = '%s tables need to be updated.';
$lang->admin->charsetChanging = 'Updating the charset of table %s...';
$lang->admin->charsetSuccess  = 'The charset of table %s has been converted.';
$lang->admin->charsetFail     = 'Failed to convert the charset of table %s. Reason: %s.';
$lang->admin->charsetFailed   = 'Failed';
$lang->admin->charsetFinished = 'Charset conversion completed: %s succeeded, %s total.';

/* Database views. */
$lang->admin->dbView           = 'Database Views';
$lang->admin->dbViewTips       = 'Detected %s database views that can be updated.';
$lang->admin->dbViewRegenerate = 'Updating database view %s...';
$lang->admin->dbViewSuccess    = 'Database view %s has been updated.';
$lang->admin->dbViewFail       = 'Failed to update database view %s.';
$lang->admin->dbViewResult     = 'Database views updated: %s succeeded, %s total.';
$lang->admin->dbViewFailed     = 'Some database views failed to update. Please retry later.';

$lang->admin->mon              = 'month';
$lang->admin->day              = 'day';
$lang->admin->updateDynamics   = 'updateDynamics';
$lang->admin->updatePatch      = 'updatePatch';
$lang->admin->upgradeRecommend = 'upgradeRecommend';
$lang->admin->zentaoUsed       = '';

$lang->admin->api                  = 'API';
$lang->admin->log                  = 'Log';
$lang->admin->setting              = 'Einstellungen';
$lang->admin->setFlow              = 'Set Flow';
$lang->admin->pluginRecommendation = 'Recommended plug-ins';
$lang->admin->zentaoInfo           = 'ZenTao information';
$lang->admin->officialAccount      = 'WeChat Official Account';
$lang->admin->publicClass          = 'Public class';
$lang->admin->days                 = 'Gültige Tage';
$lang->admin->resetPWDByMail       = 'Reset the password via the email';
$lang->admin->followUs             = 'Follow Us';
$lang->admin->followUsContent      = 'Check out ZenTao news, events, and support at any time';

$lang->admin->info = new stdclass();
$lang->admin->info->version = 'Aktuelle Version ist %s. ';
$lang->admin->info->links   = 'You can visit links below';
$lang->admin->info->account = 'Ihr ZenTao Konto ist %s.';
$lang->admin->info->log     = 'Logs die über die Gültigen Tage hinausgehen werden gelöscht. Aufgabenplanung muss laufen (cron).';

$lang->admin->notice = new stdclass();
$lang->admin->notice->register                = "Hinweiß: Sie haben sich nicht bei ZenTao (www.zentao.pm) registriert. %s um die aktuellen Updates und News zu erhalten.";
$lang->admin->notice->ignore                  = "Ignorieren";
$lang->admin->notice->int                     = "『%s』sollte eine positive Zahl sein.";
$lang->admin->notice->confirmDisableStoryType = "‘{type}’ Funktion geschlossen, das System wird alle Geschichten entfernen, die mit dem Projekt und der Ausführung verknüpkt sind, die Operation ist irreversibel";
$lang->admin->notice->openDependFeature       = 'Using "{source}" function requires enabling "{target}" function synchronously.';
$lang->admin->notice->closeDependFeature      = 'Closing "{source}" function requires synchronously closing "{target}" function.';

$lang->admin->registerNotice = new stdclass();
$lang->admin->registerNotice->common     = 'Register Account';
$lang->admin->registerNotice->caption    = 'In der Zentao Community registieren';
$lang->admin->registerNotice->click      = 'Bitte registieren Sie sich hier';
$lang->admin->registerNotice->lblAccount = 'mindestens 3 Zeichen bitte; mit Buchsten und Ziffern.';
$lang->admin->registerNotice->lblPasswd  = 'mindestens 6 Zeichen bitte; mit Buchsten und Ziffern.';
$lang->admin->registerNotice->submit     = 'Registieren';
$lang->admin->registerNotice->submitHere = 'RegistierenHere';
$lang->admin->registerNotice->bind       = "Verbinde bestehendes Konto";
$lang->admin->registerNotice->success    = "Sie haben sich erfolgreich registriert!";

$lang->admin->bind = new stdclass();
$lang->admin->bind->caption = 'Konto verknüpfen';
$lang->admin->bind->success = "Konto wurde verknüpft!";
$lang->admin->bind->submit  = "Binden";

$lang->admin->setModule = new stdclass();
$lang->admin->setModule->module   = 'Module';
$lang->admin->setModule->optional = 'Optional';
$lang->admin->setModule->opened   = 'Opened';
$lang->admin->setModule->closed   = 'Closed';

$lang->admin->setModule->my       = 'My';
$lang->admin->setModule->product  = $lang->productCommon;
$lang->admin->setModule->project  = $lang->projectCommon;
$lang->admin->setModule->qa       = 'QA';
$lang->admin->setModule->assetlib = 'Assetlib';
$lang->admin->setModule->other    = 'Other';

$lang->admin->setModule->program        = 'Program';
$lang->admin->setModule->testsuite      = 'Testsuite';
$lang->admin->setModule->automated      = 'Automated';
$lang->admin->setModule->AI             = 'AI';
$lang->admin->setModule->BI             = 'BI';
$lang->admin->setModule->workestimation = 'Work Estimation';
$lang->admin->setModule->score          = 'Score';
$lang->admin->setModule->repo           = 'Repo';
$lang->admin->setModule->issue          = 'Issue';
$lang->admin->setModule->risk           = 'Risk';
$lang->admin->setModule->opportunity    = 'Opportunity';
$lang->admin->setModule->process        = 'Process';
$lang->admin->setModule->auditplan      = 'QA';
$lang->admin->setModule->meeting        = 'Meeting';
$lang->admin->setModule->roadmap        = 'Roadmap';
$lang->admin->setModule->track          = 'Track';
$lang->admin->setModule->ER             = $lang->ERCommon;
$lang->admin->setModule->UR             = $lang->URCommon;
$lang->admin->setModule->deliverable    = 'Deliverable';
$lang->admin->setModule->cm             = 'Baseline';
$lang->admin->setModule->change         = 'Project Change';
$lang->admin->setModule->researchplan   = 'Researchplan';
$lang->admin->setModule->gapanalysis    = 'Gapanalysis';
$lang->admin->setModule->storylib       = 'Story Lib';
$lang->admin->setModule->caselib        = 'Case Lib';
$lang->admin->setModule->issuelib       = 'Issue Lib';
$lang->admin->setModule->risklib        = 'Risk Lib';
$lang->admin->setModule->opportunitylib = 'Opportunity Lib';
$lang->admin->setModule->practicelib    = 'Practice Lib';
$lang->admin->setModule->componentlib   = 'Component Lib';
$lang->admin->setModule->devops         = 'DevOps';
$lang->admin->setModule->deliverable    = 'Deliverable';
$lang->admin->setModule->kanban         = 'Kanban';
$lang->admin->setModule->OA             = 'OA';
$lang->admin->setModule->deploy         = 'Deploy';
$lang->admin->setModule->traincourse    = 'Traincourse';
$lang->admin->setModule->setCode        = 'Code';
$lang->admin->setModule->measrecord     = 'Measrecord';

$lang->admin->safe = new stdclass();
$lang->admin->safe->common                   = 'Sicherheits-Regeln';
$lang->admin->safe->set                      = 'PasswortStärke';
$lang->admin->safe->password                 = 'Passwort Stärke';
$lang->admin->safe->weak                     = 'Schwache Passwörter';
$lang->admin->safe->reason                   = 'Typ';
$lang->admin->safe->checkWeak                = 'Schwache Passwörter prüfen';
$lang->admin->safe->changeWeak               = 'Ihr Passwort ist schwach. Bitte ändern.';
$lang->admin->safe->loginCaptcha             = 'Login using CAPTCHA';
$lang->admin->safe->modifyPasswordFirstLogin = 'Passwort nach der ersten Anmeldung ändern';
$lang->admin->safe->passwordStrengthWeak     = 'The password strength is weaker than the system settings.';

$lang->admin->safe->modeList[0] = 'N/A';
$lang->admin->safe->modeList[1] = 'Medium';
$lang->admin->safe->modeList[2] = 'Stark';

$lang->admin->safe->modeRuleList[1] = 'Beinhaltet Groß und Kleinbuchstaben sowie Ziffern. Länge ≥ 6.';
$lang->admin->safe->modeRuleList[2] = ' ≥ 10 letters, combination of uppercase, lowercase letters, numbers, and special symbols.';

$lang->admin->safe->reasonList['weak']     = 'Bekannte Schwache Passwörter';
$lang->admin->safe->reasonList['account']  = 'Entspricht ihrem Konto';
$lang->admin->safe->reasonList['mobile']   = 'Entspricht Ihrer Mobilnummer';
$lang->admin->safe->reasonList['phone']    = 'Entspricht Ihrer Telefonnummer';
$lang->admin->safe->reasonList['birthday'] = 'Entspricht Ihrem Geburtstag';

$lang->admin->safe->modifyPasswordList[1] = 'Ja';
$lang->admin->safe->modifyPasswordList[0] = 'Nein';

$lang->admin->safe->loginCaptchaList[1] = 'Ja';
$lang->admin->safe->loginCaptchaList[0] = 'Nein';

$lang->admin->safe->resetPWDList[1] = 'ON';
$lang->admin->safe->resetPWDList[0] = 'Off';

$lang->admin->safe->noticeMode     = 'The password will be checked when creating and modifying user information, and changing passwords.';
$lang->admin->safe->noticeWeakMode = 'The password will be checked when logging into the system, creating and modifying user information, and changing passwords.';
$lang->admin->safe->noticeStrong   = 'The longer the password, the more letters, numbers, or special characters it contains, and the less repetitive the password, the more secure it is!';
$lang->admin->safe->noticeGd       = 'Your server does not have GD module installed or enabled FreeType support, you cannot use the Captcha function, Please use it after installation.';

$lang->admin->menuSetting['system']['name']        = 'System';
$lang->admin->menuSetting['system']['desc']        = 'System elements configuration, such as backup, chat, security etc.';
$lang->admin->menuSetting['user']['name']          = 'User';
$lang->admin->menuSetting['user']['desc']          = 'Manage departments,add members and group configuration permissions.';
$lang->admin->menuSetting['switch']['name']        = 'Switch';
$lang->admin->menuSetting['switch']['desc']        = 'Turn on and off some functions of the system.';
$lang->admin->menuSetting['model']['name']         = 'Model';
$lang->admin->menuSetting['model']['desc']         = 'Configure different project management models and project common elements.';
$lang->admin->menuSetting['feature']['name']       = 'Feature';
$lang->admin->menuSetting['feature']['desc']       = 'Configure the elements of the system according to the function menu.';
$lang->admin->menuSetting['template']['name']      = 'Template';
$lang->admin->menuSetting['template']['desc']      = 'Configure the template type and template content of the document.';
$lang->admin->menuSetting['message']['name']       = 'Message';
$lang->admin->menuSetting['message']['desc']       = 'Configure notification paths and customize the actions to be notified.';
$lang->admin->menuSetting['extension']['name']     = 'Extension';
$lang->admin->menuSetting['extension']['desc']     = 'Browse and install plugins.';
$lang->admin->menuSetting['dev']['name']           = 'Develop';
$lang->admin->menuSetting['dev']['desc']           = 'Support for secondary development of the system.';
$lang->admin->menuSetting['convert']['name']       = 'Data Import';
$lang->admin->menuSetting['convert']['desc']       = 'Data import from third-party systems.';
$lang->admin->menuSetting['adminregister']['name'] = 'ZenTao community';
$lang->admin->menuSetting['adminregister']['desc'] = 'Get the project management resources, tech support, and try out demo versions.';

$lang->admin->updateDynamics   = 'Dynamics';
$lang->admin->updatePatch      = 'Patch';
$lang->admin->upgradeRecommend = 'Recommend Upgrade';
$lang->admin->zentaoUsed       = 'You have used ZenTao';
$lang->admin->noPriv           = 'You have no permission to visit this block.';

$lang->admin->openTag = 'ZenTao Opensource ';
$lang->admin->bizTag  = 'ZenTao Biz ';
$lang->admin->maxTag  = 'ZenTao Max ';
$lang->admin->ipdTag  = 'ZenTao IPD';

$lang->admin->bizInfoURL    = 'https://www.zentao.net/page/enterprise.html';
$lang->admin->maxInfoURL    = 'https://www.zentao.net/page/max.html';
$lang->admin->productDetail = 'Detail';
$lang->admin->productFeature['biz'][] = 'Feedback Management';
$lang->admin->productFeature['biz'][] = 'Task Gantt Charts/Calendar/Effort';
$lang->admin->productFeature['biz'][] = 'MS Word/Excel Import & Export';
$lang->admin->productFeature['biz'][] = 'LDAP Support';
$lang->admin->productFeature['max'][] = 'Project Metrics';
$lang->admin->productFeature['max'][] = 'Asset Library';
$lang->admin->productFeature['max'][] = 'QA Plan';
$lang->admin->productFeature['max'][] = 'Opportunity/Risk/Issues Management';
$lang->admin->productFeature['ipd'][] = 'Built-in requirement pool management for requirement collection and distribution';
$lang->admin->productFeature['ipd'][] = 'Complete support for product roadmap planning and project initiation process';
$lang->admin->productFeature['ipd'][] = 'Provides comprehensive market management, research management and report management';
$lang->admin->productFeature['ipd'][] = 'Provides complete IPD R&D process with built-in TR and DCP reviews';

$lang->admin->community = new stdclass();
$lang->admin->community->registerTitle       = 'Join Us';
$lang->admin->community->skip                = 'Skip';
$lang->admin->community->uxPlanTitle         = 'ZenTao User Experience Improvement Program';
$lang->admin->community->loginFailed         = 'Login failed';
$lang->admin->community->loginFailedMobile   = 'Please provide your phone number';
$lang->admin->community->loginFailedCode     = 'Please fill in the verification code';
$lang->admin->community->officialWebsite     = '<span style="font-size: 12px;">ZenTao Official website </span>';
$lang->admin->community->uxPlanWithBookTitle = ' ZenTao User Experience Improvement Program ';
$lang->admin->community->uxPlanStatusTitle   = 'to help us improve.';
$lang->admin->community->mobile              = 'phone number';
$lang->admin->community->smsCode             = 'Verification code';
$lang->admin->community->sendCode            = 'Get code';
$lang->admin->community->join                = 'join the';
$lang->admin->community->joinDesc            = 'and help us understand the usage of the product';
$lang->admin->community->captchaTip          = 'verification code';
$lang->admin->community->sure                = 'Confirm';
$lang->admin->community->unBindText          = 'Disconnect';
$lang->admin->community->welcome             = 'Join Us';
$lang->admin->community->welcomeForBound     = "You're joined the ZenTao community. your account:";
$lang->admin->community->advantage1          = 'PM resources';
$lang->admin->community->advantage2          = 'Technical support';
$lang->admin->community->advantage3          = 'Demos';
$lang->admin->community->advantage4          = 'User manual';
$lang->admin->community->goCommunity         = 'Visit Community';
$lang->admin->community->giftPackage         = 'Gift package';
$lang->admin->community->enterMobile         = 'Please enter your phone number';
$lang->admin->community->enterCode           = 'Please enter the verification code';
$lang->admin->community->goBack              = 'back';
$lang->admin->community->reSend              = 'resend';
$lang->admin->community->unbindTitle         = 'Are you sure you want to disconnect from the ZenTao website?';
$lang->admin->community->unbindContent       = 'After unbinding, it will not be possible to directly redirect to the official website of Zen Buddhism through ZenTao Buddhism software';
$lang->admin->community->cancelButton        = 'Cancel';
$lang->admin->community->unbindButton        = 'Disconnect';
$lang->admin->community->joinSuccess         = 'Success';
$lang->admin->community->receiveGiftPackage  = 'Collect gift package';
$lang->admin->community->giftPackageSuccess  = 'Success';

$lang->admin->community->positionList['Project Manager']        = 'Project Manager';
$lang->admin->community->positionList['R&D Supervisor']         = 'R&D Supervisor';
$lang->admin->community->positionList['Operation']              = 'Operation';
$lang->admin->community->positionList['Procurement']            = 'Procurement';
$lang->admin->community->positionList['Product Manager']        = 'Product Manager';
$lang->admin->community->positionList['UI/UX Design']           = 'UI/UX Design';
$lang->admin->community->positionList['Front Development']      = 'Front Development';
$lang->admin->community->positionList['Backend Development']    = 'Backend Development';
$lang->admin->community->positionList['Full Stack Development'] = 'Full Stack Development';
$lang->admin->community->positionList['Testing/QA']             = 'Testing/QA';
$lang->admin->community->positionList['Architect']              = 'Architect';

$lang->admin->community->solvedProblems['Product Management']    = 'Product Management';
$lang->admin->community->solvedProblems['Project Management']    = 'Project Management';
$lang->admin->community->solvedProblems['BUG Management']        = 'BUG Management';
$lang->admin->community->solvedProblems['Workflow Management']   = 'Workflow Management';
$lang->admin->community->solvedProblems['Efficiency Management'] = 'Efficiency Management';
$lang->admin->community->solvedProblems['Document Management']   = 'Document Management';
$lang->admin->community->solvedProblems['Feedback Management']   = 'Feedback Management';
$lang->admin->community->solvedProblems['Other']                 = 'Other';

$lang->admin->community->giftPackageFormNickname = 'How should I address you';
$lang->admin->community->giftPackageFormPosition = 'Your position';
$lang->admin->community->giftPackageFormCompany  = 'Company name';
$lang->admin->community->giftPackageFormQuestion = 'What project management problems do you want to use ZenTao to solve';

$lang->admin->community->giftPackageFailed         = 'Submission failed';
$lang->admin->community->giftPackageFailedNickname = 'Please fill in your name';
$lang->admin->community->giftPackageFailedPosition = 'Please fill in the position';
$lang->admin->community->giftPackageFailedCompany  = 'Please fill in the company name';

$lang->admin->community->uxPlan = new stdclass();
$lang->admin->community->uxPlan->agree  = 'Agreed';
$lang->admin->community->uxPlan->cancel = 'Canceled';

$lang->admin->community->unBind = new stdclass();
$lang->admin->community->unBind->success = 'Disconnect';

$lang->admin->metricLib = new stdclass();
$lang->admin->metricLib->common = 'Metrikbibliothek';

include dirname(__FILE__) . '/menu.php';
