<?php
$lang->entry->common  = 'Eintrag';
$lang->entry->list    = 'Eintragliste';
$lang->entry->api     = 'API';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = 'Log';
$lang->entry->setting = 'Einstellungen';

$lang->entry->apiToken     = 'API-Zugangsdaten';
$lang->entry->apiTokenList = 'API-Zugangsdaten';

$lang->entry->browse    = 'Durchsuchen';
$lang->entry->create    = 'Erstellen';
$lang->entry->edit      = 'Bearbeiten';
$lang->entry->delete    = 'Löschen';
$lang->entry->createKey = 'Generieren';

$lang->entry->id          = 'ID';
$lang->entry->name        = 'Name';
$lang->entry->account     = 'Account';
$lang->entry->code        = 'Code';
$lang->entry->freePasswd  = 'Secret-free login';
$lang->entry->key         = 'Key';
$lang->entry->ip          = 'IP';
$lang->entry->desc        = 'Beschreibung';
$lang->entry->createdBy   = 'Erstellt von';
$lang->entry->createdDate = 'Erstellt am';
$lang->entry->editedby    = 'Bearbeitet von';
$lang->entry->editedDate  = 'Bearbeiten am';
$lang->entry->date        = 'Request Zeit';
$lang->entry->url         = 'Request URL';
$lang->entry->calledTime  = 'Called Time';
$lang->entry->deleted     = 'Deleted';

$lang->entry->tokenPrefix  = 'Token-Präfix';
$lang->entry->status       = 'Status';
$lang->entry->expiresAt    = 'Läuft ab am';
$lang->entry->lastUsedAt   = 'Zuletzt verwendet';
$lang->entry->neverExpires = 'Läuft nicht ab';
$lang->entry->revoke       = 'Widerrufen';

$lang->entry->confirmDelete      = 'Möchten Sie diesen Eintrag löschen?';
$lang->entry->confirmRevoke      = 'Möchten Sie diese API-Zugangsdaten widerrufen? Clients können danach nicht mehr auf die API zugreifen.';
$lang->entry->revokeSuccess      = 'API-Zugangsdaten wurden widerrufen.';
$lang->entry->revokeFailed       = 'API-Zugangsdaten konnten nicht widerrufen werden.';
$lang->entry->tokenNotFound      = 'API-Zugangsdaten nicht gefunden.';
$lang->entry->tokenNotRevocable  = 'Diese API-Zugangsdaten sind nicht mehr aktiv und können nicht widerrufen werden.';
$lang->entry->apiTokenNotice     = 'API-Zugangsdaten werden über APIv1 /tokens oder APIv2 /user/login ausgegeben. Es wird nur der Digest gespeichert; der Klartext wird nie angezeigt.';
$lang->entry->apiTokenEmpty      = 'Keine API-Zugangsdaten gefunden.';
$lang->entry->apiTokenStatusList = array
(
    'active'  => 'Aktiv',
    'expired' => 'Abgelaufen',
    'revoked' => 'Widerrufen',
);

$lang->entry->featureBar['apiToken'] = array('all' => $lang->all) + $lang->entry->apiTokenStatusList;
$lang->entry->help                   = 'Hilfe';
$lang->entry->notify                 = 'Notification';

$lang->entry->helpLink   = 'https://www.zentao.pm/book/zentaomanual/scrum-tool-open-source-integrate-third-party-application-221.html';
$lang->entry->notifyLink = 'https://www.zentao.net/book/zentaopmshelp/301.html';

$lang->entry->summaryTip = 'There are %s applications on this page';

$lang->entry->note = new stdClass();
$lang->entry->note->name    = 'Name';
$lang->entry->note->code    = 'Code, should be english and number.';
$lang->entry->note->ip      = "Benutzen Sie eine Komma zwischen den IPs. IP Segmente werden unterstützt, z.B. 192.168.1.*";
$lang->entry->note->allIP   = 'Alle';
$lang->entry->note->account = 'Application Account';

$lang->entry->freePasswdList[1] = 'On';
$lang->entry->freePasswdList[0] = 'Off';

$lang->entry->errmsg['PARAM_CODE_MISSING']    = 'Parameter code fehlt.';
$lang->entry->errmsg['PARAM_TOKEN_MISSING']   = 'Parameter token fehlt.';
$lang->entry->errmsg['SESSION_CODE_MISSING']  = 'Session code fehlt.';
$lang->entry->errmsg['EMPTY_KEY']             = 'Key des Eintrags fehlt.';
$lang->entry->errmsg['INVALID_TOKEN']         = 'Ungültiger token.';
$lang->entry->errmsg['SESSION_VERIFY_FAILED'] = 'Session überprüfung fehlgeschlagen.';
$lang->entry->errmsg['IP_DENIED']             = 'IP ist unzulässig.';
$lang->entry->errmsg['ACCOUNT_UNBOUND']       = 'Account is not bound.';
$lang->entry->errmsg['INVALID_ACCOUNT']       = 'Account is not exists';
$lang->entry->errmsg['EMPTY_ENTRY']           = 'Key des Eintrags fehlt.';
$lang->entry->errmsg['CALLED_TIME']           = 'Token has expired';
$lang->entry->errmsg['ERROR_TIMESTAMP']       = 'Timestamp Error';
