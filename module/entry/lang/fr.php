<?php
$lang->entry->common  = 'Application';
$lang->entry->list    = 'Applications';
$lang->entry->api     = 'API';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = 'Log';
$lang->entry->setting = 'Param?trages';

$lang->entry->apiToken     = 'Justificatifs API';
$lang->entry->apiTokenList = 'Liste des justificatifs API';
$lang->entry->apiTokenAccount = 'Compte associé';

$lang->entry->browse         = 'Voir';
$lang->entry->create         = 'Ajouter Application';
$lang->entry->edit           = 'Editer';
$lang->entry->delete         = 'Supprimer';
$lang->entry->createKey      = 'Reg?n?rer la Cl? Secr?te';
$lang->entry->createApiToken = 'Cr?er un justificatif API';

$lang->entry->id          = 'ID';
$lang->entry->name        = 'Nom';
$lang->entry->account     = 'Compte';
$lang->entry->code        = 'Code';
$lang->entry->freePasswd  = 'Password-Free Login';
$lang->entry->key         = 'Cl?';
$lang->entry->ip          = 'IP';
$lang->entry->desc        = 'Description';
$lang->entry->createdBy   = 'Cr?? par';
$lang->entry->createdDate = 'Cr?? le';
$lang->entry->editedby    = 'Edit? par';
$lang->entry->editedDate  = 'Edit? le';
$lang->entry->date        = 'Requesting Time';
$lang->entry->url         = 'Requesting URL';
$lang->entry->calledTime  = 'Called Time';
$lang->entry->deleted     = 'Deleted';

$lang->entry->prefix       = 'Pr?fixe du token';
$lang->entry->status       = 'Statut';
$lang->entry->expiresDate  = 'Expire le';
$lang->entry->lastUsedDate = 'Derni?re utilisation';
$lang->entry->neverExpires = 'N\'expire jamais';
$lang->entry->revoke       = 'R?voquer';
$lang->entry->copy         = 'Copier';
$lang->entry->copySuccess  = 'Copi?';

$lang->entry->confirmDelete      = 'Voulez-vous supprimer cette entr?e ?';
$lang->entry->confirmRevoke      = 'Voulez-vous r?voquer ce justificatif API ? Les clients concern?s ne pourront plus acc?der ? l\'API.';
$lang->entry->revokeSuccess      = 'Justificatif API r?voqu?.';
$lang->entry->revokeFailed       = '?chec de la r?vocation du justificatif API.';
$lang->entry->tokenNotFound      = 'Justificatif API introuvable.';
$lang->entry->tokenNotRevocable  = 'Ce justificatif API n\'est plus actif et ne peut pas ?tre r?voqu?.';
$lang->entry->apiTokenNotice     = 'Les justificatifs API peuvent ?tre cr??s par un administrateur ou ?mis par APIv1 /tokens et APIv2 /user/login. Seul le digest est stock?; le token en clair n\'est affich? qu\'une fois.';
$lang->entry->apiTokenEmpty      = 'Aucun justificatif API.';
$lang->entry->apiTokenCreated    = 'Justificatif API cr??';
$lang->entry->apiTokenCreatedTip = 'Copiez et conservez ce justificatif en lieu s?r. Le token en clair ne pourra plus ?tre affich? apr?s la fermeture.';
$lang->entry->apiTokenCreateSuccess = 'Justificatif API cr??.';
$lang->entry->apiTokenCreateFailed  = '?chec de la cr?ation du justificatif API.';
$lang->entry->apiTokenStatusList = array();
$lang->entry->apiTokenStatusList['active']  = 'Actif';
$lang->entry->apiTokenStatusList['expired'] = 'Expir?';
$lang->entry->apiTokenStatusList['revoked'] = 'R?voqu?';

$lang->entry->apiTokenErrorList = array();
$lang->entry->apiTokenErrorList['token_account_required']    = 'S?lectionnez l\'utilisateur de ce justificatif.';
$lang->entry->apiTokenErrorList['token_expiry_required']     = 'S?lectionnez une date d\'expiration pour ce justificatif.';
$lang->entry->apiTokenErrorList['token_expiry_invalid']      = 'La date d\'expiration est invalide.';
$lang->entry->apiTokenErrorList['token_expiry_past']         = 'La date d\'expiration doit ?tre post?rieure ? l\'heure actuelle.';
$lang->entry->apiTokenErrorList['token_user_lookup_failed']  = '?chec du chargement de l\'utilisateur. R?essayez plus tard.';
$lang->entry->apiTokenErrorList['token_user_missing']        = 'L\'utilisateur s?lectionn? n\'existe pas.';
$lang->entry->apiTokenErrorList['token_user_deleted']        = 'L\'utilisateur s?lectionn? a ?t? supprim?.';
$lang->entry->apiTokenErrorList['token_user_locked']         = 'L\'utilisateur s?lectionn? est verrouill?.';
$lang->entry->apiTokenErrorList['token_service_unavailable'] = 'Le service des justificatifs API est indisponible.';
$lang->entry->apiTokenErrorList['token_generation_failed']   = '?chec de la g?n?ration du justificatif API.';
$lang->entry->apiTokenErrorList['token_insert_failed']       = '?chec de l\'enregistrement du justificatif API.';

$lang->entry->featureBar['apiToken'] = array();
$lang->entry->featureBar['apiToken']['all']     = $lang->all;
$lang->entry->featureBar['apiToken']['active']  = $lang->entry->apiTokenStatusList['active'];
$lang->entry->featureBar['apiToken']['expired'] = $lang->entry->apiTokenStatusList['expired'];
$lang->entry->featureBar['apiToken']['revoked'] = $lang->entry->apiTokenStatusList['revoked'];
$lang->entry->help                   = 'Aide';
$lang->entry->notify                 = 'Notification';

$lang->entry->helpLink   = 'https://www.zentao.pm/book/zentaomanual/scrum-tool-open-source-integrate-third-party-application-221.html';
$lang->entry->notifyLink = 'https://www.zentao.pm/book/zentaopmshelp/301.html';

$lang->entry->summaryTip = 'There are %s applications on this page';

$lang->entry->note = new stdClass();
$lang->entry->note->name    = 'Nom';
$lang->entry->note->code    = 'Code doit ?tre compos? de lettres et de chiffres';
$lang->entry->note->ip      = "Utilisez la virgule pour s?parer les IPs. IP segment est support?, ex: 192.168.1.*";
$lang->entry->note->allIP   = 'Toutes IPs';
$lang->entry->note->account = 'Compte Application';

$lang->entry->freePasswdList = array();
$lang->entry->freePasswdList[1] = 'On';
$lang->entry->freePasswdList[0] = 'Off';

$lang->entry->errmsg = array();
$lang->entry->errmsg['PARAM_CODE_MISSING']    = 'Parameter code manquant.';
$lang->entry->errmsg['PARAM_TOKEN_MISSING']   = 'Parameter token manquante.';
$lang->entry->errmsg['SESSION_CODE_MISSING']  = 'Session code manquant.';
$lang->entry->errmsg['EMPTY_KEY']             = 'Cl? Secr?te manquante.';
$lang->entry->errmsg['INVALID_TOKEN']         = 'Token Invalide.';
$lang->entry->errmsg['SESSION_VERIFY_FAILED'] = 'Echec de v?rification de Session.';
$lang->entry->errmsg['IP_DENIED']             = 'IP interdite.';
$lang->entry->errmsg['ACCOUNT_UNBOUND']       = 'Compte non li?.';
$lang->entry->errmsg['INVALID_ACCOUNT']       = 'Compte Invalide.';
$lang->entry->errmsg['EMPTY_ENTRY']           = 'Application innexistante.';
$lang->entry->errmsg['CALLED_TIME']           = 'Token expir?';
$lang->entry->errmsg['ERROR_TIMESTAMP']       = 'Timestamp Error';
