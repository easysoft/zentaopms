<?php
$lang->entry->common  = '應用';
$lang->entry->list    = '應用列表';
$lang->entry->api     = '介面';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = '日誌';
$lang->entry->setting = '設置';

$lang->entry->apiToken     = 'API憑證';
$lang->entry->apiTokenList = 'API憑證列表';
$lang->entry->apiTokenAccount = '所屬帳號';

$lang->entry->browse         = '瀏覽應用';
$lang->entry->create         = '添加應用';
$lang->entry->edit           = '編輯應用';
$lang->entry->delete         = '刪除應用';
$lang->entry->createKey      = '重新生成密鑰';
$lang->entry->createApiToken = '創建API憑證';

$lang->entry->id          = 'ID';
$lang->entry->name        = '名稱';
$lang->entry->account     = '賬號';
$lang->entry->code        = '代號';
$lang->entry->freePasswd  = '免密登錄';
$lang->entry->key         = '密鑰';
$lang->entry->ip          = 'IP';
$lang->entry->desc        = '描述';
$lang->entry->createdBy   = '由誰創建';
$lang->entry->createdDate = '創建時間';
$lang->entry->editedby    = '最後編輯';
$lang->entry->editedDate  = '編輯時間';
$lang->entry->date        = '請求時間';
$lang->entry->url         = '請求地址';
$lang->entry->calledTime  = '調用時間';
$lang->entry->deleted     = '已刪除';

$lang->entry->prefix       = 'Token前綴';
$lang->entry->status       = '狀態';
$lang->entry->expiresDate  = '過期時間';
$lang->entry->lastUsedDate = '最近使用';
$lang->entry->neverExpires = '永不過期';
$lang->entry->revoke       = '撤銷';
$lang->entry->copy         = '複製';
$lang->entry->copySuccess  = '複製成功';

$lang->entry->confirmDelete      = '您確認要刪除該應用嗎？';
$lang->entry->confirmRevoke      = '您確認要撤銷該API憑證嗎？撤銷後使用該憑證的客戶端將無法繼續訪問。';
$lang->entry->revokeSuccess      = 'API憑證已撤銷。';
$lang->entry->revokeFailed       = 'API憑證撤銷失敗。';
$lang->entry->tokenNotFound      = 'API憑證不存在。';
$lang->entry->tokenNotRevocable  = '該API憑證已經失效，無法撤銷。';
$lang->entry->apiTokenNotice     = 'API憑證可由管理員創建，或由 APIv1 /tokens、APIv2 /user/login 簽發。系統只保存憑證摘要，憑證明文僅在創建時展示一次。';
$lang->entry->apiTokenEmpty      = '暫無API憑證。';
$lang->entry->apiTokenCreated    = 'API憑證創建成功';
$lang->entry->apiTokenCreatedTip = '請立即複製並妥善保存該憑證。關閉彈窗後將無法再次查看憑證明文。';
$lang->entry->apiTokenCreateSuccess = 'API憑證創建成功。';
$lang->entry->apiTokenCreateFailed  = 'API憑證創建失敗。';
$lang->entry->apiTokenStatusList = array();
$lang->entry->apiTokenStatusList['active']  = '有效';
$lang->entry->apiTokenStatusList['expired'] = '已過期';
$lang->entry->apiTokenStatusList['revoked'] = '已撤銷';

$lang->entry->apiTokenErrorList = array();
$lang->entry->apiTokenErrorList['token_account_required']    = '請選擇憑證所屬用戶。';
$lang->entry->apiTokenErrorList['token_expiry_required']     = '請選擇憑證過期時間。';
$lang->entry->apiTokenErrorList['token_expiry_invalid']      = '過期時間格式不正確。';
$lang->entry->apiTokenErrorList['token_expiry_past']         = '過期時間必須晚於當前時間。';
$lang->entry->apiTokenErrorList['token_user_lookup_failed']  = '讀取用戶信息失敗，請稍後重試。';
$lang->entry->apiTokenErrorList['token_user_missing']        = '憑證所屬用戶不存在。';
$lang->entry->apiTokenErrorList['token_user_deleted']        = '憑證所屬用戶已被刪除。';
$lang->entry->apiTokenErrorList['token_user_locked']         = '憑證所屬用戶已被鎖定。';
$lang->entry->apiTokenErrorList['token_service_unavailable'] = 'API憑證服務不可用。';
$lang->entry->apiTokenErrorList['token_generation_failed']   = '生成API憑證失敗。';
$lang->entry->apiTokenErrorList['token_insert_failed']       = '保存API憑證失敗。';

$lang->entry->featureBar['apiToken'] = array();
$lang->entry->featureBar['apiToken']['all']     = $lang->all;
$lang->entry->featureBar['apiToken']['active']  = $lang->entry->apiTokenStatusList['active'];
$lang->entry->featureBar['apiToken']['expired'] = $lang->entry->apiTokenStatusList['expired'];
$lang->entry->featureBar['apiToken']['revoked'] = $lang->entry->apiTokenStatusList['revoked'];
$lang->entry->help                   = '使用說明';
$lang->entry->notify                 = '消息通知';

$lang->entry->helpLink   = 'https://www.zentao.net/book/zentaopmshelp/integration-287.html';
$lang->entry->notifyLink = 'https://www.zentao.net/book/zentaopmshelp/301.html';

$lang->entry->note = new stdClass();
$lang->entry->note->name    = '授權應用名稱';
$lang->entry->note->code    = '授權應用代號，必須為字母或數字的組合';
$lang->entry->note->ip      = "允許訪問API的應用ip，多個ip用逗號隔開。支持IP段，如192.168.1.*";
$lang->entry->note->allIP   = '無限制';
$lang->entry->note->account = '授權應用賬號';

$lang->entry->freePasswdList = array();
$lang->entry->freePasswdList[1] = '開啟';
$lang->entry->freePasswdList[0] = '關閉';

$lang->entry->errmsg = array();
$lang->entry->errmsg['PARAM_CODE_MISSING']    = '缺少code參數';
$lang->entry->errmsg['PARAM_TOKEN_MISSING']   = '缺少token參數';
$lang->entry->errmsg['SESSION_CODE_MISSING']  = '缺少session code';
$lang->entry->errmsg['EMPTY_KEY']             = '應用未設置密鑰';
$lang->entry->errmsg['INVALID_TOKEN']         = '無效的token參數';
$lang->entry->errmsg['SESSION_VERIFY_FAILED'] = 'session驗證失敗';
$lang->entry->errmsg['IP_DENIED']             = '該IP被限制訪問';
$lang->entry->errmsg['ACCOUNT_UNBOUND']       = '未綁定用戶';
$lang->entry->errmsg['INVALID_ACCOUNT']       = '用戶不存在';
$lang->entry->errmsg['EMPTY_ENTRY']           = '應用不存在';
$lang->entry->errmsg['CALLED_TIME']           = 'Token已失效';
$lang->entry->errmsg['ERROR_TIMESTAMP']       = '錯誤的時間戳。';
