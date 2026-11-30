<?php
$lang->zai->setting    = 'ZAI Setting';
$lang->zai->appID      = 'App ID';
$lang->zai->host       = 'Host';
$lang->zai->port       = 'Port';
$lang->zai->token      = 'App Secret';
$lang->zai->adminToken = 'Admin Secret';
$lang->zai->apiKey     = 'API Key';
$lang->zai->addSetting = 'Add ZAI Setting';

$lang->zai->testConnection           = 'Test Connection';
$lang->zai->serverConnection         = 'ZenTao server connection to ZAI';
$lang->zai->serverConnectionSuccess  = 'Connected to ZAI version %s.';
$lang->zai->serverConnectionFailed   = 'The ZenTao server could not connect to the ZAI server to read its version. Make sure the ZenTao server can also reach the ZAI server.';
$lang->zai->checkNoResult            = 'Could not retrieve the test result. Please try again.';
$lang->zai->invalidServerAddress     = 'Enter a valid host and port. The port is optional.';
$lang->zai->configurationUnavailable = 'ZAI configuration unavailable.';
$lang->zai->illegalZentaoUser        = 'Illegal Zentao user!';
$lang->zai->onlyPostRequest          = 'This operation only supports POST requests.';
$lang->zai->vectorizedAlreadyEnabled = 'Data vectorization is already enabled.';
$lang->zai->vectorizedEnabled        = 'Data vectorization enabled.';
$lang->zai->authenticationFailed     = 'Authentication failed!';
$lang->zai->syncRequestFailed        = 'Sync request failed, please try again later';
$lang->zai->syncingHint              = 'The vectorization data will be synced automatically.';
$lang->zai->enqueueHint              = 'Keep this page open until enqueue finishes. If interrupted, click Continue Enqueue.';
$lang->zai->enqueueResult            = "Enqueue %s, already queued <strong class='%scount'>%s</strong> records;";
$lang->zai->enqueueFinished          = 'Historical data enqueue finished. The cron job will sync automatically.';
$lang->zai->enqueueContinue          = 'Continue Enqueue';
$lang->zai->syncedWithFailedHint     = 'Some data sync failed. The system will retry automatically.';
$lang->zai->cannotFindMemoryInZai    = 'Cannot find knowledge base with specified key in ZAI, please enable vectorization again.';
$lang->zai->confirmResetSync         = 'Do you want to reset sync status? This will create a new knowledge base in ZAI.';
$lang->zai->lastFailReason           = 'Failure Reason';
$lang->zai->settingTips              = 'Please install <a class="btn btn-link text-primary px-1" style="text-decoration: none;" href="%s" target="_blank">ZAI service</a> to get the key.';
$lang->zai->settingSavedSuccess      = 'ZAI configuration updated successfully. Please refresh the browser for the changes to take effect.';

$lang->zai->zentaoVectorization       = 'Zentao Data Vectorization';
$lang->zai->vectorized                = 'Data Vectorization';
$lang->zai->vectorizedIntro           = 'Data vectorization will convert data generated in the Zentao system into vectors for reference in AI conversations, allowing AI to answer questions more accurately.';
$lang->zai->vectorizedUnavailableHint = 'Please configure ZAI application first and ensure ZAI service is available.';
$lang->zai->callZaiAPIFailed          = 'Failed to call ZAI API (%s): %s';


$lang->zai->vectorizedStatus = 'Status';
$lang->zai->syncProgress     = 'Sync Progress';
$lang->zai->syncingType      = 'Sync Type';
$lang->zai->finished         = 'Finished';
$lang->zai->failed           = 'Failed';
$lang->zai->totalSync        = 'Total';
$lang->zai->lastSyncTime     = 'Last Sync Time';

$lang->zai->syncActions = new stdClass();
$lang->zai->syncActions->enable          = 'Enable Data Vectorization';
$lang->zai->syncActions->startSync       = 'Start Sync';
$lang->zai->syncActions->resync          = 'Resync';
$lang->zai->syncActions->pauseSync       = 'Pause Sync';
$lang->zai->syncActions->resumeSync      = 'Resume Sync';
$lang->zai->syncActions->resetSync       = 'Reset Sync';
$lang->zai->syncActions->continueEnqueue = 'Continue Enqueue';

$lang->zai->syncingTypeList = array();
$lang->zai->syncingTypeList['story']    = 'Story';
$lang->zai->syncingTypeList['demand']   = 'Demand';
$lang->zai->syncingTypeList['bug']      = 'Bug';
$lang->zai->syncingTypeList['doc']      = 'Document';
$lang->zai->syncingTypeList['design']   = 'Design';
$lang->zai->syncingTypeList['feedback'] = 'Feedback';

$lang->zai->vectorizedStatusList = array();
$lang->zai->vectorizedStatusList['unavailable'] = 'Unavailable';   // <== Persistent state
$lang->zai->vectorizedStatusList['disabled']    = 'Disabled';      // <== Persistent state
$lang->zai->vectorizedStatusList['wait']        = 'Waiting Sync';  // <== Persistent state
$lang->zai->vectorizedStatusList['syncing']     = 'Syncing';       // <== Persistent state
$lang->zai->vectorizedStatusList['paused']      = 'Paused';
$lang->zai->vectorizedStatusList['synced']      = 'Synced';        // <== Persistent state
$lang->zai->vectorizedStatusList['failed']      = 'Sync Failed';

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
