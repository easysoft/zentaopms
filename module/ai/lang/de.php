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
$lang->ai->common = 'AI Configuration';

/* Definitions of table columns, used to sprintf error messages to dao::$errors. */
$lang->prompt  = new stdclass();
$lang->prompt->name             = 'Name';
$lang->prompt->desc             = 'Description';
$lang->prompt->model            = 'Default Model';
$lang->prompt->module           = 'Module';
$lang->prompt->source           = 'Data Source';
$lang->prompt->targetForm       = 'Target Form';
$lang->prompt->purpose          = 'Purpose';
$lang->prompt->elaboration      = 'Elaboration';
$lang->prompt->knowledgeLib     = 'Knowledge Library';
$lang->prompt->role             = 'Role';
$lang->prompt->characterization = 'Characterization';
$lang->prompt->status           = 'Status';
$lang->prompt->createdBy        = 'Creator';
$lang->prompt->createdDate      = 'Created Date';
$lang->prompt->editedBy         = 'Edited by';
$lang->prompt->editedDate       = 'Edited Date';
$lang->prompt->deleted          = 'Deleted';

/* Lang for privs, keys are paired with privlang items. */
$lang->ai->modelBrowse             = 'Browse Language Models';
$lang->ai->modelView               = 'View Language Model';
$lang->ai->modelCreate             = 'Create Language Model';
$lang->ai->modelEdit               = 'Edit Language Model';
$lang->ai->modelEnable             = 'Enable Language Model';
$lang->ai->modelDisable            = 'Disable Language Model';
$lang->ai->modelDelete             = 'Delete Language Model';
$lang->ai->modelTestConnection     = 'Test Model Connection';
$lang->ai->promptCreate            = 'Create ZenTao Agent';
$lang->ai->promptEdit              = 'Edit ZenTao Agent';
$lang->ai->promptDelete            = 'Delete ZenTao Agent';
$lang->ai->promptBasicInfo         = 'ZenTao Agent Basic Info';
$lang->ai->promptAssignRole        = 'Assign ZenTao Agent Role';
$lang->ai->promptSelectDataSource  = 'Select ZenTao Agent Data';
$lang->ai->promptSetPurpose        = 'Set ZenTao Agent Purpose';
$lang->ai->promptSetTargetForm     = 'Set ZenTao Agent Target Form';
$lang->ai->promptFinalize          = 'Finalize ZenTao Agent';
$lang->ai->promptAudit             = 'Audit ZenTao Agent';
$lang->ai->promptPublish           = 'Publish ZenTao Agent';
$lang->ai->promptUnpublish         = 'Unpublish';
$lang->ai->promptBrowse            = 'Browse ZenTao Agents';
$lang->ai->promptView              = 'View ZenTao Agent';
$lang->ai->promptExecute           = 'Execute ZenTao Agent';
$lang->ai->promptExecutionReset    = 'Reset Execution';
$lang->ai->roleTemplates           = 'Manage Role Templates';
$lang->ai->chat                    = 'Chat';
$lang->ai->createMiniProgram       = 'Create General Agent';
$lang->ai->editMiniProgram         = 'Edit General Agent';
$lang->ai->configuredMiniProgram   = 'Configured General Agent';
$lang->ai->testMiniProgram         = 'Test General Agent';
$lang->ai->miniProgramList         = 'Browse General Agent List';
$lang->ai->miniProgramView         = 'View General Agent Details';
$lang->ai->publishMiniProgram      = 'Publish General Agent';
$lang->ai->unpublishMiniProgram    = 'Disable General Agent';
$lang->ai->publishSuccess          = 'Publish Success';
$lang->ai->unpublishSuccess        = 'Unpublish Success';
$lang->ai->deleteMiniProgram       = 'Delete General Agent';
$lang->ai->exportMiniProgram       = 'Export General Agent';
$lang->ai->importMiniProgram       = 'Import General Agent';
$lang->ai->editMiniProgramCategory = 'Manage group';
$lang->ai->assistants              = 'Browse AI Assistants';
$lang->ai->assistantView           = 'View AI Assistant';
$lang->ai->assistantCreate         = 'Create AI Assistant';
$lang->ai->assistantEdit           = 'Edit AI Assistant';
$lang->ai->assistantPublish        = 'Publish AI Assistant';
$lang->ai->assistantWithdraw       = 'Withdraw AI Assistant';
$lang->ai->assistantDelete         = 'Delete AI Assistant';

$lang->ai->name                   = 'Name';
$lang->ai->store                  = 'Store';
$lang->ai->export                 = 'Export';
$lang->ai->import                 = 'Import';
$lang->ai->saveFail               = 'Save failed';
$lang->ai->jsonParseFail          = 'JSON parse failed: %s';
$lang->ai->installPackage         = 'Installation package';
$lang->ai->toPublish              = 'Publish after installation';
$lang->ai->toZentaoStoreAIPage    = 'Click to jump to Zentao official app store general agents page.';
$lang->ai->exitManage             = 'Exit Management';

$lang->ai->chatPlaceholderMessage = 'Hi, I\'m Adao, your AI assistant at ZenTao!';
$lang->ai->chatPlaceholderInput   = 'type here...';
$lang->ai->chatSystemMessage      = 'You\'re Adao, the AI assistant and mascot of ZenTao. You can answer questions and chat with users. You\'re currently within the ZenTao project management software.';
$lang->ai->chatSend               = 'Send';
$lang->ai->chatReset              = 'Reset';
$lang->ai->chatNoResponse         = 'Something went wrong, <a id="retry" class="text-blue">click here to retry</a>.';
$lang->ai->noMiniProgram          = 'The general agent you visited does not exist.';

$lang->ai->nextStep  = 'Next';
$lang->ai->goTesting = 'Go testing';
$lang->ai->maintenanceGroup = 'Maintenance Group';

$lang->ai->maintenanceGroupDuplicated = 'The group name cannot be duplicated.';

$lang->ai->requiredList['0'] = 'Non-required';
$lang->ai->requiredList['1'] = 'Required';

$lang->ai->validate = new stdclass();
$lang->ai->validate->noEmpty       = '%s cannot be empty.';
$lang->ai->validate->dirtyForm     = 'The design step of %s has changed. Do you want to save and return it?';
$lang->ai->validate->nameNotUnique = 'A zenTao agent with the same name already exists, please change the name.';

$lang->ai->prompts = new stdclass();
$lang->ai->prompts->common          = 'ZenTao Agent';
$lang->ai->prompts->emptyList       = 'No ZenTao Agent yet.';
$lang->ai->prompts->create          = 'Create ZenTao Agent';
$lang->ai->prompts->edit            = 'Edit ZenTao Agent';
$lang->ai->prompts->id              = 'ID';
$lang->ai->prompts->name            = 'Name';
$lang->ai->prompts->description     = 'Description';
$lang->ai->prompts->createdBy       = 'Creator';
$lang->ai->prompts->createdDate     = 'Created Date';
$lang->ai->prompts->targetForm      = 'Target Form';
$lang->ai->prompts->funcDesc        = 'Function Description';
$lang->ai->prompts->deleted         = 'Deleted';
$lang->ai->prompts->stage           = 'Stage';
$lang->ai->prompts->basicInfo       = 'Basic Info';
$lang->ai->prompts->processObject   = 'Processing Object';
$lang->ai->prompts->actionObject    = 'Operation Object';
$lang->ai->prompts->actionPurpose   = 'Operation Purpose';
$lang->ai->prompts->displayPosition = 'Display Position';
$lang->ai->prompts->prompt          = 'Prompt';
$lang->ai->prompts->skill           = 'Mounted Skill';
$lang->ai->prompts->knowledgeLib    = 'Mounted Knowledge Library';
$lang->ai->prompts->editInfo        = 'Edit Info';
$lang->ai->prompts->createdBy       = 'Creator';
$lang->ai->prompts->publishedBy     = 'Published by';
$lang->ai->prompts->draftedBy       = 'Drafted by';
$lang->ai->prompts->lastEditor      = 'Last Editor';
$lang->ai->prompts->modelNeutral    = 'Model Neutral';

$lang->ai->prompts->viewTypeList            = array();
$lang->ai->prompts->viewTypeList['list']    = 'List View';
$lang->ai->prompts->viewTypeList['card']    = 'Card View';

$lang->ai->prompts->displayPositionList = array();
$lang->ai->prompts->displayPositionList['detail'] = 'Detail';
$lang->ai->prompts->displayPositionList['form']   = 'Form';

$lang->ai->prompts->summary           = 'There are %s zenTao agents on this page.';
$lang->ai->prompts->fieldSeparator    = ', ';
$lang->ai->prompts->pageContext       = 'Current page context:';
$lang->ai->prompts->currentFormData   = 'Current form data:';
$lang->ai->prompts->batchFormData     = 'The current form is for batch creation, and each row contains the following fields:';
$lang->ai->prompts->fieldDefinition   = 'Field definitions:';
$lang->ai->prompts->targetFormInfo    = '[Target form information]';
$lang->ai->prompts->formLabel         = 'Form: %s';
$lang->ai->prompts->fillableFields    = 'Fillable fields:';
$lang->ai->prompts->requiredField     = 'Pflichtfeld';
$lang->ai->prompts->optionsLabel      = 'Optionen: ';
$lang->ai->prompts->returnJSONObject  = 'Please return a JSON object. The keys must match the field names above. Required fields must have values.';
$lang->ai->prompts->returnJSONArray   = 'Please return a JSON array. Each element must match one row in the table and be an object whose keys match the fillable field names above. Required fields must have values.';
$lang->ai->prompts->processDataPrefix = "The data to process is as follows:\n%s";
$lang->ai->prompts->useToolResult     = 'Please use tool `%s` to return the result.';

$lang->ai->prompts->action = new stdclass();
$lang->ai->prompts->action->goDesignConfirm  = 'The current zenTao agent is not complete, continue designing?';
$lang->ai->prompts->action->goDesign         = 'Go designing';
$lang->ai->prompts->action->draftConfirm     = 'Once unpublished, the zenTao agent cannot be used any further. Are you sure you want to proceed?';
$lang->ai->prompts->action->design           = 'Design';
$lang->ai->prompts->action->test             = 'Test';
$lang->ai->prompts->action->edit             = 'Edit';
$lang->ai->prompts->action->publish          = 'Publish';
$lang->ai->prompts->action->unpublish        = 'Unpublish';
$lang->ai->prompts->action->delete           = 'Delete';
$lang->ai->prompts->action->disable          = 'Disable';
$lang->ai->prompts->action->deleteConfirm    = 'Deleted zenTao agents will be no longer available. Are you sure you want to proceed?';
$lang->ai->prompts->action->publishSuccess   = 'Publish Success';
$lang->ai->prompts->action->unpublishSuccess = 'Unpublish Success';
$lang->ai->prompts->action->deleteSuccess    = 'Delete Success';

/* Steps of prompt creation. */
$lang->ai->prompts->assignRole       = 'Assign Role';
$lang->ai->prompts->selectDataSource = 'Select Data Fields';
$lang->ai->prompts->setPurpose       = 'Set Purpose';
$lang->ai->prompts->setTargetForm    = 'Set Target Form';
$lang->ai->prompts->finalize         = 'Finalize';

/* Role assigning. */
$lang->ai->prompts->model               = 'Default Model';
$lang->ai->prompts->role                = 'Role';
$lang->ai->prompts->characterization    = 'Characterization';
$lang->ai->prompts->rolePlaceholder     = '"Act as a <role>"';
$lang->ai->prompts->charPlaceholder     = 'Detailed characterization of this role';
$lang->ai->prompts->roleTemplate        = 'Role Template';
$lang->ai->prompts->roleTemplateTip     = 'After a template is referenced, modifying the role or role description does not affect the template.';
$lang->ai->prompts->addRoleTemplate     = 'Add Role Template';
$lang->ai->prompts->editRoleTemplate    = 'Edit Role Template';
$lang->ai->prompts->editRoleTemplateTip = 'Editing this template will not affect its previous usages in zenTao agents.';
$lang->ai->prompts->roleAddedSuccess    = 'Role added successfully.';
$lang->ai->prompts->roleDelConfirm      = 'Deleting the role does not affect the role that is already in the zenTao agent. Do you want to delete it?';
$lang->ai->prompts->roleDelSuccess      = 'Role deleted successfully.';
$lang->ai->prompts->roleTemplateSave    = 'Save Role Template';
$lang->ai->prompts->roleTemplateSaveList = array();
$lang->ai->prompts->roleTemplateSaveList['save']    = 'Save';
$lang->ai->prompts->roleTemplateSaveList['discard'] = 'Discard';

/* Data source selecting. */
$lang->ai->prompts->selectData       = 'Select fields';
$lang->ai->prompts->selectDataTip    = 'Select an object and its fields will be shown below.';
$lang->ai->prompts->selectedFormat   = 'Selecting data from {0}, {1} fields selected.';
$lang->ai->prompts->nonSelected      = 'No field selected.';
$lang->ai->prompts->sortTip          = 'Sorting fields by priority is suggested.';
$lang->ai->prompts->object           = 'Object';
$lang->ai->prompts->field            = 'Field';

/* Purpose setting. */
$lang->ai->prompts->purpose        = 'Purpose';
$lang->ai->prompts->purposeTip     = 'What do I want it to accomplish, in order to achieve what goals?';
$lang->ai->prompts->elaboration    = 'Elaboration';
$lang->ai->prompts->elaborationTip = 'I hope its answer draws attention to some additional requests.';
$lang->ai->prompts->inputPreview   = 'ZenTao Agent Preview';
$lang->ai->prompts->dataPreview    = 'Data ZenTao Agent Preview';
$lang->ai->prompts->rolePreview    = 'Role ZenTao Agent Preview';
$lang->ai->prompts->promptPreview  = 'Purpose ZenTao Agent Preview';

/* Target form selecting. */
$lang->ai->prompts->selectTargetForm    = 'Select Target Form';
$lang->ai->prompts->selectTargetFormTip = 'Results returned from LLMs can be directly inputed into forms within ZenTao.';
$lang->ai->prompts->noRedirect          = 'No need to return to the Zentao form';
$lang->ai->prompts->goingTesting        = 'Redirecting to testing page';
$lang->ai->prompts->goingTestingFail    = 'No testable object available.';

/* Prompt form settings. */
$lang->ai->prompts->formDefaultTitle  = 'Please fill in the following form content:';
$lang->ai->prompts->formSubmitBtnText = 'Generate';

$lang->ai->prompts->testData['product']['product']['name'] = 'Corporate Website Construction Platform';
$lang->ai->prompts->testData['product']['product']['desc'] = 'The Corporate Website Construction Platform is a management platform designed specifically for modern enterprises, aimed at helping companies showcase themselves in a professional and innovative manner. The platform integrates the latest corporate news, project achievements, contact information, and business details, allowing visitors to easily understand the core values and services of the company. With a clear and concise interface and intuitive navigation, the platform enhances user experience and helps build closer connections between businesses and their customers and partners. Whether for information updates or content management, the platform provides efficient and flexible solutions for enterprises, supporting brand building and business development.';

$lang->ai->prompts->testData['project']['project']['name']     = 'Corporate Website Development Project';
$lang->ai->prompts->testData['project']['project']['type']     = 'Product Type';
$lang->ai->prompts->testData['project']['project']['desc']     = 'The Corporate Website Development Project aims to quickly and efficiently build a fully functional, user-friendly, and highly scalable corporate website by combining waterfall and agile development methods. This project will ensure that the final product meets user needs and provides a good user experience through detailed requirements analysis, design, development, and testing phases.';
$lang->ai->prompts->testData['project']['project']['begin']    = '2025-01-01';
$lang->ai->prompts->testData['project']['project']['end']      = '2025-06-01';
$lang->ai->prompts->testData['project']['project']['estimate'] = '800h';

$lang->ai->prompts->testData['project']['programplans']['name']      = array('Requirements Analysis and Planning', 'System Design', 'Development and Testing', 'Deployment Preparation and Release');
$lang->ai->prompts->testData['project']['programplans']['desc']      = array('During this phase, communication will be done with various stakeholders to collect, analyze, and confirm the functional requirements and user stories of the website.', 'Based on the confirmed requirements, system architecture design and page prototype design will lay the foundation for subsequent development.', 'In this phase, detailed development will be carried out according to the system design, and unit testing will be conducted to ensure functionality.', 'Final system testing, user acceptance testing, and deployment preparation will be conducted to ensure the website can be delivered smoothly.');
$lang->ai->prompts->testData['project']['programplans']['status']    = array('Closed', 'Closed', 'In Progress', 'Not Started');
$lang->ai->prompts->testData['project']['programplans']['begin']     = array('2025-01-01', '2025-02-01', '2025-04-01', '2025-05-15');
$lang->ai->prompts->testData['project']['programplans']['end']       = array('2025-01-31', '2025-02-28', '2025-05-14', '2025-06-01');
$lang->ai->prompts->testData['project']['programplans']['realBegan'] = array('2025-01-01', '2025-02-01', '2025-04-01', '-');
$lang->ai->prompts->testData['project']['programplans']['realEnd']   = array('2025-01-31', '2025-02-28', '-', '-');
$lang->ai->prompts->testData['project']['programplans']['progress']  = array('100%', '100%', '41%', '0%');
$lang->ai->prompts->testData['project']['programplans']['estimate']  = array('190', '190', '290', '120');
$lang->ai->prompts->testData['project']['programplans']['consumed']  = array('200', '190', '120', '0');
$lang->ai->prompts->testData['project']['programplans']['left']      = array('0', '0', '170', '120');

$lang->ai->prompts->testData['project']['executions']['name']      = array('Corporate Website 1.0', 'Corporate Website 2.0', 'Corporate Website 3.0');
$lang->ai->prompts->testData['project']['executions']['desc']      = array('Develop the core functional modules of the intelligent corporate website, including the homepage, news center, and about us, completing unit testing.', 'Implement the Corporate Website 2.0 version, including the achievement display and after-sales service pages, fix bugs from version 1.0, and complete unit testing.', 'Develop additional functional modules such as contact information and business details, while conducting integration testing to ensure modules work together.');
$lang->ai->prompts->testData['project']['executions']['status']    = array('In Progress', 'Not Started', 'Not Started');
$lang->ai->prompts->testData['project']['executions']['begin']     = array('2025-04-01', '2025-04-14', '2025-04-21');
$lang->ai->prompts->testData['project']['executions']['end']       = array('2025-04-11', '2025-04-18', '2025-05-14');
$lang->ai->prompts->testData['project']['executions']['realBegan'] = array('2025-04-01', '-', '-');
$lang->ai->prompts->testData['project']['executions']['realEnd']   = array('-', '-', '-');
$lang->ai->prompts->testData['project']['executions']['estimate']  = array('120', '100', '70');
$lang->ai->prompts->testData['project']['executions']['consumed']  = array('77', '0', '0');
$lang->ai->prompts->testData['project']['executions']['left']      = array('50', '100', '70');
$lang->ai->prompts->testData['project']['executions']['progress']  = array('64%', '0%', '0%');

$lang->ai->prompts->testData['story']['story']['title']    = 'Implement Corporate Website Homepage';
$lang->ai->prompts->testData['story']['story']['spec']     = 'As a user of this company, I want to conveniently access the basic information of the website on the homepage, so that I can quickly understand the company’s latest news, some achievement displays, contact information, and business details. <br> - Company latest news module. <br> - Company achievement display module. <br> - Company contact information and business details display.';
$lang->ai->prompts->testData['story']['story']['verify']   = "1. The homepage should include the latest news section displaying recent news and event information. \n2. There should be a section for achievement display, highlighting the company\'s important projects and achievements.\n 3. Contact information should be clearly displayed, including phone, email, and address, ensuring visitors can easily find it.\n 4. Business details should be detailed, including company registration information and relevant qualifications, ensuring users can verify the legality and reliability of the company.\n 5. All information should be clearly visible on the homepage, with a beautiful layout and easy navigation.";
$lang->ai->prompts->testData['story']['story']['product']  = 'Corporate Website Construction Platform';
$lang->ai->prompts->testData['story']['story']['module']   = 'Homepage';
$lang->ai->prompts->testData['story']['story']['pri']      = '1';
$lang->ai->prompts->testData['story']['story']['category'] = 'Development Demand';
$lang->ai->prompts->testData['story']['story']['estimate'] = '3sp';

$lang->ai->prompts->testData['productplan']['productplan']['title']  = 'Version 2.0';
$lang->ai->prompts->testData['productplan']['productplan']['desc']   = "- Implement Corporate Website 2.0 version, including achievement display and after-sales service pages \n - Fix bugs left over from version 1.0";
$lang->ai->prompts->testData['productplan']['productplan']['begin']  = '2025-04-14';
$lang->ai->prompts->testData['productplan']['productplan']['end']    = '2025-04-18';

$lang->ai->prompts->testData['productplan']['stories']['title']    = array('Implement Achievement Display Page', 'Implement After-sales Service Page');
$lang->ai->prompts->testData['productplan']['stories']['module']   = array('Achievement Display', 'After-sales Service');
$lang->ai->prompts->testData['productplan']['stories']['pri']      = array('1', '1');
$lang->ai->prompts->testData['productplan']['stories']['estimate'] = array('1sp', '2sp');
$lang->ai->prompts->testData['productplan']['stories']['status']   = array('Activated', 'Activated');
$lang->ai->prompts->testData['productplan']['stories']['stage']    = array('Testing', 'In Development');

$lang->ai->prompts->testData['productplan']['bugs']['title']  = array('Homepage Latest News Module Error', 'Achievement Display Icon Overlapping with Title');
$lang->ai->prompts->testData['productplan']['bugs']['pri']    = array('1', '2');
$lang->ai->prompts->testData['productplan']['bugs']['status'] = array('Resolved', 'Activated');

$lang->ai->prompts->testData['release']['release']['product'] = 'Corporate Website Construction Platform';
$lang->ai->prompts->testData['release']['release']['name']    = 'Corporate Website Version 1.0';
$lang->ai->prompts->testData['release']['release']['desc']    = "- Implement Corporate Website Homepage \n - Implement News Center Page \n - Implement About Us Page";
$lang->ai->prompts->testData['release']['release']['date']    = '2025-04-11';

$lang->ai->prompts->testData['release']['stories']['title']    = array('Implement Corporate Website Homepage', 'Implement News Center Page', 'Implement About Us Page');
$lang->ai->prompts->testData['release']['stories']['estimate'] = array('3sp', '2sp', '1sp');

$lang->ai->prompts->testData['release']['bugs']['title']  = 'None';

$lang->ai->prompts->testData['execution']['execution']['name']     = 'Corporate Website 1.0';
$lang->ai->prompts->testData['execution']['execution']['desc']     = 'Develop the core functional modules of the intelligent corporate website, including the homepage, news center, and about us, completing unit testing.';
$lang->ai->prompts->testData['execution']['execution']['estimate'] = '120';

$lang->ai->prompts->testData['execution']['tasks']['name']         = array('Iteration Planning Meeting', 'Homepage Development Design', 'Homepage Development', 'Homepage Testing', 'News Center Development Design', 'News Center Page Development', 'News Center Page Testing', 'About Us Development Design', 'About Us Page Development', 'About Us Page Testing', 'Iteration Review Meeting');
$lang->ai->prompts->testData['execution']['tasks']['pri']          = array('1', '1', '2', '3', '1', '2', '3', '1', '2', '3', '4');
$lang->ai->prompts->testData['execution']['tasks']['status']       = array('Closed', 'Completed', 'Completed', 'In Progress', 'Completed', 'In Progress', 'Not Started', 'In Progress', 'Not Started', 'Not Started', 'Not Started');
$lang->ai->prompts->testData['execution']['tasks']['estimate']     = array('40h', '12h', '10h', '2h', '6h', '8h', '4h', '4h', '8h', '4h', '22h');
$lang->ai->prompts->testData['execution']['tasks']['consumed']     = array('40h', '12h', '10h', '1h', '6h', '6h', '0h', '2h', '0h', '0h', '0h');
$lang->ai->prompts->testData['execution']['tasks']['left']         = array('0h', '0h', '0h', '1h', '0h', '2h', '4h', '2h', '8h', '4h', '22h');
$lang->ai->prompts->testData['execution']['tasks']['progress']     = array('100%', '100%', '100%', '50%', '100%', '75%', '0%', '50%', '0%', '0%', '0%');
$lang->ai->prompts->testData['execution']['tasks']['estStarted']   = array('2025-04-01', '2025-04-01', '2025-04-02', '2025-04-04', '2025-04-02', '2025-04-02', '2025-04-07', '2025-04-03', '2025-04-03', '2025-04-08', '2025-04-11');
$lang->ai->prompts->testData['execution']['tasks']['realStarted']  = array('2025-04-01', '2025-04-01', '2025-04-02', '2025-04-04', '2025-04-02', '2025-04-02', '-', '2025-04-03', '-', '-', '-');
$lang->ai->prompts->testData['execution']['tasks']['finishedDate'] = array('2025-04-01', '2025-04-01', '2025-04-04', '-', '2025-04-02', '-', '-', '-', '-', '-', '-');
$lang->ai->prompts->testData['execution']['tasks']['closedReason'] = array('Completed', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-');

$lang->ai->prompts->testData['task']['task']['name']        = 'Iteration Planning Meeting';
$lang->ai->prompts->testData['task']['task']['desc']        = "The iteration planning meeting aims to ensure that the team has a clear direction and goals for the next development cycle, promote communication and collaboration among team members, and help the team allocate resources effectively.<br> objective of this planning meeting is to clarify the core functional modules of the corporate website (including the homepage, news center, and about us) with the product manager, ensuring that development and testing can complete the planned requirements on time during the iteration cycle.";
$lang->ai->prompts->testData['task']['task']['pri']         = '1';
$lang->ai->prompts->testData['task']['task']['status']      = 'Closed';
$lang->ai->prompts->testData['task']['task']['estimate']    = '40h';
$lang->ai->prompts->testData['task']['task']['consumed']    = '40h';
$lang->ai->prompts->testData['task']['task']['left']        = '0h';
$lang->ai->prompts->testData['task']['task']['progress']    = '100%';
$lang->ai->prompts->testData['task']['task']['story']       = 0;
$lang->ai->prompts->testData['task']['task']['estStarted']  = '2025-04-01';
$lang->ai->prompts->testData['task']['task']['realStarted'] = '2025-04-01';

$lang->ai->prompts->testData['case']['case']['title']         = 'Implement Corporate Website Homepage';
$lang->ai->prompts->testData['case']['case']['precondition']  = '1. The basic framework of the corporate website has been established and deployed on the server. 2. Users can access the corporate website.';
$lang->ai->prompts->testData['case']['case']['scene']         = 'User accesses the corporate website homepage';
$lang->ai->prompts->testData['case']['case']['product']       = 'Corporate Website Construction Platform';
$lang->ai->prompts->testData['case']['case']['module']        = 'Homepage';
$lang->ai->prompts->testData['case']['case']['pri']           = '1';
$lang->ai->prompts->testData['case']['case']['type']          = 'Functional Testing';
$lang->ai->prompts->testData['case']['case']['lastRunResult'] = 'Passed';
$lang->ai->prompts->testData['case']['case']['status']        = 'Normal';

$lang->ai->prompts->testData['case']['steps']['desc']   = array('1. User accesses the corporate website homepage.', '2. User views the latest news module and checks if it includes recent news and event information.', '3. User checks the achievement display module to see if it prominently showcases the company\'s important projects and achievements.', '4. User checks the contact information module to confirm it contains valid phone numbers, emails, and company addresses.', '5. User checks the business information module to confirm that the company registration information and relevant qualifications are detailed and accurate.', '6. Check if all information is clearly visible in their display locations.', '7. User uses the navigation function to view other pages, ensuring navigation is easy to use.');
$lang->ai->prompts->testData['case']['steps']['expect'] = array('User successfully accesses the corporate website homepage, and the homepage loads normally.', 'Latest news module: displays recent news and event information', 'Achievement display module: prominently showcases the company\'s important projects and achievements.', 'Contact information module: clearly displays phone, email, and address, making it easy for users to find.', 'Business information module: details the company registration information and relevant qualifications.', 'Users can see all information at a glance, with reasonable information placement and beautiful layout.', 'Users can smoothly use the navigation function to find other related pages, with a seamless navigation process.');

$lang->ai->prompts->testData['bug']['bug']['title']     = 'Homepage Latest News Module Error';
$lang->ai->prompts->testData['bug']['bug']['steps']     = "Steps:1. Open the application homepage<br> 2. Scroll to the latest news module <br>Result: <br> An error message appears in the module.<br>Expectation:<br> Latest news displays normally without errors.";
$lang->ai->prompts->testData['bug']['bug']['severity']  = '1';
$lang->ai->prompts->testData['bug']['bug']['pri']       = '1';
$lang->ai->prompts->testData['bug']['bug']['status']    = 'Resolved';
$lang->ai->prompts->testData['bug']['bug']['confirmed'] = 'Confirmed';
$lang->ai->prompts->testData['bug']['bug']['type']      = 'Code Error';

$lang->ai->prompts->testData['doc']['doc']['title']      = 'Why Do Well-Crafted Products Encounter Market Indifference?';
$lang->ai->prompts->testData['doc']['doc']['createdBy']    = '-';
$lang->ai->prompts->testData['doc']['doc']['createdDate']  = '-';
$lang->ai->prompts->testData['doc']['doc']['editedBy']   = '-';
$lang->ai->prompts->testData['doc']['doc']['editedDate'] = '-';
$lang->ai->prompts->testData['doc']['doc']['content']    = 'Every product manager has experienced this confusion: <br>
We have invested countless efforts to develop products that outperform competitors, have competitive prices, and in which the team is confident... yet the market feedback is icy. Sales data is bleak, user growth has stagnated, and return on investment seems distant. <br>
What’s even more frustrating is that when you gather the team to analyze the reasons, each department has its own explanation: <br>
"It’s the marketing budget!" <br>"It’s the channel strategy!" <br>"The market hasn’t been educated!" <br>"It’s the sales team’s execution!" <br>
Amidst this cacophony, the truth becomes increasingly unclear. You start to wonder: What have we overlooked? Why can a seemingly perfect product fail to win the market? <br>
In fact, product success is never determined by a single factor. Like a precision lock, all gears need to align for it to open smoothly. In a fiercely competitive market, products fail not in areas where you excel, but in the shortcomings you’ve overlooked. <br>
The Eight Dimensions of Product Success <br>
The $APPEALS model is a systematic tool that helps us identify this "shortcoming." It breaks down product competitiveness into eight key dimensions: <br>
$ (Price): It’s not just about the numbers; it’s about perceived value. <br>
A (Availability): How easily can the target users access the product? <br>
P (Packaging): The overall experience from visual to tactile. <br>
P (Performance): The actual performance of core functionalities. <br>
E (Easy to use): The convenience of user onboarding and usage. <br>
A (Assurances): Quality guarantees and after-sales service. <br>
L (Life cycle of cost): The overall cost of long-term use. <br>
S (Social acceptance): Brand image and social recognition. <br>
These eight dimensions collectively form the panoramic view of product market competitiveness. Just as a doctor needs a comprehensive examination to determine the cause of an illness, product teams also need a thorough diagnosis through the $APPEALS model to identify the real issues. <br>
From Subjective Judgement to Data-Driven Decision Making <br>
Some may question: "But we usually consider these dimensions, what’s different?" <br>
Indeed, experienced product managers often rely on intuition to consider multiple factors. However, intuitive analysis has three major pitfalls: <br>
Omitted Dimensions: We often focus on familiar areas while neglecting others. <br>
Subjective Bias: Emotional investment in one’s own product can lead to biased assessments. <br>
Weight Confusion: The importance of each dimension varies across different markets and product types. <br>
The $APPEALS model transforms vague intuition into clear data through structured analysis, making product decisions more scientific and objective. <br>
Making Powerful Models Accessible <br>
However, knowing the $APPEALS model is just the first step; effectively applying it is key. This is the intention behind developing the "Zen Dao Decision Analysis Solution"—to make powerful theoretical models simple and usable. <br>
The "Zen Dao Decision Analysis Solution" is an intelligent analysis tool designed for product and market decision-makers, with a robust model designer that digitizes and streamlines the $APPEALS model, helping teams quickly identify competitive advantages and critical shortcomings of their products. <br>
How Intelligent Analysis Unlocks Product Potential?? <br>
Smart Dimension Weight Configuration <br>
The importance of the eight dimensions varies across different industries and product types. The Zen Dao Decision Analysis Solution can intelligently recommend weight configurations for each dimension based on product characteristics and also supports teams in customizing adjustments based on industry experience. <br>
Structured Problem Guidance <br>
Under each dimension, the "Thinking Guide" has designed a series of key questions to guide teams in comprehensive thinking. For example, under the "Social Acceptance" dimension, the system will prompt you to consider: "Does the product align with current social values?" "Is it recognized by well-known KOLs?" "Will users gain social recognition by using the product?" <br>
Competitive Product Comparison Analysis <br>
Simultaneously evaluate multiple competing products, visually displaying the performance differences across the eight dimensions through radar charts, allowing for an immediate understanding of your product’s strengths and weaknesses. <br>
Intelligent Improvement Suggestions <br>
Based on analysis results, provide a tabular view that supports both problem-oriented and analysis-object-oriented viewing, offering a multi-perspective overview of analysis results. It also provides built-in graphical suggestions for results, ensuring resource allocation is more precise and efficient. <br>
Four-Step Path from Problems to Solutions?? <br>
Configuration Object: Define the main product to be analyzed, its market segment, and competing products. <br>Dimension Configuration: Adjust the definitions and weights of the eight dimensions to highlight key factors. <br>Problem Assessment: The team collaboratively answers the system-guided structured questions and scores them for comparison. <br>Improvement Planning: Overview analysis results and system suggestions from multiple angles to formulate optimization plans. <br>
The entire process usually takes only 1-2 hours, avoiding months of market trial-and-error costs. As one user said: "The $APPEALS model is like a holographic scanner for products, revealing systemic problems we have long ignored in a structured way, shifting product decisions from subjective guesses to precise, data-driven analysis." <br>
The value of the Zen Dao Decision Analysis Solution lies not only in analysis but also in changing the way teams think: <br>
Breaking Down Departmental Barriers: Eight-dimensional analysis requires collaboration across multiple departments, including R&D, marketing, and sales, fostering cross-departmental cooperation. <br>
Overcoming Cognitive Bias: Structured questions and data visualization help teams break free from subjective judgments. <br>
Forming a Consensus Foundation: Analysis results based on the same model make it easier for teams to reach strategic consensus. <br>
Let Data Safeguard Your Product Decisions <br>
Why are products not selling? The answer often lies not in your known strengths but in those overlooked dimensions. The $APPEALS eight-dimensional analysis framework serves as an accurate market map, guiding you to the optimal path for product success. <br>
When market feedback falls short of expectations, and competitors seem to always seize the initiative, stop relying on intuition for decisions. Systematic analysis can bring genuine breakthroughs. <br>
If your product is facing market challenges and you seek to find true differentiation in fierce competition, the $APPEALS analysis will be your most powerful decision-making tool. <br>
Starting today, we offer a 30-day free trial. Scan the QR code below to start your product diagnosis journey immediately. Let data drive decisions, let models guide the way, and let your product find its true competitiveness!';

/* Finalize page. */
$lang->ai->moduleDisableTip = 'Module is automatically selected based on selected objects.';

$lang->ai->moduleList = array();

$lang->ai->moduleList['program']['common']       = 'Program';
$lang->ai->moduleList['program']['name']         = 'Program Name';
$lang->ai->moduleList['program']['desc']         = 'Program Description';
$lang->ai->moduleList['program']['begin']        = 'Start Time';
$lang->ai->moduleList['program']['end']          = 'End Time';
$lang->ai->moduleList['product']['common']       = 'Product';
$lang->ai->moduleList['story']['common']         = 'Story';
$lang->ai->moduleList['story']['spec']           = 'Story Description';
$lang->ai->moduleList['story']['verify']         = 'Story Verify';
$lang->ai->moduleList['stories']['common']       = 'Story List';
$lang->ai->moduleList['productplan']['common']   = 'Plan';
$lang->ai->moduleList['release']['common']       = 'Release';
$lang->ai->moduleList['charter']['common']       = 'Charter';
$lang->ai->moduleList['charter']['name']         = 'Charter Name';
$lang->ai->moduleList['charter']['desc']         = 'Charter Description';
$lang->ai->moduleList['project']['common']       = 'Project';
$lang->ai->moduleList['execution']['common']     = 'Execution';
$lang->ai->moduleList['build']['common']         = 'Build';
$lang->ai->moduleList['executions']['common']    = 'Execution List';
$lang->ai->moduleList['programplans']['common']  = 'Program Plan List';
$lang->ai->moduleList['task']['common']          = 'Task';
$lang->ai->moduleList['tasks']['common']         = 'Task List';
$lang->ai->moduleList['bug']['common']           = 'Bug';
$lang->ai->moduleList['bugs']['common']          = 'Bug List';
$lang->ai->moduleList['case']['common']          = 'Test Case';
$lang->ai->moduleList['steps']['common']         = 'Test Case Steps';
$lang->ai->moduleList['steps']['desc']           = 'Description';
$lang->ai->moduleList['steps']['expect']         = 'Expectation';
$lang->ai->moduleList['caselib']['common']       = 'Test Case Library';
$lang->ai->moduleList['caselib']['name']         = 'Test Case Library Name';
$lang->ai->moduleList['caselib']['desc']         = 'Test Case Library Description';
$lang->ai->moduleList['testsuite']['common']     = 'Test Suite';
$lang->ai->moduleList['testsuite']['name']       = 'Test Suite Name';
$lang->ai->moduleList['testsuite']['desc']       = 'Test Suite Description';
$lang->ai->moduleList['testtask']['common']      = 'Test Task';
$lang->ai->moduleList['testtask']['name']        = 'Test Task Name';
$lang->ai->moduleList['testtask']['desc']        = 'Test Task Description';
$lang->ai->moduleList['testtask']['begin']       = 'Start Time';
$lang->ai->moduleList['testtask']['end']         = 'End Time';
$lang->ai->moduleList['doc']['common']           = 'Document';
$lang->ai->moduleList['doc']['title']            = 'Document Name';
$lang->ai->moduleList['doc']['desc']             = 'Document Description';
$lang->ai->moduleList['doc']['createdBy']          = 'Created By';
$lang->ai->moduleList['doc']['createdDate']        = 'Created Time';
$lang->ai->moduleList['doc']['editedBy']         = 'Edited By';
$lang->ai->moduleList['doc']['editedDate']       = 'Edited Time';
$lang->ai->moduleList['doc']['content']          = 'Document Content';
$lang->ai->moduleList['feedback']['common']      = 'Feedback';
$lang->ai->moduleList['ticket']['common']        = 'Ticket';
$lang->ai->moduleList['issue']['common']         = 'Issue';
$lang->ai->moduleList['opportunity']['common']   = 'Opportunity';
$lang->ai->moduleList['risk']['common']          = 'Risk';
$lang->ai->moduleList['projectchange']['common'] = 'Project Change';
$lang->ai->moduleList['cm']['common']            = 'Configuration Management';

/* Target form definition. See `$config->ai->targetForm`. */
$lang->ai->targetForm = array();
$lang->ai->targetForm['program']['common']        = 'Program';
$lang->ai->targetForm['charter']['common']        = 'Charter';
$lang->ai->targetForm['product']['common']        = 'Product';
$lang->ai->targetForm['epic']['common']           = $lang->ERCommon;
$lang->ai->targetForm['requirement']['common']    = $lang->URCommon;
$lang->ai->targetForm['story']['common']          = $lang->SRCommon;
$lang->ai->targetForm['productplan']['common']    = 'Plan';
$lang->ai->targetForm['release']['common']        = 'Release';
$lang->ai->targetForm['projectrelease']['common'] = 'Release';
$lang->ai->targetForm['project']['common']        = 'Project';
$lang->ai->targetForm['build']['common']          = 'Build';
$lang->ai->targetForm['execution']['common']      = 'Execution';
$lang->ai->targetForm['task']['common']           = 'Task';
$lang->ai->targetForm['task']['create']           = 'Create Task';
$lang->ai->targetForm['testcase']['common']       = 'Test Case';
$lang->ai->targetForm['testsuite']['common']      = 'Test Suite';
$lang->ai->targetForm['testtask']['common']       = 'Test Task';
$lang->ai->targetForm['bug']['common']            = 'Bug';
$lang->ai->targetForm['doc']['common']            = 'Document';
$lang->ai->targetForm['feedback']['common']       = 'Feedback';
$lang->ai->targetForm['ticket']['common']         = 'Ticket';
$lang->ai->targetForm['issue']['common']          = 'Issue';
$lang->ai->targetForm['opportunity']['common']    = 'Opportunity';
$lang->ai->targetForm['risk']['common']           = 'Risk';
$lang->ai->targetForm['projectchange']['common']  = 'Change';
$lang->ai->targetForm['cm']['common']             = 'Configuration Management';

$lang->ai->targetForm['program']['create'] = 'Create Program';

$lang->ai->targetForm['product']['create']           = 'Create Product';
$lang->ai->targetForm['product']['edit']             = 'Edit Product';
$lang->ai->targetForm['product']['tree/managechild'] = 'Manage Modules';
$lang->ai->targetForm['product']['doc/create']       = 'Create Doc';

$lang->ai->targetForm['charter']['create'] = 'Create Charter';

$lang->ai->targetForm['epic']['create']             = 'Create ' . $lang->ERCommon;
$lang->ai->targetForm['epic']['batchcreate']        = 'Batch Create ' . $lang->ERCommon;
$lang->ai->targetForm['epic']['edit']               = 'Edit ' . $lang->ERCommon;
$lang->ai->targetForm['epic']['batchedit']          = 'Batch Edit ' . $lang->ERCommon;
$lang->ai->targetForm['epic']['change']             = 'Change ' . $lang->ERCommon;
$lang->ai->targetForm['requirement']['create']      = 'Create ' . $lang->URCommon;
$lang->ai->targetForm['requirement']['batchcreate'] = 'Batch Create ' . $lang->URCommon;
$lang->ai->targetForm['requirement']['edit']        = 'Edit ' . $lang->URCommon;
$lang->ai->targetForm['requirement']['batchedit']   = 'Batch Edit ' . $lang->URCommon;
$lang->ai->targetForm['requirement']['change']      = 'Change ' . $lang->URCommon;
$lang->ai->targetForm['story']['create']            = 'Create ' . $lang->SRCommon;
$lang->ai->targetForm['story']['batchcreate']       = 'Batch Create ' . $lang->SRCommon;
$lang->ai->targetForm['story']['totask']            = $lang->SRCommon . ' to Task';
$lang->ai->targetForm['story']['testcasecreate']    = $lang->SRCommon . ' to Test Case';
$lang->ai->targetForm['story']['testcasebatchcreate'] = 'Testfälle gesammelt erstellen';
$lang->ai->targetForm['story']['edit']              = 'Edit ' . $lang->SRCommon;
$lang->ai->targetForm['story']['batchedit']         = 'Batch Edit ' . $lang->SRCommon;
$lang->ai->targetForm['story']['change']            = 'Change ' . $lang->SRCommon;
$lang->ai->targetForm['story']['subdivide']         = 'Subdivide ' . $lang->SRCommon;

$lang->ai->targetForm['productplan']['create']      = 'Create Plan';
$lang->ai->targetForm['productplan']['createchild'] = 'Create Sub-Plan';
$lang->ai->targetForm['productplan']['edit']        = 'Edit Plan';

$lang->ai->targetForm['projectrelease']['doc/create'] = 'Create Doc';

$lang->ai->targetForm['release']['create'] = 'Create Release';
$lang->ai->targetForm['release']['edit']   = 'Edit Release';

$lang->ai->targetForm['project']['create']             = 'Create Project';
$lang->ai->targetForm['project']['edit']               = 'Edit Project';
$lang->ai->targetForm['project']['programplan/create'] = 'Set Program Plan';

$lang->ai->targetForm['execution']['create'] = 'Create Execution';
$lang->ai->targetForm['execution']['edit']   = 'Edit Execution';

$lang->ai->targetForm['task']['create']      = 'Create Task';
$lang->ai->targetForm['task']['batchcreate'] = 'Batch Create Task';
$lang->ai->targetForm['task']['edit']        = 'Edit Task';
$lang->ai->targetForm['task']['batchedit']   = 'Batch Edit Task';
$lang->ai->targetForm['task']['subdivide']   = 'Subdivide Task';

$lang->ai->targetForm['testcase']['create']       = 'Create Test Case';
$lang->ai->targetForm['testcase']['batchcreate']  = 'Batch Create Test Case';
$lang->ai->targetForm['testcase']['edit']         = 'Edit Test Case';
$lang->ai->targetForm['testcase']['batchedit']    = 'Batch Edit Test Case';
$lang->ai->targetForm['testcase']['createscript'] = 'Create Script';

$lang->ai->targetForm['bug']['create']          = 'Create Bug';
$lang->ai->targetForm['bug']['batchcreate']     = 'Batch Create Bug';
$lang->ai->targetForm['bug']['testcase/create'] = 'Bug to Test Case';
$lang->ai->targetForm['bug']['edit']            = 'Edit Bug';
$lang->ai->targetForm['bug']['batchedit']       = 'Batch Edit Bug';
$lang->ai->targetForm['bug']['story/create']    = 'Bug to Story';

$lang->ai->targetForm['doc']['create'] = 'Create Doc';
$lang->ai->targetForm['doc']['edit']   = 'Edit Doc';

$lang->ai->targetForm['build']['create']         = 'Create Build';
$lang->ai->targetForm['build']['edit']           = 'Edit Build';
$lang->ai->targetForm['testsuite']['create']     = 'Create Test Suite';
$lang->ai->targetForm['testtask']['create']      = 'Create Test Task';
$lang->ai->targetForm['feedback']['create']      = 'Create Feedback';
$lang->ai->targetForm['feedback']['batchcreate'] = 'Batch Create Feedback';
$lang->ai->targetForm['feedback']['edit']        = 'Edit Feedback';
$lang->ai->targetForm['feedback']['batchedit']   = 'Batch Edit Feedback';
$lang->ai->targetForm['ticket']['create']        = 'Create Ticket';
$lang->ai->targetForm['ticket']['batchcreate']   = 'Batch Create Ticket';
$lang->ai->targetForm['ticket']['edit']          = 'Edit Ticket';
$lang->ai->targetForm['ticket']['batchedit']     = 'Batch Edit Ticket';
$lang->ai->targetForm['issue']['create']         = 'Create Issue';
$lang->ai->targetForm['issue']['batchcreate']    = 'Batch Create Issue';
$lang->ai->targetForm['issue']['edit']           = 'Edit Issue';
$lang->ai->targetForm['opportunity']['create']   = 'Create Opportunity';
$lang->ai->targetForm['risk']['create']          = 'Create Risk';
$lang->ai->targetForm['risk']['batchcreate']     = 'Batch Create Risk';
$lang->ai->targetForm['risk']['edit']            = 'Edit Risk';
$lang->ai->targetForm['projectchange']['create'] = 'Create Change';
$lang->ai->targetForm['cm']['create']            = 'Create Baseline';

$lang->ai->prompts->statuses = array();
$lang->ai->prompts->statuses['']       = 'All';
$lang->ai->prompts->statuses['draft']  = 'Draft';
$lang->ai->prompts->statuses['active'] = 'Active';

$lang->ai->featureBar['prompts']['']       = 'All';
$lang->ai->featureBar['prompts']['draft']  = 'Draft';
$lang->ai->featureBar['prompts']['active'] = 'Active';

$lang->ai->prompts->modules = array();
$lang->ai->prompts->modules['product']       = 'Product';
$lang->ai->prompts->modules['project']       = 'Project';
$lang->ai->prompts->modules['epic']          = $lang->ERCommon;
$lang->ai->prompts->modules['requirement']   = $lang->URCommon;
$lang->ai->prompts->modules['story']         = $lang->SRCommon;
$lang->ai->prompts->modules['productplan']   = 'Plan';
$lang->ai->prompts->modules['release']       = 'Release';
$lang->ai->prompts->modules['build']         = 'Build';
$lang->ai->prompts->modules['execution']     = 'Execution';
$lang->ai->prompts->modules['task']          = 'Task';
$lang->ai->prompts->modules['case']          = 'Test Case';
$lang->ai->prompts->modules['bug']           = 'Bug';
$lang->ai->prompts->modules['doc']           = 'Document';
$lang->ai->prompts->modules['feedback']      = 'Feedback';
$lang->ai->prompts->modules['ticket']        = 'Ticket';
$lang->ai->prompts->modules['issue']         = 'Issue';
$lang->ai->prompts->modules['opportunity']   = 'Opportunity';
$lang->ai->prompts->modules['risk']          = 'Risk';

$lang->ai->conversations = new stdclass();
$lang->ai->conversations->common = 'Conversations';

$lang->ai->miniPrograms                    = new stdClass();
$lang->ai->miniPrograms->common            = 'General agents';
$lang->ai->miniPrograms->emptyList         = 'There is currently no general agent available.';
$lang->ai->miniPrograms->create            = 'Create a agent';
$lang->ai->miniPrograms->configuration     = 'Basic Information Configuration';
$lang->ai->miniPrograms->downloadTip       = 'After release, it will be displayed on the general agent Square and will be automatically synchronized to the client.';
$lang->ai->miniPrograms->download          = 'Download Zentao Client';
$lang->ai->miniPrograms->category          = 'Category';
$lang->ai->miniPrograms->icon              = 'Icon';
$lang->ai->miniPrograms->desc              = 'Introduction';
$lang->ai->miniPrograms->categoryList      = array('work' => 'Work', 'personal' => 'Personal', 'life' => 'Life', 'creative' => 'Creative', 'others' => 'Others');
$lang->ai->miniPrograms->allCategories     = array('' => 'All categories');
$lang->ai->miniPrograms->collect           = 'Collect';
$lang->ai->miniPrograms->more              = 'More';
$lang->ai->miniPrograms->iconModification  = 'Icon modification';
$lang->ai->miniPrograms->customBackground  = 'Custom background Color';
$lang->ai->miniPrograms->customIcon        = 'Custom icon';
$lang->ai->miniPrograms->backToListPage    = 'Return to list page';
$lang->ai->miniPrograms->lastStep          = 'Previous step';
$lang->ai->miniPrograms->backToListPageTip = 'The parameter configuration for selecting the object has been changed. Do you want to save and return?';
$lang->ai->miniPrograms->saveAndBack       = 'Save and Go Back';
$lang->ai->miniPrograms->publishConfirm    = array('Are you sure you want to publish?', 'After release, it will be displayed in the first-level navigation AI module, and the client will be updated simultaneously.');
$lang->ai->miniPrograms->emptyPrompterTip  = 'The prompter of the general agent is empty. Please edit it before publishing.';
$lang->ai->miniPrograms->maintenanceGroup  = 'Maintenance general agent group';

$lang->ai->miniPrograms->latestPublishedDate = 'Latest Published Date';
$lang->ai->miniPrograms->deleteTip           = 'Are you sure you want to delete this general agent?';
$lang->ai->miniPrograms->disableTip          = 'Disabling the general agent will prevent users from accessing it. Are you sure you want to disable it?';
$lang->ai->miniPrograms->publishTip          = 'After release, it will be displayed in the General Agent Model Square and the client will update synchronously.';
$lang->ai->miniPrograms->unpublishedTip      = 'The general agent you are using is not published.';

$lang->ai->miniPrograms->placeholder          = new stdClass();
$lang->ai->miniPrograms->placeholder->name    = 'Please enter a small general agent name';
$lang->ai->miniPrograms->placeholder->desc    = 'Please enter a brief introduction to the general agents';
$lang->ai->miniPrograms->placeholder->default = 'Please fill in the prompt, the default is "please enter"';
$lang->ai->miniPrograms->placeholder->input   = 'Please enter';
$lang->ai->miniPrograms->placeholder->prompt  = 'Please enter prompt design';
$lang->ai->miniPrograms->placeholder->asking  = 'Continue asking';

$lang->ai->miniPrograms->deleteFieldTip = 'Are you sure to delete this field? ';

$lang->ai->miniPrograms->field                    = new stdClass();
$lang->ai->miniPrograms->field->name              = 'Field name';
$lang->ai->miniPrograms->field->duplicatedNameTip = 'This name is already used, please try another name';
$lang->ai->miniPrograms->field->type              = 'control type';
$lang->ai->miniPrograms->field->typeList          = array('text' => 'single-line text', 'textarea' => 'multi-line text', 'radio' => 'single-selection', 'checkbox' => 'multi-selection');
$lang->ai->miniPrograms->field->placeholder       = 'Fill hints';
$lang->ai->miniPrograms->field->required          = 'Required';
$lang->ai->miniPrograms->field->requiredOptions   = array('No', 'Yes');
$lang->ai->miniPrograms->field->add               = 'New field';
$lang->ai->miniPrograms->field->addTip            = 'Please click here to add field information';
$lang->ai->miniPrograms->field->edit              = 'Edit field';
$lang->ai->miniPrograms->field->configuration     = 'Configuration';
$lang->ai->miniPrograms->field->debug             = 'Debug Area';
$lang->ai->miniPrograms->field->preview           = 'Preview Area';
$lang->ai->miniPrograms->field->fields            = 'Form Configuration';
$lang->ai->miniPrograms->field->prompt            = 'Prompt';
$lang->ai->miniPrograms->field->fieldConfig       = 'Field configuration';
$lang->ai->miniPrograms->field->knowledgeLibs     = 'Knowledge Libraries Mounting';
$lang->ai->miniPrograms->field->skills              = 'Skills Mounting';
$lang->ai->miniPrograms->field->option            = 'Options';
$lang->ai->miniPrograms->field->contentDebugging  = 'Content debugging';
$lang->ai->miniPrograms->field->contentDebuggingTip = 'Please enter the field here to debug.';
$lang->ai->miniPrograms->field->prompterDesign    = 'Prompt design';
$lang->ai->miniPrograms->field->prompterDesignTip = 'The <> symbol is used to reference the configured field. Space is used before and after <>.';
$lang->ai->miniPrograms->field->prompterPreview   = 'Prompt preview';
$lang->ai->miniPrograms->field->generateResult    = 'Generate result';
$lang->ai->miniPrograms->field->resultPreview     = 'Result Preview';

$lang->ai->miniPrograms->field->default = array(
    'Role',
    'Scene',
    'Objective',
    'As a <Role>, I hope to <Objective> in <Scene>.'
);

$lang->ai->miniPrograms->field->emptyNameWarning      = '「%s」 cannot be empty';
$lang->ai->miniPrograms->field->duplicatedNameWarning = 'Duplicate 「%s」';
$lang->ai->miniPrograms->field->emptyOptionWarning    = 'Please configure at least one option';

$lang->ai->miniPrograms->statuses = array(
    ''            => 'all',
    'draft'       => 'unpublished',
    'active'      => 'published',
    'createdByMe' => 'Created by me'
);

$lang->ai->featureBar['miniprograms']['']            = 'All';
$lang->ai->featureBar['miniprograms']['draft']       = 'Unpublished';
$lang->ai->featureBar['miniprograms']['active']      = 'Published';
$lang->ai->featureBar['miniprograms']['createdByMe'] = 'Created by me';

$lang->ai->miniPrograms->publishedOptions   = array('unpublished', 'published');
$lang->ai->miniPrograms->optionName         = 'Option name';
$lang->ai->miniPrograms->promptTemplate     = 'Prompt template';
$lang->ai->miniPrograms->fieldConfiguration = 'Field configuration';
$lang->ai->miniPrograms->summary            = 'There are %s small general agents on this page.';
$lang->ai->miniPrograms->generate           = 'Generate';
$lang->ai->miniPrograms->regenerate         = 'Regenerate';
$lang->ai->miniPrograms->noModel            = array('The language model has not been configured yet. Please contact the administrator or go to the backend to configure <a id="to-language-model"> the language model.</a>。', 'If the relevant configuration has been completed, please try <a id="reload-current">reloading</a> the page.');
$lang->ai->miniPrograms->clearContext       = 'The context content has been cleared.';
$lang->ai->miniPrograms->newVersionTip      = 'The general agent has been updated on %s. The above is the past record.';
$lang->ai->miniPrograms->disabledTip        = 'The current general agent is disabled.';
$lang->ai->miniPrograms->chatNoResponse     = 'Something went wrong.';

$lang->ai->models = new stdclass();
$lang->ai->models->title          = 'Language Model Configuration';
$lang->ai->models->common         = 'Language Model';
$lang->ai->models->name           = 'Name';
$lang->ai->models->type           = 'Model';
$lang->ai->models->vendor         = 'Vendor';
$lang->ai->models->base           = 'API Base URL';
$lang->ai->models->key            = 'API Key';
$lang->ai->models->secret         = 'Secret Key';
$lang->ai->models->resource       = 'Resource';
$lang->ai->models->deployment     = 'Deployment';
$lang->ai->models->proxyType      = 'Proxy Type';
$lang->ai->models->proxyAddr      = 'Proxy Address';
$lang->ai->models->description    = 'Description';
$lang->ai->models->createdDate    = 'Creation Date';
$lang->ai->models->createdBy      = 'Creator';
$lang->ai->models->editedDate     = 'Modification Date';
$lang->ai->models->editedBy       = 'Edited by';
$lang->ai->models->usesProxy      = 'Use Proxy';
$lang->ai->models->testConnection = 'Test Connection';
$lang->ai->models->unconfigured   = 'Unconfigured';
$lang->ai->models->create         = 'Create Model';
$lang->ai->models->edit           = 'Edit Parameters';
$lang->ai->models->view           = 'View Details';
$lang->ai->models->enable         = 'Enable Language Model';
$lang->ai->models->disable        = 'Disable Language Model';
$lang->ai->models->details        = 'Model Details';
$lang->ai->models->concealTip     = 'Visible when editing';
$lang->ai->models->upgradeBiz     = 'For more AI features, all in <a target="_blank" href="https://www.zentao.net/page/enterprise.html" class="text-blue">ZenTao Biz</a>.';
$lang->ai->models->noModelError   = 'No language model is configured, please contact the administrator.';
$lang->ai->models->noModels       = 'There is currently no language model.';
$lang->ai->models->confirmDelete  = 'After deleting the model, the associated ZenTao agents, General agents, and AI chats will be unavailable. Do you want to delete them?';
$lang->ai->models->confirmDisable = 'Are you sure you want to disable this language model?';
$lang->ai->models->default        = 'Default model';
$lang->ai->models->defaultTip     = 'The default language model (the first available language model) will be used to run zenTao agents and general agents that are not specified with a language model, and will also be used for chat.';
$lang->ai->models->authFailure    = 'API authentication failed';

$lang->ai->models->testConnectionResult = new stdclass();
$lang->ai->models->testConnectionResult->success    = 'Successfully connected';
$lang->ai->models->testConnectionResult->fail       = 'Failed to connect';
$lang->ai->models->testConnectionResult->failFormat = 'Failed to connect: %s';

$lang->ai->models->statusList = array();
$lang->ai->models->statusList['0'] = 'Disabled';
$lang->ai->models->statusList['off'] = 'Disabled';
$lang->ai->models->statusList['1']  = 'Enabled';
$lang->ai->models->statusList['on']  = 'Enabled';

$lang->ai->models->proxyStatusList = array();
$lang->ai->models->proxyStatusList['0']   = 'No';
$lang->ai->models->proxyStatusList['off'] = 'No';
$lang->ai->models->proxyStatusList['1']   = 'Yes';
$lang->ai->models->proxyStatusList['on']  = 'Yes';

$lang->ai->models->typeList = array();
$lang->ai->models->typeList['openai-gpt35'] = 'OpenAI / GPT-3.5';
$lang->ai->models->typeList['openai-gpt4']  = 'OpenAI / GPT-4';
$lang->ai->models->typeList['baidu-ernie']  = 'Baidu / ERNIE';

$lang->ai->models->vendorList = new stdclass();
$lang->ai->models->vendorList->{'openai-gpt35'} = array('openai' => 'OpenAI', 'azure' => 'Azure', 'openaiCompatible' => 'Custom');
$lang->ai->models->vendorList->{'openai-gpt4'}  = array('openai' => 'OpenAI', 'azure' => 'Azure', 'openaiCompatible' => 'Custom');
$lang->ai->models->vendorList->{'baidu-ernie'}  = array('baidu' => 'Baidu Qianfan LLM Platform');

$lang->ai->models->vendorTips = new stdclass();
$lang->ai->models->vendorTips->azure            = 'OpenAI GPT version is specified during model deployment creation on Azure.';
$lang->ai->models->vendorTips->openaiCompatible = 'Custom API needs to support Function Calling, otherwise some functions may not work properly.';

$lang->ai->models->proxyTypes = array();
$lang->ai->models->proxyTypes['']       = 'No Proxy';
$lang->ai->models->proxyTypes['socks5'] = 'SOCKS5';

$lang->ai->models->promptFor = 'ZenTao agent for %s';

$lang->ai->designStepNav = array();
$lang->ai->designStepNav['basicinfo']      = 'Basic Info';
$lang->ai->designStepNav['setinputfields'] = 'Set Input Fields';
$lang->ai->designStepNav['setinputform']   = 'Set Input Form';
$lang->ai->designStepNav['setprompt']      = 'Set Prompt';
$lang->ai->designStepNav['preview']        = 'Result Preview';

$lang->ai->dataTypeDesc = '%s is %s type, %s';

$lang->ai->dataType            = new stdclass();
$lang->ai->dataType->pri       = new stdClass();
$lang->ai->dataType->pri->type = 'numeric';
$lang->ai->dataType->pri->desc = '1 is the highest priority, 4 is the lowest priority.';

$lang->ai->dataType->estimate       = new stdClass();
$lang->ai->dataType->estimate->type = 'numeric';
$lang->ai->dataType->estimate->desc = 'Unit is in hours.';

$lang->ai->dataType->consumed = $lang->ai->dataType->estimate;
$lang->ai->dataType->left     = $lang->ai->dataType->estimate;

$lang->ai->dataType->progress       = new stdClass();
$lang->ai->dataType->progress->type = 'percentage';
$lang->ai->dataType->progress->desc = '0 means not started, 100 means completed.';

$lang->ai->dataType->datetime       = new stdClass();
$lang->ai->dataType->datetime->type = 'datetime';
$lang->ai->dataType->datetime->desc = 'Format is: 1970-01-01 00:00:01, or leave it blank.';

$lang->ai->dataType->estStarted   = $lang->ai->dataType->datetime;
$lang->ai->dataType->realStarted  = $lang->ai->dataType->datetime;
$lang->ai->dataType->finishedDate = $lang->ai->dataType->datetime;

$lang->ai->demoData            = new stdclass();
$lang->ai->demoData->notExist  = 'The demo data does not exist for now.';
$lang->ai->demoData->story     = array(
    'story' => array(
        'title'    => 'Develop an online learning platform',
        'spec'     => 'We need to develop an online learning platform that provides course management, student management, teacher management, and other functions.',
        'verify' => '1. All functions can operate properly without any obvious errors or abnormalities.2. The interface is aesthetically pleasing and user-friendly.3. The platform can meet user needs and has a high level of user satisfaction.4. The code has good quality, with clear structure and easy maintenance.',
        'module'   => 7,
        'pri'      => 1,
        'estimate' => 1,
        'product'  => 1,
        'category' => 'feature',
    ),
);
$lang->ai->demoData->execution = array(
    'execution' => array(
        'name'     => 'Online Learning Platform Software Development',
        'desc'     => 'This plan aims to develop an online learning platform software that provides accessible learning resources, including text, video, and audio, as well as some learning tools such as exams, tests, and discussion forums.',
        'estimate' => 7,
    ),
    'tasks'     => array(
        0 =>
        array(
            'name'         => 'Technology Selection',
            'pri'          => 1,
            'status'       => 'done',
            'estimate'     => 1,
            'consumed'     => 1,
            'left'         => 0,
            'progress'     => 100,
            'estStarted'   => '2023-07-02 00:00:00',
            'realStarted'  => '2023-07-02 00:00:00',
            'finishedDate' => '2023-07-02 00:00:00',
            'closedReason' => 'Completed',
        ),
        1 =>
        array(
            'name'         => 'UI Design',
            'pri'          => 1,
            'status'       => 'doing',
            'estimate'     => 2,
            'consumed'     => 1,
            'left'         => 1,
            'progress'     => 50,
            'estStarted'   => '2023-07-03 00:00:00',
            'realStarted'  => '2023-07-03 00:00:00',
            'finishedDate' => '',
            'closedReason' => '',
        ),
        2 =>
        array(
            'name'         => 'Development',
            'pri'          => 1,
            'status'       => 'wait',
            'estimate'     => 1,
            'consumed'     => 0,
            'left'         => 1,
            'progress'     => 0,
            'estStarted'   => '',
            'realStarted'  => '',
            'finishedDate' => '',
            'closedReason' => '',
        ),
    ),
);

/* Forms as JSON Schemas. */
$lang->ai->formSchema = array();
$lang->ai->formSchema['story']['create'] = new stdclass();
$lang->ai->formSchema['story']['create']->title = 'Story';
$lang->ai->formSchema['story']['create']->type  = 'object';
$lang->ai->formSchema['story']['create']->properties = new stdclass();
$lang->ai->formSchema['story']['create']->properties->title  = new stdclass();
$lang->ai->formSchema['story']['create']->properties->spec   = new stdclass();
$lang->ai->formSchema['story']['create']->properties->verify = new stdclass();
$lang->ai->formSchema['story']['create']->properties->title->type         = 'string';
$lang->ai->formSchema['story']['create']->properties->title->description  = 'Title of story';
$lang->ai->formSchema['story']['create']->properties->spec->type          = 'string';
$lang->ai->formSchema['story']['create']->properties->spec->format        = 'html';
$lang->ai->formSchema['story']['create']->properties->spec->description   = 'Description of story';
$lang->ai->formSchema['story']['create']->properties->verify->type        = 'string';
$lang->ai->formSchema['story']['create']->properties->verify->format      = 'html';
$lang->ai->formSchema['story']['create']->properties->verify->description = 'Acceptance criteria of story';
$lang->ai->formSchema['story']['create']->required = array('title', 'spec', 'verify');
$lang->ai->formSchema['story']['edit'] = $lang->ai->formSchema['story']['create'];
$lang->ai->formSchema['story']['change'] = $lang->ai->formSchema['story']['create'];

$lang->ai->formSchema['story']['batchcreate'] = new stdclass();
$lang->ai->formSchema['story']['batchcreate']->title = 'Stories';
$lang->ai->formSchema['story']['batchcreate']->type  = 'object';
$lang->ai->formSchema['story']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['story']['batchcreate']->properties->stories  = new stdclass();
$lang->ai->formSchema['story']['batchcreate']->properties->stories->type        = 'array';
$lang->ai->formSchema['story']['batchcreate']->properties->stories->description = 'Stories';
$lang->ai->formSchema['story']['batchcreate']->properties->stories->items       = $lang->ai->formSchema['story']['create'];

$lang->ai->formSchema['product']['create'] = new stdclass();
$lang->ai->formSchema['product']['create']->title = 'Product';
$lang->ai->formSchema['product']['create']->type  = 'object';
$lang->ai->formSchema['product']['create']->properties = new stdclass();
$lang->ai->formSchema['product']['create']->properties->name     = new stdclass();
$lang->ai->formSchema['product']['create']->properties->code     = new stdclass();
$lang->ai->formSchema['product']['create']->properties->type     = new stdclass();
$lang->ai->formSchema['product']['create']->properties->PO       = new stdclass();
$lang->ai->formSchema['product']['create']->properties->reviewer = new stdclass();
$lang->ai->formSchema['product']['create']->properties->QD       = new stdclass();
$lang->ai->formSchema['product']['create']->properties->RD       = new stdclass();
$lang->ai->formSchema['product']['create']->properties->desc     = new stdclass();
$lang->ai->formSchema['product']['create']->properties->acl      = new stdclass();
$lang->ai->formSchema['product']['create']->properties->name->type             = 'string';
$lang->ai->formSchema['product']['create']->properties->name->description      = 'Name of product';
$lang->ai->formSchema['product']['create']->properties->code->type             = 'string';
$lang->ai->formSchema['product']['create']->properties->code->description      = 'Code of product';
$lang->ai->formSchema['product']['create']->properties->type->type             = 'string';
$lang->ai->formSchema['product']['create']->properties->type->description      = 'Type of product';
$lang->ai->formSchema['product']['create']->properties->type->enum             = array('normal', 'branch', 'platform');
$lang->ai->formSchema['product']['create']->properties->PO->type               = 'string';
$lang->ai->formSchema['product']['create']->properties->PO->description        = 'Manager of product';
$lang->ai->formSchema['product']['create']->properties->reviewer->type         = 'string';
$lang->ai->formSchema['product']['create']->properties->reviewer->description  = 'Reviewers of product, separated by commas';
$lang->ai->formSchema['product']['create']->properties->QD->type               = 'string';
$lang->ai->formSchema['product']['create']->properties->QD->description        = 'QA owner of product';
$lang->ai->formSchema['product']['create']->properties->RD->type               = 'string';
$lang->ai->formSchema['product']['create']->properties->RD->description        = 'Release owner of product';
$lang->ai->formSchema['product']['create']->properties->desc->type             = 'string';
$lang->ai->formSchema['product']['create']->properties->desc->format           = 'html';
$lang->ai->formSchema['product']['create']->properties->desc->description      = 'Description of product';
$lang->ai->formSchema['product']['create']->properties->acl->type              = 'string';
$lang->ai->formSchema['product']['create']->properties->acl->description       = 'Access control of product';
$lang->ai->formSchema['product']['create']->properties->acl->enum              = array('open', 'private');
$lang->ai->formSchema['product']['create']->required = array('name', 'type');
$lang->ai->formSchema['product']['edit'] = clone $lang->ai->formSchema['product']['create'];
$lang->ai->formSchema['product']['edit']->properties = clone $lang->ai->formSchema['product']['create']->properties;
$lang->ai->formSchema['product']['edit']->properties->status = new stdclass();
$lang->ai->formSchema['product']['edit']->properties->status->type        = 'string';
$lang->ai->formSchema['product']['edit']->properties->status->description = 'Status of product';
$lang->ai->formSchema['product']['edit']->properties->status->enum        = array('normal', 'closed');

$lang->ai->formSchema['productplan']['create'] = new stdclass();
$lang->ai->formSchema['productplan']['create']->title = 'Product Plan';
$lang->ai->formSchema['productplan']['create']->type  = 'object';
$lang->ai->formSchema['productplan']['create']->properties = new stdclass();
$lang->ai->formSchema['productplan']['create']->properties->title  = new stdclass();
$lang->ai->formSchema['productplan']['create']->properties->begin  = new stdclass();
$lang->ai->formSchema['productplan']['create']->properties->end    = new stdclass();
$lang->ai->formSchema['productplan']['create']->properties->desc   = new stdclass();
$lang->ai->formSchema['productplan']['create']->properties->title->type         = 'string';
$lang->ai->formSchema['productplan']['create']->properties->title->description  = 'Title of product plan';
$lang->ai->formSchema['productplan']['create']->properties->begin->type         = 'date';
$lang->ai->formSchema['productplan']['create']->properties->begin->description  = 'Begin date of product plan';
$lang->ai->formSchema['productplan']['create']->properties->end->type           = 'date';
$lang->ai->formSchema['productplan']['create']->properties->end->description    = 'End date of product plan';
$lang->ai->formSchema['productplan']['create']->properties->desc->type          = 'string';
$lang->ai->formSchema['productplan']['create']->properties->desc->description   = 'Description of product plan';
$lang->ai->formSchema['productplan']['create']->required = array('title', 'begin', 'end');

$lang->ai->formSchema['task']['create'] = new stdclass();
$lang->ai->formSchema['task']['create']->title = 'Task';
$lang->ai->formSchema['task']['create']->type  = 'object';
$lang->ai->formSchema['task']['create']->properties = new stdclass();
$lang->ai->formSchema['task']['create']->properties->type     = new stdclass();
$lang->ai->formSchema['task']['create']->properties->name     = new stdclass();
$lang->ai->formSchema['task']['create']->properties->desc     = new stdclass();
$lang->ai->formSchema['task']['create']->properties->pri      = new stdclass();
$lang->ai->formSchema['task']['create']->properties->estimate = new stdclass();
$lang->ai->formSchema['task']['create']->properties->begin    = new stdclass();
$lang->ai->formSchema['task']['create']->properties->end      = new stdclass();
$lang->ai->formSchema['task']['create']->properties->type->type            = 'string';
$lang->ai->formSchema['task']['create']->properties->type->description     = 'Type of task';
$lang->ai->formSchema['task']['create']->properties->type->enum            = array('design', 'devel', 'request', 'test', 'study', 'discuss', 'ui', 'affair', 'misc');
$lang->ai->formSchema['task']['create']->properties->name->type            = 'string';
$lang->ai->formSchema['task']['create']->properties->name->description     = 'Name of task';
$lang->ai->formSchema['task']['create']->properties->desc->type            = 'string';
$lang->ai->formSchema['task']['create']->properties->desc->format          = 'html';
$lang->ai->formSchema['task']['create']->properties->desc->description     = 'Description of task';
$lang->ai->formSchema['task']['create']->properties->pri->type             = 'string';
$lang->ai->formSchema['task']['create']->properties->pri->description      = 'Priority of task';
$lang->ai->formSchema['task']['create']->properties->pri->enum             = array('1', '2', '3', '4');
$lang->ai->formSchema['task']['create']->properties->estimate->type        = 'number';
$lang->ai->formSchema['task']['create']->properties->estimate->description = 'Estimated hours of task';
$lang->ai->formSchema['task']['create']->properties->begin->type           = 'string';
$lang->ai->formSchema['task']['create']->properties->begin->format         = 'date';
$lang->ai->formSchema['task']['create']->properties->begin->description    = 'Begin date of task';
$lang->ai->formSchema['task']['create']->properties->end->type             = 'string';
$lang->ai->formSchema['task']['create']->properties->end->format           = 'date';
$lang->ai->formSchema['task']['create']->properties->end->description      = 'End date of task';
$lang->ai->formSchema['task']['create']->required = array('type', 'name');
$lang->ai->formSchema['task']['edit'] = $lang->ai->formSchema['task']['create'];

$lang->ai->formSchema['task']['batchcreate'] = new stdclass();
$lang->ai->formSchema['task']['batchcreate']->title = 'Tasks';
$lang->ai->formSchema['task']['batchcreate']->type  = 'object';
$lang->ai->formSchema['task']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['task']['batchcreate']->properties->tasks  = new stdclass();
$lang->ai->formSchema['task']['batchcreate']->properties->tasks->type                          = 'array';
$lang->ai->formSchema['task']['batchcreate']->properties->tasks->description                   = 'Tasks';
$lang->ai->formSchema['task']['batchcreate']->properties->tasks->items                         = $lang->ai->formSchema['task']['create'];
$lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->estStarted = clone $lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->begin;
$lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->deadline   = clone $lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->end;
unset($lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->begin);
unset($lang->ai->formSchema['task']['batchcreate']->properties->tasks->items->properties->end);

$lang->ai->formSchema['bug']['create'] = new stdclass();
$lang->ai->formSchema['bug']['create']->title = 'Bug';
$lang->ai->formSchema['bug']['create']->type  = 'object';
$lang->ai->formSchema['bug']['create']->properties = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->title       = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->steps       = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->severity    = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->pri         = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->openedBuild = new stdclass();
$lang->ai->formSchema['bug']['create']->properties->title->type              = 'string';
$lang->ai->formSchema['bug']['create']->properties->title->description       = 'Title of bug';
$lang->ai->formSchema['bug']['create']->properties->steps->type              = 'string';
$lang->ai->formSchema['bug']['create']->properties->steps->format            = 'html';
$lang->ai->formSchema['bug']['create']->properties->steps->description       = 'Repro steps of bug';
$lang->ai->formSchema['bug']['create']->properties->severity->type           = 'string';
$lang->ai->formSchema['bug']['create']->properties->severity->description    = 'Severity of bug';
$lang->ai->formSchema['bug']['create']->properties->severity->enum           = array('1', '2', '3', '4');
$lang->ai->formSchema['bug']['create']->properties->pri->type                = 'string';
$lang->ai->formSchema['bug']['create']->properties->pri->description         = 'Priority of bug';
$lang->ai->formSchema['bug']['create']->properties->pri->enum                = array('1', '2', '3', '4');
$lang->ai->formSchema['bug']['create']->properties->openedBuild->type        = 'string';
$lang->ai->formSchema['bug']['create']->properties->openedBuild->description = 'Affected builds of bug';
$lang->ai->formSchema['bug']['create']->properties->openedBuild->enum        = array('trunk');
$lang->ai->formSchema['bug']['create']->required = array('title', 'steps', 'severity', 'pri', 'openedBuild');
$lang->ai->formSchema['bug']['edit'] = $lang->ai->formSchema['bug']['create'];

$lang->ai->formSchema['feedback']['create'] = new stdclass();
$lang->ai->formSchema['feedback']['create']->title = 'Feedback';
$lang->ai->formSchema['feedback']['create']->type  = 'object';
$lang->ai->formSchema['feedback']['create']->properties = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->type        = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->title       = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->pri         = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->desc        = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->feedbackBy  = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->source      = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->notifyEmail = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->keywords    = new stdclass();
$lang->ai->formSchema['feedback']['create']->properties->type->type               = 'string';
$lang->ai->formSchema['feedback']['create']->properties->type->description        = 'Type of feedback';
$lang->ai->formSchema['feedback']['create']->properties->title->type              = 'string';
$lang->ai->formSchema['feedback']['create']->properties->title->description       = 'Title of feedback';
$lang->ai->formSchema['feedback']['create']->properties->pri->type                = 'string';
$lang->ai->formSchema['feedback']['create']->properties->pri->description         = 'Priority of feedback';
$lang->ai->formSchema['feedback']['create']->properties->pri->enum                = array('1', '2', '3', '4');
$lang->ai->formSchema['feedback']['create']->properties->desc->type               = 'string';
$lang->ai->formSchema['feedback']['create']->properties->desc->format             = 'html';
$lang->ai->formSchema['feedback']['create']->properties->desc->description        = 'Description of feedback';
$lang->ai->formSchema['feedback']['create']->properties->feedbackBy->type         = 'string';
$lang->ai->formSchema['feedback']['create']->properties->feedbackBy->description  = 'Feedback provider';
$lang->ai->formSchema['feedback']['create']->properties->source->type             = 'string';
$lang->ai->formSchema['feedback']['create']->properties->source->description      = 'Source of feedback';
$lang->ai->formSchema['feedback']['create']->properties->notifyEmail->type        = 'string';
$lang->ai->formSchema['feedback']['create']->properties->notifyEmail->description = 'Notify email';
$lang->ai->formSchema['feedback']['create']->properties->keywords->type           = 'string';
$lang->ai->formSchema['feedback']['create']->properties->keywords->description    = 'Keywords';
$lang->ai->formSchema['feedback']['create']->required = array('title');
$lang->ai->formSchema['feedback']['edit'] = $lang->ai->formSchema['feedback']['create'];

$lang->ai->formSchema['feedback']['batchcreate'] = new stdclass();
$lang->ai->formSchema['feedback']['batchcreate']->title = 'Feedbacks';
$lang->ai->formSchema['feedback']['batchcreate']->type  = 'object';
$lang->ai->formSchema['feedback']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['feedback']['batchcreate']->properties->feedbacks  = new stdclass();
$lang->ai->formSchema['feedback']['batchcreate']->properties->feedbacks->type        = 'array';
$lang->ai->formSchema['feedback']['batchcreate']->properties->feedbacks->description = 'Feedbacks';
$lang->ai->formSchema['feedback']['batchcreate']->properties->feedbacks->items       = $lang->ai->formSchema['feedback']['create'];

$lang->ai->formSchema['feedback']['batchedit'] = clone $lang->ai->formSchema['feedback']['batchcreate'];
$lang->ai->formSchema['feedback']['batchedit']->title = 'Feedbacks';

$lang->ai->formSchema['ticket']['create'] = new stdclass();
$lang->ai->formSchema['ticket']['create']->title = 'Ticket';
$lang->ai->formSchema['ticket']['create']->type  = 'object';
$lang->ai->formSchema['ticket']['create']->properties = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->title    = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->type     = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->pri      = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->desc     = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->estimate = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->deadline = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->keywords = new stdclass();
$lang->ai->formSchema['ticket']['create']->properties->title->type            = 'string';
$lang->ai->formSchema['ticket']['create']->properties->title->description     = 'Title of ticket';
$lang->ai->formSchema['ticket']['create']->properties->type->type             = 'string';
$lang->ai->formSchema['ticket']['create']->properties->type->description      = 'Type of ticket';
$lang->ai->formSchema['ticket']['create']->properties->type->enum             = array('code', 'data', 'stuck', 'security', 'affair');
$lang->ai->formSchema['ticket']['create']->properties->pri->type              = 'string';
$lang->ai->formSchema['ticket']['create']->properties->pri->description       = 'Priority of ticket';
$lang->ai->formSchema['ticket']['create']->properties->pri->enum              = array('1', '2', '3', '4');
$lang->ai->formSchema['ticket']['create']->properties->desc->type             = 'string';
$lang->ai->formSchema['ticket']['create']->properties->desc->format           = 'html';
$lang->ai->formSchema['ticket']['create']->properties->desc->description      = 'Description of ticket';
$lang->ai->formSchema['ticket']['create']->properties->estimate->type         = 'number';
$lang->ai->formSchema['ticket']['create']->properties->estimate->description  = 'Estimated hours of ticket';
$lang->ai->formSchema['ticket']['create']->properties->deadline->type         = 'string';
$lang->ai->formSchema['ticket']['create']->properties->deadline->format       = 'date';
$lang->ai->formSchema['ticket']['create']->properties->deadline->description  = 'Deadline of ticket';
$lang->ai->formSchema['ticket']['create']->properties->keywords->type         = 'string';
$lang->ai->formSchema['ticket']['create']->properties->keywords->description  = 'Keywords';
$lang->ai->formSchema['ticket']['create']->required = array('title');
$lang->ai->formSchema['ticket']['edit'] = $lang->ai->formSchema['ticket']['create'];

$lang->ai->formSchema['ticket']['batchcreate'] = new stdclass();
$lang->ai->formSchema['ticket']['batchcreate']->title = 'Tickets';
$lang->ai->formSchema['ticket']['batchcreate']->type  = 'object';
$lang->ai->formSchema['ticket']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['ticket']['batchcreate']->properties->tickets = new stdclass();
$lang->ai->formSchema['ticket']['batchcreate']->properties->tickets->type        = 'array';
$lang->ai->formSchema['ticket']['batchcreate']->properties->tickets->description = 'Tickets';
$lang->ai->formSchema['ticket']['batchcreate']->properties->tickets->items       = $lang->ai->formSchema['ticket']['create'];

$lang->ai->formSchema['ticket']['batchedit'] = clone $lang->ai->formSchema['ticket']['batchcreate'];
$lang->ai->formSchema['ticket']['batchedit']->title = 'Tickets';

$lang->ai->formSchema['issue']['create'] = new stdclass();
$lang->ai->formSchema['issue']['create']->title = 'Issue';
$lang->ai->formSchema['issue']['create']->type  = 'object';
$lang->ai->formSchema['issue']['create']->properties = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->title     = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->type      = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->severity  = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->pri       = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->desc      = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->deadline  = new stdclass();
$lang->ai->formSchema['issue']['create']->properties->title->type            = 'string';
$lang->ai->formSchema['issue']['create']->properties->title->description     = 'Title of issue';
$lang->ai->formSchema['issue']['create']->properties->type->type             = 'string';
$lang->ai->formSchema['issue']['create']->properties->type->description      = 'Type of issue';
$lang->ai->formSchema['issue']['create']->properties->type->enum             = array('design', 'code', 'performance', 'version', 'storyadd', 'storychanged', 'storyremoved', 'data');
$lang->ai->formSchema['issue']['create']->properties->severity->type         = 'string';
$lang->ai->formSchema['issue']['create']->properties->severity->description  = 'Severity of issue';
$lang->ai->formSchema['issue']['create']->properties->severity->enum         = array('1', '2', '3', '4');
$lang->ai->formSchema['issue']['create']->properties->pri->type              = 'string';
$lang->ai->formSchema['issue']['create']->properties->pri->description       = 'Priority of issue';
$lang->ai->formSchema['issue']['create']->properties->pri->enum              = array('1', '2', '3', '4');
$lang->ai->formSchema['issue']['create']->properties->desc->type             = 'string';
$lang->ai->formSchema['issue']['create']->properties->desc->format           = 'html';
$lang->ai->formSchema['issue']['create']->properties->desc->description      = 'Description of issue';
$lang->ai->formSchema['issue']['create']->properties->deadline->type         = 'string';
$lang->ai->formSchema['issue']['create']->properties->deadline->format       = 'date';
$lang->ai->formSchema['issue']['create']->properties->deadline->description  = 'Planned resolution date';
$lang->ai->formSchema['issue']['create']->required = array('title', 'type', 'severity');
$lang->ai->formSchema['issue']['edit'] = $lang->ai->formSchema['issue']['create'];

$lang->ai->formSchema['issue']['batchcreate'] = new stdclass();
$lang->ai->formSchema['issue']['batchcreate']->title = 'Issues';
$lang->ai->formSchema['issue']['batchcreate']->type  = 'object';
$lang->ai->formSchema['issue']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['issue']['batchcreate']->properties->issues = new stdclass();
$lang->ai->formSchema['issue']['batchcreate']->properties->issues->type        = 'array';
$lang->ai->formSchema['issue']['batchcreate']->properties->issues->description = 'Issues';
$lang->ai->formSchema['issue']['batchcreate']->properties->issues->items       = $lang->ai->formSchema['issue']['create'];

$lang->ai->formSchema['risk']['create'] = new stdclass();
$lang->ai->formSchema['risk']['create']->title = 'Risk';
$lang->ai->formSchema['risk']['create']->type  = 'object';
$lang->ai->formSchema['risk']['create']->properties = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->name        = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->source      = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->category    = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->strategy    = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->impact      = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->probability = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->pri         = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->prevention  = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->remedy      = new stdclass();
$lang->ai->formSchema['risk']['create']->properties->name->type               = 'string';
$lang->ai->formSchema['risk']['create']->properties->name->description        = 'Name of risk';
$lang->ai->formSchema['risk']['create']->properties->source->type             = 'string';
$lang->ai->formSchema['risk']['create']->properties->source->description      = 'Source of risk';
$lang->ai->formSchema['risk']['create']->properties->source->enum             = array('business', 'team', 'logistic', 'manage', 'sourcing', 'outsourcing', 'customer', 'others');
$lang->ai->formSchema['risk']['create']->properties->category->type           = 'string';
$lang->ai->formSchema['risk']['create']->properties->category->description    = 'Category of risk';
$lang->ai->formSchema['risk']['create']->properties->category->enum           = array('technical', 'manage', 'business', 'requirement', 'resource', 'others');
$lang->ai->formSchema['risk']['create']->properties->strategy->type           = 'string';
$lang->ai->formSchema['risk']['create']->properties->strategy->description    = 'Strategy of risk';
$lang->ai->formSchema['risk']['create']->properties->strategy->enum           = array('avoidance', 'mitigation', 'transference', 'acceptance');
$lang->ai->formSchema['risk']['create']->properties->impact->type             = 'string';
$lang->ai->formSchema['risk']['create']->properties->impact->description      = 'Impact of risk';
$lang->ai->formSchema['risk']['create']->properties->impact->enum             = array('1', '2', '3', '4', '5');
$lang->ai->formSchema['risk']['create']->properties->probability->type        = 'string';
$lang->ai->formSchema['risk']['create']->properties->probability->description = 'Probability of risk';
$lang->ai->formSchema['risk']['create']->properties->probability->enum        = array('1', '2', '3', '4', '5');
$lang->ai->formSchema['risk']['create']->properties->pri->type                = 'string';
$lang->ai->formSchema['risk']['create']->properties->pri->description         = 'Priority of risk';
$lang->ai->formSchema['risk']['create']->properties->pri->enum                = array('1', '2', '3');
$lang->ai->formSchema['risk']['create']->properties->prevention->type         = 'string';
$lang->ai->formSchema['risk']['create']->properties->prevention->format       = 'html';
$lang->ai->formSchema['risk']['create']->properties->prevention->description  = 'Prevention measures';
$lang->ai->formSchema['risk']['create']->properties->remedy->type             = 'string';
$lang->ai->formSchema['risk']['create']->properties->remedy->format           = 'html';
$lang->ai->formSchema['risk']['create']->properties->remedy->description      = 'Remedy measures';
$lang->ai->formSchema['risk']['create']->required = array('name');
$lang->ai->formSchema['risk']['edit'] = $lang->ai->formSchema['risk']['create'];

$lang->ai->formSchema['risk']['batchcreate'] = new stdclass();
$lang->ai->formSchema['risk']['batchcreate']->title = 'Risks';
$lang->ai->formSchema['risk']['batchcreate']->type  = 'object';
$lang->ai->formSchema['risk']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['risk']['batchcreate']->properties->risks = new stdclass();
$lang->ai->formSchema['risk']['batchcreate']->properties->risks->type        = 'array';
$lang->ai->formSchema['risk']['batchcreate']->properties->risks->description = 'Risks';
$lang->ai->formSchema['risk']['batchcreate']->properties->risks->items       = $lang->ai->formSchema['risk']['create'];

$lang->ai->formSchema['testcase']['create'] = new stdclass();
$lang->ai->formSchema['testcase']['create']->title = 'Test Case';
$lang->ai->formSchema['testcase']['create']->type  = 'object';
$lang->ai->formSchema['testcase']['create']->properties = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->type                             = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->stage                            = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->title                            = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->precondition                     = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps                            = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps->items                     = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties         = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->name   = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->step   = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->expect = new stdclass();
$lang->ai->formSchema['testcase']['create']->properties->type->type                                     = 'string';
$lang->ai->formSchema['testcase']['create']->properties->type->description                              = 'Type of test case';
$lang->ai->formSchema['testcase']['create']->properties->type->enum                                     = array('feature', 'performance', 'config', 'install', 'security', 'interface', 'unit', 'other');
$lang->ai->formSchema['testcase']['create']->properties->stage->type                                    = 'string';
$lang->ai->formSchema['testcase']['create']->properties->stage->description                             = 'Stage of test case';
$lang->ai->formSchema['testcase']['create']->properties->stage->enum                                    = array('unittest', 'feature', 'intergrate', 'system', 'smoke', 'bvt');
$lang->ai->formSchema['testcase']['create']->properties->title->type                                    = 'string';
$lang->ai->formSchema['testcase']['create']->properties->title->description                             = 'Title of test case';
$lang->ai->formSchema['testcase']['create']->properties->precondition->type                             = 'string';
$lang->ai->formSchema['testcase']['create']->properties->precondition->description                      = 'Precondition of test case';
$lang->ai->formSchema['testcase']['create']->properties->steps->type                                    = 'array';
$lang->ai->formSchema['testcase']['create']->properties->steps->description                             = 'Steps of test case';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->type                             = 'object';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->name->type           = 'string';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->name->description    = 'Hierarchy number using dot-separated numbers to express nesting: "1" for a first-level group, "1.1" for a second level, "1.1.1" for a third level, at most two child levels, sibling numbers start from 1';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->step->type           = 'string';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->step->description    = 'Step description';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->expect->type         = 'string';
$lang->ai->formSchema['testcase']['create']->properties->steps->items->properties->expect->description  = 'Expectation of step';
$lang->ai->formSchema['testcase']['create']->required = array('type', 'title', 'steps');
$lang->ai->formSchema['testcase']['edit'] = $lang->ai->formSchema['testcase']['create'];

$lang->ai->formSchema['testcase']['batchcreate'] = new stdclass();
$lang->ai->formSchema['testcase']['batchcreate']->title = 'Testfälle';
$lang->ai->formSchema['testcase']['batchcreate']->type  = 'object';
$lang->ai->formSchema['testcase']['batchcreate']->properties = new stdclass();
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases = new stdclass();
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->type = 'array';
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items = clone $lang->ai->formSchema['testcase']['create'];
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items->properties = clone $lang->ai->formSchema['testcase']['create']->properties;
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items->properties->type = clone $lang->ai->formSchema['testcase']['create']->properties->type;
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items->properties->type->enum = array_values(array_diff($lang->ai->formSchema['testcase']['create']->properties->type->enum, array('unit')));
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items->properties->steps = (object)array('type' => 'string', 'description' => 'Schritte, eine nummerierte Zeile pro Schritt, z. B. 1. und 1.1.');
$lang->ai->formSchema['testcase']['batchcreate']->properties->cases->items->properties->expects = (object)array('type' => 'string', 'description' => 'Erwartete Ergebnisse, passend zu den Schritten nummeriert');
$lang->ai->formSchema['testcase']['batchcreate']->required = array('cases');

$lang->ai->formSchema['testreport']['create'] = new stdclass();
$lang->ai->formSchema['testreport']['create']->title = 'Test Report';
$lang->ai->formSchema['testreport']['create']->type  = 'object';
$lang->ai->formSchema['testreport']['create']->properties = new stdclass();
$lang->ai->formSchema['testreport']['create']->properties->begin  = new stdclass();
$lang->ai->formSchema['testreport']['create']->properties->end    = new stdclass();
$lang->ai->formSchema['testreport']['create']->properties->title  = new stdclass();
$lang->ai->formSchema['testreport']['create']->properties->report = new stdclass();
$lang->ai->formSchema['testreport']['create']->properties->begin->type         = 'string';
$lang->ai->formSchema['testreport']['create']->properties->begin->format       = 'date';
$lang->ai->formSchema['testreport']['create']->properties->begin->description  = 'Begin date of testing';
$lang->ai->formSchema['testreport']['create']->properties->end->type           = 'string';
$lang->ai->formSchema['testreport']['create']->properties->end->format         = 'date';
$lang->ai->formSchema['testreport']['create']->properties->end->description    = 'End date of testing';
$lang->ai->formSchema['testreport']['create']->properties->title->type         = 'string';
$lang->ai->formSchema['testreport']['create']->properties->title->description  = 'Title of test report';
$lang->ai->formSchema['testreport']['create']->properties->report->type        = 'string';
$lang->ai->formSchema['testreport']['create']->properties->report->format      = 'html';
$lang->ai->formSchema['testreport']['create']->properties->report->description = 'Report content';
$lang->ai->formSchema['testreport']['create']->required = array('begin', 'end', 'title', 'report');
$lang->ai->formSchema['doc']['edit'] = new stdclass();
$lang->ai->formSchema['doc']['edit']->title = 'Document';
$lang->ai->formSchema['doc']['edit']->type  = 'object';
$lang->ai->formSchema['doc']['edit']->properties = new stdclass();
$lang->ai->formSchema['doc']['edit']->properties->title   = new stdclass();
$lang->ai->formSchema['doc']['edit']->properties->content = new stdclass();
$lang->ai->formSchema['doc']['edit']->properties->contentType = new stdclass();
$lang->ai->formSchema['doc']['edit']->properties->title->type          = 'string';
$lang->ai->formSchema['doc']['edit']->properties->title->description   = 'Title of the document';
$lang->ai->formSchema['doc']['edit']->properties->content->type        = 'string';
$lang->ai->formSchema['doc']['edit']->properties->content->description = 'Content of the document';
$lang->ai->formSchema['doc']['edit']->properties->contentType->type        = 'string';
$lang->ai->formSchema['doc']['edit']->properties->contentType->description = 'Content type';
$lang->ai->formSchema['doc']['edit']->properties->contentType->enum        = array('html', 'markdown');
$lang->ai->formSchema['doc']['edit']->required = array('title', 'content');
$lang->ai->formSchema['doc']['setdocbasic'] = $lang->ai->formSchema['doc']['edit'];

$lang->ai->formSchema['doc']['selectlibtype'] = $lang->ai->formSchema['doc']['edit'];

$lang->ai->formSchema['tree']['browse'] = new stdclass();
$lang->ai->formSchema['tree']['browse']->title = 'Modules';
$lang->ai->formSchema['tree']['browse']->type  = 'object';
$lang->ai->formSchema['tree']['browse']->properties = new stdclass();
$lang->ai->formSchema['tree']['browse']->properties->modules = new stdclass();
$lang->ai->formSchema['tree']['browse']->properties->modules->type  = 'array';
$lang->ai->formSchema['tree']['browse']->properties->modules->title = 'Modules';
$lang->ai->formSchema['tree']['browse']->properties->modules->items = new stdclass();
$lang->ai->formSchema['tree']['browse']->properties->modules->items->type = 'string';
$lang->ai->formSchema['tree']['browse']->required = array('modules');

$lang->ai->formSchema['programplan']['create'] = new stdclass();
$lang->ai->formSchema['programplan']['create']->title = 'Program Plan';
$lang->ai->formSchema['programplan']['create']->type  = 'object';
$lang->ai->formSchema['programplan']['create']->properties = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->type  = 'array';
$lang->ai->formSchema['programplan']['create']->properties->stages->title = 'Plans';
$lang->ai->formSchema['programplan']['create']->properties->stages->items = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->type = 'object';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->names      = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->attributes = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->milestone  = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->begin      = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->end        = new stdclass();
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->names->type             = 'string';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->names->description      = 'Name of stage';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->attributes->type        = 'string';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->attributes->description = 'Attribute of stage';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->attributes->enum        = array('request', 'design', 'dev', 'qa', 'release', 'review', 'other');
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->milestone->type         = 'boolean';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->milestone->description  = 'Is milestone?';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->begin->type             = 'string';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->begin->format           = 'date';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->begin->description      = 'Begin date of stage';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->end->type               = 'string';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->end->format             = 'date';
$lang->ai->formSchema['programplan']['create']->properties->stages->items->properties->end->description        = 'End date of stage';
$lang->ai->formSchema['programplan']['create']->required = array('stages');

/* Forms as JSON Schemas. */
$lang->ai->formSchema['empty']['empty'] = new stdclass();
$lang->ai->formSchema['empty']['empty']->title = 'Benutzerdefiniert';
$lang->ai->formSchema['empty']['empty']->type  = 'object';
$lang->ai->formSchema['empty']['empty']->properties = new stdclass();
$lang->ai->formSchema['empty']['empty']->properties->title = new stdclass();

$lang->ai->promptMenu = new stdclass();
$lang->ai->promptMenu->dropdownTitle = '%s Assistant';
$lang->ai->promptMenu->assignedTo    = 'Assignee %s';

$lang->ai->dataInject = new stdclass();
$lang->ai->dataInject->success = 'ZenTao agent execution results are filled in.';
$lang->ai->dataInject->fail    = 'Failed to fill in zenTao agent execution results.';

$lang->ai->execute = new stdclass();
$lang->ai->execute->loading    = 'ZenTao agent executing...';
$lang->ai->execute->auditing   = 'Getting ready for auditing...';
$lang->ai->execute->success    = 'ZenTao agent executed.';
$lang->ai->execute->fail       = 'ZenTao agent execution failed.';
$lang->ai->execute->failFormat = 'ZenTao agent execution failed: %s.';
$lang->ai->execute->failReasons = array();
$lang->ai->execute->failReasons['noPrompt']     = 'unable to get zenTao agent';
$lang->ai->execute->failReasons['noObjectData'] = 'unable to get object data';
$lang->ai->execute->failReasons['noResponse']   = 'no response from external service';
$lang->ai->execute->failReasons['noTargetForm'] = 'unable to get target form or its required fields';
$lang->ai->execute->executeErrors = array();
$lang->ai->execute->executeErrors['-1'] = 'unable to get zenTao agent';
$lang->ai->execute->executeErrors['-2'] = 'unable to get object data';
$lang->ai->execute->executeErrors['-3'] = 'failed to serialize object data';
$lang->ai->execute->executeErrors['-4'] = 'unable to find available model';
$lang->ai->execute->executeErrors['-5'] = 'unable to get target form schema';
$lang->ai->execute->executeErrors['-6'] = 'request failed or API returned error';

$lang->ai->audit = new stdclass();
$lang->ai->audit->designPrompt = 'ZenTao agent Design';
$lang->ai->audit->afterSave    = 'After saving,';
$lang->ai->audit->regenerate   = 'Regenerate';
$lang->ai->audit->exit         = 'Exit Audit';

$lang->ai->audit->backLocationList = array();
$lang->ai->audit->backLocationList[0] = 'back to audit page.';
$lang->ai->audit->backLocationList[1] = 'back to audit page and regenerate.';

$lang->ai->engineeredPrompts = new stdclass();
$lang->ai->engineeredPrompts->askForFunctionCalling = array((object)array('role' => 'user', 'content' => 'Please convert my next message into a function call.'), (object)array('role' => 'assistant', 'content' => 'Sure, I\'ll convert your next message into a function call.'));

$lang->ai->aiResponseException = array();
$lang->ai->aiResponseException['notFunctionCalling'] = 'The response is not a function calling';

$lang->ai->assistant = new stdclass();
$lang->ai->assistant->view                     = 'AI Assistant Details';
$lang->ai->assistant->title                    = 'AI Assistant';
$lang->ai->assistant->create                   = 'Add Assistant';
$lang->ai->assistant->details                  = 'Assistant Details';
$lang->ai->assistant->edit                     = 'Edit Assistant';
$lang->ai->assistant->name                     = 'Assistant Name';
$lang->ai->assistant->refModel                 = 'Referenced Language Model';
$lang->ai->assistant->createdDate              = 'Creation Time';
$lang->ai->assistant->publishedDate            = 'Publication Time';
$lang->ai->assistant->desc                     = 'Description';
$lang->ai->assistant->descPlaceholder          = 'Please briefly describe the functions of this AI assistant and the experience it can bring to users.';
$lang->ai->assistant->systemMessage            = 'System Built-in Message';
$lang->ai->assistant->systemMessagePlaceholder = 'You can give this AI dialogue a "persona", for example, "You are a weekly report assistant, you will generate a formatted weekly report based on the input content".';
$lang->ai->assistant->greetings                = 'Greetings';
$lang->ai->assistant->greetingsPlaceholder     = 'You can set the greeting message for this AI dialogue, for example, "Hello, I am your weekly report assistant, are you still troubled by writing weekly reports? Try sending me a week\'s work?"';
$lang->ai->assistant->publish                  = 'Publish';
$lang->ai->assistant->withdraw                 = 'Disable';
$lang->ai->assistant->confirmPublishTip        = 'After publishing, it will be displayed in the AI dialogue and client dialogue in the lower right corner of ZenTao. Do you want to confirm the publication? ';
$lang->ai->assistant->confirmWithdrawTip       = 'After deactivation, front-end users will not be able to see this AI assistant. Do you confirm the deactivation? ';
$lang->ai->assistant->duplicateTip             = 'Assistant names in the same language model cannot be same.';
$lang->ai->assistant->confirmDeleteTip         = 'Do you want to confirm the deletion? ';
$lang->ai->assistant->switchAndClearContext    = 'Switch assistant %s, context has been cleared';
$lang->ai->assistant->noLlm                    = 'No language model is available, please create a language model first.';
$lang->ai->assistant->defaultAssistant         = 'Omni Assistant';

$lang->ai->assistant->statusList = array();
$lang->ai->assistant->statusList['0']   = 'Unpublished';
$lang->ai->assistant->statusList['off'] = 'Unpublished';
$lang->ai->assistant->statusList['1']   = 'Published';
$lang->ai->assistant->statusList['on']  = 'Published';

// for render action changes.
$lang->aiassistant = $lang->ai->assistant;
