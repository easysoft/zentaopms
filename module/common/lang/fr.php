<?php
/**
 * The common simplified chinese file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     ZenTaoPMS
 * @version     $Id: en.php 5116 2013-07-12 06:37:48Z chencongzhi520@gmail.com $
 * @link        https://www.zentao.net
 */

include (dirname(__FILE__) . '/common.php');

global $config;

$lang->arrow     = '&nbsp;<i class="icon-angle-right"></i>&nbsp;';
$lang->colon     = ': ';
$lang->hyphen    = '-';
$lang->comma     = ',';
$lang->dot       = '.';
$lang->at        = ' à ';
$lang->downArrow = '↓';
$lang->null      = 'Null';
$lang->ellipsis  = '…';
$lang->percent   = '%';
$lang->dash      = '-';
$lang->slash     = '/';
$lang->and       = 'and';
$lang->to        = 'To';
$lang->minus     = ' - ';
$lang->in        = 'In';

$lang->zentaoPMS      = 'ZenTao';
$lang->pmsName        = 'ALM';
$lang->proName        = 'Pro';
$lang->bizName        = 'Biz';
$lang->maxName        = 'Max';
$lang->liteName       = 'Lite';
$lang->devopsName     = 'DevOps';
$lang->gitfoxName     = 'GitFox';
$lang->devopsPrefix   = 'DevOps ';
$lang->logoImg        = 'zt-logo-en.png';
$lang->welcome        = "%s ALM";
$lang->logout         = 'Déconnexion';
$lang->login          = 'Connexion';
$lang->help           = 'Aide';
$lang->aboutZenTao    = 'A Propos';
$lang->ztWebsite      = 'ZenTao Address';
$lang->profile        = 'Profil';
$lang->changePassword = 'Mot de Passe';
$lang->unfoldMenu     = 'Unfold Menu';
$lang->collapseMenu   = 'Collapse Menu';
$lang->preference     = 'Preference';
$lang->tutorialAB     = 'Tutorial';
$lang->runInfo        = "<div class='row'><div class='u-1 a-center' id='debugbar'>Time %s MS, Memory %s KB, Query %s.  </div></div>";
$lang->agreement      = "I have read and agreed to the terms and conditions. <span class='ml-3'>Without authorization, I should not remove, hide or cover any logos/links of ZenTao.</span>";
$lang->designedByAIUX = "<a href='https://api.zentao.net/goto.php?item=aiux' class='link-aiux listitem item-inner menu-item-inner state' target='_blank'><i class='icon icon-aiux item-icon'></i><div class='item-content text'>AIUX</div></a>";
$lang->bizVersion     = '<a href="https://www.zentao.net/page/enterprise.html" target="_blank">Essayez ZenTao Biz pour en savoir plus!</a>';
$lang->bizVersionINT  = '<a href="https://www.zentao.pm/page/vs.html" target="_blank">Essayez ZenTao Biz pour en savoir plus!</a>';

$lang->reset              = 'Réinitialiser';
$lang->cancel             = 'Annuler';
$lang->refresh            = 'Rafraichir';
$lang->refreshIcon        = "<i title='$lang->refresh' class='icon icon-refresh'></i>";
$lang->create             = 'Create';
$lang->edit               = 'Editer';
$lang->delete             = 'Supprimer';
$lang->activate           = 'Activate';
$lang->close              = 'Fermer';
$lang->unlink             = 'Dissocier';
$lang->import             = 'Importer';
$lang->export             = 'Exporter';
$lang->setFileName        = 'Nom du Fichier';
$lang->submitting         = 'Enregistrement...';
$lang->save               = 'Sauvegarde';
$lang->confirm            = 'Confirmer';
$lang->preview            = 'Consulter';
$lang->goback             = 'Retour';
$lang->goPC               = 'PC';
$lang->more               = 'Plus';
$lang->moreLink           = 'MORE';
$lang->day                = 'Jour';
$lang->today              = 'Today';
$lang->yesterday          = 'Yesterday';
$lang->number             = 'Number';
$lang->customConfig       = 'Personnalisation';
$lang->public             = 'Public';
$lang->trunk              = 'Tronc';
$lang->sort               = 'Ordre';
$lang->required           = 'Obligatoire';
$lang->noData             = 'No data.';
$lang->noDesc             = 'No Describe';
$lang->fullscreen         = 'Plein Ecran';
$lang->retrack            = 'Réduire';
$lang->whitelist          = 'Liste blanche';
$lang->whitelistNotNeed   = 'Note: Public object does not need to set whitelist.';
$lang->globalSetting      = 'Common';
$lang->waterfallModel     = 'Waterfall';
$lang->scrumModel         = 'Scrum';
$lang->agilePlusModel     = 'Agile Plus';
$lang->waterfallPlusModel = 'Waterfall Plus';
$lang->all                = 'All';
$lang->viewDetails        = 'View Details';
$lang->childrenAB         = 'C';
$lang->branchName         = 'Branch/Platform';
$lang->recommend          = 'Recommend';
$lang->schedule           = 'Calendar';
$lang->basicInfo          = 'Basic Info';

$lang->actions         = 'Action';
$lang->restore         = 'Réinitialiser';
$lang->confirmDraft    = 'Unsaved form is found. Do you want to restore it?';
$lang->resume          = 'resume';
$lang->comment         = 'Note';
$lang->history         = 'Historique';
$lang->attach          = 'Fichiers';
$lang->reverse         = 'Inverser';
$lang->switchDisplay   = 'Basculer';
$lang->switchTo        = 'Switch To';
$lang->expand          = 'Déplier';
$lang->collapse        = 'Replier';
$lang->liteMode        = 'Lite Mode';
$lang->fullMode        = 'Full Mode';
$lang->showMoreInfo    = 'Display more information';
$lang->hideMoreInfo    = 'Hide more information';
$lang->saveSuccess     = 'Sauvegardé';
$lang->importSuccess   = 'Sauvé';
$lang->fail            = 'Echec';
$lang->addFiles        = 'Fichiers ajoutés ';
$lang->delFiles        = 'Deleted Files ';
$lang->deleteSuccess   = 'Supprimé';
$lang->confirmDelete   = 'Do you want to delete it?';
$lang->deleteing       = 'Deleting...';
$lang->deleted         = 'Supprimé';
$lang->files           = 'Fichiers ';
$lang->pasteText       = 'Collage Multi-lignes';
$lang->uploadImages    = 'Upload Multi-images';
$lang->uploadImagesTip = 'The program will have a file name as the title and an image as the content.';
$lang->timeout         = 'Timeout. Vérifier votre connexion réseau, ou réessayez !';
$lang->repairTable     = 'La Base de données est peut-être endommagée. Exécutez phpmyadmin ou myisamchk pour corriger.';
$lang->duplicate       = '%s a le même titre que le fichier existant.';
$lang->ipLimited       = "<html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /></head><body>Sorry, your current IP is restricted. PLease contact your Administer to grant your permissions.</body></html>";
$lang->unfold          = '+';
$lang->fold            = '-';
$lang->homepage        = 'Accueil';
$lang->noviceTutorial  = 'Tutoriel ZenTao';
$lang->changeLog       = 'Change Log';
$lang->manual          = 'Manuel Utilisateur';
$lang->site            = 'Site Manage';
$lang->customMenu      = 'Personnalisation Menu';
$lang->customField     = 'Personnalisation Champ';
$lang->lineNumber      = 'Ligne No.';
$lang->tutorialConfirm = 'Vous utilisez le didacticiel ZenTao. Voulez-vous quitter maintenant ？';
$lang->levelExceeded   = 'The level has exceeded the display range. For more information, please go to the web page or view it through search.';
$lang->noticeOkFile    = "<p class='font-bold mb-2'>For security reasons, your Admin account has to be confirmed.</p>
    <p class='font-bold mb-2'>Please login your ZenTao server and create %s.</p>
    <p class='mb-2'>Execute command: echo '' > %s </p>
    <p class='mb-2'>Note</p>
    <ul class='mb-2 pl-4' style='list-style: decimal'>
      <li>The file you will create is empty.</li>
      <li>If such file exists, delete it first, and then create one.</li>
    </ul>";
$lang->noticeDrag      = 'Click to add or drag to upload, no more than %s';
$lang->allProgress     = 'All Progress';
$lang->hasReviewed     = 'The content has already been reviewed and does not need further review !';
$lang->appNotFound     = 'Vous n\'avez pas les permissions pour accéder à cette application. Veuillez vérifier les paramètres de permissions.';
$lang->appLoadFailed   = 'Échec du chargement de l\'application. Veuillez actualiser la page et réessayer.';

$lang->fieldDisplaySetting = 'Field Display Setting';
$lang->fieldSettingTip     = 'The following fields are collapsed by default, click on the "Show more fields" button to expand the view, if you want some fields not to be collapsed by default, you can fix it with a pin.';

$lang->serviceAgreement = "Service Agreement";
$lang->privacyPolicy    = "Privacy Policy";
$lang->needAgreePrivacy = "Please read the service agreement and privacy policy first";
$lang->iAgreedPrivacy   = "I have read and agree";
$lang->inMaintenance    = "The system is under the maintenance!";
$lang->maintainReason   = "Reason: %s.";
$lang->systemMaintainer = "Please contact the administrator if you have any question.";
$lang->unknown          = "Unknown";

$lang->preShortcutKey    = '[Shortcut:←]';
$lang->nextShortcutKey   = '[Shortcut:→]';
$lang->backShortcutKey   = '[Shortcut:Alt+↑]';
$lang->shortcutOperation = 'Quick Start';

$lang->select        = 'Sélectionner';
$lang->selectAll     = 'Tout sélectionner';
$lang->cancelSelect  = 'Cancel Select';
$lang->selectReverse = "Sélectionner l'inverse";
$lang->loading       = 'Chargement...';
$lang->notFound      = 'Non trouvé !';
$lang->notPage       = 'Désolé, la fonctionnalité que vous souhaitez utiliser est encore en développement !';
$lang->showAll       = '[[Voir Tout]]';
$lang->selectedItems = '<strong>{0}</strong> items sélectionnés';
$lang->noAssigned    = 'Non attribué';

$lang->future      = 'En Attente';
$lang->year        = 'Année';
$lang->month       = 'Month';
$lang->hour        = 'Hour';
$lang->minute      = 'Minute';
$lang->second      = 'Second';
$lang->workingHour = 'Heures';

$lang->idAB         = 'ID';
$lang->priAB        = 'P';
$lang->statusAB     = 'Statut';
$lang->openedByAB   = 'Créé par';
$lang->assignedToAB = 'Affecté à';
$lang->typeAB       = 'Type';
$lang->nameAB       = 'Name';
$lang->code         = 'Code';

$lang->pri     = 'Priority';
$lang->delayed = 'Delayed';

$lang->contactUs = new stdClass();
$lang->contactUs->common = 'Vous pouvez nous contacter si vous avez des questions.';
$lang->contactUs->phone  = 'Téléphone';
$lang->contactUs->email  = 'Email';
$lang->contactUs->qq     = 'QQ';
$lang->contactUs->wechat = 'Wechat';

$lang->userSelector = new stdClass();
$lang->userSelector->title         = 'Sélectionner des utilisateurs';
$lang->userSelector->deptTitle     = 'Filtrer par département';
$lang->userSelector->userTitle     = 'Sélectionner des utilisateurs';
$lang->userSelector->selectedTitle = 'Sélectionné';
$lang->userSelector->allText       = 'Tous les utilisateurs';
$lang->userSelector->emptyText     = 'Aucun utilisateur disponible';

$lang->common->common       = 'Module Commun';
$lang->common->story        = 'Story';
$lang->cache->common        = 'Cache';
$lang->syslog->common       = 'Journaux';
$lang->my->common           = 'My';
$lang->todo->common         = 'Agenda';
$lang->block->common        = 'Bloc';
$lang->program->common      = 'Program';
$lang->product->common      = $lang->productCommon;
$lang->project->common      = $lang->projectCommon;
$lang->execution->common    = 'Execution';
$lang->kanban->common       = 'Kanban';
$lang->qa->common           = 'QA';
$lang->devops->common       = 'DevOps';
$lang->devops->configure    = 'Configuration';
$lang->devops->monitor      = 'Monitoring';
$lang->doc->common          = 'Doc';
$lang->repo->common         = 'Code';
$lang->repo->commit         = 'Commit';
$lang->repo->tag            = 'Tag';
$lang->repo->branch         = 'Branch';
$lang->repo->codeRepo       = 'Code Repo';
$lang->bi->common           = 'BI';
$lang->screen->common       = 'Screen';
$lang->pivot->common        = 'Pivot Table';
$lang->chart->common        = 'Chart';
$lang->metric->common       = 'Metric';
$lang->report->common       = 'Report';
$lang->system->common       = 'System';
$lang->admin->common        = 'Admin';
$lang->epic->common         = $lang->ERCommon;
$lang->story->common        = $lang->SRCommon;
$lang->task->common         = 'Task';
$lang->bug->common          = 'Bug';
$lang->testcase->common     = 'Testcase';
$lang->testtask->common     = 'Request';
$lang->score->common        = 'Score';
$lang->build->common        = 'Build';
$lang->testreport->common   = 'Report';
$lang->automation->common   = 'Automation';
$lang->autotest->common     = 'Automation';
$lang->team->common         = 'Team';
$lang->user->common         = 'User';
$lang->custom->common       = 'Custom';
$lang->custom->mode         = 'Mode';
$lang->custom->flow         = 'Concept';
$lang->extension->common    = 'Extension';
$lang->company->common      = 'Company';
$lang->dept->common         = 'Dept';
$lang->upgrade->common      = 'Update';
$lang->editor->common       = 'Editor';
$lang->program->list        = 'Program List';
$lang->program->kanban      = 'Program Kanban';
$lang->program->projectView = 'Project View';
$lang->program->productView = 'Product View';
$lang->design->common       = 'Design';
$lang->design->HLDS         = 'HLDS';
$lang->design->DDS          = 'DDS';
$lang->design->DBDS         = 'DBDS';
$lang->design->ADS          = 'ADS';
$lang->stage->common        = 'Stage';
$lang->stage->type          = 'Stage Type';
$lang->stage->list          = 'Stage List';
$lang->stage->percent       = 'Workload Ratio';
$lang->execution->list      = "{$lang->executionCommon} List";
$lang->execution->CFD       = "Cumulative Flow Diagrams";
$lang->kanban->common       = 'Kanban';
$lang->backup->common       = 'Backup';
$lang->action->trash        = 'Recycle';
$lang->app->common          = 'Service';
$lang->app->store           = 'App Store';
$lang->app->serverLink      = 'Server Link';
$lang->review->common       = 'Review';
$lang->zahost->common       = 'ZAhost';
$lang->zanode->common       = 'ZAnode';
$lang->zanode->instruction  = 'Instruction';
$lang->dimension->common    = 'Dimension';
$lang->contact->common      = 'Contacts';
$lang->space->common        = 'Space';
$lang->store->common        = 'Store';
$lang->instance->common     = 'Instance';
$lang->ai->common           = 'AI';
$lang->aiapp->common        = 'AI';
$lang->product->system      = 'Application';
$lang->configure->common    = 'Configure';

$lang->programstakeholder->common   = 'Stakeholder';
$lang->featureswitch->common        = 'Features On/Off';
$lang->importdata->common           = 'Import data';
$lang->systemsetting->common        = 'System setting';
$lang->staffmanage->common          = 'User management';
$lang->featureconfig->common        = 'Features config';
$lang->doctemplate->common          = 'Doc template';
$lang->notifysetting->common        = 'Notification';
$lang->bidesign->common             = 'BI design';
$lang->personalsettings->common     = 'Personal setting ';
$lang->projectsettings->common      = 'Setting';
$lang->dataaccess->common           = 'Data permission';
$lang->executiongantt->common       = 'Gantt chart';
$lang->executionkanban->common      = 'Kanban';
$lang->executionburn->common        = 'Burndown chart';
$lang->executioncfd->common         = 'Cumulative Flow Diagram';
$lang->executionstory->common       = 'Story';
$lang->executionqa->common          = 'QA';
$lang->executionbuild->common       = 'Build';
$lang->executionsettings->common    = 'Setting';
$lang->generalcomment->common       = 'Comment';
$lang->generalping->common          = 'Timeout prevention';
$lang->generaltemplate->common      = 'Template';
$lang->generaleffort->common        = 'General log';
$lang->productsettings->common      = 'Product setting';
$lang->projectreview->common        = 'Review';
$lang->projecttrack->common         = 'Matrix';
$lang->projectqa->common            = 'QA';
$lang->holidayseason->common        = 'Holiday';
$lang->codereview->common           = 'Review';
$lang->repocode->common             = 'Code';
$lang->deliverable->common          = 'Deliverable';
$lang->projectDeliverable->common   = 'Project Deliverable';
$lang->executionDeliverable->common = 'Execution Deliverable';
$lang->projectTemplate->common      = 'Project Template';

$lang->personnel->common     = 'Member';
$lang->personnel->invest     = 'Investment';
$lang->personnel->accessible = 'Accessible';

$lang->stakeholder->common = 'Stakeholder';
$lang->release->common     = 'Release';
$lang->message->common     = 'Notification';
$lang->mail->common        = 'Mail';

$lang->my->shortCommon          = 'My';
$lang->testcase->shortCommon    = 'Case';
$lang->productplan->shortCommon = 'Plan';
$lang->score->shortCommon       = 'Score';
$lang->testreport->shortCommon  = 'Report';
$lang->qa->shortCommon          = 'QA';
$lang->researchplan->common     = 'Research';
$lang->workestimation->common   = 'Estimation';
$lang->gapanalysis->common      = 'Training';
$lang->executionview->common    = 'View';
$lang->managespace->common      = 'Space management';
$lang->systemteam->common       = 'System team';
$lang->systemschedule->common   = 'System calendar';
$lang->systemeffort->common     = 'System effort';
$lang->systemdynamic->common    = 'System dynamic';
$lang->systemcompany->common    = 'System company';
$lang->pipeline->common         = 'Pipeline';
$lang->devopssetting->common    = 'Setting';
$lang->deployment->common       = 'Host';
$lang->repoSettings->common     = 'Settings';
$lang->devops->branchType       = 'Branch Type';
$lang->devops->reviewFlow       = 'Review Flow';
$lang->devops->reporeviewflow   = 'Review Flow';
$lang->devops->execution        = 'Execution';
$lang->artifact->common         = 'Artifact Repository';
$lang->ssh->common              = 'SSH Key';
$lang->codeReview->common       = 'Code Review';
$lang->ppm->common              = 'Review Requests';
$lang->runner->common           = 'Executor';
$lang->runner->browse           = 'Executor List';
$lang->reporeviewflow->common   = 'Review Flow';
$lang->repobranchrule->common   = 'Branch Rule';

$lang->dashboard       = 'Dashboard';
$lang->contribute      = 'Contribute';
$lang->dynamic         = 'Dynamic';
$lang->whitelist       = 'Liste blanche';
$lang->roadmap         = 'Roadmap';
$lang->track           = 'Track';
$lang->settings        = 'Settings';
$lang->overview        = 'Overview';
$lang->module          = 'Module';
$lang->priv            = 'Privilege';
$lang->other           = 'Other';
$lang->estimation      = 'Estimation';
$lang->measure         = 'Report';
$lang->treeView        = 'Tree View';
$lang->groupView       = 'Group View';
$lang->executionKanban = 'Kanban';
$lang->burn            = 'Burndown';
$lang->view            = 'View';
$lang->intro           = 'Introduction';
$lang->indexPage       = 'Index';
$lang->model           = 'Model';
$lang->redev           = 'Develop';
$lang->browser         = 'Browser';
$lang->db              = 'Database';
$lang->langItem        = 'Lang Item';
$lang->api->doc        = 'API Document';
$lang->database        = 'Data Dictionary';
$lang->timezone        = 'Timezone';
$lang->security        = 'Security';
$lang->calendar        = 'Calendar';

$lang->my->work = 'Work';

$lang->project->list   = $lang->projectCommon . ' List';
$lang->project->kanban = $lang->projectCommon . ' Kanban';

$lang->execution->executionKanban = "{$lang->execution->common} Kanban";
$lang->execution->all             = "{$lang->execution->common} List";

$lang->doc->recent        = 'Recent';
$lang->doc->my            = 'My';
$lang->doc->favorite      = 'Favorite';
$lang->doc->product       = $lang->productCommon;
$lang->doc->project       = $lang->projectCommon;
$lang->doc->api           = 'API';
$lang->doc->execution     = $lang->execution->common;
$lang->doc->custom        = 'Custom';
$lang->doc->wiki          = 'Wiki';
$lang->doc->apiDoc        = 'API Docuemnt';
$lang->doc->apiStruct     = 'Data Structure';
$lang->doc->quick         = 'Quick Start';
$lang->doc->mySpace       = 'My Space';
$lang->doc->productSpace  = "{$lang->productCommon} Space";
$lang->doc->projectSpace  = "{$lang->projectCommon} Space";
$lang->doc->apiSpace      = 'API Space';
$lang->doc->teamSpace     = 'Team Space';
$lang->doc->template      = 'Document Template';

$lang->product->list   = $lang->productCommon . ' List';
$lang->product->kanban = $lang->productCommon . ' Kanban';

$lang->project->report = 'Report';

$lang->report->weekly       = 'Weekly';
$lang->report->notice       = new stdclass();
$lang->report->notice->help = '<i class="icon icon-help text-warning text-xl mr-2"></i>Le rapport est généré à partir des résultats de la liste consultée. Par exemple, cliquez sur AssignedToMe, puis Générer Rapport pour obtenir un rapport basé sur la liste de ce qui vous est assigné.';

$lang->testcase->case      = 'Test Case';
$lang->testcase->testsuite = 'Test Suite';
$lang->testcase->caselib   = 'Case Library';

$lang->devops->compile      = 'Pipelines';
$lang->devops->ppm          = 'Code Review';
$lang->devops->repo         = 'Repo';
$lang->devops->rules        = 'Rule';
$lang->devops->settings     = 'Setting Merge Request';
$lang->devops->platform     = 'Platform';
$lang->devops->set          = 'Set';
$lang->devops->environment  = 'Environment';
$lang->devops->resource     = 'Resource';
$lang->devops->dblist       = 'Database';
$lang->devops->domain       = 'Domain';
$lang->devops->oss          = 'Oss';
$lang->devops->host         = 'Host';
$lang->devops->serverroom   = 'IDC';
$lang->devops->deploy       = 'Deploy';
$lang->devops->provider     = 'IDC Provider';
$lang->devops->city         = 'IDC Location';
$lang->devops->os           = 'OS Version';
$lang->devops->service      = 'Service';
$lang->devops->platform     = 'Platform';
$lang->devops->components   = 'Components';
$lang->devops->spaceSetting = 'Setting';
$lang->devops->member       = 'Member';
$lang->devops->group        = 'Privilege';
$lang->devops->overview     = 'Overview';
$lang->devops->codescan     = 'Code Scan';
$lang->devops->scanRule     = 'Rule';
$lang->devops->scanSolution = 'Scan Solution';
$lang->devops->scanPlan     = 'Scan Plan';
$lang->devops->scanTask     = 'Scan Task';
$lang->devops->reviewIssue  = 'Review Issue';
$lang->devops->scanIssue    = 'Scan Issue';
$lang->devops->issue        = 'Issue';
$lang->devops->ruleSet      = 'Rule Set';
$lang->devops->system       = 'Applications';
$lang->systemManage->common = 'Applications';
$lang->codeScan->common     = 'Scan Rules';
$lang->ruleset->common      = 'Ruleset';
$lang->scansolution->common = 'Scan Solution';
$lang->scanplan->common     = 'Scan Plan';
$lang->scantask->common     = 'Scan Task';
$lang->scanissue->common    = 'Scan Issue';
$lang->scanOverview->common = 'Scan Overview';
$lang->provider->common     = 'Third-party Services';
$lang->variable->common     = 'Variable';
$lang->codescan->common     = 'Code Scan';

$lang->resourceManage->common = 'Resources';

$lang->admin->module      = 'Module';
$lang->admin->system      = 'System';
$lang->admin->entry       = 'Access ZenTao';

$lang->admin->entryApp      = 'Entry';
$lang->admin->entryApiToken = 'API Credentials';

$lang->admin->data        = 'Data';
$lang->admin->cron        = 'Cron';
$lang->admin->buildIndex  = 'Full Text Search';
$lang->admin->tableEngine = 'Table Engine';

$lang->convert->importJira = 'Import Jira';

$lang->storyConcept  = 'Story Concept';
$lang->defaultERName = 'Epic';

$lang->searchTips = '';
$lang->searchAB   = 'Search';

/* Object list in search form. */
$lang->searchObjects['all']         = 'All';
$lang->searchObjects['bug']         = 'Bug';
$lang->searchObjects['story']       = $lang->SRCommon;
if($config->enableER) $lang->searchObjects['epic']        = $lang->ERCommon;
if($config->URAndSR)  $lang->searchObjects['requirement'] = $lang->URCommon;
$lang->searchObjects['task']        = 'Tâche';
$lang->searchObjects['testcase']    = 'CasTest';
$lang->searchObjects['product']     = $lang->productCommon;
$lang->searchObjects['build']       = 'Build';
$lang->searchObjects['release']     = 'Release';
$lang->searchObjects['productplan'] = $lang->productCommon . 'Plan';
$lang->searchObjects['testtask']    = 'Recette';
$lang->searchObjects['doc']         = 'Document';
$lang->searchObjects['caselib']     = 'Case Library';
$lang->searchObjects['testreport']  = 'CR de Test';
$lang->searchObjects['program']     = 'Program';
$lang->searchObjects['project']     = $lang->projectCommon;
$lang->searchObjects['execution']   = $lang->execution->common;
$lang->searchObjects['user']        = 'User';
$lang->searchObjects['aiapp']       = 'AI';
$lang->searchTips                   = '';

/* Code formats for import. */
$lang->importEncodeList['gbk']   = 'GBK';
$lang->importEncodeList['big5']  = 'BIG5';
$lang->importEncodeList['utf-8'] = 'UTF-8';

/* File type list for export. */
$lang->exportFileTypeList['csv']  = 'csv';
$lang->exportFileTypeList['xml']  = 'xml';
$lang->exportFileTypeList['html'] = 'html';

$lang->exportTypeList['all']      = 'Toutes les Données';
$lang->exportTypeList['selected'] = 'Données sélectionnées';

$lang->visionList = array();
$lang->visionList['rnd']    = 'Full Feature Interface';
$lang->visionList['lite']   = 'Operation Management Interface';

$lang->createObjects['todo']        = 'Todo';
$lang->createObjects['effort']      = 'Effort';
$lang->createObjects['bug']         = 'Bug';
$lang->createObjects['story']       = $lang->SRCommon;
$lang->createObjects['task']        = 'Task';
$lang->createObjects['testcase']    = 'Case';
$lang->createObjects['execution']   = $lang->execution->common;
$lang->createObjects['project']     = $lang->projectCommon;
$lang->createObjects['product']     = $lang->productCommon;
$lang->createObjects['program']     = 'Program';
$lang->createObjects['doc']         = 'Doc';
$lang->createObjects['board']       = 'Board';
$lang->createObjects['kanbanspace'] = 'Space';
$lang->createObjects['kanban']      = 'Kanban';

/* Language. */
$lang->lang    = 'Langue';
$lang->setLang = 'Language Setting';

/* Theme style. */
$lang->theme                = 'Theme';
$lang->themes['default']    = 'Default';
$lang->themes['blue']       = 'Young Blue';
$lang->themes['green']      = 'Green';
$lang->themes['red']        = 'Red';
$lang->themes['purple']     = 'Purple';
$lang->themes['blackberry'] = 'Blackberry';

/* Error info. */
$lang->error = new stdclass();
$lang->error->companyNotFound = "Le domaine %s ne peut être trouvé !";
$lang->error->length          = array("『 %s 』erreur de longueur. Il devrait être『%s』", "La longueur de 『%s』devrait être <=『%s』et >『%s』.");
$lang->error->reg             = "『 %s 』erreur de format. Il devrait être『%s』.";
$lang->error->unique          = "『 %s 』『 %s 』existes. Allez à Admin->System->Recycle Bin pour le restaurer, si vous êtes sûr qu'il est supprimé.";
$lang->error->repeat          = "『 %s 』『 %s 』existes.";
$lang->error->gt              = "『 %s 』devrait être > 『 %s 』.";
$lang->error->ge              = "『 %s 』devrait être >= 『 %s 』.";
$lang->error->lt              = "『%s』should be <『%s』。";
$lang->error->le              = "『%s』should be <=『%s』。";
$lang->error->in              = "『%s』should be in [%s]。";
$lang->error->notempty        = "『 %s 』ne devrait pas être à blanc.";
$lang->error->empty           = "『 %s 』devrait être nul.";
$lang->error->equal           = "『 %s 』doit être 『 %s 』.";
$lang->error->int             = array("『 %s 』devrait être des nombres", "『 %s 』devrait être 『 %s-%s 』.");
$lang->error->float           = "『 %s 』devrait avoir des nombres ou des décimales.";
$lang->error->email           = "『 %s 』doit être une adresse mail valide.";
$lang->error->phone           = "『%s』should be valid phone number.";
$lang->error->mobile          = "『%s』should be valid mobile number.";
$lang->error->URL             = "『 %s 』doit être une url.";
$lang->error->date            = "『%s』doit être une date valide.";
$lang->error->datetime        = "『 %s 』doit être une date valide.";
$lang->error->code            = "『 %s 』doit être des lettres ou des chiffres.";
$lang->error->account         = "『 %s 』doit être >= 3 lettres ou chiffres.";
$lang->error->passwordsame    = "Les mots de passe doivent être cohérents.";
$lang->error->passwordrule    = "Le mot de passe doit être conforme aux règles. Il devrait être >= 6 caractères.";
$lang->error->accessDenied    = 'Accès refusé.';
$lang->error->unsupportedReq  = 'Unsupported request type';
$lang->error->pasteImg        = 'Les images ne peuvent pas être collées dans votre navigateur !';
$lang->error->noData          = 'No data yet.';
$lang->error->editedByOther   = 'Cet enregistrement a peut-être été modifié. Veuillez actualiser et réessayer !';
$lang->error->tutorialData    = "Aucune donnée ne peut être importée en mode tutoriel. Veuillez d'abord quitter le didacticiel !";
$lang->error->noCurlExt       = 'Aucun module Curl installé';
$lang->error->loginTimeout    = 'Login has timed out, please login again!';
$lang->error->httpServerError = 'Server error';
$lang->error->action          = 'The conditions for executing this operation have not been met, and therefore the operation cannot be executed.';

/* Page info. */
$lang->pager = new stdclass();
$lang->pager->noRecord     = "Pas d'enregistrement.";
$lang->pager->digest       = "Total: <strong>%s</strong>. %s <strong>%s/%s</strong> &nbsp; ";
$lang->pager->recPerPage   = " <strong>%s</strong> par page";
$lang->pager->first        = "<i class='icon-step-backward' title='Première Page'></i>";
$lang->pager->pre          = "<i class='icon-play icon-flip-horizontal' title='Page Précédente'></i>";
$lang->pager->next         = "<i class='icon-play' title='Page Suivante'></i>";
$lang->pager->last         = "<i class='icon-step-forward' title='Dernière Page'></i>";
$lang->pager->locate       = "Go!";
$lang->pager->previousPage = "Préc";
$lang->pager->nextPage     = "Suiv";
$lang->pager->summery      = "<strong>%s-%s</strong> sur <strong>%s</strong>.";
$lang->pager->pageOfText   = "Page {0}";
$lang->pager->firstPage    = "Première";
$lang->pager->lastPage     = "Dernière";
$lang->pager->goto         = "Aller à";
$lang->pager->pageOf       = "Page <strong>{page}</strong>";
$lang->pager->totalPage    = "<strong>{totalPage}</strong> pages";
$lang->pager->totalCount   = "Total: <strong>{recTotal}</strong> lignes";
$lang->pager->pageSize     = "<strong>{recPerPage}</strong> par page";
$lang->pager->itemsRange   = "De <strong>{start}</strong> à <strong>{end}</strong>";
$lang->pager->pageOfTotal  = "Page <strong>{page}</strong> sur <strong>{totalPage}</strong>";
$lang->pager->totalCountAB = "Total: {recTotal} lignes";
$lang->pager->pageSizeAB   = "{recPerPage} par page";

$lang->pager->shortPageSize = '<strong>{recPerPage}</strong> / Page';

$lang->colorPicker = new stdclass();
$lang->colorPicker->errorTip = "Ce n'est pas une valeur de couleur valide";

$lang->downNotify     = "Télécharger la notification sur le bureau";
$lang->clientName     = "ZenTao Desktop";
$lang->downloadClient = "Télécharger ZenTao Desktop";
$lang->downloadMobile = "Download Mobile Terminal";
$lang->clientHelp     = "ZenTao Desktop Help";
$lang->clientHelpLink = "https://www.zentao.pm/book/zentaomanual/scrum-tool-im-integration-206.html";
$lang->website        = "https://www.zentao.pm";

$lang->suhosinInfo     = "Avertissement ! Les données atteignent la limite. Veuillez changer <font color=red>sohusin.post.max_vars</font> et <font color=red>sohusin.request.max_vars</font> (set larger %s value) dans php.ini, puis relancez Apache ou php-fpm, ou des données ne seront pas sauvegardées.";
$lang->maxVarsInfo     = "Avertissement ! Les données atteignent la limite. Veuillez changer <font color=red>max_input_vars</font> (set larger %s value) dans php.ini, puis relancez Apache ou php-fpm, ou des données ne seront pas sauvegardées.";
$lang->pasteTextInfo   = "Collez le texte ici. Chaque ligne sera un titre. ";
$lang->noticeImport    = "Les données importées contiennent des données qui existent déjà dans le système. Confirmez s'il vous plait cette action.";
$lang->importConfirm   = "Importer";
$lang->importAndCover  = "Ecraser";
$lang->importAndInsert = "Inserer";

$lang->noResultsMatch     = "Aucun résultat trouvé !";
$lang->searchMore         = "Plus de résultats ：";
$lang->chooseUsersToMail  = "Choisissez les utilisateurs à avertir.";
$lang->noticePasteImg     = "Vous pouvez déposer des images dans l'éditeur.";
$lang->pasteImgFail       = "Echec lors de la dépose des images. Essayez plus tard.";
$lang->pasteImgUploading  = "Chargement...";

/* Work visions. */
$lang->visionTips      = "You can switch vision here";
$lang->IKnow           = "I know";
$lang->switchVision    = 'Switch to vision';
$lang->workspaceAbbr   = 'Espace';
$lang->switchWorkspace = 'Switch to workspace';
$lang->enterWorkspace  = 'Enter space';
$lang->exitWorkspace   = 'Exit space';

/* Workspace list. */
$lang->workspaceList = [];
$lang->workspaceList['product']   = "{$lang->product->common} space";
$lang->workspaceList['project']   = "{$lang->project->common} space";
$lang->workspaceList['execution'] = "{$lang->execution->common} space";

/* Time formats settings. */
if(!defined('DT_DATETIME1'))  define('DT_DATETIME1',  'Y-m-d H:i:s');
if(!defined('DT_DATETIME2'))  define('DT_DATETIME2',  'y-m-d H:i');
if(!defined('DT_MONTHTIME1')) define('DT_MONTHTIME1', 'n/d H:i');
if(!defined('DT_MONTHTIME2')) define('DT_MONTHTIME2', 'n/d H:i');
if(!defined('DT_DATE1'))      define('DT_DATE1',      'Y-m-d');
if(!defined('DT_DATE2'))      define('DT_DATE2',      'Ymd');
if(!defined('DT_DATE3'))      define('DT_DATE3',      'Y/m/d');
if(!defined('DT_DATE4'))      define('DT_DATE4',      'M d');
if(!defined('DT_DATE5'))      define('DT_DATE5',      'j/n');
if(!defined('DT_TIME1'))      define('DT_TIME1',      'H:i:s');
if(!defined('DT_TIME2'))      define('DT_TIME2',      'H:i');

/* Datepicker. */
$lang->datepicker = new stdclass();

$lang->datepicker->dpText = new stdclass();
$lang->datepicker->dpText->TEXT_OR          = 'ou ';
$lang->datepicker->dpText->TEXT_PREV_YEAR   = 'Année Dernière';
$lang->datepicker->dpText->TEXT_PREV_MONTH  = 'Mois Dernier';
$lang->datepicker->dpText->TEXT_PREV_WEEK   = 'Semaine Dernière';
$lang->datepicker->dpText->TEXT_YESTERDAY   = 'Hier';
$lang->datepicker->dpText->TEXT_THIS_MONTH  = 'Ce Mois';
$lang->datepicker->dpText->TEXT_THIS_WEEK   = 'Cette Semaine';
$lang->datepicker->dpText->TEXT_TODAY       = "Aujourd'hui";
$lang->datepicker->dpText->TEXT_NEXT_YEAR   = 'Année Prochaine';
$lang->datepicker->dpText->TEXT_NEXT_MONTH  = 'Mois Prochain';
$lang->datepicker->dpText->TEXT_NEXT_WEEK   = 'Next Week';
$lang->datepicker->dpText->TEXT_CLOSE       = 'Fermer';
$lang->datepicker->dpText->TEXT_DATE        = '';
$lang->datepicker->dpText->TEXT_CHOOSE_DATE = 'Choisir une Date';

$lang->datepicker->dayNames     = array('Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi');
$lang->datepicker->abbrDayNames = array('Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam');
$lang->datepicker->monthNames   = array('Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc');

/* AI */
$lang->aiapp->conversation = 'Conversation';
$lang->aiapp->zentaoAgent  = 'ZenTao Agent';
$lang->aiapp->generalAgent = 'General Agent';
$lang->aiapp->models       = 'Model List';
$lang->aiapp->config       = 'ZAI Setting';
$lang->aiapp->toolkit      = 'Toolkit';

if(!helper::hasFeature('program')) unset($lang->searchObjects['program'], $lang->createObjects['program']);
if(!helper::hasFeature('caselib')) unset($lang->searchObjects['caselib']);
if(!helper::hasFeature('kanban') ) unset($lang->createObjects['kanban'], $lang->createObjects['kanbanspace']);

$lang->formAutoSave = new stdclass();
$lang->formAutoSave->indicatorText  = 'Enregistré automatiquement à %s';
$lang->formAutoSave->restoreContent = 'Le système a détecté des données non enregistrées. Restaurer ?';
$lang->formAutoSave->restore        = 'Restaurer';
$lang->formAutoSave->ignore         = 'Ignorer';
$lang->formAutoSave->expiredContent = 'Le système a détecté des données non enregistrées datant de {x} jour(s). Restaurer ?';
$lang->formAutoSave->lastSavedHint  = 'Dernier enregistrement';
$lang->formAutoSave->tips           = 'Pour éviter la perte de données, les données du formulaire sont automatiquement sauvegardées dans le navigateur local. Si les données ne sont pas soumises normalement, le système peut vous aider à les restaurer la prochaine fois.';

include (dirname(__FILE__) . '/menu.php');
