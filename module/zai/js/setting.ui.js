window.startTestConnection = async () =>
{
    $('#zaiSettingForm').addClass('is-checking').addClass('is-checked').find('.form-actions .btn').attr('disabled', 'disabled');
    try
    {
        const formHelper = zui.formHelper('#zaiSettingForm');
        const host       = formHelper.getFieldVal('host');
        const port       = formHelper.getFieldVal('port');
        const appID      = formHelper.getFieldVal('appID');
        const apiKey     = formHelper.getFieldVal('apiKey');
        const userID     = config.account;

        await $.getLib('md5.js', {root: config.webRoot + 'js/'});

        const createToken = token => () =>
        {
            const expiredTime = Math.floor(Date.now() / 1000) + 1000;
            return {
                hash: md5(token + appID + userID + expiredTime),
                userID,
                appID,
                expiredTime,
            };
        };

        let tokenPromise;
        const storeConf = {
            baseUrl: host ? ([window.location.protocol, '//', host].join('') + (port ? `:${port}` : '')) : '',
            appID: appID,
            userID: userID,
            token: apiKey ? function()
            {
                tokenPromise ??= (async () =>
                {
                    const adminToken = await this.getAdminToken();
                    const response = await fetch(`${this.context.baseUrl}/v1/zai/signing_secret`, {
                        headers: {Authorization: `Bearer ${adminToken}`},
                        redirect: 'error',
                    });
                    if(!response.ok) throw new Error(`Failed to get the signing secret (${response.status}).`);

                    const data = await response.json();
                    if(!data || data.app_id !== appID || typeof data.signing_secret !== 'string' || !data.signing_secret || typeof data.token_prefix !== 'string' || !data.token_prefix)
                    {
                        throw new Error('Invalid signing secret response.');
                    }

                    const tokenInfo = createToken(data.signing_secret)();
                    return {
                        ...tokenInfo,
                        token: `${data.token_prefix.replace(/-$/, '')}-${btoa(JSON.stringify({
                            hash: tokenInfo.hash,
                            app_id: tokenInfo.appID,
                            user_id: tokenInfo.userID,
                            expired_time: tokenInfo.expiredTime,
                        }))}`,
                    };
                })();
                return tokenPromise.finally(() => {tokenPromise = undefined;});
            } : '',
            adminToken: apiKey ? createToken(apiKey) : '',
            customDoctor: async (_store, addDetail) =>
            {
                const detail = {type: 'zentaoServer', name: zaiServerConnection, pass: false, message: zaiCheckNoResult};
                try
                {
                    const result = await $.post($.createLink('zai', 'setting', 'mode=check'), {host, port: port ?? ''}, 'json');
                    if(['success', 'fail'].includes(result?.result) && typeof result.message === 'string' && result.message.trim())
                    {
                        detail.pass    = result.result === 'success';
                        detail.message = result.message;
                    }
                }
                catch(error)
                {
                    detail.error = error;
                }
                addDetail(detail);
            },
        };
        const store  = new zui.ZAIStore(storeConf);
        const doctor = $('#zaiDoctor').zui();
        await doctor.$.run(store);
    }
    catch (error)
    {
        zui.Modal.showError({error: error});
    }
    finally
    {
        $('#zaiSettingForm').removeClass('is-checking').find('.form-actions .btn').attr('disabled', null);
    }
};
