<?php
$lang->entry->common  = 'Eintrag';
$lang->entry->list    = 'Eintragliste';
$lang->entry->api     = 'API';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = 'Log';
$lang->entry->setting = 'Einstellungen';

$lang->entry->apiToken     = 'API-Zugangsdaten';
$lang->entry->apiTokenList = 'API-Zugangsdaten';
$lang->entry->apiTokenAccount = 'Zugehöriges Konto';

$lang->entry->browse         = 'Durchsuchen';
$lang->entry->create         = 'Erstellen';
$lang->entry->edit           = 'Bearbeiten';
$lang->entry->delete         = 'Löschen';
$lang->entry->createKey      = 'Generieren';
$lang->entry->createApiToken = 'API-Zugangsdaten erstellen';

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

$lang->entry->prefix       = 'Token-Präfix';
$lang->entry->status       = 'Status';
$lang->entry->expiresDate  = 'Läuft ab am';
$lang->entry->lastUsedDate = 'Zuletzt verwendet';
$lang->entry->neverExpires = 'Läuft nicht ab';
$lang->entry->revoke       = 'Widerrufen';
$lang->entry->copy         = 'Kopieren';
$lang->entry->copySuccess  = 'Kopiert';

$lang->entry->confirmDelete      = 'Möchten Sie diesen Eintrag löschen?';
$lang->entry->confirmRevoke      = 'Möchten Sie diese API-Zugangsdaten widerrufen? Clients können danach nicht mehr auf die API zugreifen.';
$lang->entry->revokeSuccess      = 'API-Zugangsdaten wurden widerrufen.';
$lang->entry->revokeFailed       = 'API-Zugangsdaten konnten nicht widerrufen werden.';
$lang->entry->tokenNotFound      = 'API-Zugangsdaten nicht gefunden.';
$lang->entry->tokenNotRevocable  = 'Diese API-Zugangsdaten sind nicht mehr aktiv und können nicht widerrufen werden.';
$lang->entry->apiTokenNotice     = 'API-Zugangsdaten können von Administratoren erstellt oder über APIv1 /tokens und APIv2 /user/login ausgegeben werden. Es wird nur der Digest gespeichert; der Klartext wird nur einmal angezeigt.';
$lang->entry->apiTokenEmpty      = 'Keine API-Zugangsdaten gefunden.';
$lang->entry->apiTokenCreated    = 'API-Zugangsdaten erstellt';
$lang->entry->apiTokenCreatedTip = 'Kopieren und speichern Sie diese Zugangsdaten jetzt sicher. Nach dem Schließen kann der Klartext nicht erneut angezeigt werden.';
$lang->entry->apiTokenCreateSuccess = 'API-Zugangsdaten wurden erstellt.';
$lang->entry->apiTokenCreateFailed  = 'API-Zugangsdaten konnten nicht erstellt werden.';
$lang->entry->apiTokenStatusList = array();
$lang->entry->apiTokenStatusList['active']  = 'Aktiv';
$lang->entry->apiTokenStatusList['expired'] = 'Abgelaufen';
$lang->entry->apiTokenStatusList['revoked'] = 'Widerrufen';

$lang->entry->apiTokenErrorList = array();
$lang->entry->apiTokenErrorList['token_account_required']    = 'Wählen Sie den Benutzer für diese Zugangsdaten.';
$lang->entry->apiTokenErrorList['token_expiry_required']     = 'Wählen Sie eine Ablaufzeit für diese Zugangsdaten.';
$lang->entry->apiTokenErrorList['token_expiry_invalid']      = 'Die Ablaufzeit ist ungültig.';
$lang->entry->apiTokenErrorList['token_expiry_past']         = 'Die Ablaufzeit muss nach der aktuellen Zeit liegen.';
$lang->entry->apiTokenErrorList['token_user_lookup_failed']  = 'Der Benutzer konnte nicht geladen werden. Versuchen Sie es später erneut.';
$lang->entry->apiTokenErrorList['token_user_missing']        = 'Der ausgewählte Benutzer existiert nicht.';
$lang->entry->apiTokenErrorList['token_user_deleted']        = 'Der ausgewählte Benutzer wurde gelöscht.';
$lang->entry->apiTokenErrorList['token_user_locked']         = 'Der ausgewählte Benutzer ist gesperrt.';
$lang->entry->apiTokenErrorList['token_service_unavailable'] = 'Der Dienst für API-Zugangsdaten ist nicht verfügbar.';
$lang->entry->apiTokenErrorList['token_generation_failed']   = 'API-Zugangsdaten konnten nicht generiert werden.';
$lang->entry->apiTokenErrorList['token_insert_failed']       = 'API-Zugangsdaten konnten nicht gespeichert werden.';

$lang->entry->featureBar['apiToken'] = array();
$lang->entry->featureBar['apiToken']['all']     = $lang->all;
$lang->entry->featureBar['apiToken']['active']  = $lang->entry->apiTokenStatusList['active'];
$lang->entry->featureBar['apiToken']['expired'] = $lang->entry->apiTokenStatusList['expired'];
$lang->entry->featureBar['apiToken']['revoked'] = $lang->entry->apiTokenStatusList['revoked'];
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

$lang->entry->freePasswdList = array();
$lang->entry->freePasswdList[1] = 'On';
$lang->entry->freePasswdList[0] = 'Off';

$lang->entry->errmsg = array();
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
