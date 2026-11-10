<?php
$lang->provider->browse = 'Browse Third-party Services';
$lang->provider->create = 'Create Third-party Service';
$lang->provider->edit   = 'Edit Third-party Service';
$lang->provider->delete = 'Delete Third-party Service';

$lang->provider->browseAction = 'Third-party Services List';
$lang->provider->createAction = 'Create Third-party Service';
$lang->provider->editAction   = 'Edit Third-party Service';
$lang->provider->deleteAction = 'Delete Third-party Service';

$lang->provider->name        = 'Name';
$lang->provider->type        = 'Type';
$lang->provider->url         = 'URL';
$lang->provider->token       = 'Token';
$lang->provider->account     = 'Account';
$lang->provider->createdBy   = 'Created By';
$lang->provider->createdDate = 'Created Date';

$lang->provider->error = new stdclass();
$lang->provider->error->api            = 'The server cannot be accessed.';
$lang->provider->error->apiWithMessage = 'The server cannot be accessed: %s';
$lang->provider->error->svnClient      = 'Subversion client is not available.';

$lang->provider->typeList = array();
$lang->provider->typeList['GitLab']     = 'GitLab';
$lang->provider->typeList['Gitea']      = 'Gitea';
$lang->provider->typeList['Gogs']       = 'Gogs';
$lang->provider->typeList['Subversion'] = 'Subversion';
$lang->provider->typeList['Jenkins']    = 'Jenkins';

$lang->provider->notice = new stdclass();
$lang->provider->notice->confirmDelete = 'Are you sure to delete this provider?';
$lang->provider->notice->emptyProvider = 'No providers.';
$lang->provider->notice->svnPath       = 'Server address or file path';
$lang->provider->notice->hasRepos      = 'This provider has been linked to repositories, please delete them first.';
