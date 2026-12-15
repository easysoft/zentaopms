<?php
declare(strict_types=1);
/**
 * ZAI PHP SDK 双协议生成器。
 *
 * 从 1.3.8 与 2.0.0 OpenAPI 生成资源类、协议元数据和离线文档站：
 *   lib/zaisdk/zairesources13.class.php
 *   lib/zaisdk/zairesources20.class.php
 *   lib/zaisdk/doc/{index,guide,api}.html
 *   lib/zaisdk/doc/assets/{style.css,app.js}
 *
 * 用法：
 *   php misc/zai_sdk.php [--profile=1.3|2.0.0|all] [--check] [--docs] [--quiet]
 *
 * @package misc
 */
final class zaiSdkGenerator
{
    private const LEGACY_ENDPOINTS = array(
        'agents.list' => array('GET', '/agents'),
        'agents.create' => array('POST', '/agents'),
        'agents.get' => array('GET', '/agents/{agent_id}'),
        'agents.update' => array('PUT', '/agents/{agent_id}'),
        'agents.delete' => array('DELETE', '/agents/{agent_id}'),
        'executor.getPublicKey' => array('GET', '/agents/{agent_id}/executor/public-key'),
        'executor.rotatePublicKey' => array('POST', '/agents/{agent_id}/executor/rotate'),
        'executor.getAgentsMarkdown' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md'),
        'executor.updateAgentsMarkdown' => array('PUT', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md'),
        'workspaces.list' => array('GET', '/agents/{agent_id}/workspaces'),
        'workspaces.create' => array('POST', '/agents/{agent_id}/workspaces'),
        'workspaces.get' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}'),
        'workspaces.update' => array('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}'),
        'workspaces.delete' => array('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}'),
        'repositories.list' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos'),
        'repositories.create' => array('POST', '/agents/{agent_id}/workspaces/{workspace_id}/repos'),
        'repositories.get' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'repositories.update' => array('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'repositories.delete' => array('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'repositories.listFiles' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files'),
        'repositories.readFile' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content'),
        'repositories.downloadFile' => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download'),
        'sessions.list' => array('GET', '/sessions'),
        'sessions.listForAgent' => array('GET', '/agents/{agent_id}/sessions'),
        'sessions.create' => array('POST', '/agents/{agent_id}/sessions'),
        'sessions.get' => array('GET', '/sessions/{session_id}'),
        'sessions.update' => array('PUT', '/sessions/{session_id}'),
        'sessions.delete' => array('DELETE', '/sessions/{session_id}'),
        'sessions.resetContext' => array('POST', '/sessions/{session_id}/context/reset'),
        'sessions.generateTitle' => array('POST', '/sessions/{session_id}/generate-title'),
        'sessions.listFiles' => array('GET', '/sessions/{session_id}/files'),
        'sessions.readFile' => array('GET', '/sessions/{session_id}/files/content'),
        'sessions.downloadFile' => array('GET', '/sessions/{session_id}/files/download'),
        'sessions.uploadFile' => array('POST', '/sessions/{session_id}/files/upload'),
        'sessions.generateImages' => array('POST', '/sessions/{session_id}/images/generations'),
        'messages.send' => array('POST', '/sessions/{session_id}/messages'),
        'messages.stream' => array('POST', '/sessions/{session_id}/messages'),
        'messages.list' => array('GET', '/sessions/{session_id}/messages'),
        'messages.get' => array('GET', '/messages/{message_id}'),
        'messages.delete' => array('DELETE', '/messages/{message_id}'),
        'messages.deleteAll' => array('DELETE', '/sessions/{session_id}/messages'),
        'agentSkills.list' => array('GET', '/agents/{agent_id}/skills'),
        'agentSkills.mount' => array('POST', '/agents/{agent_id}/skills'),
        'agentSkills.update' => array('PATCH', '/agents/{agent_id}/skills/{skill_id}'),
        'agentSkills.unmount' => array('DELETE', '/agents/{agent_id}/skills/{skill_id}'),
        'skills.list' => array('GET', '/skills'),
        'skills.create' => array('POST', '/skills'),
        'skills.get' => array('GET', '/skills/{skill_id}'),
        'skills.update' => array('PATCH', '/skills/{skill_id}'),
        'skills.delete' => array('DELETE', '/skills/{skill_id}'),
        'skills.restore' => array('POST', '/skills/{skill_id}/undelete'),
        'skills.validateBundle' => array('POST', '/skills/validate-bundle'),
        'skills.publishRevision' => array('POST', '/skills/{skill_id}/revisions'),
        'skills.listRevisions' => array('GET', '/skills/{skill_id}/revisions'),
        'skills.listRevisionContents' => array('GET', '/skills/{skill_id}/revisions/{version}/contents'),
        'models.list' => array('GET', '/models'),
        'memories.list' => array('GET', '/memories'),
        'memories.create' => array('POST', '/memories'),
        'memories.get' => array('GET', '/memories/{id}'),
        'memories.update' => array('PUT', '/memories/{id}'),
        'memories.delete' => array('DELETE', '/memories/{id}'),
        'memories.listContents' => array('GET', '/memories/{id}/contents'),
        'memories.upsertContent' => array('POST', '/memories/{id}/contents'),
        'memories.createContentsBatch' => array('POST', '/memories/{id}/contents/batch'),
        'memories.getContent' => array('GET', '/memories/{id}/contents/{content_id}'),
        'memories.updateContent' => array('PUT', '/memories/{id}/contents/{content_id}'),
        'memories.deleteContent' => array('DELETE', '/memories/{id}/contents/{content_id}'),
        'memories.listContentChunks' => array('GET', '/memories/{id}/contents/{content_id}/chunks'),
        'memories.searchChunksByEmbedding' => array('POST', '/memories/{id}/embeddings-search-chunks'),
        'memories.searchContentsByEmbedding' => array('POST', '/memories/{id}/embeddings-search-contents'),
        'memories.getEmbeddingQueueStats' => array('GET', '/memories/queue/stats'),
        'memories.listContentEmbeddingJobs' => array('GET', '/memories/{id}/contents/{content_id}/jobs'),
    );

    /**
     * 2.0 资源方法名取自参考前端 SDK 0.4.0，HTTP 方法取自对应 OpenAPI operation。
     * `send` / `stream` 共用同一个 operation，这是方法数比 HTTP 操作数多 3 的唯一原因。
     */
    private const V20_ENDPOINTS = array(
        'me.getQuota' => array('GET', '/me/quota'),
        'agents.list' => array('GET', '/agents'),
        'agents.create' => array('POST', '/agents'),
        'agents.get' => array('GET', '/agents/{agent_id}'),
        'agents.update' => array('PUT', '/agents/{agent_id}'),
        'agents.delete' => array('DELETE', '/agents/{agent_id}'),
        'sessions.list' => array('GET', '/sessions'),
        'sessions.listForAgent' => array('GET', '/agents/{agent_id}/sessions'),
        'sessions.create' => array('POST', '/agents/{agent_id}/sessions'),
        'sessions.get' => array('GET', '/sessions/{session_id}'),
        'sessions.update' => array('PUT', '/sessions/{session_id}'),
        'sessions.delete' => array('DELETE', '/sessions/{session_id}'),
        'sessions.resetContext' => array('POST', '/sessions/{session_id}/context/reset'),
        'sessions.generateTitle' => array('POST', '/sessions/{session_id}/generate-title'),
        'sessions.listCommands' => array('GET', '/sessions/{session_id}/commands'),
        'sessions.listFiles' => array('GET', '/sessions/{session_id}/files'),
        'sessions.readFile' => array('GET', '/sessions/{session_id}/files/content'),
        'sessions.downloadFile' => array('GET', '/sessions/{session_id}/files/download'),
        'sessions.uploadFile' => array('POST', '/sessions/{session_id}/files/upload'),
        'sessions.generateImages' => array('POST', '/sessions/{session_id}/images/generations'),
        'messages.send' => array('POST', '/sessions/{session_id}/messages'),
        'messages.stream' => array('POST', '/sessions/{session_id}/messages'),
        'messages.list' => array('GET', '/sessions/{session_id}/messages'),
        'messages.get' => array('GET', '/messages/{message_id}'),
        'messages.delete' => array('DELETE', '/messages/{message_id}'),
        'messages.deleteAll' => array('DELETE', '/sessions/{session_id}/messages'),
        'chat.conversations.list' => array('GET', '/chat/conversations'),
        'chat.conversations.create' => array('POST', '/chat/conversations'),
        'chat.conversations.get' => array('GET', '/chat/conversations/{id}'),
        'chat.conversations.update' => array('PUT', '/chat/conversations/{id}'),
        'chat.conversations.delete' => array('DELETE', '/chat/conversations/{id}'),
        'chat.conversations.generateTitle' => array('POST', '/chat/conversations/{id}/generate-title'),
        'chat.messages.send' => array('POST', '/chat/conversations/{id}/messages'),
        'chat.messages.stream' => array('POST', '/chat/conversations/{id}/messages'),
        'chat.messages.list' => array('GET', '/chat/conversations/{id}/messages'),
        'chat.messages.get' => array('GET', '/chat/conversations/{id}/messages/{message_id}'),
        'chat.messages.delete' => array('DELETE', '/chat/conversations/{id}/messages/{message_id}'),
        'chat.messages.deleteAll' => array('DELETE', '/chat/conversations/{id}/messages'),
        'chat.send' => array('POST', '/chat/conversation'),
        'chat.stream' => array('POST', '/chat/conversation'),
        'coding.workspaces.getAgentsMarkdown' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md'),
        'coding.workspaces.updateAgentsMarkdown' => array('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md'),
        'coding.workspaces.list' => array('GET', '/coding/agents/{agent_id}/workspaces'),
        'coding.workspaces.create' => array('POST', '/coding/agents/{agent_id}/workspaces'),
        'coding.workspaces.get' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}'),
        'coding.workspaces.update' => array('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}'),
        'coding.workspaces.delete' => array('DELETE', '/coding/agents/{agent_id}/workspaces/{workspace_id}'),
        'coding.repositories.list' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos'),
        'coding.repositories.create' => array('POST', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos'),
        'coding.repositories.get' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'coding.repositories.update' => array('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'coding.repositories.delete' => array('DELETE', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
        'coding.repositories.listFiles' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files'),
        'coding.repositories.readFile' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content'),
        'coding.repositories.downloadFile' => array('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download'),
        'coding.repositories.sync' => array('POST', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/sync'),
        'coding.keys.getPublic' => array('GET', '/coding/agents/{agent_id}/keys/public'),
        'coding.keys.rotate' => array('POST', '/coding/agents/{agent_id}/keys/rotate'),
        'coding.keys.ensure' => array('POST', '/coding/agents/{agent_id}/keys'),
        'coding.runners.list' => array('GET', '/coding/runners'),
        'coding.runners.create' => array('POST', '/coding/runners'),
        'coding.runners.get' => array('GET', '/coding/runners/{profile_id}'),
        'coding.runners.update' => array('PATCH', '/coding/runners/{profile_id}'),
        'coding.runners.delete' => array('DELETE', '/coding/runners/{profile_id}'),
        'coding.runners.listImagePolicies' => array('GET', '/coding/runner-image-policies'),
        'coding.runners.instances.list' => array('GET', '/coding/runners/{profile_id}/instances'),
        'coding.runners.instances.create' => array('POST', '/coding/runners/{profile_id}/instances'),
        'coding.runners.instances.get' => array('GET', '/coding/runners/{profile_id}/instances/{instance_id}'),
        'coding.runners.instances.update' => array('PATCH', '/coding/runners/{profile_id}/instances/{instance_id}'),
        'coding.runners.instances.delete' => array('DELETE', '/coding/runners/{profile_id}/instances/{instance_id}'),
        'coding.agents.list' => array('GET', '/coding/agents'),
        'coding.agents.create' => array('POST', '/coding/agents'),
        'coding.agents.get' => array('GET', '/coding/agents/{agent_id}'),
        'coding.agents.update' => array('PATCH', '/coding/agents/{agent_id}'),
        'coding.agents.delete' => array('DELETE', '/coding/agents/{agent_id}'),
        'coding.agents.getStatus' => array('GET', '/coding/agents/{agent_id}/status'),
        'coding.agents.ensureRunnerInstance' => array('POST', '/coding/agents/{agent_id}/runner-instance'),
        'coding.agents.streamStatus' => array('GET', '/coding/agents/{agent_id}/status/stream'),
        'coding.sessions.create' => array('POST', '/coding/agents/{agent_id}/sessions'),
        'coding.sessions.list' => array('GET', '/coding/sessions'),
        'coding.sessions.get' => array('GET', '/coding/sessions/{session_id}'),
        'coding.sessions.update' => array('PUT', '/coding/sessions/{session_id}'),
        'coding.sessions.archive' => array('DELETE', '/coding/sessions/{session_id}'),
        'coding.sessions.getTools' => array('GET', '/coding/sessions/{session_id}/tools'),
        'coding.sessions.listCommands' => array('GET', '/coding/sessions/{session_id}/commands'),
        'coding.sessions.controlGoal' => array('POST', '/coding/sessions/{session_id}/goal'),
        'coding.sessions.getForkHistory' => array('GET', '/coding/sessions/{session_id}/fork-history'),
        'coding.sessions.ensureRunnerInstance' => array('POST', '/coding/sessions/{session_id}/runner-instance'),
        'coding.sessions.generateTitle' => array('POST', '/coding/sessions/{session_id}/generate-title'),
        'coding.sessions.listFiles' => array('GET', '/coding/sessions/{session_id}/files'),
        'coding.sessions.uploadFile' => array('POST', '/coding/sessions/{session_id}/files'),
        'coding.sessions.writeRepositoryFile' => array('POST', '/coding/sessions/{session_id}/repository-files'),
        'coding.sessions.readFile' => array('GET', '/coding/sessions/{session_id}/files/content'),
        'coding.sessions.downloadFile' => array('GET', '/coding/sessions/{session_id}/files/download'),
        'coding.sessions.createDownloadLink' => array('POST', '/coding/sessions/{session_id}/files/download-link'),
        'coding.toolCalls.resolve' => array('POST', '/coding/sessions/{session_id}/tool-calls/{tool_call_id}/result'),
        'coding.turns.start' => array('POST', '/coding/sessions/{session_id}/turns'),
        'coding.turns.get' => array('GET', '/coding/sessions/{session_id}/turns/{turn_id}'),
        'coding.turns.cancel' => array('POST', '/coding/sessions/{session_id}/turns/{turn_id}/cancel'),
        'coding.turns.steer' => array('POST', '/coding/sessions/{session_id}/turns/{turn_id}/steer'),
        'coding.turns.rewind' => array('POST', '/coding/sessions/{session_id}/turns/{turn_id}/rewind'),
        'coding.events.list' => array('GET', '/coding/sessions/{session_id}/events'),
        'coding.events.stream' => array('GET', '/coding/sessions/{session_id}/stream'),
        'coding.interactions.list' => array('GET', '/coding/sessions/{session_id}/interactions'),
        'coding.interactions.resolve' => array('POST', '/coding/sessions/{session_id}/interactions/{interaction_id}/resolve'),
        'coding.git.diff' => array('GET', '/coding/sessions/{session_id}/diff'),
        'coding.git.commit' => array('POST', '/coding/sessions/{session_id}/commit'),
        'coding.git.push' => array('POST', '/coding/sessions/{session_id}/push'),
        'coding.git.createPullRequest' => array('POST', '/coding/sessions/{session_id}/pull-request'),
        'coding.git.getIdentity' => array('GET', '/coding/agents/{agent_id}/git/identity'),
        'coding.git.updateIdentity' => array('PUT', '/coding/agents/{agent_id}/git/identity'),
        'coding.models.list' => array('GET', '/coding/models'),
        'coding.modes.list' => array('GET', '/coding/modes'),
        'agentSkills.list' => array('GET', '/agents/{agent_id}/skills'),
        'agentSkills.mount' => array('POST', '/agents/{agent_id}/skills'),
        'agentSkills.update' => array('PATCH', '/agents/{agent_id}/skills/{skill_id}'),
        'agentSkills.unmount' => array('DELETE', '/agents/{agent_id}/skills/{skill_id}'),
        'skills.list' => array('GET', '/skills'),
        'skills.create' => array('POST', '/skills'),
        'skills.get' => array('GET', '/skills/{skill_id}'),
        'skills.update' => array('PATCH', '/skills/{skill_id}'),
        'skills.delete' => array('DELETE', '/skills/{skill_id}'),
        'skills.restore' => array('POST', '/skills/{skill_id}/undelete'),
        'skills.validateBundle' => array('POST', '/skills/validate-bundle'),
        'skills.publishRevision' => array('POST', '/skills/{skill_id}/revisions'),
        'skills.listRevisions' => array('GET', '/skills/{skill_id}/revisions'),
        'skills.listRevisionContents' => array('GET', '/skills/{skill_id}/revisions/{version}/contents'),
        'memories.list' => array('GET', '/memories'),
        'memories.create' => array('POST', '/memories'),
        'memories.get' => array('GET', '/memories/{id}'),
        'memories.update' => array('PUT', '/memories/{id}'),
        'memories.delete' => array('DELETE', '/memories/{id}'),
        'memories.listContents' => array('GET', '/memories/{id}/contents'),
        'memories.upsertContent' => array('POST', '/memories/{id}/contents'),
        'memories.createContentsBatch' => array('POST', '/memories/{id}/contents/batch'),
        'memories.getContent' => array('GET', '/memories/{id}/contents/{content_id}'),
        'memories.updateContent' => array('PUT', '/memories/{id}/contents/{content_id}'),
        'memories.deleteContent' => array('DELETE', '/memories/{id}/contents/{content_id}'),
        'memories.listContentChunks' => array('GET', '/memories/{id}/contents/{content_id}/chunks'),
        'memories.searchChunksByEmbedding' => array('POST', '/memories/{id}/embeddings-search-chunks'),
        'memories.searchContentsByEmbedding' => array('POST', '/memories/{id}/embeddings-search-contents'),
        'memories.getEmbeddingQueueStats' => array('GET', '/memories/queue/stats'),
        'memories.listContentEmbeddingJobs' => array('GET', '/memories/{id}/contents/{content_id}/jobs'),
        'memories.rebuild' => array('POST', '/memories/{id}/rebuild'),
        'memories.listFailures' => array('GET', '/memories/{id}/failures'),
        'memories.retryFailed' => array('POST', '/memories/{id}/retry-failed'),
        'memories.filterContents' => array('POST', '/memories/{id}/contents-filter'),
        'qa.list' => array('GET', '/qa/pairs'),
        'qa.create' => array('POST', '/qa/pairs'),
        'qa.get' => array('GET', '/qa/pairs/{id}'),
        'qa.update' => array('PUT', '/qa/pairs/{id}'),
        'qa.delete' => array('DELETE', '/qa/pairs/{id}'),
        'qa.batchDelete' => array('POST', '/qa/batch/delete'),
        'qa.search' => array('POST', '/qa/search'),
        'qa.match' => array('GET', '/qa/match'),
        'files.extract' => array('POST', '/files/extract'),
        'settings.models.list' => array('GET', '/models'),
        'settings.models.test' => array('POST', '/models/test'),
        'settings.models.create' => array('POST', '/models'),
        'settings.models.get' => array('GET', '/models/{id}'),
        'settings.models.update' => array('PATCH', '/models/{id}'),
        'settings.models.delete' => array('DELETE', '/models/{id}'),
        'settings.channels.list' => array('GET', '/channels'),
        'settings.channels.update' => array('PUT', '/channels/{id}'),
        'settings.signingSecret.get' => array('GET', '/signing_secret'),
        'settings.signingSecret.regenerate' => array('POST', '/signing_secret/generate'),
    );

    private const LEGACY_CLASSES = array(
        'agents' => 'zaiAgentsResource',
        'executor' => 'zaiExecutorResource',
        'workspaces' => 'zaiWorkspacesResource',
        'repositories' => 'zaiRepositoriesResource',
        'sessions' => 'zaiSessionsResource',
        'messages' => 'zaiMessagesResource',
        'agentSkills' => 'zaiAgentSkillsResource',
        'skills' => 'zaiSkillsResource',
        'models' => 'zaiModelsResource',
        'memories' => 'zaiMemoriesResource',
    );

    private const LEGACY_RESPONSE_NORMALIZE = array(
        'GET /agents' => 'agents',
        'POST /agents' => 'agent',
        'GET /agents/{agent_id}' => 'agent',
        'PUT /agents/{agent_id}' => 'agent',
        'GET /agents/{agent_id}/workspaces' => 'workspaces',
        'GET /agents/{agent_id}/sessions' => 'sessions',
        'POST /agents/{agent_id}/sessions' => 'session',
        'GET /agents/{agent_id}/skills' => 'skills',
        'POST /agents/{agent_id}/skills' => 'skill',
        'PATCH /agents/{agent_id}/skills/{skill_id}' => 'skill',
        'GET /agents/{agent_id}/workspaces/{workspace_id}/repos' => 'repositories',
        'POST /agents/{agent_id}/workspaces/{workspace_id}/repos' => 'repository',
        'PATCH /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}' => 'repository',
        'GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}' => 'repository',
        'GET /sessions' => 'sessions',
        'GET /sessions/{session_id}' => 'session',
        'GET /sessions/{session_id}/messages' => 'messages',
        'GET /sessions/{session_id}/files' => 'root',
        'GET /messages/{message_id}' => 'message',
        'GET /models' => 'models',
        'POST /skills' => 'skill',
        'PATCH /skills/{skill_id}' => 'skill',
        'DELETE /skills/{skill_id}' => 'skill',
        'POST /skills/{skill_id}/undelete' => 'skill',
    );

    private const TITLES = array(
        'me' => '当前用户',
        'agents' => 'Agent',
        'sessions' => '普通会话',
        'messages' => '普通消息',
        'chat' => 'Chat',
        'chat.conversations' => 'Chat 会话',
        'chat.messages' => 'Chat 消息',
        'coding' => 'Coding',
        'coding.workspaces' => 'Coding 工作区',
        'coding.repositories' => 'Coding 仓库',
        'coding.keys' => 'Coding 密钥',
        'coding.runners' => 'Runner 配置',
        'coding.runners.instances' => 'Runner 实例',
        'coding.agents' => 'Coding Agent',
        'coding.sessions' => 'Coding 会话',
        'coding.toolCalls' => 'Coding 客户端工具',
        'coding.turns' => 'Coding Turn',
        'coding.events' => 'Coding 事件',
        'coding.interactions' => 'Coding 交互',
        'coding.git' => 'Coding Git',
        'coding.models' => 'Coding 模型',
        'coding.modes' => 'Coding 执行模式',
        'agentSkills' => 'Agent 技能挂载',
        'skills' => '技能',
        'memories' => '记忆',
        'qa' => '问答 QA',
        'files' => '文件提取',
        'settings' => '应用设置',
        'settings.models' => '模型目录与管理',
        'settings.channels' => '渠道管理',
        'settings.signingSecret' => '签名密钥管理',
        'executor' => '执行器',
        'workspaces' => '工作区',
        'repositories' => '代码仓库',
        'models' => '模型',
    );

    /** 2.0 接口中文标题（与参考前端 SDK 0.4.0 保持一致）。 */
    private const V20_METHOD_TITLES = array(
        'me.getQuota' => '查询当前用户额度',
        'agents.list' => '列出 Agent',
        'agents.create' => '创建 Agent',
        'agents.get' => '获取 Agent',
        'agents.update' => '更新 Agent',
        'agents.delete' => '删除 Agent',
        'sessions.list' => '列出会话',
        'sessions.listForAgent' => '列出 Agent 的会话',
        'sessions.create' => '创建会话',
        'sessions.get' => '获取会话',
        'sessions.update' => '更新会话',
        'sessions.delete' => '删除会话',
        'sessions.resetContext' => '重置会话上下文',
        'sessions.generateTitle' => '生成会话标题',
        'sessions.listCommands' => '列出会话技能命令',
        'sessions.listFiles' => '列出会话文件',
        'sessions.readFile' => '读取会话文件',
        'sessions.downloadFile' => '下载会话文件',
        'sessions.uploadFile' => '上传会话文件',
        'sessions.generateImages' => '生成图片',
        'messages.send' => '发送消息并返回 JSON',
        'messages.stream' => '流式发送消息',
        'messages.list' => '列出会话消息',
        'messages.get' => '获取消息',
        'messages.delete' => '删除消息',
        'messages.deleteAll' => '删除会话全部消息',
        'chat.conversations.list' => '列出 Chat 会话',
        'chat.conversations.create' => '创建 Chat 会话',
        'chat.conversations.get' => '获取 Chat 会话',
        'chat.conversations.update' => '更新 Chat 会话',
        'chat.conversations.delete' => '删除 Chat 会话',
        'chat.conversations.generateTitle' => '生成 Chat 会话标题',
        'chat.messages.send' => '发送 Chat 消息并返回 JSON',
        'chat.messages.stream' => '流式发送 Chat 消息',
        'chat.messages.list' => '列出 Chat 消息',
        'chat.messages.get' => '获取 Chat 消息',
        'chat.messages.delete' => '删除 Chat 消息',
        'chat.messages.deleteAll' => '删除 Chat 会话全部消息',
        'chat.send' => '创建或续接会话并返回 JSON',
        'chat.stream' => '创建或续接会话并流式发送',
        'coding.workspaces.getAgentsMarkdown' => '读取工作区 AGENTS.md',
        'coding.workspaces.updateAgentsMarkdown' => '更新工作区 AGENTS.md',
        'coding.workspaces.list' => '列出工作区',
        'coding.workspaces.create' => '创建工作区',
        'coding.workspaces.get' => '获取工作区',
        'coding.workspaces.update' => '更新工作区',
        'coding.workspaces.delete' => '删除工作区',
        'coding.repositories.list' => '列出仓库',
        'coding.repositories.create' => '创建仓库',
        'coding.repositories.get' => '获取仓库',
        'coding.repositories.update' => '更新仓库',
        'coding.repositories.delete' => '删除仓库',
        'coding.repositories.listFiles' => '列出仓库文件',
        'coding.repositories.readFile' => '读取仓库文件',
        'coding.repositories.downloadFile' => '下载仓库文件',
        'coding.repositories.sync' => '重试仓库准备',
        'coding.keys.getPublic' => '获取当前用户的公钥',
        'coding.keys.rotate' => '轮换当前用户的公钥',
        'coding.keys.ensure' => '确保当前用户的 SSH 密钥',
        'coding.runners.list' => '列出 Runner 配置',
        'coding.runners.create' => '创建 Runner 配置',
        'coding.runners.get' => '获取 Runner 配置',
        'coding.runners.update' => '更新 Runner 配置',
        'coding.runners.delete' => '删除 Runner 配置',
        'coding.runners.listImagePolicies' => '列出 Runner 镜像策略',
        'coding.runners.instances.list' => '列出 Runner 实例',
        'coding.runners.instances.create' => '创建 Runner 实例',
        'coding.runners.instances.get' => '获取 Runner 实例',
        'coding.runners.instances.update' => '更新 Runner 实例',
        'coding.runners.instances.delete' => '删除 Runner 实例',
        'coding.agents.list' => '列出 Coding Agent',
        'coding.agents.create' => '创建 Coding Agent',
        'coding.agents.get' => '获取 Coding Agent',
        'coding.agents.update' => '更新 Coding Agent',
        'coding.agents.delete' => '删除 Coding Agent',
        'coding.agents.getStatus' => '查询用户 Runner 状态',
        'coding.agents.ensureRunnerInstance' => '确保当前用户的 Runner 实例',
        'coding.agents.streamStatus' => '订阅用户 Runner 状态',
        'coding.sessions.create' => '创建编码会话',
        'coding.sessions.list' => '列出编码会话',
        'coding.sessions.get' => '获取编码会话',
        'coding.sessions.update' => '更新编码会话',
        'coding.sessions.archive' => '归档编码会话',
        'coding.sessions.getTools' => '获取编码会话工具',
        'coding.sessions.listCommands' => '列出 Coding 命令',
        'coding.sessions.controlGoal' => '查询、暂停或清除目标',
        'coding.sessions.getForkHistory' => '读取分叉继承历史',
        'coding.sessions.ensureRunnerInstance' => '恢复会话绑定实例',
        'coding.sessions.generateTitle' => '生成编码会话标题',
        'coding.sessions.listFiles' => '列出编码会话文件',
        'coding.sessions.uploadFile' => '上传编码附件',
        'coding.sessions.writeRepositoryFile' => '写入仓库文件',
        'coding.sessions.readFile' => '读取编码会话文件',
        'coding.sessions.downloadFile' => '下载编码文件原件',
        'coding.sessions.createDownloadLink' => '创建单次下载链接',
        'coding.toolCalls.resolve' => '回填客户端工具结果',
        'coding.turns.start' => '发送指令或启动 Turn',
        'coding.turns.get' => '读取 Turn',
        'coding.turns.cancel' => '取消 Turn',
        'coding.turns.steer' => '向 Turn 插话',
        'coding.turns.rewind' => '回退会话上下文',
        'coding.events.list' => '读取历史事件',
        'coding.events.stream' => '持续订阅编码事件',
        'coding.interactions.list' => '列出交互',
        'coding.interactions.resolve' => '处理交互',
        'coding.git.diff' => '查看代码差异',
        'coding.git.commit' => '提交代码',
        'coding.git.push' => '推送代码',
        'coding.git.createPullRequest' => '创建 Pull Request',
        'coding.git.getIdentity' => '获取当前用户的 Git 身份',
        'coding.git.updateIdentity' => '更新当前用户的 Git 身份',
        'coding.models.list' => '列出 Coding 模型',
        'coding.modes.list' => '列出 Coding 执行模式',
        'agentSkills.list' => '列出已挂载技能',
        'agentSkills.mount' => '挂载技能',
        'agentSkills.update' => '更新技能挂载',
        'agentSkills.unmount' => '卸载技能',
        'skills.list' => '列出技能',
        'skills.create' => '创建技能',
        'skills.get' => '获取技能',
        'skills.update' => '更新技能',
        'skills.delete' => '删除技能',
        'skills.restore' => '恢复技能',
        'skills.validateBundle' => '校验技能包',
        'skills.publishRevision' => '发布技能版本',
        'skills.listRevisions' => '列出技能版本',
        'skills.listRevisionContents' => '列出版本文件内容',
        'memories.list' => '列出记忆集合',
        'memories.create' => '创建记忆集合',
        'memories.get' => '获取记忆集合',
        'memories.update' => '更新记忆集合',
        'memories.delete' => '删除记忆集合',
        'memories.listContents' => '列出记忆内容',
        'memories.upsertContent' => '创建或更新记忆内容',
        'memories.createContentsBatch' => '批量创建记忆内容',
        'memories.getContent' => '获取记忆内容',
        'memories.updateContent' => '更新记忆内容',
        'memories.deleteContent' => '删除记忆内容',
        'memories.listContentChunks' => '列出内容分块',
        'memories.searchChunksByEmbedding' => '检索记忆分块',
        'memories.searchContentsByEmbedding' => '检索记忆内容',
        'memories.getEmbeddingQueueStats' => '获取向量队列状态',
        'memories.listContentEmbeddingJobs' => '列出内容的向量任务',
        'memories.rebuild' => '重建记忆嵌入',
        'memories.listFailures' => '查询记忆处理失败内容',
        'memories.retryFailed' => '重试失败的记忆内容',
        'memories.filterContents' => '高级过滤记忆内容',
        'qa.list' => '列出问答对',
        'qa.create' => '创建或更新问答对',
        'qa.get' => '获取问答对',
        'qa.update' => '更新问答对',
        'qa.delete' => '删除问答对',
        'qa.batchDelete' => '批量删除问答对',
        'qa.search' => '搜索问答对',
        'qa.match' => '匹配问答对',
        'files.extract' => '提取文件文本',
        'settings.models.list' => '列出可用或自有模型',
        'settings.models.test' => '测试模型连接与响应',
        'settings.models.create' => '创建模型配置',
        'settings.models.get' => '读取模型配置',
        'settings.models.update' => '更新模型配置',
        'settings.models.delete' => '删除模型配置',
        'settings.channels.list' => '列出渠道',
        'settings.channels.update' => '更新渠道',
        'settings.signingSecret.get' => '读取用户令牌签名密钥',
        'settings.signingSecret.regenerate' => '重新生成用户令牌签名密钥',
    );

    private string $root;
    private array $specPaths;
    private bool $quiet;
    private array $profiles = array();
    private array $warnings = array();

    /**
     * @param string $root
     * @param array  $specPaths profile => path
     * @param bool   $quiet
     */
    public function __construct(string $root, array $specPaths, bool $quiet = false)
    {
        $this->root      = rtrim($root, '/');
        $this->specPaths = $specPaths;
        $this->quiet     = $quiet;
    }

    /**
     * 运行生成或校验。
     *
     * @param  array $selected
     * @param  bool  $check
     * @param  bool  $docsOnly
     * @access public
     * @return int
     */
    public function run(array $selected, bool $check, bool $docsOnly): int
    {
        foreach($selected as $profile)
        {
            $state = $this->loadProfile($profile);
            if($state !== 0) return $state;
            $errors = $this->validate($profile);
            if($errors)
            {
                foreach($errors as $error) fwrite(STDERR, "校验失败：{$error}\n");
                return 2;
            }
            $this->profiles[$profile] = $this->buildModel($profile);
        }

        $files = array();
        if(!$docsOnly)
        {
            foreach($selected as $profile) $files[$this->resourcesFile($profile)] = $this->renderResources($profile);
        }
        if($docsOnly || (in_array('1.3', $selected, true) && in_array('2.0', $selected, true)))
        {
            if(!isset($this->profiles['1.3']) || !isset($this->profiles['2.0'])) return 2;
            $files['lib/zaisdk/doc/assets/style.css'] = $this->renderCss();
            $files['lib/zaisdk/doc/assets/app.js']    = $this->renderJs();
            $files['lib/zaisdk/doc/index.html']       = $this->renderIndex();
            $files['lib/zaisdk/doc/guide.html']       = $this->renderGuide();
            $files['lib/zaisdk/doc/api.html']         = $this->renderApi();
        }

        return $check ? $this->check($files) : $this->write($files);
    }

    /**
     * @param string $profile
     * @access private
     * @return int
     */
    private function loadProfile(string $profile): int
    {
        $path = $this->specPaths[$profile] ?? '';
        if($path === '' || !is_file($path))
        {
            fwrite(STDERR, "规范文件不存在：{$path}\n");
            return 2;
        }
        $raw = (string)file_get_contents($path);
        $spec = json_decode($raw, true);
        if(!is_array($spec) || empty($spec['paths']))
        {
            fwrite(STDERR, "规范文件不是有效的 OpenAPI JSON：{$path}\n");
            return 2;
        }
        $this->profiles[$profile] = array(
            'spec'    => $spec,
            'hash'    => hash('sha256', $raw),
            'source'  => $this->relativePath($path),
            'version' => (string)($spec['info']['version'] ?? ''),
            'methods' => array(),
            'groups'  => array(),
            'responseNormalize' => array(),
        );
        return 0;
    }

    /**
     * @param string $profile
     * @access private
     * @return array
     */
    private function mappings(string $profile): array
    {
        return $profile === '1.3' ? self::LEGACY_ENDPOINTS : self::V20_ENDPOINTS;
    }

    /**
     * @param string $profile
     * @access private
     * @return string
     */
    private function resourcesFile(string $profile): string
    {
        return $profile === '1.3' ? 'lib/zaisdk/zairesources13.class.php' : 'lib/zaisdk/zairesources20.class.php';
    }

    /**
     * @param string $profile
     * @access private
     * @return array
     */
    private function validate(string $profile): array
    {
        $state    = $this->profiles[$profile];
        $paths    = $state['spec']['paths'];
        $mappings = $this->mappings($profile);
        $errors   = array();
        $mapped   = array();
        $operationCounts = array();

        foreach($mappings as $label => $endpoint)
        {
            list($http, $path) = $endpoint;
            if(!isset($paths[$path][strtolower($http)]))
            {
                $errors[] = "{$label} 对应的 {$http} {$path} 在规范中不存在";
                continue;
            }
            $mapped[$http . ' ' . $path] = true;
            $operationCounts[$http . ' ' . $path] = ($operationCounts[$http . ' ' . $path] ?? 0) + 1;
        }

        $operations = 0;
        foreach($paths as $path => $item)
        {
            foreach($item as $http => $operation)
            {
                if(!in_array(strtoupper((string)$http), array('GET', 'POST', 'PUT', 'PATCH', 'DELETE'), true)) continue;
                $operations++;
                if(!isset($mapped[strtoupper((string)$http) . ' ' . $path])) $errors[] = '规范中的 ' . strtoupper((string)$http) . " {$path} 未在 SDK 映射表中定义";
            }
        }

        $expectedMethods = $profile === '1.3' ? 72 : 166;
        $expectedDuplicate = $profile === '1.3' ? 1 : 3;
        $expectedPaths = $profile === '1.3' ? 43 : 110;
        $expectedOperations = $profile === '1.3' ? 71 : 163;
        if(count($mappings) !== $expectedMethods) $errors[] = "{$profile} 映射方法数应为 {$expectedMethods}，实际 " . count($mappings);
        if(count($mappings) - count($mapped) !== $expectedDuplicate) $errors[] = "{$profile} 共享 operation 数应为 {$expectedDuplicate}";
        if(count($paths) !== $expectedPaths) $errors[] = "{$profile} 路径数应为 {$expectedPaths}，实际 " . count($paths);
        if($operations !== $expectedOperations) $errors[] = "{$profile} HTTP 操作数应为 {$expectedOperations}，实际 {$operations}";
        $expectedShared = $profile === '1.3'
            ? array('POST /sessions/{session_id}/messages' => 2)
            : array(
                'POST /sessions/{session_id}/messages' => 2,
                'POST /chat/conversations/{id}/messages' => 2,
                'POST /chat/conversation' => 2,
            );
        foreach($expectedShared as $operation => $count)
        {
            if(($operationCounts[$operation] ?? 0) !== $count) $errors[] = "{$profile} 的 {$operation} 应由 {$count} 个 SDK 方法共享";
        }
        return $errors;
    }

    /**
     * @param string $profile
     * @access private
     * @return array
     */
    private function buildModel(string $profile): array
    {
        $state    = $this->profiles[$profile];
        $spec     = $state['spec'];
        $methods  = array();
        $groups   = array();
        $normalize = $profile === '1.3' ? self::LEGACY_RESPONSE_NORMALIZE : array();

        foreach($this->mappings($profile) as $label => $endpoint)
        {
            list($http, $path) = $endpoint;
            $dot          = strrpos($label, '.');
            $group        = substr($label, 0, $dot);
            $name         = substr($label, $dot + 1);
            $pathDef      = $spec['paths'][$path];
            $op           = $pathDef[strtolower($http)];
            $success      = $this->successCode($op);
            $response     = $op['responses'][$success]['content']['application/json']['schema'] ?? array();
            $kind         = $this->detectKind($op, $name);
            $bodySchema   = $kind === 'download' ? array() : $this->bodySchema($op);
            $pathParams   = $this->parametersFor($pathDef, $op, 'path');
            $queryParams  = $this->parametersFor($pathDef, $op, 'query');
            if($profile === '2.0')
            {
                $wrapper = $this->responseWrapper($response, $spec);
                if($wrapper !== '' && !isset($normalize[$http . ' ' . $path])) $normalize[$http . ' ' . $path] = $wrapper;
            }

            $methods[$group][$name] = array(
                'group'        => $group,
                'name'         => $name,
                'http'         => $http,
                'path'         => $path,
                'kind'         => $kind,
                'auth'         => $profile === '1.3' ? 'any' : $this->authPolicy($op),
                'requireDone'  => !($profile === '2.0' && in_array($label, array('coding.events.stream', 'coding.agents.streamStatus'), true)),
                'summary'      => trim((string)($op['summary'] ?? $name)),
                'description'  => trim((string)($op['description'] ?? '')),
                'pathParams'   => $pathParams,
                'queryParams'  => $queryParams,
                'bodySchema'   => $bodySchema,
                'responseSchema' => $response,
                'successCode'  => $success,
            );
            $groups[$group] = true;
        }

        if($profile === '2.0')
        {
            foreach(array('chat', 'coding', 'settings') as $container) $groups[$container] = true;
        }
        ksort($groups);

        $groupMeta = array();
        foreach(array_keys($groups) as $group)
        {
            $children = array();
            foreach(array_keys($groups) as $candidate)
            {
                if(strpos($candidate, $group . '.') !== 0) continue;
                if(strpos(substr($candidate, strlen($group) + 1), '.') === false) $children[] = $candidate;
            }
            $groupMeta[$group] = array(
                'class'     => $this->resourceClass($profile, $group),
                'children'  => $children,
                'container' => empty($methods[$group]),
            );
        }

        $this->profiles[$profile]['methods']           = $methods;
        $this->profiles[$profile]['groups']            = $groupMeta;
        $this->profiles[$profile]['responseNormalize'] = $normalize;
        return $this->profiles[$profile];
    }

    /**
     * @param array  $op
     * @param string $name
     * @access private
     * @return string
     */
    private function detectKind(array $op, string $name): string
    {
        if(substr($name, -6) === 'stream') return 'stream';
        $success = $this->successCode($op);
        $content = $op['responses'][$success]['content'] ?? array();
        if(isset($content['text/event-stream']) && !isset($content['application/json'])) return 'stream';
        if(isset($content['application/octet-stream'])) return 'download';
        if(isset($op['requestBody']['content']['application/octet-stream'])) return 'binary-upload';
        if(isset($op['requestBody']['content']['multipart/form-data'])) return 'upload';
        return 'json';
    }

    /**
     * @param array $op
     * @access private
     * @return string
     */
    private function authPolicy(array $op): string
    {
        $security = $op['security'] ?? null;
        if(!is_array($security) || !$security) return 'any';
        $scheme = (string)array_key_first($security[0]);
        if($scheme === 'appAdminAuth') return 'admin';
        if($scheme === 'externalUserAuth') return 'user';
        return 'any';
    }

    /**
     * @param array $op
     * @access private
     * @return string
     */
    private function successCode(array $op): string
    {
        foreach(array('200', '201', '202', '204') as $code)
        {
            if(isset($op['responses'][$code])) return $code;
        }
        return '200';
    }

    /**
     * @param array $op
     * @access private
     * @return array
     */
    private function bodySchema(array $op): array
    {
        $content = $op['requestBody']['content'] ?? array();
        if(isset($content['application/json'])) return $content['application/json']['schema'] ?? array();
        if(isset($content['multipart/form-data'])) return $content['multipart/form-data']['schema'] ?? array();
        if(isset($content['application/x-www-form-urlencoded'])) return $content['application/x-www-form-urlencoded']['schema'] ?? array();
        return array();
    }

    /**
     * @param array  $pathDef
     * @param array  $op
     * @param string $in
     * @access private
     * @return array
     */
    private function parametersFor(array $pathDef, array $op, string $in): array
    {
        $all = array_merge($pathDef['parameters'] ?? array(), $op['parameters'] ?? array());
        $out = array();
        foreach($all as $param)
        {
            if(($param['in'] ?? '') !== $in) continue;
            $out[$param['name']] = $param;
        }
        return array_values($out);
    }

    /**
     * 从成功响应 schema 推导“裸数组/裸对象需要补哪一层”。
     *
     * @param array $schema
     * @access private
     * @return string
     */
    private function responseWrapper(array $schema, array $spec): string
    {
        $schema = $this->effectiveSchema($schema, $spec);
        $props  = $schema['properties'] ?? array();
        if(!$props) return '';

        $candidates = array();
        foreach($props as $name => $prop)
        {
            $prop = $this->effectiveSchema($prop, $spec);
            $type = $prop['type'] ?? '';
            $types = is_array($type) ? $type : array($type);
            if(in_array('array', $types, true) || in_array('object', $types, true) || isset($prop['properties']) || isset($prop['items'])) $candidates[] = (string)$name;
        }
        if(count($candidates) === 1) return $candidates[0];
        return '';
    }

    /**
     * @param string $profile
     * @param string $group
     * @access private
     * @return string
     */
    private function resourceClass(string $profile, string $group): string
    {
        if($profile === '1.3') return self::LEGACY_CLASSES[$group];
        return 'zai20' . str_replace(' ', '', ucwords(str_replace('.', ' ', $group))) . 'Resource';
    }

    /**
     * @param string $profile
     * @access private
     * @return string
     */
    private function renderResources(string $profile): string
    {
        $state  = $this->profiles[$profile];
        $out    = "<?php\ndeclare(strict_types=1);\n";
        $out   .= $this->generatedHeader($profile, ($profile === '1.3' ? '1.3.x' : '2.0.0') . ' 资源类');

        foreach($state['groups'] as $group => $meta)
        {
            $title = self::TITLES[$group] ?? $group;
            $count = count($state['methods'][$group] ?? array());
            $out .= "\n/**\n * {$title} 资源（{$group}，{$count} 个方法）。\n *\n * @package zaisdk\n */\n";
            $out .= "class {$meta['class']} extends zaiResource\n{\n";
            foreach($meta['children'] as $child)
            {
                $childClass = $state['groups'][$child]['class'];
                $prop       = substr($child, strrpos($child, '.') === false ? 0 : strrpos($child, '.') + 1);
                $out .= "    /** @var {$childClass} */\n    public \${$prop};\n";
            }
            if($meta['children']) $out .= "\n";
            $out .= "    public function __construct(zaiClient \$client)\n    {\n        parent::__construct(\$client);\n";
            foreach($meta['children'] as $child)
            {
                $prop       = substr($child, strrpos($child, '.') === false ? 0 : strrpos($child, '.') + 1);
                $childClass = $state['groups'][$child]['class'];
                $out .= "        \$this->{$prop} = new {$childClass}(\$client);\n";
            }
            $out .= "    }\n";
            foreach($state['methods'][$group] ?? array() as $method)
            {
                $out .= "\n" . $this->renderMethod($method);
            }
            $out .= "}\n";
        }

        $out .= $this->renderMapClass($profile);
        return $out;
    }

    /**
     * @param array $meta
     * @access private
     * @return string
     */
    private function renderMethod(array $meta): string
    {
        $params = array();
        $pathArgs = array();
        foreach($meta['pathParams'] as $param)
        {
            list($phpName, $original) = $this->parameterName($param['name']);
            $params[]   = 'string $' . $phpName;
            $pathArgs[] = "'{$original}' => \$" . $phpName;
        }
        $hasQuery = !empty($meta['queryParams']);
        $hasBody  = (!empty($meta['bodySchema']) || $meta['kind'] === 'binary-upload') && $meta['kind'] !== 'download';
        if($hasQuery) $params[] = 'array $query = array()';
        if($hasBody)  $params[] = 'array $body = array()';
        $params[] = 'array $options = array()';

        $args = array("'{$meta['http']}'", "'{$meta['path']}'", 'array(' . implode(', ', $pathArgs) . ')', $hasQuery ? '$query' : 'array()');
        if($meta['kind'] === 'download')
        {
            $call = '$this->callDownload(' . implode(', ', $args) . ', $this->auth(' . var_export($meta['auth'], true) . ', $options));';
            $return = 'string';
        }
        else
        {
            $args[] = $hasBody ? '$body' : 'array()';
            $args[] = '$this->auth(' . var_export($meta['auth'], true) . ', $options)';
            if($meta['kind'] === 'stream')
            {
                $args[] = $meta['requireDone'] ? 'true' : 'false';
                $call = '$this->callStream(' . implode(', ', $args) . ');';
                $return = '\\Generator';
            }
            elseif($meta['kind'] === 'upload')
            {
                $call = '$this->callUpload(' . implode(', ', $args) . ');';
                $return = 'array';
            }
            elseif($meta['kind'] === 'binary-upload')
            {
                $call = '$this->callBinaryUpload(' . implode(', ', $args) . ');';
                $return = 'array';
            }
            else
            {
                $call = '$this->call(' . implode(', ', $args) . ');';
                $return = 'array';
            }
        }

        $doc  = "    /**\n     * " . $this->cleanDoc($meta['summary']) . "\n     *\n";
        $doc .= "     * {$meta['http']} {$meta['path']}\n";
        if($meta['description'] !== '') $doc .= "     * " . $this->cleanDoc($meta['description']) . "\n";
        $doc .= "     *\n     * @access public\n     * @return {$return}\n     */\n";
        $signature = "    public function {$meta['name']}(" . implode(', ', $params) . ')';
        if($meta['kind'] === 'stream')      $signature .= ': \\Generator';
        elseif($meta['kind'] === 'download') $signature .= ': string';
        else                                 $signature .= ': array';
        return $doc . $signature . "\n    {\n        return {$call}\n    }\n";
    }

    /**
     * @param string $profile
     * @access private
     * @return string
     */
    private function renderMapClass(string $profile): string
    {
        $state      = $this->profiles[$profile];
        $className  = $profile === '1.3' ? 'zaiResources' : 'zaiResources20';
        $roots      = array();
        foreach($state['groups'] as $group => $meta)
        {
            if(strpos($group, '.') === false) $roots[] = $group;
        }

        $out  = "\n/**\n * SDK 资源、方法、认证与响应形状映射（生成；供测试与文档使用）。\n *\n * @package zaisdk\n */\n";
        $out .= "final class {$className}\n{\n";
        $out .= "    public const MAP = " . $this->exportArray($this->mapModel($state['methods'])) . ";\n\n";
        $out .= "    public const GROUPS = " . $this->exportArray($state['groups']) . ";\n\n";
        $out .= "    public const ROOT_GROUPS = " . $this->exportArray($roots) . ";\n\n";
        $out .= "    public const RESPONSE_NORMALIZE = " . $this->exportArray($state['responseNormalize']) . ";\n\n";
        $out .= "    public static function attach(zaiClient \$client): void\n    {\n";
        foreach($roots as $group)
        {
            $class = $state['groups'][$group]['class'];
            $out .= "        \$client->{$group} = new {$class}(\$client);\n";
        }
        $out .= "    }\n\n";
        $out .= "    public static function resources(): array\n    {\n        return array_keys(self::MAP);\n    }\n\n";
        $out .= "    public static function methodCount(): int\n    {\n        \$count = 0;\n        foreach(self::MAP as \$methods) \$count += count(\$methods);\n        return \$count;\n    }\n";
        $out .= "}\n";
        return $out;
    }

    /**
     * 生成稳定的公开映射格式，兼容 1.3 既有测试与调用方。
     *
     * @param  array $methods
     * @access private
     * @return array
     */
    private function mapModel(array $methods): array
    {
        $map = array();
        foreach($methods as $group => $items)
        {
            foreach($items as $name => $meta)
            {
                $map[$group][$name] = array(
                    'http'        => $meta['http'],
                    'path'        => $meta['path'],
                    'kind'        => $meta['kind'],
                    'params'      => array_map(function(array $param): string { return (string)$param['name']; }, $meta['pathParams']),
                    'query'       => !empty($meta['queryParams']),
                    'body'        => !empty($meta['bodySchema']) || $meta['kind'] === 'binary-upload',
                    'summary'     => $this->cleanDoc($meta['summary']),
                    'auth'        => $meta['auth'],
                    'requireDone' => $meta['requireDone'],
                );
            }
        }
        return $map;
    }

    /**
     * @param array $value
     * @access private
     * @return string
     */
    private function exportArray(array $value): string
    {
        return $this->lintArray($value, 1);
    }

    /**
     * @param mixed $value
     * @param int   $depth
     * @access private
     * @return string
     */
    private function lintArray($value, int $depth): string
    {
        if(!is_array($value)) return is_bool($value) ? ($value ? 'true' : 'false') : (is_int($value) ? (string)$value : ($value === null ? 'null' : "'" . $this->escapeForCode((string)$value) . "'"));
        if(!$value) return 'array()';
        $isList = array_keys($value) === range(0, count($value) - 1);
        $pad = str_repeat('    ', $depth + 1);
        $out = "array(\n";
        foreach($value as $key => $item)
        {
            $out .= $pad . ($isList ? '' : "'" . $this->escapeForCode((string)$key) . "' => ");
            $out .= str_replace("\n", "\n" . $pad, $this->lintArray($item, $depth + 1)) . ",\n";
        }
        return $out . str_repeat('    ', $depth) . ')';
    }

    /**
     * @param string $profile
     * @param string $title
     * @access private
     * @return string
     */
    private function generatedHeader(string $profile, string $title): string
    {
        $state = $this->profiles[$profile];
        return "/**\n * ZAI PHP SDK - {$title}。\n *\n * 本文件由 misc/zai_sdk.php 生成，请勿手工修改。\n"
             . " * @generated-from {$state['source']}\n * @openapi-version {$state['version']}\n * @spec-sha256 {$state['hash']}\n"
             . " *\n * @package zaisdk\n */\n";
    }

    /**
     * @param string $profile
     * @access private
     * @return string
     */
    private function pageFooter(string $profile): string
    {
        $state = $this->profiles[$profile];
        return 'OpenAPI ' . $this->escape($state['version']) . ' · <code>' . $this->escape(substr($state['hash'], 0, 12)) . '</code> · ' . $this->escape($state['source']);
    }

    /**
     * @access private
     * @return string
     */
    private function renderIndex(): string
    {
        $body  = $this->hero('禅道 ZAI PHP SDK', '同一门面支持 ZAI 1.3.x <code>/v8</code> 与 2.0.0 <code>/v1/zai</code>：1.3 保留 10 类资源 / 72 个方法，2.0 覆盖 29 类逻辑资源 / 166 个方法。');
        $body .= "<section id=\"quickstart\">\n<h2>快速开始</h2>\n";
        $body .= "<p>SDK 位于 <code>lib/zaisdk/</code>，随禅道和 KodeFlex 发布包一起提供，无需安装第三方依赖。</p>\n";
        $body .= "<h3>由禅道 ZAI 设置构造</h3>\n" . $this->code('php', <<<'PHP'
$app->loadClass('zaisdk');

// apiKey 非空选择 2.0 /v1/zai；apiKey 为空选择 1.3 /v8。
$client = zaiSdk::fromSetting($setting, $userID);

// 1.3
$models = $client->models->list();

// 2.0
$models = $client->settings->models->list();
$turns  = $client->coding->turns->start($sessionID, array('input' => '继续完善这个应用'));
PHP) . "\n";
        $body .= "<h3>独立使用</h3>\n" . $this->code('php', <<<'PHP'
require_once '/path/to/lib/zaisdk/zaisdk.class.php';

$client = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.example.com/v8',
    'tokenProvider' => zaiTokenProvider::fromCredentials($appID, $appKey, $userID),
));

$agents    = $client->agents->list();
$agentID   = $agents['agents'][0]['id'];
$session   = $client->sessions->create($agentID, array('title' => '文档助手'));
$sessionID = $session['session']['id'];
$reply     = $client->messages->send($sessionID, array(
    'content' => array(array('type' => 'input_text', 'text' => '用一句话介绍自己')),
));
PHP) . "\n";
        $body .= "</section>\n";

        $body .= "<section id=\"protocols\">\n<h2>双协议对照</h2>\n";
        $body .= $this->table(array('项目', 'ZAI 1.3.x', 'ZAI 2.0.0'), array(
            array('选档条件', '<code>apiKey</code> 为空', '<code>apiKey</code> 非空'),
            array('根路径', '<code>/v8</code>', '<code>/v1/zai</code>'),
            array('覆盖范围', '10 类资源 / 71 个 HTTP 操作 / 72 个方法', '29 类逻辑资源 / 163 个 HTTP 操作 / 166 个方法'),
            array('管理员令牌', '<code>adminToken</code> 本地签 <code>ak-</code>', '<code>apiKey</code> 本地签 <code>ak-</code>'),
            array('普通令牌', '<code>token</code> 本地签 <code>ek-</code>', '读取 <code>signing_secret</code> 后本地签 <code>ek-</code>'),
            array('模型入口', '<code>client->models</code>', '<code>client->settings->models</code>；顶层 <code>models</code> 为兼容别名'),
            array('Coding', '<code>executor</code> / <code>workspaces</code> / <code>repositories</code>', '<code>coding->workspaces</code> / <code>sessions</code> / <code>turns</code> 等嵌套资源'),
        )) . "\n</section>\n";

        $body .= "<section id=\"next\">\n<h2>下一步</h2>\n<ul>\n";
        $body .= "<li><a href=\"guide.html\">使用指南</a>：双协议认证、请求选项、SSE、上传下载、错误处理与禅道集成。</li>\n";
        $body .= "<li><a href=\"api.html\">接口参考</a>：238 个方法的完整签名、参数表、字段说明、返回结构与 PHP 示例。</li>\n";
        $body .= "</ul>\n</section>\n";
        return $this->page('index', '禅道 ZAI PHP SDK', $body);
    }

    /**
     * @access private
     * @return string
     */
    private function renderGuide(): string
    {
        $body  = $this->hero('使用指南', '双协议认证、Token 自动续期、请求配置、SSE、文件上传下载、错误处理与禅道集成。');

        $body .= "<section id=\"authentication\">\n<h2>协议与认证</h2>\n";
        $body .= $this->code('php', <<<'PHP'
// 1.3：双密钥本地签发
$provider = zaiTokenProvider::fromCredentials($appID, $appKey, $userID, 1000, 60, $adminKey);

// 2.0：API Key 签 ak-，首次普通请求读取 signing secret 后签 ek-
$provider = zaiTokenProvider::fromApiKey($appID, $apiKey, $userID, function(): array {
    return $client->settings->signingSecret->get();
});

// 请求级令牌策略
$client->settings->models->list(array('tokenType' => 'admin'));
PHP) . "\n";
        $body .= "<ul>\n";
        $body .= "<li><code>appAdminAuth</code> 仅接受 <code>ak-</code>；<code>externalUserAuth</code> 仅接受 <code>ek-</code>。</li>\n";
        $body .= "<li><code>bearerAuth</code> 或未声明权限时默认使用 <code>ek-</code>，可通过 <code>tokenType</code> / <code>admin</code> 请求选项切换。</li>\n";
        $body .= "<li>固定权限接口收到冲突令牌类型时，在发请求前抛 <code>invalid-input</code>。</li>\n";
        $body .= "<li>2.0 普通令牌使用 <code>GET /v1/zai/signing_secret</code> 返回的 <code>signing_secret</code>；<code>invalidate()</code> 清令牌缓存，<code>invalidate(array('signingSecret' =&gt; true))</code> 同时清签名密钥缓存。</li>\n";
        $body .= "</ul>\n</section>\n";

        $body .= "<section id=\"options\">\n<h2>客户端与请求配置</h2>\n";
        $body .= $this->code('php', <<<'PHP'
$client = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.example.com/v1/zai',
    'profile'       => zaiApiProfile::V1_ZAI,
    'tokenProvider' => $provider,
    'timeout'       => 30,
    'headers'       => array('X-Request-ID' => 'req-123'),
));

$client->coding->sessions->list(array('page' => 1), array('timeout' => 10));
PHP) . "\n";
        $body .= $this->table(array('选项', '类型', '说明'), array(
            array('<code>headers</code>', 'array', '追加请求头'),
            array('<code>timeout</code>', 'int', '秒；触发后按 <code>aborted</code> 处理'),
            array('<code>cancel</code>', 'callable', '返回 true 视为取消，按 <code>aborted</code> 处理'),
            array('<code>tokenType</code>', 'string', '<code>admin</code> / <code>ak</code> 或 <code>user</code> / <code>ek</code>'),
        )) . "\n</section>\n";

        $body .= "<section id=\"stream\">\n<h2>流式响应（SSE）</h2>\n";
        $body .= $this->code('php', <<<'PHP'
foreach($client->messages->stream($sessionID, $body) as $event)
{
    if($event['type'] === 'done') break;
    echo $event['event'] . ': ' . $event['rawData'] . "\n";
}

// Coding 状态流与事件流允许正常 EOF
foreach($client->coding->events->stream($codingSessionID) as $event)
{
    echo $event['id'] . ' ' . $event['event'] . "\n";
}
PHP) . "\n";
        $body .= "<p>流式请求使用 <code>Accept: text/event-stream</code>。</p>\n<ul>\n";
        $body .= "<li><code>messages.stream()</code> 与 <code>chat.*.stream()</code> 要求收到 <code>[DONE]</code>。</li>\n";
        $body .= "<li><code>coding.events.stream()</code> 与 <code>coding.agents.streamStatus()</code> 允许正常 EOF。</li>\n";
        $body .= "<li>事件结构：<code>{type:'data', event, id?, rawData, data}</code> 与 <code>{type:'done'}</code>。</li>\n";
        $body .= "<li>异常 JSON、超 1 MiB 缓冲或应结束时缺少 <code>[DONE]</code> 抛 <code>invalid-response</code>；流不自动重试或重连。</li>\n";
        $body .= "</ul>\n</section>\n";

        $body .= "<section id=\"files\">\n<h2>文件上传与下载</h2>\n";
        $body .= $this->code('php', <<<'PHP'
// 1.3 / 2.0 普通会话文件
$client->sessions->uploadFile($sessionID, array(
    'path'     => 'input/report.txt',
    'filename' => 'report.txt',
    'content'  => $text,
));

// 2.0 Coding 附件使用 application/octet-stream
$client->coding->sessions->uploadFile($codingSessionID, array('name' => 'report.txt'), array(
    'content' => $binary,
));

$file   = $client->sessions->readFile($sessionID, array('path' => 'input/report.txt'));
$binary = $client->sessions->downloadFile($sessionID, array('path' => 'input/report.txt'));
PHP) . "\n";
        $body .= "<p>普通 multipart 上传会自动组装文件字段；Coding 二进制上传以原始请求体发送。下载接口固定返回二进制字符串。</p>\n</section>\n";

        $body .= "<section id=\"errors\">\n<h2>错误处理</h2>\n";
        $body .= $this->code('php', <<<'PHP'
try
{
    $client->agents->list();
}
catch(zaiClientError $e)
{
    if($e->getCode() === 'authentication') { /* 凭据、有效期或权限 */ }
    elseif($e->getCode() === 'aborted')    { /* 取消或超时 */ }
    else                                   { error_log($e->getCode() . ' ' . $e->status . ' ' . $e->method . ' ' . $e->path); }
}
PHP) . "\n";
        $body .= $this->table(array('code', '含义', '建议'), array(
            array('<code>authentication</code>', 'Token 获取失败、无效 Token，或 HTTP 401 / 403', '检查凭据、有效期、用户身份与权限'),
            array('<code>http</code>', '除 401 / 403 外的非成功 HTTP 响应', '检查 status、body 与接口参数'),
            array('<code>network</code>', '连接或响应读取失败', '检查网络与代理；重试前确认操作是否可重复'),
            array('<code>aborted</code>', '主动取消或超时', '按应用的取消或超时流程处理'),
            array('<code>invalid-input</code>', '无法构造请求、无效路径 ID、上传格式或配置错误', '修正调用参数'),
            array('<code>invalid-response</code>', '错误媒体类型、非法 JSON / SSE 或缺少结束标记', '核对 API 版本与服务端响应'),
        )) . "\n</section>\n";

        $body .= "<section id=\"zentao\">\n<h2>禅道集成</h2>\n<ul>\n";
        $body .= '<li><code>zaiSdk::fromSetting($setting, $userID, $admin, $options)</code> 自动按 <code>apiKey</code> 选择协议并创建 Token Provider。</li>' . "\n";
        $body .= "<li>选档纯本地完成，构造客户端不会请求版本接口或模型列表。</li>\n";
        $body .= "<li>2.0 模型保留 <code>model_id</code>，同时附加兼容字段 <code>id = model_id</code>，现有工作流模型下拉可直接使用。</li>\n";
        $body .= "<li>请求日志通过 <code>logger</code> 或 <code>logFile</code> 注入，请求头中的令牌只保留认证类型和前缀。</li>\n";
        $body .= "</ul>\n</section>\n";
        return $this->page('guide', '使用指南 · 禅道 ZAI PHP SDK', $body);
    }

    /**
     * @access private
     * @return string
     */
    private function renderApi(): string
    {
        $body = $this->hero('接口参考', '238 个 SDK 方法。每个接口包含调用签名、PHP 示例、路径/查询参数、请求体、返回结构与字段约束。');
        $body .= '<p class="note">2.0 模型保留 <code>model_id</code> 并附加兼容字段 <code>id=model_id</code>。响应归一化按各协议自己的 OpenAPI 表处理。1.3 的 <code>all</code> 查询参数由服务端实现；2.0 不发送该参数。</p>';
        foreach(array('1.3', '2.0') as $profile)
        {
            $state = $this->profiles[$profile];
            $methodCount = 0;
            foreach($state['methods'] as $methods) $methodCount += count($methods);
            $profileLabel = $profile === '1.3' ? 'ZAI 1.3.x' : 'ZAI 2.0.0';
            $body .= '<section class="profile" data-profile="' . $profile . '" id="profile-' . $profile . '">';
            $body .= '<div class="profile-heading"><h2>' . $profileLabel . ' · ' . $methodCount . ' 个方法</h2><p class="muted">' . $this->pageFooter($profile) . '</p></div>';
            $body .= '<section id="' . $this->anchor($profile . '-api-index') . '"><h3>资源索引</h3><ul class="resource-index">';
            foreach($state['methods'] as $group => $methods)
            {
                if(!$methods) continue;
                $body .= '<li data-resource="' . $this->escape($group) . '" data-profile="' . $profile . '"><a href="#' . $this->anchor($profile . '-' . $group) . '">' . $this->escape(self::TITLES[$group] ?? $group) . '</a> <span class="muted"><code>' . $this->escape($group) . '</code> · ' . count($methods) . ' 个方法</span></li>';
            }
            $body .= '</ul></section>';
            foreach($state['methods'] as $group => $methods)
            {
                if(!$methods) continue;
                $id = $this->anchor($profile . '-' . $group);
                $body .= '<section class="resource" data-resource="' . $this->escape($group) . '" data-profile="' . $profile . '" id="' . $id . '">';
                $body .= '<h2>' . $this->escape(self::TITLES[$group] ?? $group) . ' <span class="muted"><code>' . $this->escape($group) . '</code> · ' . count($methods) . ' 个方法</span></h2>';
                foreach($methods as $method)
                {
                    $body .= $this->renderMethodDoc($profile, $method);
                }
                $body .= "</section>\n";
            }
            $body .= '</section>';
        }
        return $this->page('api', '接口参考 · 禅道 ZAI PHP SDK', $body);
    }

    /**
     * @param string $profile
     * @param array  $meta
     * @access private
     * @return string
     */
    private function renderMethodDoc(string $profile, array $meta): string
    {
        $label  = $meta['group'] . '.' . $meta['name'];
        $anchor = $this->anchor($profile . '-' . $label);
        list($title, $description) = $this->methodCopy($profile, $meta);
        $search = $label . ' ' . $meta['summary'] . ' ' . $meta['description'] . ' ' . $meta['http'] . ' ' . $meta['path'];
        $search .= ' ' . json_encode($meta['bodySchema'], JSON_UNESCAPED_UNICODE) . ' ' . json_encode($meta['responseSchema'], JSON_UNESCAPED_UNICODE);

        $out  = '<article class="method" data-http="' . strtolower($meta['http']) . '" data-profile="' . $profile . '" id="' . $anchor . '" data-search="' . $this->escape($search) . '">' . "\n";
        $out .= '<h3><span class="badge http-' . strtolower($meta['http']) . '">' . $meta['http'] . '</span> ' . $this->escape($title) . '<a class="anchor" href="#' . $anchor . '" title="该接口的锚点链接">#</a></h3>' . "\n";
        $out .= '<p class="method-name"><code>' . $this->escape($label) . '</code> <span class="muted">认证：' . $this->escape($meta['auth']) . '</span></p>' . "\n";
        $out .= '<p class="endpoint"><code>' . $this->escape($meta['http'] . ' ' . $meta['path']) . '</code> <span class="muted">→ ' . $this->escape($meta['successCode']) . '</span></p>' . "\n";
        $out .= '<p class="method-description">' . $this->escape($description) . "</p>\n";

        if($meta['group'] === 'models' && $meta['name'] === 'list' && $profile === '1.3')
        {
            $out .= '<p class="note">1.3 的 <code>all</code> 查询参数支持 <code>"true"</code> / <code>"1"</code>；响应可能是裸数组，SDK 统一为 <code>{models:[...]}</code>。</p>' . "\n";
        }
        if($meta['group'] === 'settings.models' && $meta['name'] === 'list' && $profile === '2.0')
        {
            $out .= '<p class="note">默认使用 <code>ek-</code> 查询应用可用目录；传 <code>array("tokenType" =&gt; "admin")</code> 查询应用自有管理目录。模型保留 <code>model_id</code> 并提供兼容字段 <code>id</code>。</p>' . "\n";
        }

        $out .= '<h4>调用签名</h4>' . "\n" . $this->code('php', $this->signatureFor($profile, $meta), true) . "\n";
        $out .= '<h4>调用示例</h4>' . "\n" . $this->code('php', $this->exampleFor($profile, $meta)) . "\n";

        if($meta['pathParams'])
        {
            $rows = array();
            foreach($meta['pathParams'] as $param)
            {
                $rows[] = array(
                    '<code>' . $this->escape($param['name']) . '</code>',
                    $this->escape($this->typeLabel($profile, $param['schema'] ?? array())),
                    '必填',
                    $this->escape((string)($param['schema']['description'] ?? '')),
                );
            }
            $out .= '<h4>路径参数</h4>' . "\n" . $this->table(array('名称', '类型', '必填', '说明'), $rows) . "\n";
        }
        if($meta['queryParams'])
        {
            $rows = array();
            foreach($meta['queryParams'] as $param)
            {
                $rows[] = array(
                    '<code>' . $this->escape($param['name']) . '</code>',
                    $this->escape($this->typeLabel($profile, $param['schema'] ?? array())),
                    !empty($param['required']) ? '必填' : '可选',
                    $this->escape((string)($param['schema']['description'] ?? '')),
                );
            }
            $out .= '<h4>查询参数</h4>' . "\n" . $this->table(array('名称', '类型', '必填', '说明'), $rows) . "\n";
        }
        if(!empty($meta['bodySchema']) || $meta['kind'] === 'binary-upload')
        {
            $out .= '<h4>请求体</h4>' . "\n";
            if($meta['kind'] === 'binary-upload')
            {
                $out .= '<p><code>application/octet-stream</code>：PHP SDK 接受 <code>array("content" =&gt; $binary)</code>，原始内容作为请求体发送。</p>' . "\n";
            }
            else
            {
                $out .= $this->fieldsHtml($profile, $meta['bodySchema'], 0) . "\n";
            }
            if($meta['kind'] === 'upload') $out .= '<p class="muted">上传字段可传本地路径、<code>CURLFile</code>，或 <code>array("content" =&gt; string, "filename" =&gt; string)</code>。</p>' . "\n";
        }
        if(!empty($meta['responseSchema']))
        {
            $out .= '<h4>返回结构（' . $this->escape($meta['successCode']) . '）</h4>' . "\n" . $this->fieldsHtml($profile, $meta['responseSchema'], 0) . "\n";
        }
        elseif($meta['kind'] === 'stream')
        {
            $out .= '<h4>返回结构</h4><p>SSE 事件流：<code>data</code> 事件与可选的 <code>done</code> 事件。</p>' . "\n";
        }
        elseif($meta['kind'] === 'download')
        {
            $out .= '<h4>返回结构</h4><p>二进制内容（<code>application/octet-stream</code>），以字符串返回。</p>' . "\n";
        }
        else
        {
            $out .= '<h4>返回结构</h4><p>空响应或规范未声明 JSON 结构；SDK 返回空数组。</p>' . "\n";
        }

        $out .= "</article>\n";
        return $out;
    }

    /**
     * 取接口中文标题与说明。
     *
     * @param  string $profile
     * @param  array  $meta
     * @access private
     * @return array
     */
    private function methodCopy(string $profile, array $meta): array
    {
        $label = $meta['group'] . '.' . $meta['name'];
        $title = self::V20_METHOD_TITLES[$label] ?? '';

        if($profile === '1.3')
        {
            $aliases = array(
                'models.list' => '列出模型',
                'executor.getPublicKey' => '获取当前用户公钥',
                'executor.rotatePublicKey' => '轮换当前用户公钥',
                'executor.getAgentsMarkdown' => '读取工作区 AGENTS.md',
                'executor.updateAgentsMarkdown' => '更新工作区 AGENTS.md',
            );
            if(isset($aliases[$label]))
            {
                $title = $aliases[$label];
            }
            elseif($title === '')
            {
                $aliasGroup = $meta['group'];
                if($aliasGroup === 'workspaces') $aliasGroup = 'coding.workspaces';
                if($aliasGroup === 'repositories') $aliasGroup = 'coding.repositories';
                $title = self::V20_METHOD_TITLES[$aliasGroup . '.' . $meta['name']] ?? '';
            }
        }

        if($title === '') $title = (self::TITLES[$meta['group']] ?? $meta['group']) . '：' . $meta['name'];
        return array($title, $this->methodDescription($meta, $title));
    }

    /**
     * 生成中文接口说明。标题来自参考 SDK，说明按接口动作补齐调用语义。
     *
     * @param  array  $meta
     * @param  string $title
     * @access private
     * @return string
     */
    private function methodDescription(array $meta, string $title): string
    {
        $name = strtolower($meta['name']);
        if($meta['kind'] === 'stream')
        {
            $ending = $meta['requireDone'] ? '服务端发送 [DONE] 后结束' : '允许服务端正常关闭连接';
            return $title . '。接口通过 SSE 持续返回事件，' . $ending . '；SDK 保留事件 id、event、rawData 和解析后的 data。';
        }
        if($meta['kind'] === 'download') return $title . '。接口返回二进制内容；SDK 不解析响应体，直接返回字符串。';
        if($meta['kind'] === 'upload') return $title . '。接口使用 multipart/form-data 上传文件，并返回服务端处理结果。';
        if($meta['kind'] === 'binary-upload') return $title . '。接口以 application/octet-stream 发送原始内容，文件名等元数据通过查询参数传递。';
        if(strpos($name, 'list') === 0) return $title . '。接口返回资源列表，可通过查询参数筛选或分页。';
        if(strpos($name, 'get') === 0 || strpos($name, 'read') === 0) return $title . '。接口按资源标识读取单个对象或文件内容。';
        if(strpos($name, 'create') === 0) return $title . '。接口创建新资源并返回服务端生成的对象或标识。';
        if(strpos($name, 'update') === 0) return $title . '。接口更新指定资源；只需提交需要修改的字段。';
        if(strpos($name, 'delete') === 0 || strpos($name, 'archive') === 0 || strpos($name, 'unmount') === 0) return $title . '。接口删除、归档或解除指定资源，并返回操作结果。';
        if(strpos($name, 'generate') === 0) return $title . '。接口调用模型生成结果并保存到对应资源。';
        if(strpos($name, 'search') === 0 || strpos($name, 'match') === 0) return $title . '。接口按查询条件检索并返回命中结果。';
        if(strpos($name, 'resolve') === 0) return $title . '。接口提交处理结果，继续推进对应的异步流程。';
        if(strpos($name, 'ensure') === 0) return $title . '。接口检查目标资源状态，并在需要时创建或恢复实例。';
        if(strpos($name, 'start') === 0) return $title . '。接口启动异步任务并返回任务对象或控制结果。';
        if(strpos($name, 'send') === 0) return $title . '。接口发送消息并同步返回模型响应。';
        return $title . '。接口执行对应业务操作，完整请求参数与响应字段见下方。';
    }

    /**
     * 生成调用签名。
     *
     * @param  string $profile
     * @param  array  $meta
     * @access private
     * @return string
     */
    private function signatureFor(string $profile, array $meta): string
    {
        $params = array();
        foreach($meta['pathParams'] as $param) $params[] = 'string $' . $this->parameterName($param['name'])[0];
        if($meta['queryParams']) $params[] = 'array $query = array()';
        if((!empty($meta['bodySchema']) || $meta['kind'] === 'binary-upload') && $meta['kind'] !== 'download') $params[] = 'array $body = array()';
        $params[] = 'array $options = array()';

        $return = $meta['kind'] === 'stream' ? 'Generator' : ($meta['kind'] === 'download' ? 'string' : 'array');
        return '$client->' . str_replace('.', '->', $meta['group']) . '->' . $meta['name'] . '(' . implode(', ', $params) . '): ' . $return;
    }

    /**
     * 生成调用示例。
     *
     * @param  string $profile
     * @param  array  $meta
     * @access private
     * @return string
     */
    private function exampleFor(string $profile, array $meta): string
    {
        $args = array();
        foreach($meta['pathParams'] as $param)
        {
            $name   = $param['name'];
            $args[] = "'" . ($name === 'version' ? 'v1' : 'your-' . str_replace('_', '-', $name)) . "'";
        }
        if($meta['queryParams'])
        {
            $query = array();
            foreach(array_slice($meta['queryParams'], 0, 3) as $param) $query[$param['name']] = $this->sampleValue($profile, $param['schema'] ?? array());
            $args[] = $this->phpArray($query, 1);
        }
        $hasBody = (!empty($meta['bodySchema']) || $meta['kind'] === 'binary-upload') && $meta['kind'] !== 'download';
        if($hasBody)
        {
            if($meta['kind'] === 'binary-upload')
            {
                $args[] = "array(\n    'content' => \$binary,\n)";
            }
            elseif($meta['kind'] === 'upload')
            {
                $sample = $this->sampleBody($profile, $meta['bodySchema']);
                if(isset($sample['file'])) $sample['file'] = '@php:array(\'filename\' => \'report.txt\', \'content\' => $binary)';
                elseif(isset($sample['bundle'])) $sample['bundle'] = '@php:array(\'filename\' => \'skill.zip\', \'content\' => $binary)';
                else $sample['file'] = '@php:array(\'filename\' => \'report.txt\', \'content\' => $binary)';
                $args[] = $this->phpArrayMixed($sample, 1);
            }
            else
            {
                $args[] = $this->phpArray($this->sampleBody($profile, $meta['bodySchema']), 1);
            }
        }
        $args[] = 'array()';

        $call = '$client->' . str_replace('.', '->', $meta['group']) . '->' . $meta['name'] . '(' . implode(', ', $args) . ');';
        if($meta['kind'] === 'stream')
        {
            $ending = $meta['requireDone'] ? "if(\$event['type'] === 'done') break" : "/* Coding 流允许正常 EOF */";
            $call = "foreach(" . rtrim($call, ';') . " as \$event)\n{\n    $ending;\n}";
        }
        if($meta['kind'] === 'download') $call = '$binary = ' . $call;
        return $call;
    }

    /**
     * 构造请求体示例。
     *
     * @param  string $profile
     * @param  array  $schema
     * @access private
     * @return array
     */
    private function sampleBody(string $profile, array $schema): array
    {
        $schema = $this->effectiveSchema($schema, $this->profiles[$profile]['spec']);
        $props  = $schema['properties'] ?? array();
        if(!$props && ($schema['type'] ?? '') === 'array') $props = $schema['items']['properties'] ?? array();

        $sample = array();
        $count  = 0;
        foreach($props as $name => $prop)
        {
            if($count++ >= 5) break;
            $sample[$name] = $this->sampleValue($profile, $prop);
        }
        return $sample;
    }

    /**
     * 依据 schema 生成示例值。
     *
     * @param  string $profile
     * @param  array  $schema
     * @access private
     * @return mixed
     */
    private function sampleValue(string $profile, array $schema)
    {
        $schema = $this->effectiveSchema($schema, $this->profiles[$profile]['spec']);
        if(isset($schema['enum']) && $schema['enum']) return $schema['enum'][0];
        if(isset($schema['example'])) return $schema['example'];
        $type = $schema['type'] ?? (isset($schema['properties']) ? 'object' : 'string');
        if(is_array($type)) $type = $type[0];
        if($type === 'boolean') return true;
        if($type === 'integer' || $type === 'number') return 1;
        if($type === 'array') return array($this->sampleValue($profile, $schema['items'] ?? array()));
        if($type === 'object') return $this->sampleBody($profile, $schema);
        return 'string';
    }

    /**
     * 将示例数组渲染为 PHP 字面量。
     *
     * @param  array $data
     * @param  int   $depth
     * @access private
     * @return string
     */
    private function phpArray(array $data, int $depth = 0): string
    {
        if(!$data) return 'array()';
        $pad = str_repeat('    ', $depth + 1);
        $out = "array(\n";
        foreach($data as $key => $value)
        {
            $out .= $pad . "'" . $this->escapeForCode((string)$key) . "' => ";
            if(is_array($value)) $out .= str_replace("\n", "\n" . $pad, $this->phpArray($value, $depth + 1));
            elseif(is_bool($value)) $out .= $value ? 'true' : 'false';
            elseif(is_int($value)) $out .= (string)$value;
            elseif($value === null) $out .= 'null';
            else $out .= (string)json_encode((string)$value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $out .= ",\n";
        }
        return $out . str_repeat('    ', $depth) . ')';
    }

    /**
     * 示例数组允许预渲染 PHP 表达式。
     *
     * @param  array $data
     * @param  int   $depth
     * @access private
     * @return string
     */
    private function phpArrayMixed(array $data, int $depth = 0): string
    {
        if(!$data) return 'array()';
        $pad = str_repeat('    ', $depth + 1);
        $out = "array(\n";
        foreach($data as $key => $value)
        {
            $out .= $pad . "'" . $this->escapeForCode((string)$key) . "' => ";
            if(is_array($value)) $out .= str_replace("\n", "\n" . $pad, $this->phpArrayMixed($value, $depth + 1));
            elseif(is_string($value) && strpos($value, '@php:') === 0) $out .= substr($value, 5);
            elseif(is_bool($value)) $out .= $value ? 'true' : 'false';
            elseif(is_int($value)) $out .= (string)$value;
            elseif($value === null) $out .= 'null';
            else $out .= (string)json_encode((string)$value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $out .= ",\n";
        }
        return $out . str_repeat('    ', $depth) . ')';
    }

    /**
     * 递归渲染字段表。
     *
     * @param  string $profile
     * @param  array  $schema
     * @param  int    $depth
     * @access private
     * @return string
     */
    private function fieldsHtml(string $profile, array $schema, int $depth): string
    {
        $schema = $this->effectiveSchema($schema, $this->profiles[$profile]['spec']);
        $props  = $schema['properties'] ?? array();
        if(!$props && ($schema['type'] ?? '') === 'array') return $this->fieldsHtml($profile, $schema['items'] ?? array(), $depth);
        if(!$props) return '<p class="muted">' . $this->escape($this->typeLabel($profile, $schema)) . '</p>';
        if($depth >= 4) return '<p class="muted">嵌套层级已截断，完整定义见规范。</p>';

        $required = array_flip($schema['required'] ?? array());
        $rows     = array();
        foreach($props as $name => $prop)
        {
            $prop  = $this->effectiveSchema($prop, $this->profiles[$profile]['spec']);
            $rows[] = array(
                '<code>' . $this->escape((string)$name) . '</code>',
                $this->escape($this->typeLabel($profile, $prop)),
                isset($required[$name]) ? '必填' : '可选',
                nl2br($this->escape((string)($prop['description'] ?? ''))),
                $this->nestedFieldHtml($profile, $prop, $depth),
            );
        }
        return $this->table(array('字段', '类型', '必填', '说明', '嵌套'), $rows);
    }

    /**
     * 嵌套字段折叠内容。
     *
     * @param  string $profile
     * @param  array  $schema
     * @param  int    $depth
     * @access private
     * @return string
     */
    private function nestedFieldHtml(string $profile, array $schema, int $depth): string
    {
        $schema = $this->effectiveSchema($schema, $this->profiles[$profile]['spec']);
        $type   = $schema['type'] ?? '';
        if($type === 'array')
        {
            $items = $this->effectiveSchema($schema['items'] ?? array(), $this->profiles[$profile]['spec']);
            if(empty($items['properties'])) return '<span class="muted">—</span>';
            return '<details><summary>展开</summary>' . $this->fieldsHtml($profile, $items, $depth + 1) . '</details>';
        }
        if($type === 'object' && !empty($schema['properties']))
        {
            return '<details><summary>展开</summary>' . $this->fieldsHtml($profile, $schema, $depth + 1) . '</details>';
        }
        return '<span class="muted">—</span>';
    }

    /**
     * 类型标签。
     *
     * @param  string $profile
     * @param  array  $schema
     * @access private
     * @return string
     */
    private function typeLabel(string $profile, array $schema): string
    {
        $schema = $this->effectiveSchema($schema, $this->profiles[$profile]['spec']);
        if(!empty($schema['enum'])) return implode(' | ', array_map(function($value): string { return '"' . $value . '"'; }, $schema['enum']));
        $type = $schema['type'] ?? '';
        if(is_array($type)) $type = implode(' | ', $type);
        if($type === 'array')
        {
            $items = $this->effectiveSchema($schema['items'] ?? array(), $this->profiles[$profile]['spec']);
            return $this->typeLabel($profile, $items) . '[]';
        }
        if($type === '' && !empty($schema['properties'])) $type = 'object';
        $extra = array();
        if(isset($schema['default'])) $extra[] = '默认 ' . json_encode($schema['default'], JSON_UNESCAPED_UNICODE);
        if(isset($schema['minimum'])) $extra[] = '≥ ' . $schema['minimum'];
        if(isset($schema['maximum'])) $extra[] = '≤ ' . $schema['maximum'];
        if(isset($schema['minLength'])) $extra[] = '最小长度 ' . $schema['minLength'];
        if(isset($schema['maxLength'])) $extra[] = '最大长度 ' . $schema['maxLength'];
        return ($type === '' ? 'mixed' : $type) . ($extra ? '（' . implode('，', $extra) . '）' : '');
    }

    /**
     * @param string $current
     * @param string $title
     * @param string $body
     * @access private
     * @return string
     */
    private function page(string $current, string $title, string $body): string
    {
        $nav = '';
        foreach(array('index' => '概览', 'guide' => '使用指南', 'api' => '接口参考') as $file => $label)
        {
            $active = $file === $current ? ' class="active"' : '';
            $nav .= '<a href="' . $file . '.html"' . $active . '>' . $label . '</a>' . "\n";
        }
        $footer = '本页由 <code>misc/zai_sdk.php</code> 生成 · 1.3：' . $this->pageFooter('1.3') . ' · 2.0：' . $this->pageFooter('2.0');
        return '<!doctype html>' . "\n<html lang=\"zh-cn\">\n<head>\n<meta charset=\"utf-8\">\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n"
             . '<title>' . $this->escape($title) . '</title><meta name="color-scheme" content="light dark">'
             . '<script>/* 在样式表之前恢复主题，避免深色主题切换页面时闪浅色。 */(function(){try{var t=localStorage.getItem("zai-doc-theme");var d=document.documentElement;if(t==="dark"||t==="light")d.setAttribute("data-theme",t);d.style.backgroundColor=d.getAttribute("data-theme")==="dark"?"#0f1116":"#ffffff";}catch(e){}})();</script>'
             . '<link rel="stylesheet" href="assets/style.css"></head><body>'
             . '<header class="topbar"><div class="brand"><a href="index.html">禅道 ZAI PHP SDK</a> <span class="ver">1.3 / 2.0</span></div>'
             . '<nav class="pages">' . $nav . '</nav><div class="tools"><div class="search-box"><input id="search" type="search" placeholder="搜索资源、方法或字段…" autocomplete="off"><div id="search-results" class="search-results" hidden></div></div>'
             . '<select id="profile" title="切换协议"><option value="all">全部协议</option><option value="1.3">ZAI 1.3.x</option><option value="2.0">ZAI 2.0.0</option></select>'
             . '<button id="theme" type="button" title="切换主题">◐</button></div></header>'
             . '<div class="layout">' . $this->sidebar($current) . '<main id="content">' . $body . '</main></div>'
             . '<footer class="pagefooter">' . $footer . '</footer><script src="assets/app.js"></script></body></html>' . "\n";
    }

    /**
     * 侧边导航。
     *
     * @param  string $current
     * @access private
     * @return string
     */
    private function sidebar(string $current = ''): string
    {
        $out  = '<details class="sidebar" id="doc-nav" open><summary>目录与资源</summary><div class="sidebar-body">';
        $out .= '<div class="group"><div class="group-title">页面</div>';
        foreach(array('index' => '概览与快速开始', 'guide' => '使用指南', 'api' => '接口参考') as $file => $label)
        {
            $active = $file === $current ? ' class="active"' : '';
            $out .= '<a href="' . $file . '.html"' . $active . '>' . $label . '</a>';
        }
        $out .= '</div>';
        foreach(array('1.3' => 'ZAI 1.3.x', '2.0' => 'ZAI 2.0.0') as $profile => $label)
        {
            $out .= '<div class="group" data-profile="' . $profile . '"><div class="group-title">' . $label . '</div>';
            foreach($this->profiles[$profile]['methods'] as $group => $methods)
            {
                if(!$methods) continue;
                $out .= '<a href="api.html#' . $this->anchor($profile . '-' . $group) . '" data-profile="' . $profile . '" data-resource="' . $this->escape($group) . '">'
                      . '<span class="label">' . $this->escape(self::TITLES[$group] ?? $group) . '</span><span class="count">' . count($methods) . '</span></a>';
            }
            $out .= '</div>';
        }
        return $out . '</div></details>';
    }

    /**
     * 页面标题区。
     *
     * @param  string $title
     * @param  string $desc
     * @access private
     * @return string
     */
    private function hero(string $title, string $desc): string
    {
        return '<section class="hero"><h1>' . $this->escape($title) . '</h1><p>' . $desc . '</p></section>' . "\n";
    }

    /**
     * 代码块。
     *
     * @param  string $lang
     * @param  string $code
     * @param  bool   $inline
     * @access private
     * @return string
     */
    private function code(string $lang, string $code, bool $inline = false): string
    {
        $class = $inline ? ' class="inline"' : '';
        return '<pre' . $class . ' data-lang="' . $lang . '"><code>' . $this->escape($code) . '</code></pre>';
    }

    /**
     * 表格。
     *
     * @param  array $headers
     * @param  array $rows
     * @access private
     * @return string
     */
    private function table(array $headers, array $rows): string
    {
        if(!$rows) return '';
        $out = '<div class="table-wrap"><table class="fields"><thead><tr>';
        foreach($headers as $header) $out .= '<th>' . $header . '</th>';
        $out .= '</tr></thead><tbody>';
        foreach($rows as $row)
        {
            $out .= '<tr>';
            foreach($headers as $index => $header) $out .= '<td>' . ($row[$index] ?? '') . '</td>';
            $out .= '</tr>';
        }
        return $out . '</tbody></table></div>';
    }

    /**
     * @access private
     * @return string
     */
    private function renderJs(): string
    {
        $index = array();
        foreach(array('1.3', '2.0') as $profile)
        {
            foreach($this->profiles[$profile]['methods'] as $group => $methods)
            {
                foreach($methods as $meta)
                {
                    $label = $group . '.' . $meta['name'];
                    $index[] = array(
                        's' => $meta['summary'],
                        'm' => $label,
                        'h' => $meta['http'],
                        'p' => $meta['path'],
                        'v' => $profile,
                        'u' => 'api.html#' . $this->anchor($profile . '-' . $label),
                        'k' => strtolower($label . ' ' . $meta['summary'] . ' ' . $meta['description'] . ' ' . $meta['http'] . ' ' . $meta['path'] . ' ' . json_encode($meta['bodySchema'], JSON_UNESCAPED_UNICODE) . ' ' . json_encode($meta['responseSchema'], JSON_UNESCAPED_UNICODE)),
                    );
                }
            }
        }
        $json = json_encode($index, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return str_replace('__ZAI_DOC_INDEX__', $json, <<<'JS'
/* 禅道 ZAI PHP SDK 文档站脚本（生成物，请勿手工修改）。 */
var ZAI_DOC_INDEX = __ZAI_DOC_INDEX__;
(function(){
  var root = document.documentElement;
  var search = document.getElementById('search');
  var results = document.getElementById('search-results');
  var profileSelect = document.getElementById('profile');
  var themeBtn = document.getElementById('theme');

  var stored = null;
  try { stored = localStorage.getItem('zai-doc-theme'); } catch (e) { stored = null; }
  if (stored === 'dark' || stored === 'light') root.setAttribute('data-theme', stored);

  if (themeBtn) themeBtn.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('zai-doc-theme', next); } catch (e) {}
  });

  var nav = document.getElementById('doc-nav');
  if (nav && window.innerWidth <= 900) nav.removeAttribute('open');

  function escapeHtml(text) {
    return String(text).replace(/[&<>"]/g, function (character) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[character];
    });
  }

  function highlightPhp() {
    var TOKEN = /(\/\*[\s\S]*?\*\/|\/\/[^\n]*|#[^\n]*)|('(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*")|(\$[A-Za-z_]\w*)|(\b\d+(?:\.\d+)?\b)|(\b(?:require_once|include_once|function|return|foreach|instanceof|elseif|continue|else|if|as|array|new|class|public|private|protected|static|null|true|false|break|echo|use|try|catch|finally|throw|const|global|require|include)\b)|([A-Za-z_]\w*(?=\s*\())|(->|=>|::|[{}()\[\];,.:=+\-*\/<>!&|?@])/g;
    var TYPES = ['comment', 'string', 'var', 'number', 'keyword', 'func', 'punct'];
    var blocks = document.querySelectorAll('pre[data-lang="php"] > code');
    for (var i = 0; i < blocks.length; i++) {
      var source = blocks[i].textContent;
      var html = '';
      var last = 0;
      var match;
      TOKEN.lastIndex = 0;
      while ((match = TOKEN.exec(source)) !== null) {
        html += escapeHtml(source.slice(last, match.index));
        var type = 'punct';
        for (var g = 1; g < match.length; g++) { if (match[g] !== undefined) { type = TYPES[g - 1]; break; } }
        html += '<span class="tok-' + type + '">' + escapeHtml(match[0]) + '</span>';
        last = match.index + match[0].length;
      }
      html += escapeHtml(source.slice(last));
      blocks[i].innerHTML = html;
    }
  }
  highlightPhp();

  var onApiPage = /api\.html$/.test(window.location.pathname);
  function activeProfile() { return profileSelect ? profileSelect.value : 'all'; }
  function normalize(text) { return (text || '').toLowerCase(); }
  function termsOf(keyword) { return normalize(keyword).split(/\s+/).filter(function (term) { return term !== ''; }); }
  function matchTerms(haystack, terms) {
    for (var i = 0; i < terms.length; i++) { if (haystack.indexOf(terms[i]) === -1) return false; }
    return true;
  }
  function profileMatches(node, profile) { return profile === 'all' || node.getAttribute('data-profile') === profile; }

  function filterApi(terms) {
    var cards = document.querySelectorAll('article.method');
    var profile = activeProfile();
    var hits = 0;
    for (var i = 0; i < cards.length; i++) {
      var matchedProfile = profileMatches(cards[i], profile);
      var matchedSearch = terms.length === 0 || matchTerms(normalize(cards[i].getAttribute('data-search') + ' ' + cards[i].textContent), terms);
      var visible = matchedProfile && matchedSearch;
      cards[i].classList.toggle('hidden', !visible);
      if (visible && matchedSearch) hits++;
    }

    var sections = document.querySelectorAll('section.resource');
    var sectionHits = {};
    for (var s = 0; s < sections.length; s++) {
      var visibleMethods = sections[s].querySelectorAll('article.method:not(.hidden)').length;
      var sectionVisible = profileMatches(sections[s], profile) && visibleMethods > 0;
      sections[s].classList.toggle('hidden', !sectionVisible);
      if (sectionVisible) sectionHits[sections[s].getAttribute('data-profile') + ':' + sections[s].getAttribute('data-resource')] = true;
    }

    var profileSections = document.querySelectorAll('section.profile');
    for (var p = 0; p < profileSections.length; p++) {
      profileSections[p].classList.toggle('hidden', !profileMatches(profileSections[p], profile));
    }

    var resources = document.querySelectorAll('[data-resource]');
    for (var r = 0; r < resources.length; r++) {
      var key = resources[r].getAttribute('data-resource');
      var ownProfile = resources[r].getAttribute('data-profile');
      var href = resources[r].getAttribute('href') || '';
      var hash = href.indexOf('#') === -1 ? '' : href.slice(href.indexOf('#') + 1);
      var section = document.getElementById(hash);
      var resourceKey = (section ? section.getAttribute('data-profile') : ownProfile) + ':' + key;
      var keep = (ownProfile === null || ownProfile === profile || profile === 'all') && (terms.length === 0 || !!sectionHits[resourceKey]);
      resources[r].classList.toggle('hidden', !keep);
    }
    return hits;
  }

  function filterNavOnly(terms, matches) {
    var profile = activeProfile();
    var hit = {};
    for (var i = 0; i < matches.length; i++) hit[matches[i].v + ':' + matches[i].m.split('->')[0]] = true;
    var resources = document.querySelectorAll('[data-resource]');
    for (var r = 0; r < resources.length; r++) {
      var ownProfile = resources[r].getAttribute('data-profile');
      var key = resources[r].getAttribute('data-resource');
      var resourceKey = (ownProfile || '') + ':' + key;
      var keep = (ownProfile === null || ownProfile === profile || profile === 'all') && (terms.length === 0 || !!hit[resourceKey]);
      resources[r].classList.toggle('hidden', !keep);
    }
    var groups = document.querySelectorAll('.sidebar .group[data-profile]');
    for (var g = 0; g < groups.length; g++) groups[g].classList.toggle('hidden', !profileMatches(groups[g], profile));
  }

  function searchIndex(terms) {
    var profile = activeProfile();
    var matches = [];
    for (var i = 0; i < ZAI_DOC_INDEX.length; i++) {
      var item = ZAI_DOC_INDEX[i];
      if ((profile === 'all' || item.v === profile) && matchTerms(normalize(item.k), terms)) matches.push(item);
    }
    return matches;
  }

  function renderResults(keyword, matches) {
    if (!results) return;
    results.innerHTML = '';
    if (!keyword) { results.hidden = true; return; }
    if (!matches.length) {
      results.innerHTML = '<div class="search-empty">没有匹配的方法</div>';
      results.hidden = false;
      return;
    }
    var shown = matches.slice(0, 10);
    for (var i = 0; i < shown.length; i++) {
      var item = shown[i];
      var link = document.createElement('a');
      link.href = item.u;
      link.innerHTML = '<span class="badge http-' + normalize(item.h) + '">' + escapeHtml(item.h) + '</span> '
        + escapeHtml(item.s) + ' <span class="muted">' + item.v + ' · ' + escapeHtml(item.m) + ' · ' + escapeHtml(item.p) + '</span>';
      results.appendChild(link);
    }
    var status = document.createElement('div');
    status.className = 'search-empty';
    status.textContent = '命中 ' + matches.length + ' 个方法' + (onApiPage ? '，本页已过滤' : '') + '；按 Enter 打开第一个';
    if (matches.length > shown.length) status.textContent += '（仅列出前 10 条）';
    results.appendChild(status);
    results.hidden = false;
  }

  function apply() {
    var keyword = search ? search.value.trim() : '';
    var terms = termsOf(keyword);
    var matches = terms.length ? searchIndex(terms) : [];
    if (onApiPage) filterApi(terms);
    filterNavOnly(terms, matches);
    renderResults(keyword, matches);
  }

  if (profileSelect) profileSelect.onchange = apply;
  if (search) search.addEventListener('input', apply);
  if (search) search.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { search.value = ''; apply(); search.blur(); return; }
    if (event.key !== 'Enter') return;
    var firstLink = results && results.querySelector('a');
    if (firstLink) { event.preventDefault(); window.location.href = firstLink.getAttribute('href'); }
  });
  document.addEventListener('click', function (event) {
    if (!results || results.hidden) return;
    if (search.contains(event.target) || results.contains(event.target)) return;
    results.hidden = true;
  });
  apply();
})();
JS
        );
    }

    /**
     * @access private
     * @return string
     */
    private function renderCss(): string
    {
        return <<<'CSS'
/* 禅道 ZAI PHP SDK 文档站样式（生成物，请勿手工修改） */
:root {
  color-scheme: light dark;
  --bg: #ffffff; --fg: #1f2328; --muted: #68707d; --line: #e4e7ec; --line-strong: #d3d8e0;
  --panel: #f7f8fa; --panel-strong: #eef1f5; --code-bg: #ffffff; --accent: #2563eb; --accent-soft: #e8f0fe;
  --content-max: 1080px; --nav-w: 272px; --shadow: 0 10px 30px rgba(16, 24, 40, .08); --method-color: var(--accent);
  --tok-comment: #6b7280; --tok-string: #0a7f4b; --tok-var: #8250df; --tok-keyword: #cf222e; --tok-number: #0550ae; --tok-func: #6639ba; --tok-punct: #4b5563;
}
html[data-theme="dark"] {
  --bg: #0f1116; --fg: #e6e6e6; --muted: #98a2b3; --line: #262b36; --line-strong: #333a48;
  --panel: #151922; --panel-strong: #1b2130; --code-bg: #0b0e14; --accent: #7aa2ff; --accent-soft: #1b2433;
  --shadow: 0 8px 24px rgba(0, 0, 0, .5);
  --tok-comment: #8b949e; --tok-string: #7ee787; --tok-var: #d2a8ff; --tok-keyword: #ff7b72; --tok-number: #79c0ff; --tok-func: #d2a8ff; --tok-punct: #c9d1d9;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: linear-gradient(180deg, color-mix(in srgb, var(--panel) 45%, var(--bg)) 0, var(--bg) 430px); color: var(--fg); font: 15px/1.68 -apple-system, "Segoe UI", "PingFang SC", "Microsoft YaHei", sans-serif; }
a { color: var(--accent); text-decoration: none; }
a:hover { text-decoration: underline; }
code { background: var(--code-bg); border: 1px solid var(--line); border-radius: 4px; padding: 1px 4px; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: 13px; }
pre { position: relative; background: var(--code-bg); border: 1px solid var(--line-strong); border-radius: 8px; padding: 12px 14px; overflow-x: auto; }
pre code { background: none; border: 0; padding: 0; font-size: 13px; }
pre[data-lang]:not(.inline) { padding-top: 28px; }
pre[data-lang]:not(.inline)::after { content: attr(data-lang); position: absolute; top: 0; right: 0; padding: 2px 8px; font-size: 11px; color: var(--muted); background: var(--panel-strong); border-left: 1px solid var(--line); border-bottom: 1px solid var(--line); border-radius: 0 8px 0 6px; text-transform: uppercase; }
pre.inline { padding: 9px 11px; }
.tok-comment { color: var(--tok-comment); font-style: italic; }
.tok-string { color: var(--tok-string); }
.tok-var { color: var(--tok-var); }
.tok-keyword { color: var(--tok-keyword); }
.tok-number { color: var(--tok-number); }
.tok-func { color: var(--tok-func); }
.tok-punct { color: var(--tok-punct); }
.hidden { display: none !important; }
.topbar { position: sticky; top: 0; z-index: 20; display: flex; gap: 16px; align-items: center; padding: 9px 22px; background: color-mix(in srgb, var(--bg) 92%, transparent); border-bottom: 1px solid var(--line); backdrop-filter: blur(14px); }
.brand { font-weight: 600; white-space: nowrap; }
.brand a { color: var(--fg); }
.brand .ver { color: var(--muted); font-size: 12px; margin-left: 6px; font-weight: 400; }
.pages { display: flex; gap: 14px; }
.pages a { color: var(--fg); padding: 2px 0; border-bottom: 2px solid transparent; }
.pages a:hover { text-decoration: none; border-bottom-color: var(--line-strong); }
.pages a.active { font-weight: 600; color: var(--accent); border-bottom-color: var(--accent); }
.tools { display: flex; gap: 8px; align-items: center; margin-left: auto; }
#search { width: 260px; padding: 6px 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--panel); color: var(--fg); }
#search:focus { outline: 2px solid var(--accent-soft); border-color: var(--accent); }
#profile { padding: 6px 8px; border: 1px solid var(--line); border-radius: 6px; background: var(--panel); color: var(--fg); }
.search-box { position: relative; }
.search-results { position: absolute; top: calc(100% + 8px); right: 0; width: min(560px, calc(100vw - 24px)); max-height: 60vh; overflow: auto; background: var(--bg); border: 1px solid var(--line-strong); border-radius: 12px; box-shadow: var(--shadow); z-index: 30; padding: 6px; }
.search-results a { display: block; padding: 9px 10px; border-radius: 8px; color: var(--fg); }
.search-results a:hover { background: var(--panel); text-decoration: none; }
.search-empty { padding: 7px 8px; color: var(--muted); font-size: 12px; }
#theme { cursor: pointer; border: 1px solid var(--line); background: var(--panel); color: var(--fg); border-radius: 6px; padding: 5px 9px; }
.layout { display: grid; grid-template-columns: var(--nav-w) minmax(0, 1fr); gap: 30px; max-width: 1420px; margin: 0 auto; padding: 24px; }
.sidebar { position: sticky; top: 72px; align-self: start; max-height: calc(100vh - 96px); overflow: auto; font-size: 13px; background: color-mix(in srgb, var(--panel) 88%, var(--bg)); border: 1px solid var(--line); border-radius: 14px; padding: 8px; box-shadow: 0 4px 18px rgba(16, 24, 40, .04); }
.sidebar > summary { display: none; }
.sidebar .group { margin-bottom: 16px; }
.sidebar .group-title { color: var(--muted); font-size: 12px; letter-spacing: .04em; margin: 8px 0 6px; padding: 0 8px; }
.sidebar a { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 5px 9px; border-radius: 7px; color: var(--fg); }
.sidebar a:hover { background: var(--bg); text-decoration: none; }
.sidebar a.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }
.sidebar .count { color: var(--muted); font-size: 12px; }
.muted { color: var(--muted); font-size: 12px; }
.hero { padding: 14px 0 20px; border-bottom: 1px solid var(--line); margin-bottom: 22px; }
.hero h1 { margin: 0 0 9px; font-size: 29px; letter-spacing: -.4px; }
.hero p { margin: 0; color: var(--muted); }
#content { min-width: 0; max-width: var(--content-max); }
section { margin-bottom: 34px; }
h2 { font-size: 21px; border-bottom: 1px solid var(--line); padding-bottom: 7px; }
h3 { font-size: 16px; margin-bottom: 6px; display: flex; align-items: center; flex-wrap: wrap; gap: 2px; }
h4 { font-size: 13px; font-weight: 650; margin: 20px 0 7px; color: var(--fg); padding-left: 9px; border-left: 3px solid var(--accent); letter-spacing: .01em; }
.anchor { margin-left: 8px; color: var(--muted); opacity: 0; transition: opacity .15s; }
article.method:hover .anchor, .anchor:focus { opacity: 1; }
article.method { --method-color: var(--accent); border: 1px solid var(--line); border-left: 4px solid var(--method-color); border-radius: 13px; padding: 17px 20px; margin: 0 0 18px; background: color-mix(in srgb, var(--panel) 94%, var(--bg)); scroll-margin-top: 76px; box-shadow: 0 2px 10px rgba(16, 24, 40, .025); }
article.method[data-http="get"] { --method-color: #15803d; }
article.method[data-http="post"] { --method-color: #2563eb; }
article.method[data-http="put"], article.method[data-http="patch"] { --method-color: #b45309; }
article.method[data-http="delete"] { --method-color: #b42318; }
section.resource, section.resource > h2, section.profile { scroll-margin-top: 76px; }
.badge { display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: var(--accent-soft); color: var(--accent); margin-right: 6px; white-space: nowrap; }
.badge.http-delete { background: #fde8e8; color: #b42318; }
html[data-theme="dark"] .badge.http-delete { background: #3a1b1b; color: #ff9b9b; }
.method-name, .endpoint { margin: 4px 0 10px; }
.method-description { margin: 10px 0 2px; color: color-mix(in srgb, var(--fg) 88%, var(--muted)); }
.endpoint > code { display: inline-block; padding: 5px 8px; background: var(--panel-strong); border-color: var(--line-strong); }
.profile-heading { margin: 34px 0 18px; padding-top: 6px; border-top: 3px solid var(--line-strong); }
.table-wrap { overflow-x: auto; margin: 6px 0 10px; }
table.fields { width: 100%; border-collapse: collapse; font-size: 13px; }
table.fields th, table.fields td { border: 1px solid var(--line); padding: 6px 8px; text-align: left; vertical-align: top; }
table.fields th { background: var(--panel-strong); font-weight: 600; white-space: nowrap; }
table.fields tbody tr:nth-child(even) { background: color-mix(in srgb, var(--panel-strong) 40%, transparent); }
table.fields tbody tr:hover { background: var(--accent-soft); }
details summary { cursor: pointer; color: var(--accent); }
.resource-index { list-style: none; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; padding: 0; margin: 10px 0 18px; }
.resource-index li { padding: 9px 11px; background: var(--panel); border: 1px solid var(--line); border-radius: 9px; }
.resource-index a { font-weight: 600; }
.pagefooter { border-top: 1px solid var(--line); color: var(--muted); font-size: 12px; padding: 14px 20px; max-width: 1380px; margin: 0 auto; }
.note { background: var(--accent-soft); border-left: 3px solid var(--accent); border-radius: 4px; padding: 8px 10px; margin: 8px 0; }
@media (max-width: 900px) {
  .topbar { flex-wrap: wrap; gap: 8px 12px; padding: 8px 12px; }
  .pages { order: 3; width: 100%; gap: 16px; overflow-x: auto; }
  .tools { margin-left: auto; }
  #search { width: 160px; }
  .layout { grid-template-columns: minmax(0, 1fr); gap: 16px; padding: 12px; }
  #content { max-width: none; }
  details.sidebar { order: 2; position: static; max-height: none; }
  details.sidebar > summary { display: block; padding: 8px 10px; font-weight: 600; color: var(--fg); }
  .resource-index { grid-template-columns: 1fr; }
  article.method { padding: 14px; }
}
CSS;
    }

    /**
     * @param string $path
     * @access private
     * @return string
     */
    private function escape(string $path): string
    {
        return htmlspecialchars($path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param string $text
     * @access private
     * @return string
     */
    private function escapeForCode(string $text): string
    {
        return str_replace(array('\\', "'"), array('\\\\', "\\'"), $text);
    }

    /**
     * @param string $text
     * @access private
     * @return string
     */
    private function cleanDoc(string $text): string
    {
        return trim(str_replace(array("\r", "\n"), ' ', $text));
    }

    /**
     * @param string $raw
     * @access private
     * @return array
     */
    private function parameterName(string $raw): array
    {
        $name = str_replace(' ', '', ucwords(str_replace('_', ' ', $raw)));
        $name = lcfirst($name);
        if(substr($name, -2) === 'Id') $name = substr($name, 0, -2) . 'ID';
        return array($name, $raw);
    }

    /**
     * @param string $text
     * @access private
     * @return string
     */
    private function anchor(string $text): string
    {
        return trim(strtolower(preg_replace('/[^A-Za-z0-9\-]+/', '-', $text)), '-');
    }

    /**
     * @param array $schema
     * @param array $spec
     * @access private
     * @return array
     */
    private function effectiveSchema(array $schema, array $spec): array
    {
        if(isset($schema['$ref']))
        {
            $node = $spec;
            foreach(explode('/', str_replace('#/', '', (string)$schema['$ref'])) as $part) $node = $node[$part] ?? array();
            return is_array($node) ? $node : array();
        }
        foreach(array('oneOf', 'anyOf') as $key)
        {
            if(empty($schema[$key]) || !is_array($schema[$key])) continue;
            if(count($schema[$key]) === 1) return $this->effectiveSchema($schema[$key][0], $spec);

            $merged = array('type' => 'object', 'properties' => array(), 'required' => array(), 'description' => $schema['description'] ?? '');
            $types  = array();
            foreach($schema[$key] as $variant)
            {
                $variant = $this->effectiveSchema($variant, $spec);
                if(isset($variant['type']) && is_string($variant['type'])) $types[] = $variant['type'];
                foreach(($variant['properties'] ?? array()) as $name => $prop) $merged['properties'][$name] = $prop;
                foreach(($variant['required'] ?? array()) as $name) $merged['required'][] = $name;
            }
            if($types) $merged['type'] = implode(' | ', array_unique($types));
            return $merged['properties'] ? $merged : array('type' => implode(' | ', array_unique($types)), 'description' => $schema['description'] ?? '');
        }
        if(!empty($schema['allOf']))
        {
            $merged = array('type' => 'object', 'properties' => array(), 'required' => array());
            foreach($schema['allOf'] as $part)
            {
                $part = $this->effectiveSchema($part, $spec);
                $merged['properties'] = array_merge($merged['properties'], $part['properties'] ?? array());
                $merged['required']   = array_merge($merged['required'], $part['required'] ?? array());
            }
            return $merged;
        }
        return $schema;
    }

    /**
     * @param string $path
     * @access private
     * @return string
     */
    private function relativePath(string $path): string
    {
        $real = realpath($path) ?: $path;
        $root = realpath($this->root) ?: $this->root;
        return strpos($real, $root . '/') === 0 ? substr($real, strlen($root) + 1) : $path;
    }

    /**
     * @param array $files
     * @access private
     * @return int
     */
    private function write(array $files): int
    {
        foreach($files as $relative => $content)
        {
            $target = $this->root . '/' . $relative;
            if(!is_dir(dirname($target))) mkdir(dirname($target), 0777, true);
            file_put_contents($target, $content);
            if(!$this->quiet) echo '  write  ' . $relative . ' (' . number_format(strlen($content)) . " 字节)\n";
        }
        if(!$this->quiet) echo '完成：' . count($files) . " 个文件。\n";
        return 0;
    }

    /**
     * @param array $files
     * @access private
     * @return int
     */
    private function check(array $files): int
    {
        $dirty = array();
        foreach($files as $relative => $content)
        {
            $target = $this->root . '/' . $relative;
            if(!is_file($target) || file_get_contents($target) !== $content) $dirty[] = $relative;
        }
        if($dirty)
        {
            foreach($dirty as $file) fwrite(STDERR, "需要重新生成：{$file}\n");
            return 1;
        }
        if(!$this->quiet) echo "校验通过：两套 SDK 资源与文档站均与 OpenAPI 同步。\n";
        return 0;
    }
}

$options = array('profiles' => array('1.3', '2.0'), 'root' => null, 'check' => false, 'docs' => false, 'quiet' => false, 'openapi13' => null, 'openapi20' => null);
foreach(array_slice($argv, 1) as $arg)
{
    if(strpos($arg, '--profile=') === 0)
    {
        $profile = substr($arg, 10);
        if(in_array($profile, array('2.0', '2.0.0'), true)) $profile = '2.0';
        $options['profiles'] = $profile === 'all' ? array('1.3', '2.0') : array($profile);
    }
    elseif(strpos($arg, '--root=') === 0) $options['root'] = substr($arg, 7);
    elseif(strpos($arg, '--openapi13=') === 0) $options['openapi13'] = substr($arg, 12);
    elseif(strpos($arg, '--openapi20=') === 0) $options['openapi20'] = substr($arg, 12);
    elseif($arg === '--check') $options['check'] = true;
    elseif($arg === '--docs') $options['docs'] = true;
    elseif($arg === '--quiet') $options['quiet'] = true;
    elseif($arg === '--help' || $arg === '-h')
    {
        echo "用法：php misc/zai_sdk.php [--profile=1.3|2.0.0|all] [--check] [--docs] [--quiet]\n";
        exit(0);
    }
    else
    {
        fwrite(STDERR, "未知参数：{$arg}\n");
        exit(2);
    }
}

$root = $options['root'] ?: dirname(__DIR__);
if($options['docs']) $options['profiles'] = array('1.3', '2.0');
$specs = array(
    '1.3' => $options['openapi13'] ?: $root . '/misc/zai/1.3.8/openapi.json',
    '2.0' => $options['openapi20'] ?: $root . '/misc/zai/2.0.0/openapi.json',
);
$generator = new zaiSdkGenerator($root, $specs, $options['quiet']);
exit($generator->run($options['profiles'], $options['check'], $options['docs']));
