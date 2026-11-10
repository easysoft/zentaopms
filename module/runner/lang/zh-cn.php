<?php
$lang->runner->common      = '执行器';
$lang->runner->manageRunner = '执行器管理';
$lang->runner->browse       = '执行器列表';
$lang->runner->create       = '添加执行器';
$lang->runner->createGuide  = '添加执行器引导页';
$lang->runner->edit         = '编辑执行器';
$lang->runner->enable       = '启用';
$lang->runner->disable      = '停用';
$lang->runner->delete       = '删除执行器';
$lang->runner->changeState  = '启用/停用执行器';

$lang->runner->name        = '名称';
$lang->runner->code        = '执行器代号';
$lang->runner->status      = '状态';
$lang->runner->platOrArch  = '平台/架构';
$lang->runner->plat        = '平台';
$lang->runner->arch        = '架构';
$lang->runner->version     = '版本';
$lang->runner->ip          = 'IP地址';
$lang->runner->package     = '安装包';
$lang->runner->cmd         = '执行命令';
$lang->runner->copyCmd     = '复制命令';
$lang->runner->copySuccess = '复制成功';
$lang->runner->copyFail    = '浏览器不支持复制功能，请手动复制';
$lang->runner->desc        = '描述';
$lang->runner->labels      = '标签';
$lang->runner->runtime     = '运行方式';

$lang->runner->statusList = array();
$lang->runner->statusList['online']  = '在线';
$lang->runner->statusList['offline'] = '离线';
$lang->runner->statusList['suspend'] = '停用';

$lang->runner->osList = array();
$lang->runner->osList['linux']   = 'Linux';
$lang->runner->osList['windows'] = 'Windows';

$lang->runner->typeList = array();
$lang->runner->typeList['docker'] = 'Docker';
$lang->runner->typeList['k8s']    = 'Kubernetes';

$lang->runner->archList = array();
$lang->runner->archList['amd64'] = 'amd64';
$lang->runner->archList['arm64'] = 'arm64';

$lang->runner->cmdList = array();
$lang->runner->cmdList['windows'] = <<<'EOF'
# 请以管理员身份运行 PowerShell，先切换到目标安装目录，再执行以下单条命令完成执行器下载和配置。
$ErrorActionPreference = 'Stop'; Invoke-WebRequest -Uri '%PACKAGE_URL%' -OutFile 'runner-plugin-installer.exe' -ErrorAction Stop; Unblock-File .\runner-plugin-installer.exe -ErrorAction Stop; & .\runner-plugin-installer.exe install; if ($LASTEXITCODE -ne 0) { throw ('Runner installer failed with exit code ' + $LASTEXITCODE) }; & .\install.bat %GITFOX_URL% %GITFOX_TOKEN% %RUNNER_RUNTIME% %RUNNER_LABELS% %RUNNER_CODE_ARGS% %RUNNER_PLUGIN_ARGS%; if ($LASTEXITCODE -ne 0) { throw ('Runner setup failed with exit code ' + $LASTEXITCODE) }
EOF;
$lang->runner->cmdList['linux'] = <<<EOF
# 请以具备 sudo 权限的用户执行以下单条命令，依次下载、安装并启动执行器。
sudo curl --output "runner-plugin-installer" "%PACKAGE_URL%" && sudo chmod +x runner-plugin-installer && sudo ./runner-plugin-installer install && sudo gitfox-runner install --url=%GITFOX_URL% --token=%GITFOX_TOKEN% --runtime=%RUNNER_RUNTIME% %RUNNER_LABELS% %RUNNER_CODE_ARGS% %RUNNER_PLUGIN_ARGS% && sudo gitfox-runner start
EOF;
$lang->runner->cmdList['docker'] = <<<'EOF'
docker run -d --name gitfox-runner --restart always
  -v /srv/gitfox-runner/config:/etc/gitfox-runner
  -v /var/run/docker.sock:/var/run/docker.sock
  gitfox/gitfox-runner:latest
EOF;
$lang->runner->cmdList['k8s'] = <<<EOF
# 1. 添加仓库源
helm repo add gitfox https://hub.qucheng.com/chartrepo/stable

# 2. 安装
helm install --namespace <NAMESPACE> --name gitfox-runner -f <CONFIG_VALUES_FILE> gitfox/gitfox-runner
EOF;

$lang->runner->notice = new stdclass();
$lang->runner->notice->confirmDelete    = '您确定要删除该执行器吗？';
$lang->runner->notice->confirmDisable   = '您确定要停用该执行器吗？';
$lang->runner->notice->disableDelete    = '在线状态的执行器不可删除';
$lang->runner->notice->nameLength       = '名称不能超过200个字符。';
$lang->runner->notice->descLength       = '描述不能超过500个字符。';
$lang->runner->notice->newLabelsInvalid = '只允许输入英文、数字、下划线、点、中横线、中文';

$lang->runner->apiError = array();
