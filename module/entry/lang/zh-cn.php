<?php
$lang->entry->common  = '应用';
$lang->entry->list    = '应用列表';
$lang->entry->api     = '接口';
$lang->entry->webhook = 'Webhook';
$lang->entry->log     = '日志';
$lang->entry->setting = '设置';

$lang->entry->apiToken        = 'API凭证';
$lang->entry->apiTokenList    = 'API凭证列表';
$lang->entry->apiTokenAccount = '所属账号';

$lang->entry->browse         = '浏览应用';
$lang->entry->create         = '添加应用';
$lang->entry->edit           = '编辑应用';
$lang->entry->delete         = '删除应用';
$lang->entry->createKey      = '重新生成密钥';
$lang->entry->createApiToken = '创建API凭证';

$lang->entry->id          = 'ID';
$lang->entry->name        = '名称';
$lang->entry->account     = '账号';
$lang->entry->code        = '代号';
$lang->entry->freePasswd  = '免密登录';
$lang->entry->key         = '密钥';
$lang->entry->ip          = 'IP';
$lang->entry->desc        = '描述';
$lang->entry->createdBy   = '由谁创建';
$lang->entry->createdDate = '创建时间';
$lang->entry->editedby    = '最后编辑';
$lang->entry->editedDate  = '编辑时间';
$lang->entry->date        = '请求时间';
$lang->entry->url         = '请求地址';
$lang->entry->calledTime  = '调用时间';
$lang->entry->deleted     = '已删除';

$lang->entry->prefix       = 'Token前缀';
$lang->entry->status       = '状态';
$lang->entry->expiresDate  = '过期时间';
$lang->entry->lastUsedDate = '最近使用';
$lang->entry->neverExpires = '永不过期';
$lang->entry->revoke       = '撤销';
$lang->entry->copy         = '复制';
$lang->entry->copySuccess  = '复制成功';

$lang->entry->confirmDelete         = '您确认要删除该应用吗？';
$lang->entry->confirmRevoke         = '您确认要撤销该API凭证吗？撤销后使用该凭证的客户端将无法继续访问。';
$lang->entry->revokeSuccess         = 'API凭证已撤销。';
$lang->entry->revokeFailed          = 'API凭证撤销失败。';
$lang->entry->tokenNotFound         = 'API凭证不存在。';
$lang->entry->tokenNotRevocable     = '该API凭证已经失效，无法撤销。';
$lang->entry->apiTokenNotice        = 'API凭证可由管理员创建，或由 APIv1 /tokens、APIv2 /user/login 签发。系统只保存凭证摘要，凭证明文仅在创建时展示一次。';
$lang->entry->apiTokenEmpty         = '暂无API凭证。';
$lang->entry->apiTokenCreated       = 'API凭证创建成功';
$lang->entry->apiTokenCreatedTip    = '请立即复制并妥善保存该凭证。关闭弹窗后将无法再次查看凭证明文。';
$lang->entry->apiTokenCreateSuccess = 'API凭证创建成功。';
$lang->entry->apiTokenCreateFailed  = 'API凭证创建失败。';

$lang->entry->apiTokenStatusList = array();
$lang->entry->apiTokenStatusList['active']  = '有效';
$lang->entry->apiTokenStatusList['expired'] = '已过期';
$lang->entry->apiTokenStatusList['revoked'] = '已撤销';

$lang->entry->apiTokenErrorList = array();
$lang->entry->apiTokenErrorList['token_account_required']    = '请选择凭证所属用户。';
$lang->entry->apiTokenErrorList['token_expiry_required']     = '请选择凭证过期时间。';
$lang->entry->apiTokenErrorList['token_expiry_invalid']      = '过期时间格式不正确。';
$lang->entry->apiTokenErrorList['token_expiry_past']         = '过期时间必须晚于当前时间。';
$lang->entry->apiTokenErrorList['token_user_lookup_failed']  = '读取用户信息失败，请稍后重试。';
$lang->entry->apiTokenErrorList['token_user_missing']        = '凭证所属用户不存在。';
$lang->entry->apiTokenErrorList['token_user_deleted']        = '凭证所属用户已被删除。';
$lang->entry->apiTokenErrorList['token_user_locked']         = '凭证所属用户已被锁定。';
$lang->entry->apiTokenErrorList['token_service_unavailable'] = 'API凭证服务不可用。';
$lang->entry->apiTokenErrorList['token_generation_failed']   = '生成API凭证失败。';
$lang->entry->apiTokenErrorList['token_insert_failed']       = '保存API凭证失败。';

$lang->entry->featureBar['apiToken'] = array();
$lang->entry->featureBar['apiToken']['all']     = $lang->all;
$lang->entry->featureBar['apiToken']['active']  = $lang->entry->apiTokenStatusList['active'];
$lang->entry->featureBar['apiToken']['expired'] = $lang->entry->apiTokenStatusList['expired'];
$lang->entry->featureBar['apiToken']['revoked'] = $lang->entry->apiTokenStatusList['revoked'];

$lang->entry->help       = '使用说明';
$lang->entry->helpLink   = 'https://www.zentao.net/book/zentaopmshelp/integration-287.html';
$lang->entry->notify     = '消息通知';
$lang->entry->notifyLink = 'https://www.zentao.net/book/zentaopmshelp/301.html';
$lang->entry->summaryTip = '本页共%s个应用';

$lang->entry->note = new stdClass();
$lang->entry->note->name    = '授权应用名称';
$lang->entry->note->code    = '授权应用代号，必须为字母或数字的组合';
$lang->entry->note->ip      = "允许访问API的应用ip，多个ip用逗号隔开。支持IP段，如192.168.1.*";
$lang->entry->note->allIP   = '无限制';
$lang->entry->note->account = '授权应用账号';

$lang->entry->freePasswdList = array();
$lang->entry->freePasswdList[1] = '开启';
$lang->entry->freePasswdList[0] = '关闭';

$lang->entry->errmsg = array();
$lang->entry->errmsg['PARAM_CODE_MISSING']    = '缺少code参数';
$lang->entry->errmsg['PARAM_TOKEN_MISSING']   = '缺少token参数';
$lang->entry->errmsg['SESSION_CODE_MISSING']  = '缺少session code';
$lang->entry->errmsg['EMPTY_KEY']             = '应用未设置密钥';
$lang->entry->errmsg['INVALID_TOKEN']         = '无效的token参数';
$lang->entry->errmsg['SESSION_VERIFY_FAILED'] = 'session验证失败';
$lang->entry->errmsg['IP_DENIED']             = '该IP被限制访问';
$lang->entry->errmsg['ACCOUNT_UNBOUND']       = '未绑定用户';
$lang->entry->errmsg['INVALID_ACCOUNT']       = '用户不存在';
$lang->entry->errmsg['EMPTY_ENTRY']           = '应用不存在';
$lang->entry->errmsg['CALLED_TIME']           = 'Token已失效';
$lang->entry->errmsg['ERROR_TIMESTAMP']       = '错误的时间戳。';
