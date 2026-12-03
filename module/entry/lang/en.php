<?php
$lang->entry->common  = 'Application';
$lang->entry->list    = 'Application List';
$lang->entry->api     = 'API';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = 'Effort';
$lang->entry->setting = 'Settings';

$lang->entry->apiToken        = 'API Credentials';
$lang->entry->apiTokenList    = 'API Credential List';
$lang->entry->apiTokenAccount = 'Owner Account';

$lang->entry->browse         = 'View Application';
$lang->entry->create         = 'Add Application';
$lang->entry->edit           = 'Edit Application';
$lang->entry->delete         = 'Delete Application';
$lang->entry->createKey      = 'Regenerate Key';
$lang->entry->createApiToken = 'Create API Credential';

$lang->entry->id          = 'ID';
$lang->entry->name        = 'Name';
$lang->entry->account     = 'Account';
$lang->entry->code        = 'Code';
$lang->entry->freePasswd  = 'Passwordless Login';
$lang->entry->key         = 'Key';
$lang->entry->ip          = 'IP';
$lang->entry->desc        = 'Description';
$lang->entry->createdBy   = 'Creator';
$lang->entry->createdDate = 'Created on';
$lang->entry->editedby    = 'Last Edited by';
$lang->entry->editedDate  = 'Edited on';
$lang->entry->date        = 'Requested on';
$lang->entry->url         = 'Request URL';
$lang->entry->calledTime  = 'Call Time';
$lang->entry->deleted     = 'Deleted';

$lang->entry->prefix       = 'Token Prefix';
$lang->entry->status       = 'Status';
$lang->entry->expiresDate  = 'Expires At';
$lang->entry->lastUsedDate = 'Last Used';
$lang->entry->neverExpires = 'Never expires';
$lang->entry->revoke       = 'Revoke';
$lang->entry->copy         = 'Copy';
$lang->entry->copySuccess  = 'Copied';

$lang->entry->confirmDelete         = 'Are you sure you want to delete this application?';
$lang->entry->confirmRevoke         = 'Are you sure you want to revoke this API credential? Clients using it will no longer be able to access the API.';
$lang->entry->revokeSuccess         = 'API credential revoked.';
$lang->entry->revokeFailed          = 'Failed to revoke the API credential.';
$lang->entry->tokenNotFound         = 'API credential not found.';
$lang->entry->tokenNotRevocable     = 'This API credential is no longer active and cannot be revoked.';
$lang->entry->apiTokenNotice        = 'API credentials can be created by administrators or issued via /tokens and /user/login. Only digests are stored; the plaintext credential is shown only once.';
$lang->entry->apiTokenEmpty         = 'No API credentials found.';
$lang->entry->apiTokenCreated       = 'API credential created';
$lang->entry->apiTokenCreatedTip    = 'Copy and store this credential securely now. The plaintext credential cannot be viewed again after this dialog is closed.';
$lang->entry->apiTokenCreateSuccess = 'API credential created.';
$lang->entry->apiTokenCreateFailed  = 'Failed to create the API credential.';

$lang->entry->apiTokenStatusList = array();
$lang->entry->apiTokenStatusList['active']  = 'Active';
$lang->entry->apiTokenStatusList['expired'] = 'Expired';
$lang->entry->apiTokenStatusList['revoked'] = 'Revoked';

$lang->entry->apiTokenErrorList = array();
$lang->entry->apiTokenErrorList['token_account_required']    = 'Select the user for this credential.';
$lang->entry->apiTokenErrorList['token_expiry_required']     = 'Select an expiration time for this credential.';
$lang->entry->apiTokenErrorList['token_expiry_invalid']      = 'The expiration time is invalid.';
$lang->entry->apiTokenErrorList['token_expiry_past']         = 'The expiration time must be later than the current time.';
$lang->entry->apiTokenErrorList['token_user_lookup_failed']  = 'Failed to load the user. Try again later.';
$lang->entry->apiTokenErrorList['token_user_missing']        = 'The selected user does not exist.';
$lang->entry->apiTokenErrorList['token_user_deleted']        = 'The selected user has been deleted.';
$lang->entry->apiTokenErrorList['token_user_locked']         = 'The selected user is locked.';
$lang->entry->apiTokenErrorList['token_service_unavailable'] = 'The API credential service is unavailable.';
$lang->entry->apiTokenErrorList['token_generation_failed']   = 'Failed to generate the API credential.';
$lang->entry->apiTokenErrorList['token_insert_failed']       = 'Failed to save the API credential.';

$lang->entry->featureBar['apiToken'] = array();
$lang->entry->featureBar['apiToken']['all']     = $lang->all;
$lang->entry->featureBar['apiToken']['active']  = $lang->entry->apiTokenStatusList['active'];
$lang->entry->featureBar['apiToken']['expired'] = $lang->entry->apiTokenStatusList['expired'];
$lang->entry->featureBar['apiToken']['revoked'] = $lang->entry->apiTokenStatusList['revoked'];

$lang->entry->help       = 'Help';
$lang->entry->helpLink   = 'https://www.zentao.net/book/zentaopmshelp/integration-287.html';
$lang->entry->notify     = 'Notification';
$lang->entry->notifyLink = 'https://www.zentao.net/book/zentaopmshelp/301.html';
$lang->entry->summaryTip = '%s applications on this page.';

$lang->entry->note = new stdClass();
$lang->entry->note->name    = 'Authorized App Name';
$lang->entry->note->code    = 'Authorized App code must be alphanumeric.';
$lang->entry->note->ip      = "Allowed IPs (Separate with commas. Wildcards like 192.168.1. are supported).";
$lang->entry->note->allIP   = 'No Restrictions';
$lang->entry->note->account = 'Authorized App Account';

$lang->entry->freePasswdList = array();
$lang->entry->freePasswdList[1] = 'Enable';
$lang->entry->freePasswdList[0] = 'Disable';

$lang->entry->errmsg = array();
$lang->entry->errmsg['PARAM_CODE_MISSING']    = 'Missing code parameter.';
$lang->entry->errmsg['PARAM_TOKEN_MISSING']   = 'Missing token parameter.';
$lang->entry->errmsg['SESSION_CODE_MISSING']  = 'Missing session code.';
$lang->entry->errmsg['EMPTY_KEY']             = 'App key not set.';
$lang->entry->errmsg['INVALID_TOKEN']         = 'Invalid token.';
$lang->entry->errmsg['SESSION_VERIFY_FAILED'] = 'Session verification failed.';
$lang->entry->errmsg['IP_DENIED']             = 'Access denied for this IP.';
$lang->entry->errmsg['ACCOUNT_UNBOUND']       = 'No user linked.';
$lang->entry->errmsg['INVALID_ACCOUNT']       = 'User does not exist.';
$lang->entry->errmsg['EMPTY_ENTRY']           = 'App does not exist.';
$lang->entry->errmsg['CALLED_TIME']           = 'Token has expired.';
$lang->entry->errmsg['ERROR_TIMESTAMP']       = 'Invalid timestamp.';
