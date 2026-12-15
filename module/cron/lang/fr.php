<?php
$lang->cron->common       = 'Cron';
$lang->cron->id           = 'ID';
$lang->cron->buildin      = 'Build In';
$lang->cron->index        = 'Accueil Cron List';
$lang->cron->list         = 'Tâches';
$lang->cron->create       = 'Ajouter';
$lang->cron->createAction = 'Ajouter Cron';
$lang->cron->edit         = 'Editer Cron';
$lang->cron->delete       = 'Supprimer Cron';
$lang->cron->toggle       = 'Activer/Désactiver';
$lang->cron->turnon       = 'On/Off';
$lang->cron->openProcess  = 'Redémarrer';
$lang->cron->restart      = 'Redémarrer Cron';
$lang->cron->m            = 'Minute';
$lang->cron->h            = 'Heure';
$lang->cron->dom          = 'Jour';
$lang->cron->mon          = 'Mois';
$lang->cron->dow          = 'Semaine';
$lang->cron->command      = 'Commande';
$lang->cron->status       = 'Statut';
$lang->cron->type         = 'Type';
$lang->cron->remark       = 'Commentaire';
$lang->cron->lastTime     = 'Dernier Run';
$lang->cron->runHistory   = 'Historique';
$lang->cron->queueStatus  = 'Statut';
$lang->cron->attempts     = 'Tentatives';
$lang->cron->createdAt    = 'Créé';
$lang->cron->finishedAt   = 'Terminé';
$lang->cron->duration     = 'Durée';
$lang->cron->error        = 'Erreur';
$lang->cron->noQueueRuns  = "Aucun historique d'exécution.";

$lang->cron->turnonList['1'] = 'On';
$lang->cron->turnonList['0'] = 'Off';

$lang->cron->statusList['normal']  = 'Normal';
$lang->cron->statusList['running'] = 'Running';
$lang->cron->statusList['stop']    = 'Stop';

$lang->cron->queueStatusList['queued']    = 'En attente';
$lang->cron->queueStatusList['running']   = 'En cours';
$lang->cron->queueStatusList['retrying']  = 'Nouvelle tentative';
$lang->cron->queueStatusList['succeeded'] = 'Réussi';
$lang->cron->queueStatusList['failed']    = 'Échec';
$lang->cron->queueStatusList['skipped']   = 'Ignoré';
$lang->cron->queueStatusList['canceled']  = 'Annulé';

$lang->cron->typeList['zentao'] = 'Self Call';
global $config;
if($config->features->cronSystemCall) $lang->cron->typeList['system'] = 'Command Système';

$lang->cron->toggleList['start'] = 'Activer';
$lang->cron->toggleList['stop']  = 'Désactiver';

$lang->cron->confirmDelete = 'Voulez-vous supprimer ce cron ?';
$lang->cron->confirmTurnon = 'Voulez-vous arrêter le cron ?';
$lang->cron->introduction  = <<<EOD
<p>Cron is set to do scheduled actions, such as update burndown chart, backup, etc.</p>
<p>Features of Cron need to be improved, so it is turned off by default.</p>
EOD;
$lang->cron->confirmOpen = <<<EOD
<p>Do you want to turn it on?<a href="%s"><strong>Turn On Cron<strong></a></p>
EOD;

$lang->cron->notice = new stdclass();
$lang->cron->notice->m    = 'Range:0-59，"*" signifie les nombres dans la plage, "/" signifie "par", "-" indique la plage.';
$lang->cron->notice->h    = 'Range:0-23';
$lang->cron->notice->dom  = 'Range:1-31';
$lang->cron->notice->mon  = 'Range:1-12';
$lang->cron->notice->dow  = 'Range:0-6';
$lang->cron->notice->executionMode = array();
$lang->cron->notice->executionMode['daemon']  = 'Les tâches cron sont exécutées par le processus autonome daemon. Cliquez sur Redémarrer pour relancer son planificateur et ses consommateurs.';
$lang->cron->notice->executionMode['web']     = 'Les tâches cron sont exécutées par le fallback Web PHP-FPM pendant au maximum 300 secondes par lancement. Cliquez sur Redémarrer pour relancer le planificateur de secours.';
$lang->cron->notice->executionMode['stopped'] = 'Aucun planificateur daemon ou fallback Web n’est actuellement détecté. Cliquez sur Redémarrer pour lancer le fallback Web PHP-FPM.';
$lang->cron->notice->restartDaemonSuccess = 'Le planificateur et les consommateurs de daemon ont été relancés.';
$lang->cron->notice->restartDaemonFail    = 'Échec du redémarrage de daemon : %s';
$lang->cron->notice->restartWebSuccess    = 'Le planificateur de secours Web PHP-FPM a été relancé.';
$lang->cron->notice->errorRule = '"%s" invalide';
$lang->cron->notice->errorType = 'You cannot create scheduled tasks of operating system command types';
