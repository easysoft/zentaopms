<?php
$lang->cron->common       = 'Geplante Tasks';
$lang->cron->id           = 'ID';
$lang->cron->buildin      = 'Build In';
$lang->cron->index        = 'Geplante Tasks List';
$lang->cron->list         = 'Tasks';
$lang->cron->create       = 'Hinzufügen';
$lang->cron->createAction = 'Add Cron';
$lang->cron->edit         = 'Bearbeiten';
$lang->cron->delete       = 'Löschen';
$lang->cron->toggle       = 'Aktivieren/Deaktivieren';
$lang->cron->turnon       = 'Ein/Aus';
$lang->cron->openProcess  = 'Neustart';
$lang->cron->restart      = 'Neustart Tasks';
$lang->cron->m            = 'Minute';
$lang->cron->h            = 'Stunde';
$lang->cron->dom          = 'Tag';
$lang->cron->mon          = 'Monat';
$lang->cron->dow          = 'Woche';
$lang->cron->command      = 'Befehl';
$lang->cron->status       = 'Status';
$lang->cron->type         = 'Typ';
$lang->cron->remark       = 'Bemerkung';
$lang->cron->lastTime     = 'Letze Ausführung';
$lang->cron->runHistory   = 'Ausführungsverlauf';
$lang->cron->queueStatus  = 'Status';
$lang->cron->attempts     = 'Versuche';
$lang->cron->createdAt    = 'Erstellt';
$lang->cron->finishedAt   = 'Beendet';
$lang->cron->duration     = 'Dauer';
$lang->cron->error        = 'Fehler';
$lang->cron->noQueueRuns  = 'Kein Ausführungsverlauf.';

$lang->cron->turnonList['1'] = 'On';
$lang->cron->turnonList['0'] = 'Shutdown';

$lang->cron->statusList['normal']  = 'Geplant';
$lang->cron->statusList['running'] = 'Läuft';
$lang->cron->statusList['stop']    = 'Gestoppt';

$lang->cron->queueStatusList['queued']    = 'Wartet';
$lang->cron->queueStatusList['running']   = 'Läuft';
$lang->cron->queueStatusList['retrying']  = 'Wiederholung';
$lang->cron->queueStatusList['succeeded'] = 'Erfolgreich';
$lang->cron->queueStatusList['failed']    = 'Fehlgeschlagen';
$lang->cron->queueStatusList['skipped']   = 'Übersprungen';
$lang->cron->queueStatusList['canceled']  = 'Abgebrochen';

$lang->cron->typeList['zentao'] = 'Selbstaufruf';
global $config;
if($config->features->cronSystemCall) $lang->cron->typeList['system'] = 'System Kommando';

$lang->cron->toggleList['start'] = 'Aktivieren';
$lang->cron->toggleList['stop']  = 'Deaktivieren';

$lang->cron->confirmDelete = 'Möchten Sie den geplanten Task löschen?';
$lang->cron->confirmTurnon = 'Möchten Sie die geplanten Tasks abschalten?';
$lang->cron->introduction  = <<<EOD
<p>Cron is set to do scheduled actions, such as update burndown chart, backup, etc.</p>
<p>Features of Cron need to be improved, so it is turned off by default.</p>
EOD;
$lang->cron->confirmOpen = <<<EOD
<p>Do you want to turn it on?<a href="%s"><strong>Turn On Cron<strong></a></p>
EOD;

$lang->cron->notice = new stdclass();
$lang->cron->notice->m    = 'Bereich:0-59，"*" means the numbers within the range, "/" means "per", "-" means ranger.';
$lang->cron->notice->h    = 'Bereich:0-23';
$lang->cron->notice->dom  = 'Bereich:1-31';
$lang->cron->notice->mon  = 'Bereich:1-12';
$lang->cron->notice->dow  = 'Bereich:0-6';
$lang->cron->notice->executionMode = array();
$lang->cron->notice->executionMode['daemon']  = 'Cron wird vom eigenständigen daemon-Prozess ausgeführt. Ein Klick auf Neustart startet Scheduler und Consumer neu.';
$lang->cron->notice->executionMode['web']     = 'Cron wird vom PHP-FPM-Web-Fallback ausgeführt und läuft pro Start höchstens 300 Sekunden. Ein Klick auf Neustart startet den Fallback-Scheduler neu.';
$lang->cron->notice->executionMode['stopped'] = 'Es wurde kein daemon- oder Web-Fallback-Scheduler gefunden. Ein Klick auf Neustart startet den PHP-FPM-Web-Fallback.';
$lang->cron->notice->restartDaemonSuccess = 'Scheduler und Consumer von daemon wurden neu gestartet.';
$lang->cron->notice->restartDaemonFail    = 'daemon konnte nicht neu gestartet werden: %s';
$lang->cron->notice->restartWebSuccess    = 'Der PHP-FPM-Web-Fallback-Scheduler wurde neu gestartet.';
$lang->cron->notice->errorRule = '"%s" ist nicht gültig';
$lang->cron->notice->errorType = 'You cannot create scheduled tasks of operating system command types';
