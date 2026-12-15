window.artifactUploadFiles = [];
window.artifactUploadFile = null;
window.artifactUploadIndex = 0;
window.artifactUploadRunning = false;
window.artifactUploadRequesting = false;
window.artifactExists = false;
window.artifactUploadGeneration = 0;
window.artifactUploadXHR = null;
const ARTIFACT_UPLOAD_MAX_COUNT = 50;

// 文件选择时预先检查数量；如果加上这次选择的文件会超过上限，就提示并拒绝。
window.artifactOnFileSelect = function(files)
{
    const queuedFiles = new Set(window.artifactUploadFiles);
    Array.from(files || []).forEach(function(file)
    {
        if(file) queuedFiles.add(file);
    });
    if(queuedFiles.size > ARTIFACT_UPLOAD_MAX_COUNT)
    {
        window.artifactShowCountExceeded();
        return false;
    }
    return true;
};

// 文件加入列表时取出文件对象，忽略无效文件和重复文件，并再次检查数量上限。
window.artifactOnFileAdd = function(info)
{
    const file = info && info.file ? info.file : info;
    if(!file || !file.name) return false;

    if(window.artifactUploadFiles.includes(file)) return false;

    if(window.artifactUploadFiles.length >= ARTIFACT_UPLOAD_MAX_COUNT)
    {
        window.artifactShowCountExceeded();
        return false;
    }
    window.artifactUploadFiles.push(file);
};

window.artifactField = function(name)
{
    return $('#artifactUploadForm input[name="' + name + '"]').val() || '';
};

// 显示超出文件数量上限的提示
window.artifactShowCountExceeded = function()
{
    zui.Messager.show({
        type: 'danger',
        content: window.artifactFormat(window.artifactField('artifactUploadLimit'), [ARTIFACT_UPLOAD_MAX_COUNT]),
        time: 3000
    });
};

window.artifactFormat = function(template, values)
{
    return values.reduce(function(text, value)
    {
        return text.replace('%s', value);
    }, template || '');
};

// 更新进度区域的文字和错误样式；内容为空时隐藏进度区域。
window.artifactUpdateProgress = function(content, isError)
{
    const $progress = $('#artifactUploadProgress');
    $progress.toggleClass('hidden', !content).toggleClass('text-danger', !!isError);
    $progress.text(content || '');
};

// 生成并显示当前上传进度文字，包含当前序号、总数和文件名。
window.artifactShowUploading = function(fileName)
{
    window.artifactUpdateProgress(window.artifactFormat(
        window.artifactField('artifactUploadingText'),
        [window.artifactUploadIndex + 1, window.artifactUploadFiles.length, fileName]
    ));
};

window.artifactUploadNext = function()
{
    if(!window.artifactUploadRunning) return;
    window.artifactUploadIndex++;
    window.artifactUploadFile = null;
    window.artifactResetExists();
    window.processArtifactUploadQueue(window.artifactUploadGeneration);
};

window.artifactUploadFailed = function(result)
{
    window.artifactUploadRunning = false;
    window.artifactUpdateProgress(result.message, true);
    zui.Messager.show({type: 'danger', content: result.message, time: 3000});
};

// 重置重名状态，并隐藏重名处理区域和文件名错误提示。
window.artifactResetExists = function()
{
    window.artifactExists = false;
    $('#artifactExistsBlock').addClass('hidden');
    $('#artifactNameError').addClass('hidden');
};

/* 保存按钮提交前：已弹处理区则处理当前重名文件，否则启动顺序上传队列。 */
window.checkArtifactBeforeUpload = function()
{
    if(window.artifactExists)
    {
        window.handleArtifactExists(window.artifactUploadFile);
        return false;
    }

    if(window.artifactUploadRunning) return false;
    if(!window.artifactUploadFiles.length)
    {
        zui.Messager.show({type: 'danger', content: window.artifactField('artifactNameRequired'), time: 2000});
        return false;
    }
    if(window.artifactUploadFiles.length > ARTIFACT_UPLOAD_MAX_COUNT)
    {
        window.artifactShowCountExceeded();
        return false;
    }

    window.artifactUploadRunning = true;
    window.artifactUploadGeneration++;
    window.processArtifactUploadQueue(window.artifactUploadGeneration);
    return false;
};

// 按队列顺序上传文件
window.processArtifactUploadQueue = async function(generation)
{
    if(generation !== window.artifactUploadGeneration || !window.artifactUploadRunning || window.artifactExists) return;
    if(window.artifactUploadIndex >= window.artifactUploadFiles.length)
    {
        const total = window.artifactUploadFiles.length;
        window.artifactUploadFiles = [];
        window.artifactUploadIndex = 0;
        window.artifactUploadFile = null;
        window.artifactUploadRunning = false;
        window.artifactResetExists();
        window.artifactUpdateProgress('');

        zui.Messager.show({
            type: 'success',
            content: window.artifactFormat(window.artifactField('artifactUploadComplete'), [total])
        });
        const path = window.artifactField('artifactUploadPath');
        zui.Modal.hide();
        if(path && typeof window.expandNode === 'function') window.expandNode(path);
        return;
    }

    const file = window.artifactUploadFiles[window.artifactUploadIndex];
    window.artifactUploadFile = file;
    window.artifactShowUploading(file.name);

    const result = await window.submitArtifactUpload(file, file.name, false);
    if(generation !== window.artifactUploadGeneration || !window.artifactUploadRunning) return;

    if(result.status === 'success')
    {
        window.artifactUploadNext();
        return;
    }

    if(result.status === 'exists')
    {
        window.showArtifactExistsBlock(file, result.availableName);
        return;
    }

    window.artifactUploadFailed(result);
};

window.submitArtifactUpload = function(file, fileName, overwrite)
{
    if(!file) return Promise.resolve({status: 'error', message: window.artifactField('artifactUploadError')});

    const formData = new FormData();
    formData.append('file', file, fileName);
    formData.append('name', fileName);
    if(overwrite) formData.append('overwrite', 'true');

    const url = window.artifactField('artifactFormUrl') || $('#artifactUploadForm').attr('action');
    if(!url) return Promise.resolve({status: 'error', message: window.artifactField('artifactUploadError')});

    return new Promise(function(resolve)
    {
        const xhr = $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            headers: {'X-ZUI-Modal': 'true'}
        });
        window.artifactUploadXHR = xhr;

        xhr.done(function(response)
        {
            const message = response && response.message ? response.message : '';
            if(response && response.result === 'success') resolve({status: 'success'});
            else if(response && response.result === 'exists') resolve({status: 'exists', message: message, availableName: response.availableName || ''});
            else resolve({status: 'error', message: message || window.artifactField('artifactUploadError')});
        });

        xhr.fail(function(jqXHR, textStatus)
        {
            if(textStatus === 'abort')
            {
                resolve({status: 'aborted', message: ''});
                return;
            }

            let response = null;
            try { response = JSON.parse(jqXHR.responseText || '{}'); }
            catch(error) {}
            const message = response && response.message ? response.message : window.artifactField('artifactUploadError');
            resolve({status: 'error', message: message});
        });

        xhr.always(function()
        {
            if(window.artifactUploadXHR === xhr) window.artifactUploadXHR = null;
        });
    });
};

window.showArtifactExistsBlock = function(file, availableName)
{
    const name = file ? (file.name || '') : '';
    const dotIndex = name.lastIndexOf('.');
    const defaultRename = availableName || (dotIndex > 0 ? name.slice(0, dotIndex) + '(1)' + name.slice(dotIndex) : name + '(1)');
    $('#artifactNewName').val(defaultRename);
    $('#artifactNameError').addClass('hidden');
    $('input[name=artifactHandleType][value=overwrite]').prop('checked', true);
    $('#artifactRenameForm').addClass('hidden');
    $('#artifactExistsBlock').removeClass('hidden');
    window.artifactExists = true;
};

window.toggleArtifactRenameForm = function()
{
    const handleType = $('input[name=artifactHandleType]:checked').val();
    $('#artifactRenameForm').toggleClass('hidden', handleType !== 'rename');
    $('#artifactNameError').addClass('hidden');
};

window.handleArtifactExists = function(file)
{
    if(!file) return;

    const handleType = $('input[name=artifactHandleType]:checked').val();
    if(handleType === 'overwrite')
    {
        window.resolveArtifactExists(file, file.name, true);
        return;
    }

    const newName = ($('#artifactNewName').val() || '').trim();
    if(!newName)
    {
        $('#artifactNameError').text(window.artifactField('artifactNameRequired')).removeClass('hidden');
        return;
    }

    window.resolveArtifactExists(file, newName, false);
};

window.resolveArtifactExists = async function(file, fileName, overwrite)
{
    if(!window.artifactUploadRunning || !window.artifactExists || window.artifactUploadRequesting) return;
    const generation = window.artifactUploadGeneration;
    window.artifactUploadRequesting = true;
    window.artifactShowUploading(fileName);

    const result = await window.submitArtifactUpload(file, fileName, overwrite);
    if(generation !== window.artifactUploadGeneration) return;
    window.artifactUploadRequesting = false;
    if(!window.artifactUploadRunning) return;

    if(result.status === 'success')
    {
        window.artifactUploadNext();
        return;
    }

    if(result.status === 'exists')
    {
        if(result.availableName) $('#artifactNewName').val(result.availableName);
        $('#artifactNameError').text(window.artifactField('artifactRenameExists')).removeClass('hidden');
        $('#artifactRenameForm').removeClass('hidden');
        return;
    }

    window.artifactUploadFailed(result);
};

window.cancelArtifactUpload = function()
{
    /* 只中止当前请求并停止后续队列，前面已经上传成功的制品不回滚。 */
    window.artifactUploadGeneration++;
    if(window.artifactUploadXHR && typeof window.artifactUploadXHR.abort === 'function') window.artifactUploadXHR.abort();
    window.artifactUploadXHR = null;
    window.artifactUploadRunning = false;
    window.artifactUploadRequesting = false;
    window.artifactUploadFiles = [];
    window.artifactUploadFile = null;
    window.artifactUploadIndex = 0;
    window.artifactResetExists();
    window.artifactUpdateProgress('');
    zui.Modal.hide();
};
