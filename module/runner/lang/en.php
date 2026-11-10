<?php
$lang->runner->common      = 'Executor';
$lang->runner->manageRunner = 'Executor Management';
$lang->runner->browse       = 'Executor List';
$lang->runner->create       = 'Add Executor';
$lang->runner->createGuide  = 'Add Executor Guide';
$lang->runner->edit         = 'Edit Executor';
$lang->runner->enable       = 'Enable';
$lang->runner->disable      = 'Suspend';
$lang->runner->delete       = 'Delete Executor';
$lang->runner->changeState  = 'Enable/Suspend Executor';

$lang->runner->name        = 'Name';
$lang->runner->code        = 'Executor Code';
$lang->runner->status      = 'Status';
$lang->runner->platOrArch  = 'Platform/Arch';
$lang->runner->plat        = 'Platform';
$lang->runner->arch        = 'Arch';
$lang->runner->version     = 'Version';
$lang->runner->ip          = 'IP Address';
$lang->runner->package     = 'Package';
$lang->runner->cmd         = 'Execution Command';
$lang->runner->copyCmd     = 'Copy command';
$lang->runner->copySuccess = 'Copied';
$lang->runner->copyFail    = 'Copying not supported by your browser. Please copy manually.';
$lang->runner->desc        = 'Description';
$lang->runner->labels      = 'Labels';
$lang->runner->runtime     = 'Runtime';

$lang->runner->statusList = array();
$lang->runner->statusList['online']  = 'Online';
$lang->runner->statusList['offline'] = 'Offline';
$lang->runner->statusList['suspend'] = 'Suspend';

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
# Run PowerShell as Administrator, cd to the target install directory, then execute the following single command to download and configure the executor.
$ErrorActionPreference = 'Stop'; Invoke-WebRequest -Uri '%PACKAGE_URL%' -OutFile 'runner-plugin-installer.exe' -ErrorAction Stop; Unblock-File .\runner-plugin-installer.exe -ErrorAction Stop; & .\runner-plugin-installer.exe install; if ($LASTEXITCODE -ne 0) { throw ('Runner installer failed with exit code ' + $LASTEXITCODE) }; & .\install.bat %GITFOX_URL% %GITFOX_TOKEN% %RUNNER_RUNTIME% %RUNNER_LABELS% %RUNNER_CODE_ARGS% %RUNNER_PLUGIN_ARGS%; if ($LASTEXITCODE -ne 0) { throw ('Runner setup failed with exit code ' + $LASTEXITCODE) }
EOF;
$lang->runner->cmdList['linux'] = <<<EOF
# Run the following single command as a user with sudo privileges to download, install, and start the executor.
sudo curl --output "runner-plugin-installer" "%PACKAGE_URL%" && sudo chmod +x runner-plugin-installer && sudo ./runner-plugin-installer install && sudo gitfox-runner install --url=%GITFOX_URL% --token=%GITFOX_TOKEN% --runtime=%RUNNER_RUNTIME% %RUNNER_LABELS% %RUNNER_CODE_ARGS% %RUNNER_PLUGIN_ARGS% && sudo gitfox-runner start
EOF;
$lang->runner->cmdList['docker'] = <<<EOF
docker run -d --name gitfox-runner --restart always \
    -v /srv/gitfox-runner/config:/etc/gitfox-runner \
    -v /var/run/docker.sock:/var/run/docker.sock \
    gitfox/gitfox-runner:latest
EOF;
$lang->runner->cmdList['k8s'] = <<<EOF
# 1. Add repository source
helm repo add gitfox https://hub.qucheng.com/chartrepo/stable

# 2. Install
helm install --namespace <NAMESPACE> --name gitfox-runner -f <CONFIG_VALUES_FILE> gitfox/gitfox-runner
EOF;

$lang->runner->notice = new stdclass();
$lang->runner->notice->confirmDelete    = 'Are you sure to delete this executor?';
$lang->runner->notice->confirmDisable   = 'Are you sure to suspend this executor?';
$lang->runner->notice->disableDelete    = 'Online executors cannot be deleted';
$lang->runner->notice->nameLength       = 'Name cannot exceed 200 characters';
$lang->runner->notice->descLength       = 'Description cannot exceed 500 characters';
$lang->runner->notice->newLabelsInvalid = 'Only letters, digits, underscores, dots, hyphens and Chinese characters are allowed.';

$lang->runner->apiError = array();
