<?php
$lang->zai->setting    = 'Configuration ZAI';
$lang->zai->appID      = 'ID Application';
$lang->zai->host       = 'Hôte';
$lang->zai->port       = 'Port';
$lang->zai->token      = 'Clé Application';
$lang->zai->adminToken = 'Clé Admin';
$lang->zai->apiKey     = 'Clé API';
$lang->zai->addSetting = 'Ajouter Configuration ZAI';

$lang->zai->testConnection           = 'Tester la connexion';
$lang->zai->serverConnection         = 'Connexion du serveur ZenTao à ZAI';
$lang->zai->serverConnectionSuccess  = 'Connexion établie avec ZAI (version %s).';
$lang->zai->serverConnectionFailed   = 'Le serveur ZenTao n’a pas pu se connecter au serveur ZAI pour en lire la version. Vérifiez que le serveur ZAI est également accessible depuis le serveur ZenTao.';
$lang->zai->checkNoResult            = 'Impossible de récupérer le résultat du test. Veuillez réessayer.';
$lang->zai->invalidServerAddress     = 'Saisissez un hôte valide et, si nécessaire, un port.';
$lang->zai->configurationUnavailable = 'Configuration ZAI non disponible.';
$lang->zai->illegalZentaoUser        = 'Utilisateur Zentao illégal !';
$lang->zai->onlyPostRequest          = 'Cette opération ne prend en charge que les requêtes POST.';
$lang->zai->vectorizedAlreadyEnabled = 'La vectorisation des données est déjà activée.';
$lang->zai->vectorizedEnabled        = 'Vectorisation des données activée.';
$lang->zai->authenticationFailed     = 'Échec de l\'authentification !';
$lang->zai->syncRequestFailed        = 'Échec de la demande de synchronisation, veuillez réessayer plus tard';
$lang->zai->syncingHint              = 'Les données vectorisées seront synchronisées automatiquement en arrière-plan.';
$lang->zai->enqueueHint              = 'Des données historiques non mises en file d\'attente ont été détectées. Cliquez sur « Continuer la mise en file » pour commencer.';
$lang->zai->enqueueResult            = "Mise en file %s, déjà <strong class='%scount'>%s</strong> enregistrements;";
$lang->zai->enqueueFinished          = 'Mise en file des données historiques terminée. La tâche planifiée synchronisera automatiquement.';
$lang->zai->enqueueContinue          = 'Continuer la mise en file';
$lang->zai->syncedWithFailedHint     = 'Certaines données de synchronisation ont échoué. Le système réessayera automatiquement.';
$lang->zai->cannotFindMemoryInZai    = 'Impossible de trouver la base de connaissances avec la clé spécifiée dans ZAI, veuillez réactiver la vectorisation.';
$lang->zai->confirmResetSync         = 'Voulez-vous réinitialiser l\'état de synchronisation ? Cela créera une nouvelle base de connaissances dans ZAI.';
$lang->zai->lastFailReason           = 'Raison de l\'échec';
$lang->zai->settingTips              = 'Veuillez installer le <a class="btn btn-link text-primary px-1" style="text-decoration: none;" href="%s" target="_blank">service ZAI</a> pour obtenir la clé.';
$lang->zai->settingSavedSuccess      = 'Configuration ZAI modifiée avec succès. Actualisez le navigateur pour que les modifications prennent effet.';

$lang->zai->zentaoVectorization       = 'Vectorisation des Données Zentao';
$lang->zai->vectorized                = 'Vectorisation des Données';
$lang->zai->vectorizedIntro           = 'La vectorisation des données convertira les données générées dans le système Zentao en vecteurs pour référence dans les conversations IA, permettant à l\'IA de répondre aux questions plus précisément.';
$lang->zai->vectorizedUnavailableHint = 'Veuillez d\'abord configurer l\'application ZAI et vous assurer que le service ZAI est disponible.';
$lang->zai->callZaiAPIFailed          = 'Échec de l\'appel à l\'API ZAI (%s) : %s';

$lang->zai->vectorizedStatus = 'État';
$lang->zai->syncProgress     = 'Progrès de Synchronisation';
$lang->zai->syncingType      = 'Type de Synchronisation';
$lang->zai->finished         = 'Terminé';
$lang->zai->failed           = 'Échoué';
$lang->zai->totalSync        = 'Total';
$lang->zai->lastSyncTime     = 'Dernière Synchronisation';

$lang->zai->syncActions = new stdClass();
$lang->zai->syncActions->enable          = 'Activer la Vectorisation des Données';
$lang->zai->syncActions->startSync       = 'Démarrer la Synchronisation';
$lang->zai->syncActions->resync          = 'Resynchroniser';
$lang->zai->syncActions->pauseSync       = 'Suspendre la Synchronisation';
$lang->zai->syncActions->resumeSync      = 'Reprendre la Synchronisation';
$lang->zai->syncActions->resetSync       = 'Réinitialiser la Synchronisation';
$lang->zai->syncActions->continueEnqueue = 'Continuer la mise en file';

$lang->zai->syncingTypeList = array();
$lang->zai->syncingTypeList['story']    = 'Histoire';
$lang->zai->syncingTypeList['demand']   = 'Demande';
$lang->zai->syncingTypeList['bug']      = 'Bug';
$lang->zai->syncingTypeList['doc']      = 'Document';
$lang->zai->syncingTypeList['design']   = 'Conception';
$lang->zai->syncingTypeList['feedback'] = 'Commentaire';

$lang->zai->vectorizedStatusList = array();
$lang->zai->vectorizedStatusList['unavailable'] = 'Non disponible';   // <== État persistant
$lang->zai->vectorizedStatusList['disabled']    = 'Désactivé';        // <== État persistant
$lang->zai->vectorizedStatusList['wait']        = 'En attente';       // <== État persistant
$lang->zai->vectorizedStatusList['syncing']     = 'Synchronisation';  // <== État persistant
$lang->zai->vectorizedStatusList['paused']      = 'En pause';
$lang->zai->vectorizedStatusList['synced']      = 'Synchronisé';      // <== État persistant
$lang->zai->vectorizedStatusList['failed']      = 'Échec de Synchronisation';

$vectorizedPanelLang = new \stdClass();
$vectorizedPanelLang->vectorized           = $lang->zai->vectorized;
$vectorizedPanelLang->vectorizedIntro      = $lang->zai->vectorizedIntro;
$vectorizedPanelLang->vectorizedStatus     = $lang->zai->vectorizedStatus;
$vectorizedPanelLang->syncProgress         = $lang->zai->syncProgress;
$vectorizedPanelLang->syncingType          = $lang->zai->syncingType;
$vectorizedPanelLang->finished             = $lang->zai->finished;
$vectorizedPanelLang->failed               = $lang->zai->failed;
$vectorizedPanelLang->syncActions          = $lang->zai->syncActions;
$vectorizedPanelLang->syncingTypeList      = $lang->zai->syncingTypeList;
$vectorizedPanelLang->vectorizedStatusList = $lang->zai->vectorizedStatusList;
$vectorizedPanelLang->syncRequestFailed    = $lang->zai->syncRequestFailed;
$vectorizedPanelLang->confirmResetSync     = $lang->zai->confirmResetSync;

$lang->zai->vectorizedPanelLang = $vectorizedPanelLang;
