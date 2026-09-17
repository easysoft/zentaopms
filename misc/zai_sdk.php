<?php
declare(strict_types=1);
/**
 * ZAI PHP SDK 生成器。
 * ZAI PHP SDK generator.
 *
 * 从 zai-openapi.json 生成：
 *   1) lib/zaisdk/zairesources.class.php  资源类（10 个资源 / 72 个方法 / zaiResources::MAP）
 *   2) lib/zaisdk/doc/{index,guide,api}.html + lib/zaisdk/doc/assets/{style.css,app.js}  静态文档站
 *
 * 用法 / Usage:
 *   php misc/zai_sdk.php [--openapi=<path>] [--root=<path>] [--check] [--docs] [--quiet]
 *   --openapi  规范文件，默认 misc/zai/openapi.json
 *   --root     仓库根目录，默认脚本上级目录
 *   --check    只校验磁盘内容是否与生成结果一致（不写文件），不一致时退出码 1
 *   --docs     只重新生成文档站
 *   --quiet    静默模式
 *
 * 设计约束：PHP 8.0+、零第三方依赖、不引导禅道框架。
 *
 * @package misc
 */
final class zaiSdkGenerator
{
    /**
     * 资源与方法映射：资源 => 方法 => [HTTP 方法, 路径模板]。
     * 这是 SDK 的公开 API 定义，openapi 用于校验与补充字段信息。
     */
    private const ENDPOINTS = array(
        'agents' => array(
            'list'   => array('GET',    '/agents'),
            'create' => array('POST',   '/agents'),
            'get'    => array('GET',    '/agents/{agent_id}'),
            'update' => array('PUT',    '/agents/{agent_id}'),
            'delete' => array('DELETE', '/agents/{agent_id}'),
        ),
        'executor' => array(
            'getPublicKey'         => array('GET', '/agents/{agent_id}/executor/public-key'),
            'rotatePublicKey'      => array('POST', '/agents/{agent_id}/executor/rotate'),
            'getAgentsMarkdown'    => array('GET', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md'),
            'updateAgentsMarkdown' => array('PUT', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md'),
        ),
        'workspaces' => array(
            'list'   => array('GET',    '/agents/{agent_id}/workspaces'),
            'create' => array('POST',   '/agents/{agent_id}/workspaces'),
            'get'    => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}'),
            'update' => array('PATCH',  '/agents/{agent_id}/workspaces/{workspace_id}'),
            'delete' => array('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}'),
        ),
        'repositories' => array(
            'list'         => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}/repos'),
            'create'       => array('POST',   '/agents/{agent_id}/workspaces/{workspace_id}/repos'),
            'get'          => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
            'update'       => array('PATCH',  '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
            'delete'       => array('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'),
            'listFiles'    => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files'),
            'readFile'     => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content'),
            'downloadFile' => array('GET',    '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download'),
        ),
        'sessions' => array(
            'list'           => array('GET',    '/sessions'),
            'listForAgent'   => array('GET',    '/agents/{agent_id}/sessions'),
            'create'         => array('POST',   '/agents/{agent_id}/sessions'),
            'get'            => array('GET',    '/sessions/{session_id}'),
            'update'         => array('PUT',    '/sessions/{session_id}'),
            'delete'         => array('DELETE', '/sessions/{session_id}'),
            'resetContext'   => array('POST',   '/sessions/{session_id}/context/reset'),
            'generateTitle'  => array('POST',   '/sessions/{session_id}/generate-title'),
            'listFiles'      => array('GET',    '/sessions/{session_id}/files'),
            'readFile'       => array('GET',    '/sessions/{session_id}/files/content'),
            'downloadFile'   => array('GET',    '/sessions/{session_id}/files/download'),
            'uploadFile'     => array('POST',   '/sessions/{session_id}/files/upload'),
            'generateImages' => array('POST',   '/sessions/{session_id}/images/generations'),
        ),
        'messages' => array(
            'send'      => array('POST',   '/sessions/{session_id}/messages'),
            'stream'    => array('POST',   '/sessions/{session_id}/messages'),
            'list'      => array('GET',    '/sessions/{session_id}/messages'),
            'get'       => array('GET',    '/messages/{message_id}'),
            'delete'    => array('DELETE', '/messages/{message_id}'),
            'deleteAll' => array('DELETE', '/sessions/{session_id}/messages'),
        ),
        'agentSkills' => array(
            'list'    => array('GET',    '/agents/{agent_id}/skills'),
            'mount'   => array('POST',   '/agents/{agent_id}/skills'),
            'update'  => array('PATCH',  '/agents/{agent_id}/skills/{skill_id}'),
            'unmount' => array('DELETE', '/agents/{agent_id}/skills/{skill_id}'),
        ),
        'skills' => array(
            'list'                 => array('GET',    '/skills'),
            'create'               => array('POST',   '/skills'),
            'get'                  => array('GET',    '/skills/{skill_id}'),
            'update'               => array('PATCH',  '/skills/{skill_id}'),
            'delete'               => array('DELETE', '/skills/{skill_id}'),
            'restore'              => array('POST',   '/skills/{skill_id}/undelete'),
            'validateBundle'       => array('POST',   '/skills/validate-bundle'),
            'publishRevision'      => array('POST',   '/skills/{skill_id}/revisions'),
            'listRevisions'        => array('GET',    '/skills/{skill_id}/revisions'),
            'listRevisionContents' => array('GET',    '/skills/{skill_id}/revisions/{version}/contents'),
        ),
        'models' => array(
            'list' => array('GET', '/models'),
        ),
        'memories' => array(
            'list'                       => array('GET',    '/memories'),
            'create'                     => array('POST',   '/memories'),
            'get'                        => array('GET',    '/memories/{id}'),
            'update'                     => array('PUT',    '/memories/{id}'),
            'delete'                     => array('DELETE', '/memories/{id}'),
            'listContents'               => array('GET',    '/memories/{id}/contents'),
            'upsertContent'              => array('POST',   '/memories/{id}/contents'),
            'createContentsBatch'        => array('POST',   '/memories/{id}/contents/batch'),
            'getContent'                 => array('GET',    '/memories/{id}/contents/{content_id}'),
            'updateContent'              => array('PUT',    '/memories/{id}/contents/{content_id}'),
            'deleteContent'              => array('DELETE', '/memories/{id}/contents/{content_id}'),
            'listContentChunks'          => array('GET',    '/memories/{id}/contents/{content_id}/chunks'),
            'searchChunksByEmbedding'    => array('POST',   '/memories/{id}/embeddings-search-chunks'),
            'searchContentsByEmbedding'  => array('POST',   '/memories/{id}/embeddings-search-contents'),
            'getEmbeddingQueueStats'     => array('GET',    '/memories/queue/stats'),
            'listContentEmbeddingJobs'   => array('GET',    '/memories/{id}/contents/{content_id}/jobs'),
        ),
    );

    /** 资源类名（资源 => 类名）。 */
    private const RESOURCE_CLASS = array(
        'agents'      => 'zaiAgentsResource',
        'executor'    => 'zaiExecutorResource',
        'workspaces'  => 'zaiWorkspacesResource',
        'repositories' => 'zaiRepositoriesResource',
        'sessions'    => 'zaiSessionsResource',
        'messages'    => 'zaiMessagesResource',
        'agentSkills' => 'zaiAgentSkillsResource',
        'skills'      => 'zaiSkillsResource',
        'models'      => 'zaiModelsResource',
        'memories'    => 'zaiMemoriesResource',
    );

    /** 资源中文名（文档站导航用）。 */
    private const RESOURCE_TITLE = array(
        'agents'       => 'Agent',
        'executor'     => '执行器',
        'workspaces'   => '工作区',
        'repositories' => '代码仓库',
        'sessions'     => '会话',
        'messages'     => '消息',
        'agentSkills'  => 'Agent 技能挂载',
        'skills'       => '技能',
        'models'       => '模型',
        'memories'     => '记忆',
    );

    /** 同一端点对应多个 SDK 方法时的语义覆盖。 */
    private const KIND_OVERRIDE = array('messages.stream' => 'stream');

    /** 方法级说明（生成到文档站）。 */
    private const API_NOTES = array(
        'models.list' => '规范声明响应为 {models: [...]}，真实服务返回裸数组；本 SDK 统一为 {models}（与参考实现一致）。all 为查询参数（"true" / "1"，服务端实现：额外返回历史模型并带 status），本 SDK 额外容忍布尔/整数并规范化。',
    );

    /**
     * 方法级中文文案：标题 + 说明（文档站、生成代码的 docblock 与 zaiResources::MAP 均取这里）。
     * openapi 的英文 summary / description 作为兜底并进入搜索关键字，不直接展示。
     * 标题口径与参考实现（f.sh.oop.cc/zai-sdk）的中文命名保持一致。
     */
    private const METHOD_TEXT = array(
        'agents.list'   => array('列出 Agent', '返回当前集成下全部可用 Agent。'),
        'agents.create' => array('创建 Agent', '新建 Agent，可配置名称、类型、默认标记、提示词、上下文长度与技能；集成下唯一的 Agent 会自动成为默认 Agent。'),
        'agents.get'    => array('获取 Agent', '按 ID 获取单个 Agent。'),
        'agents.update' => array('更新 Agent', '按 ID 更新已有 Agent。'),
        'agents.delete' => array('删除 Agent', '删除 Agent；必要时在请求体中指定替代的默认 Agent。'),

        'executor.getPublicKey'         => array('获取当前用户公钥', '返回当前用户在 Agent 执行机上的公钥（同一用户在该机器的所有工作区与仓库共用一把）。'),
        'executor.rotatePublicKey'      => array('轮换当前用户公钥', '为当前用户重新生成密钥对并返回新公钥，仅影响该用户名下的仓库。'),
        'executor.getAgentsMarkdown'    => array('读取工作区 AGENTS.md', '读取工作区的 AGENTS.md；工作区尚未初始化时返回 null。'),
        'executor.updateAgentsMarkdown' => array('更新工作区 AGENTS.md', '写入工作区的 AGENTS.md；工作区会按需惰性初始化。'),

        'workspaces.list'   => array('列出工作区', '列出当前用户可见的工作区；首次访问时会惰性创建默认工作区。'),
        'workspaces.create' => array('创建工作区', '在执行器 Agent 下创建开发工作区，同一 Agent 可按用户拥有多个工作区。'),
        'workspaces.get'    => array('获取工作区', '按 ID 获取工作区。'),
        'workspaces.update' => array('更新工作区', '更新工作区配置。'),
        'workspaces.delete' => array('删除工作区', '删除工作区；仍有会话绑定时会被拒绝。'),

        'repositories.list'         => array('列出仓库', '列出工作区下的仓库。'),
        'repositories.create'       => array('创建仓库', '在工作区内创建代码仓库。'),
        'repositories.get'          => array('获取仓库', '按仓库 ID 获取详情。'),
        'repositories.update'       => array('更新仓库', '更新仓库 custom_data，新值会与现有内容合并。'),
        'repositories.delete'       => array('删除仓库', '按 ID 删除仓库，同时移除本地工作副本。'),
        'repositories.listFiles'    => array('列出仓库文件', '递归列出仓库内全部文件与目录。'),
        'repositories.readFile'     => array('读取仓库文件', '读取仓库中的文本文件。'),
        'repositories.downloadFile' => array('下载仓库文件', '下载仓库中的文件（二进制）。'),

        'sessions.list'           => array('列出会话', '列出当前外部用户的全部会话，可按 Agent、分类或模型过滤。'),
        'sessions.listForAgent'   => array('列出 Agent 的会话', '列出当前外部用户在指定 Agent 下的会话，可按分类或模型过滤。'),
        'sessions.create'         => array('创建会话', '在指定 Agent 下新建会话；可选 skills 为会话级技能选择，不传表示继承 Agent 的全部技能。'),
        'sessions.get'            => array('获取会话', '按 ID 获取单个会话。'),
        'sessions.update'         => array('更新会话', '更新标题、custom_data、模型与会话级技能；不传 skills 表示保持当前选择。'),
        'sessions.delete'         => array('删除会话', '删除会话及其对话数据。'),
        'sessions.resetContext'   => array('重置会话上下文', '重置 Agent 的上下文边界，不删除已存储的消息。'),
        'sessions.generateTitle'  => array('生成会话标题', '依据会话历史生成标题并保存回会话。'),
        'sessions.listFiles'      => array('列出会话文件', '递归列出会话工作目录下的文件与目录。'),
        'sessions.readFile'       => array('读取会话文件', '读取会话工作目录中的文本文件。'),
        'sessions.downloadFile'   => array('下载会话文件', '下载会话工作目录中的文件。'),
        'sessions.uploadFile'     => array('上传会话文件', '用必填的相对目标路径把文件上传到会话工作目录。'),
        'sessions.generateImages' => array('生成会话图片', '用图像模型生成图片，结果存放在会话工作目录的 output/images/ 下。'),

        'messages.send'      => array('发送消息（同步 JSON）', '在既有会话中发送消息并执行一轮 Agent，本方法固定同步返回 JSON。'),
        'messages.stream'    => array('流式发送消息（SSE）', '同一端点的流式形式：以 OpenAI 风格 SSE 分块返回，SDK 暴露 data 与 done 事件。'),
        'messages.list'      => array('列出会话消息', '列出会话内存储的全部消息。'),
        'messages.get'       => array('获取消息', '按 ID 获取单条消息。'),
        'messages.delete'    => array('删除消息', '按 ID 删除单条消息。'),
        'messages.deleteAll' => array('删除会话全部消息', '删除会话内全部消息，保留会话记录本身。'),

        'agentSkills.list'    => array('列出已挂载技能', '列出指定 Agent 已挂载的全部技能。'),
        'agentSkills.mount'   => array('挂载技能', '给 Agent 挂载技能，默认 enabled=true、priority=100。'),
        'agentSkills.update'  => array('更新技能挂载', '更新已挂载技能的挂载配置。'),
        'agentSkills.unmount' => array('卸载技能', '移除 Agent 上的技能挂载。'),

        'skills.list'                 => array('列出技能', '列出当前集成下的全部技能。'),
        'skills.create'               => array('创建技能', '在当前集成下创建技能记录。'),
        'skills.get'                  => array('获取技能', '按 ID 获取单个技能。'),
        'skills.update'               => array('更新技能', '更新技能的可变元数据与状态。'),
        'skills.delete'               => array('删除技能', '软删除技能。'),
        'skills.restore'              => array('恢复技能', '恢复被软删除的技能。'),
        'skills.validateBundle'       => array('校验技能包', '发布前校验技能包：JSON 直接提交文本文件，multipart 用于上传文件。'),
        'skills.publishRevision'      => array('发布技能版本', '发布新的技能版本：JSON 传文本内容，multipart 用 bundle 字段上传。'),
        'skills.listRevisions'        => array('列出技能版本', '列出技能的全部版本。'),
        'skills.listRevisionContents' => array('列出版本文件内容', '列出某个已发布版本内的全部文件。'),

        'models.list' => array('列出模型', '列出当前集成与外部用户可用的模型，创建或更新会话指定模型前应先调用。'),

        'memories.list'                     => array('列出记忆集合', '列出记忆集合。'),
        'memories.create'                   => array('创建记忆集合', '新建记忆集合。'),
        'memories.get'                      => array('获取记忆集合', '按 ID 获取记忆集合。'),
        'memories.update'                   => array('更新记忆集合', '更新记忆集合。'),
        'memories.delete'                   => array('删除记忆集合', '删除记忆集合。'),
        'memories.listContents'             => array('列出记忆内容', '列出集合内的记忆内容。'),
        'memories.upsertContent'            => array('创建或更新记忆内容', '按 key 写入记忆内容，已存在则更新。'),
        'memories.createContentsBatch'      => array('批量创建记忆内容', '单事务创建（最多 500 条）记忆内容并加入向量化队列。'),
        'memories.getContent'               => array('获取记忆内容', '获取单条记忆内容。'),
        'memories.updateContent'            => array('更新记忆内容', '更新单条记忆内容。'),
        'memories.deleteContent'            => array('删除记忆内容', '删除单条记忆内容。'),
        'memories.listContentChunks'        => array('列出内容分块', '列出某条记忆内容的分块。'),
        'memories.searchChunksByEmbedding'  => array('检索记忆分块', '按向量相似度检索记忆分块。'),
        'memories.searchContentsByEmbedding' => array('检索记忆内容', '按向量相似度检索记忆内容。'),
        'memories.getEmbeddingQueueStats'   => array('获取向量队列状态', '查看向量化队列统计。'),
        'memories.listContentEmbeddingJobs' => array('列出内容的向量任务', '列出某条内容的向量化任务。'),
    );

    /** 文档站字段表的最大展开深度。 */
    private const MAX_FIELD_DEPTH = 4;

    /**
     * 字段级中文说明：键为 openapi 的英文原文，值为中文译文。
     * 以英文原文为键，规范更新导致文案变化时会自动回退英文（不会出现错译），
     * 生成结束时会提示未翻译条数，便于维护。
     */
    private const FIELD_TEXT = array(
        'system is platform-reserved (provisioned by the platform, not user-creatable); custom and executor are user-selectable.' => '`system` 由平台保留（平台预置，用户不可创建）；`custom` 与 `executor` 可由用户选择。',
        'Agent display name.' => 'Agent 显示名称。',
        'Agent type. Defaults to custom when omitted.' => 'Agent 类型，省略时默认 `custom`。',
        'Whether to set this agent as the default agent. Defaults to false. If this is the only agent under the integration, it will still become the default agent.' => '是否将该 Agent 设为默认 Agent，默认 false；若它是集成下唯一的 Agent，仍会成为默认 Agent。',
        'Optional business description.' => '可选的业务描述。',
        'Optional system prompt.' => '可选的系统提示词。',
        'Optional developer prompt.' => '可选的开发者提示词。',
        'Optional context window target for the selected runtime. Leave null to use the runtime default.' => '所选运行时的上下文窗口目标值，可选；传 null 使用运行时默认值。',
        'Optional skill_id list to mount during agent creation.' => '创建 Agent 时可选挂载的 skill_id 列表。',
        'Agent type.' => 'Agent 类型。',
        'Whether this agent should become the default agent.' => '是否将该 Agent 设为默认 Agent。',
        'Workspace name (label only; duplicates allowed).' => '工作区名称（仅作标签，允许重复）。',
        'Arbitrary caller-defined metadata stored and returned as-is.' => '调用方自定义的元数据，原样存储与返回。',
        'Initial repository set for the workspace; can be modified later via the repos API.' => '工作区的初始仓库集合，后续可通过仓库接口修改。',
        'Git remote URL to clone into the workspace.' => '要克隆到工作区的 Git 远端地址。',
        'Branch to clone; defaults to main.' => '克隆的分支，默认 main。',
        'Merged into the existing custom_data; pass null to clear it.' => '与现有 custom_data 合并；传 null 表示清空。',
        'Git remote URL. When provided the repository is created as `git_remote` and cloned into the ZAI executor workspace. For `git_remote` repositories `initialize_git` and `initial_commit` are ignored; cloning and git setup are handled by the ZAI Executor Service.' => 'Git 远端地址。提供后仓库按 `git_remote` 创建并克隆到 ZAI 执行器工作区；此类仓库忽略 `initialize_git` 与 `initial_commit`，克隆与 git 初始化由 ZAI 执行器服务负责。',
        'Whether to run `git init` inside the repository directory. Defaults to true; set to false to create a plain directory without git. Ignored for `git_remote` repositories, which are always managed as git working copies.' => '是否在仓库目录内执行 `git init`，默认 true；设为 false 则只创建普通目录。对 `git_remote` 仓库无效（此类仓库始终作为 git 工作副本管理）。',
        "Whether to stage template files and create the first commit (`Initial commit`) after git initialization. Defaults to false; requires initialize_git=true, otherwise the request fails with 'Initial commit requires git initialization'. Ignored for `git_remote` repositories." => '是否在 git 初始化后暂存模板文件并创建首个提交（`Initial commit`），默认 false；需 `initialize_git=true`，否则请求失败。对 `git_remote` 仓库无效。',
        'Optional session category filter.' => '可选的会话分类过滤。',
        'Optional agent id filter. Only applies to GET /sessions.' => '可选的 Agent ID 过滤，仅对 `GET /sessions` 生效。',
        "Optional exact model id filter. Matches the session's currently configured model." => '可选的模型 ID 精确过滤，匹配会话当前配置的模型。',
        'Page number starting from 1.' => '页码，从 1 开始。',
        'Number of sessions returned per page. Defaults to 20 and cannot exceed 100.' => '每页返回的会话数，默认 20，最大 100。',
        'Sessions returned for the current page.' => '当前页返回的会话列表。',
        'Effective coding provider resolved for this session (explicit session value or global default).' => '该会话最终生效的编码执行器（会话显式设置值或全局默认值）。',
        'Session-level skill_id selection. Null means the session inherits all skills mounted on its agent.' => '会话级 skill_id 选择；为 null 表示继承 Agent 上挂载的全部技能。',
        'Latest message at the current agent context boundary.' => '当前 Agent 上下文边界处的最新消息。',
        'Current page number.' => '当前页码。',
        'Requested page size.' => '请求的每页条数。',
        'Total number of matching sessions across all pages.' => '符合条件的会话总数（跨全部页）。',
        'Whether another page exists after the current one.' => '当前页之后是否还有下一页。',
        'Optional user-facing session title. When omitted, Dathor creates a default title.' => '可选的会话标题；省略时由服务端生成默认标题。',
        'Executor agents only: bind the session to a development workspace by its uuid id (workspaces.id). The workspace must belong to this agent and be visible to the current user, otherwise the request is rejected. The binding is persisted as custom_data.workspace_id and all subsequent turns run inside that workspace. When omitted, the session falls back to the (agent, user) default workspace (lazily created). PI custom agents ignore this field (they do not participate in coding).' => '仅执行器 Agent 适用：用工作区 uuid（workspaces.id）把会话绑定到某个开发工作区。工作区必须属于该 Agent 且对当前用户可见，否则请求被拒绝；绑定持久化到 custom_data.workspace_id，之后的每一轮都在该工作区内运行。省略时回退到 (Agent, 用户) 的默认工作区（按需惰性创建）。PI 自定义 Agent 忽略该字段（不参与编码）。',
        'Session-level coding provider for executor agents. When omitted, Dathor resolves the provider from the global ZAI_EXECUTOR_PROVIDER default and persists it on the session, so a coding session always has a provider.' => '执行器 Agent 的会话级编码执行器；省略时由服务端按全局默认解析并写入会话，保证编码会话始终有执行器。',
        'Optional model id for this session. It overrides the integration default chat model and is persisted as the session model.' => '该会话使用的模型 ID（可选），会覆盖集成的默认对话模型并持久化为会话模型。',
        'Optional session-level system prompt persisted as settings.prompt. It is appended after the agent system_prompt and developer_prompt when building the runtime system prompt. Set null to use no session-level prompt.' => '会话级系统提示词（可选），持久化为 settings.prompt；构建运行时提示词时追加在 Agent 的 system_prompt 与 developer_prompt 之后；传 null 表示不使用会话级提示词。',
        'Optional retrieval settings for this session. Use reference_settings.memories.collections to pass memory collection_id values.' => '该会话的检索设置（可选）；用 reference_settings.memories.collections 传入记忆集合 ID。',
        'Memory retrieval settings for this session.' => '该会话的记忆检索设置。',
        'Memory collection_id list enabled for retrieval in this session. Leave empty or omit it to disable memory retrieval.' => '该会话启用检索的记忆集合 ID 列表；留空或省略表示关闭记忆检索。',
        'Optional metadata filter applied when searching memory contents, such as product, locale, or business category constraints.' => '检索记忆内容时应用的元数据过滤（可选），例如产品、语言或业务分类约束。',
        'Minimum similarity score required for a memory chunk to be used. Higher values make retrieval stricter.' => '记忆分块被采用所需的最低相似度；值越高检索越严格。',
        'Maximum number of memory chunks returned for each retrieval step.' => '每次检索返回的记忆分块上限。',
        'Optional fallback message used when memory retrieval has no match. Use null to let the agent continue without a fallback message.' => '记忆检索无命中时使用的兜底提示（可选）；传 null 表示不追加兜底提示继续执行。',
        'Optional session-scoped business metadata stored and returned with the session. Dathor only gives special meaning to documented keys, such as custom_data.repository_id for the default repository used by future turns.' => '会话级业务元数据（可选），随会话存储与返回；服务端只对文档约定的键赋予特殊含义，例如 custom_data.repository_id 表示后续轮次默认使用的仓库。',
        'Optional session-level skill_id list. Omit or set null to inherit all skills mounted on the agent. Set [] to disable all skills for this session. Set [skill_id...] to use exactly those active skills, which may include any active skill under the integration.' => '会话级 skill_id 列表（可选）。省略或传 null 表示继承 Agent 上挂载的全部技能；传 [] 表示该会话禁用全部技能；传 [skill_id...] 表示仅使用这些启用中的技能（可含集成下任意启用技能）。',
        'Optional session category used for list filtering and business grouping. Defaults to chat when omitted.' => '会话分类（可选），用于列表过滤与业务分组；省略时默认 chat。',
        'Optional session title.' => '会话标题（可选）。',
        'Optional model id override. Persisted as settings.model.' => '模型 ID 覆盖（可选），持久化为 settings.model。',
        'Optional session-level system prompt override. Omit to keep the current prompt unchanged; set null to clear settings.prompt.' => '会话级系统提示词覆盖（可选）；省略表示保持当前值不变，传 null 表示清空 settings.prompt。',
        'Optional session-scoped business metadata. Set custom_data.repository_id to make future turns use a specific repository by default.' => '会话级业务元数据（可选）；设置 custom_data.repository_id 可让后续轮次默认使用指定仓库。',
        'Change the session-level coding provider. The next turn runs with the new provider; the previous provider\'s native session is preserved and resumed if you switch back. When omitted the current provider is kept.' => '切换会话级编码执行器；下一轮使用新执行器，原执行器的原生会话会保留，切回时可继续。省略表示保持当前执行器。',
        'Optional session-level skill_id list. Omit to keep the current selection unchanged. Set null to inherit all skills mounted on the agent. Set [] to disable all skills for this session. Set [skill_id...] to use exactly those active skills, which may include any active skill under the integration.' => '会话级 skill_id 列表（可选）。省略表示保持当前选择不变；传 null 表示继承 Agent 上挂载的全部技能；传 [] 表示禁用全部技能；传 [skill_id...] 表示仅使用这些启用中的技能。',
        'Reset operation result.' => '重置操作结果。',
        'Message ID marking the new context boundary, or null for an empty session.' => '标记新上下文边界的消息 ID；空会话时为 null。',
        'File to upload into the session working directory.' => '要上传到会话工作目录的文件。',
        'Required relative target file path inside the session working directory, including the final file name.' => '会话工作目录内的相对目标路径（必填），需包含最终文件名。',
        'Image generation model id.' => '图像生成模型 ID。',
        'Text prompt used to generate images.' => '用于生成图片的文本提示词。',
        'Requested image size, for example 1024x1024.' => '期望的图片尺寸，例如 1024x1024。',
        'Number of images to generate.' => '生成图片的数量。',
        'Preferred output format such as png, webp, or jpeg.' => '期望的输出格式，例如 png、webp 或 jpeg。',
        'Whether to stream the response. Defaults to true. When false, the response is a single JSON object.' => '是否流式返回，默认 true；为 false 时返回单个 JSON 对象。',
        'Optional mounted skill id to explicitly target for this turn.' => '本轮显式指定的已挂载技能 ID（可选）。',
        'Optional message-scoped metadata. Set custom_data.repository_id to force this turn to run inside a specific repository.' => '消息级元数据（可选）；设置 custom_data.repository_id 可强制本轮在指定仓库内运行。',
        'Version policy for mounted skills. `pinned` locks to pinned_revision_id, `latest_active` always follows the latest active revision.' => '已挂载技能的版本策略：`pinned` 锁定到 pinned_revision_id，`latest_active` 始终跟随最新启用版本。',
        'Unique skill key. Lowercase letters, numbers, underscore and dash only.' => '技能唯一代号，只允许小写字母、数字、下划线与连字符。',
        'Skill display name.' => '技能显示名称。',
        'Relative file path inside the skill bundle. Exactly one file must be named SKILL.md.' => '技能包内的相对文件路径；必须且只有一个文件名为 SKILL.md。',
        'MIME type of the file. Use text/* for direct JSON content uploads.' => '文件的 MIME 类型；直接用 JSON 提交内容时使用 text/*。',
        'Text content of the file. Direct JSON uploads support text files; use ZIP for binary files.' => '文件的文本内容；JSON 直传仅支持文本文件，二进制文件请用 ZIP。',
        'Description of the changes included in this revision.' => '本版本包含的变更说明。',
        'Include models used historically by this user, including disabled and deleted models, with a status field.' => '一并返回该用户历史使用过的模型，含停用与已删除，并带 status 字段。',
        'Model identifier.' => '模型标识。',
        'OpenAI-compatible object type.' => 'OpenAI 兼容的对象类型。',
        'Creation timestamp when provided by the upstream model registry.' => '创建时间戳（上游模型注册表提供时返回）。',
        'Owning provider or account when available.' => '归属的提供方或账号（可用时返回）。',
        'Availability status. Included when requesting historical models with all=true.' => '可用状态；以 all=true 请求历史模型时返回。',
        'Memory collection ID.' => '记忆集合 ID。',
        'Memory content ID or a key prefixed with _.' => '记忆内容 ID，或以 _ 前缀表示的 key。',
    );

    private string $root;
    private string $openapiPath;
    private bool   $quiet;
    private array  $spec = array();
    private string $specHash = '';
    private string $specVersion = '';
    private string $specSource = '';
    private array  $warnings = array();
    /** @var array 未翻译的字段说明（英文原文） */
    private array $untranslated = array();

    public function __construct(string $root, string $openapiPath, bool $quiet = false)
    {
        $this->root        = rtrim($root, '/');
        $this->openapiPath = $openapiPath;
        $this->quiet       = $quiet;
    }

    /**
     * 执行生成或校验。
     *
     * @param  bool $check
     * @param  bool $docsOnly
     * @access public
     * @return int 退出码
     */
    public function run(bool $check, bool $docsOnly): int
    {
        if(!is_file($this->openapiPath))
        {
            fwrite(STDERR, "规范文件不存在：{$this->openapiPath}\n");
            return 2;
        }

        $raw = (string)file_get_contents($this->openapiPath);
        $this->spec = json_decode($raw, true);
        if(!is_array($this->spec) || empty($this->spec['paths']))
        {
            fwrite(STDERR, "规范文件不是有效的 OpenAPI JSON：{$this->openapiPath}\n");
            return 2;
        }

        $this->specHash    = hash('sha256', $raw);
        $this->specVersion = (string)($this->spec['info']['version'] ?? '');
        $this->specSource  = $this->relativePath($this->openapiPath);

        $errors = $this->validate();
        if($errors)
        {
            foreach($errors as $error) fwrite(STDERR, "校验失败：{$error}\n");
            return 2;
        }

        $model = $this->buildModel();

        $files = array();
        if(!$docsOnly) $files['lib/zaisdk/zairesources.class.php'] = $this->renderResources($model);
        $files['lib/zaisdk/doc/assets/style.css'] = $this->renderCss();
        $files['lib/zaisdk/doc/assets/app.js']    = $this->renderJs($model);
        $files['lib/zaisdk/doc/index.html']       = $this->renderIndex($model);
        $files['lib/zaisdk/doc/guide.html']       = $this->renderGuide($model);
        $files['lib/zaisdk/doc/api.html']         = $this->renderApi($model);

        if($check) return $this->check($files);

        $code = $this->write($files);
        if(!$this->quiet && $this->untranslated)
        {
            echo '提示：' . count($this->untranslated) . " 条字段说明尚无中文译文（已回退英文，可在 FIELD_TEXT 补充）：\n";
            foreach(array_slice(array_keys($this->untranslated), 0, 5) as $english) echo '  · ' . mb_substr($english, 0, 80) . "\n";
            if(count($this->untranslated) > 5) echo "  · …\n";
        }
        return $code;
    }

    /**
     * 取字段级中文说明；缺失时回退英文并记录，便于后续补充译文。
     *
     * @param  string $english
     * @access private
     * @return string
     */
    private function text(string $english): string
    {
        $english = trim($english);
        if($english === '') return '';
        if(isset(self::FIELD_TEXT[$english])) return self::FIELD_TEXT[$english];

        $this->untranslated[$english] = true;
        return $english;
    }

    // ---------------------------------------------------------------------
    // 模型构建 / model
    // ---------------------------------------------------------------------

    /**
     * 校验映射表与 openapi 是否一致。
     *
     * @access private
     * @return array 错误列表
     */
    private function validate(): array
    {
        $errors = array();
        $paths  = $this->spec['paths'];

        $mapped = array();
        foreach(self::ENDPOINTS as $resource => $methods)
        {
            foreach($methods as $method => $endpoint)
            {
                list($http, $path) = $endpoint;
                $key = "{$resource}.{$method}";
                if(!isset(self::METHOD_TEXT[$key])) $errors[] = "{$key} 缺少中文文案（METHOD_TEXT）";

                if(!isset($paths[$path][strtolower($http)]))
                {
                    $errors[] = "{$resource}.{$method} 对应的 {$http} {$path} 在规范中不存在";
                    continue;
                }
                $mapped[$http . ' ' . $path] = true;

                foreach($this->pathParamsFor($path, $paths[$path], strtolower($http)) as $param)
                {
                    $type = $param['schema']['type'] ?? '';
                    if($type !== '' && $type !== 'string') $errors[] = "{$http} {$path} 的路径参数 {$param['name']} 类型不是 string（生成器暂不支持）";
                }
            }
        }

        foreach(array_keys(self::METHOD_TEXT) as $key)
        {
            list($resource, $method) = array_pad(explode('.', $key, 2), 2, '');
            if(!isset(self::ENDPOINTS[$resource][$method])) $errors[] = "METHOD_TEXT 中的 {$key} 在 SDK 映射表中不存在";
        }

        foreach($paths as $path => $item)
        {
            foreach($item as $http => $op)
            {
                if(!in_array(strtoupper((string)$http), array('GET', 'POST', 'PUT', 'PATCH', 'DELETE'), true)) continue;
                if(!isset($mapped[strtoupper((string)$http) . ' ' . $path])) $errors[] = "规范中的 " . strtoupper((string)$http) . " {$path} 未在 SDK 映射表中定义";
            }
        }

        return $errors;
    }

    /**
     * 构建资源 / 方法模型。
     *
     * @access private
     * @return array
     */
    private function buildModel(): array
    {
        $model = array();
        foreach(self::ENDPOINTS as $resource => $methods)
        {
            $model[$resource] = array();
            foreach($methods as $name => $endpoint)
            {
                list($http, $path) = $endpoint;
                $op        = $this->spec['paths'][$path][strtolower($http)];
                $pathDef   = $this->spec['paths'][$path];
                $kind      = self::KIND_OVERRIDE["{$resource}.{$name}"] ?? $this->detectKind($op);
                $success   = $this->successCode($op);
                $responseSchema = $op['responses'][$success]['content']['application/json']['schema'] ?? array();
                $bodySchema     = $this->bodySchema($op, $kind);
                $queryParams    = $this->parametersFor($pathDef, $op, 'query');
                $pathParams     = $this->pathParamsFor($path, $pathDef, strtolower($http));

                $text            = self::METHOD_TEXT["{$resource}.{$name}"] ?? array();
                $specSummary     = trim((string)($op['summary'] ?? ''));
                $specDescription = trim((string)($op['description'] ?? ''));

                $model[$resource][$name] = array(
                    'resource'     => $resource,
                    'name'         => $name,
                    'http'         => $http,
                    'path'         => $path,
                    'kind'         => $kind,
                    'summary'      => $text[0] ?? ($specSummary !== '' ? $specSummary : $name),
                    'description'  => $text[1] ?? ($specDescription !== '' ? $specDescription : ''),
                    'specSummary'  => $specSummary,
                    'specDescription' => $specDescription,
                    'pathParams'   => $pathParams,
                    'queryParams'  => $queryParams,
                    'bodySchema'   => $bodySchema,
                    'responseSchema' => $responseSchema,
                    'successCode'  => $success,
                    'tags'         => $op['tags'] ?? array(),
                );
            }
        }
        return $model;
    }

    /**
     * 根据 openapi 推断方法语义：json / upload / download。
     *
     * @param  array $op
     * @access private
     * @return string
     */
    private function detectKind(array $op): string
    {
        $success = $this->successCode($op);
        $responseContent = $op['responses'][$success]['content'] ?? array();
        if(isset($responseContent['application/octet-stream'])) return 'download';
        if(isset($op['requestBody']['content']['application/json'])) return 'json';
        if(isset($op['requestBody']['content']['multipart/form-data'])) return 'upload';
        return 'json';
    }

    /**
     * 取成功状态码（200 / 201 / 202 / 204 中第一个存在的）。
     *
     * @param  array $op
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
     * 取请求体 schema。
     *
     * @param  array  $op
     * @param  string $kind
     * @access private
     * @return array
     */
    private function bodySchema(array $op, string $kind): array
    {
        if($kind === 'download') return array();
        $content = $op['requestBody']['content'] ?? array();
        if(isset($content['application/json']))      return $content['application/json']['schema'] ?? array();
        if(isset($content['multipart/form-data']))    return $content['multipart/form-data']['schema'] ?? array();
        if(isset($content['application/x-www-form-urlencoded'])) return $content['application/x-www-form-urlencoded']['schema'] ?? array();
        return array();
    }

    /**
     * 取路径参数（按路径中出现顺序）。
     *
     * @param  string $path    路径模板
     * @param  array  $pathDef
     * @param  string $http
     * @access private
     * @return array
     */
    private function pathParamsFor(string $path, array $pathDef, string $http): array
    {
        $params = $this->parametersFor($pathDef, $pathDef[$http] ?? array(), 'path');
        usort($params, function(array $a, array $b) use ($path): int {
            $left  = strpos($path, '{' . $a['name'] . '}');
            $right = strpos($path, '{' . $b['name'] . '}');
            return ($left === false ? PHP_INT_MAX : $left) <=> ($right === false ? PHP_INT_MAX : $right);
        });
        return $params;
    }

    /**
     * 合并 path 级与 operation 级的 parameters，按 in 过滤。
     *
     * @param  array  $pathDef
     * @param  array  $op
     * @param  string $in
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

    // ---------------------------------------------------------------------
    // 资源类代码生成 / code
    // ---------------------------------------------------------------------

    /**
     * 生成 lib/zaisdk/zairesources.class.php。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderResources(array $model): string
    {
        $out  = "<?php\ndeclare(strict_types=1);\n";
        $out .= $this->generatedDocblock('资源类（10 个资源 / 72 个方法）');
        $out .= "\n";

        foreach(self::RESOURCE_CLASS as $resource => $class)
        {
            $out .= $this->renderResourceClass($resource, $class, $model[$resource]);
        }

        $out .= $this->renderMapClass($model);
        return $out;
    }

    /**
     * 生成单个资源类。
     *
     * @param  string $resource
     * @param  string $class
     * @param  array  $methods
     * @access private
     * @return string
     */
    private function renderResourceClass(string $resource, string $class, array $methods): string
    {
        $title = self::RESOURCE_TITLE[$resource] ?? $resource;
        $out   = "\n/**\n * {$title} 资源（{$resource}，共 " . count($methods) . " 个方法）。\n *\n * @package zaisdk\n */\n";
        $out  .= "class {$class} extends zaiResource\n{\n";

        $first = true;
        foreach($methods as $method => $meta)
        {
            if(!$first) $out .= "\n";
            $first = false;
            $out  .= $this->renderMethod($meta);
        }

        $out .= "}\n";
        return $out;
    }

    /**
     * 生成一个资源方法。
     *
     * @param  array $meta
     * @access private
     * @return string
     */
    private function renderMethod(array $meta): string
    {
        $params    = array();
        $args      = array();
        $pathArgs  = array();
        foreach($meta['pathParams'] as $param)
        {
            $var         = '$' . $this->phpName($param['name']);
            $params[]    = 'string ' . $var;
            $pathArgs[]  = "'" . $param['name'] . "' => " . $var;
        }

        $hasQuery = !empty($meta['queryParams']);
        $hasBody  = !empty($meta['bodySchema']) && $meta['kind'] !== 'download';

        if($hasQuery) $params[] = 'array $query = array()';
        if($hasBody)  $params[] = 'array $body = array()';
        $params[] = 'array $options = array()';

        $call = array();
        $call[] = "'{$meta['http']}'";
        $call[] = "'{$meta['path']}'";
        $call[] = 'array(' . implode(', ', $pathArgs) . ')';

        if($meta['kind'] === 'stream')
        {
            $call[] = 'array()';
            $call[] = $hasBody ? '$body' : 'array()';
            $call[] = '$options';
            $body   = 'return $this->callStream(' . implode(', ', $call) . ');';
        }
        elseif($meta['kind'] === 'download')
        {
            $call[] = $hasQuery ? '$query' : 'array()';
            $call[] = '$options';
            $body   = 'return $this->callDownload(' . implode(', ', $call) . ');';
        }
        elseif($meta['kind'] === 'upload')
        {
            $call[] = 'array()';
            $call[] = $hasBody ? '$body' : 'array()';
            $call[] = '$options';
            $body   = 'return $this->callUpload(' . implode(', ', $call) . ');';
        }
        else
        {
            $call[] = $hasQuery ? '$query' : 'array()';
            $call[] = $hasBody ? '$body' : 'array()';
            $call[] = '$options';
            $body   = 'return $this->call(' . implode(', ', $call) . ');';
        }

        $doc  = "    /**\n";
        $doc .= "     * " . ($meta['summary'] !== '' ? $meta['summary'] : $meta['name']) . "\n";
        $doc .= "     *\n";
        $doc .= "     * {$meta['http']} {$meta['path']}\n";
        if($meta['description'] !== '') $doc .= "     * " . str_replace("\n", ' ', $meta['description']) . "\n";
        $doc .= "     *\n";
        foreach($meta['pathParams'] as $param)
        {
            $doc .= "     * @param  string \${$this->phpName($param['name'])}";
            $desc = trim((string)($param['schema']['description'] ?? ''));
            $doc .= str_repeat(' ', max(1, 24 - strlen($this->phpName($param['name'])))) . ($desc !== '' ? $desc : $param['name']) . "\n";
        }
        if($hasQuery) $doc .= "     * @param  array  \$query   查询参数\n";
        if($hasBody)  $doc .= "     * @param  array  \$body    请求体\n";
        $doc .= "     * @param  array  \$options 请求选项：headers / timeout / cancel\n";
        $doc .= "     * @access public\n";
        $doc .= "     * @return " . $this->returnType($meta) . "\n";
        $doc .= "     */\n";

        $signature = "    public function {$meta['name']}(" . implode(', ', $params) . ")";
        if($meta['kind'] === 'stream')      $signature .= ": \\Generator";
        elseif($meta['kind'] === 'download') $signature .= ": string";
        else                                 $signature .= ": array";

        return $doc . $signature . "\n    {\n        " . $body . "\n    }\n";
    }

    /**
     * 方法返回类型注释。
     *
     * @param  array $meta
     * @access private
     * @return string
     */
    private function returnType(array $meta): string
    {
        if($meta['kind'] === 'stream')   return 'Generator<array> 事件流（data / done）';
        if($meta['kind'] === 'download') return 'string 二进制内容';
        $fields = $this->topLevelFields($meta['responseSchema']);
        if(!$fields) return 'array';
        return 'array {' . implode(', ', $fields) . '}';
    }

    /**
     * 生成 zaiResources 映射类（供测试与文档使用）。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderMapClass(array $model): string
    {
        $out  = "\n/**\n * SDK 资源与方法映射表（生成；供测试与文档使用）。\n *\n * @package zaisdk\n */\n";
        $out .= "final class zaiResources\n{\n    /** @var array<string, array<string, array>> */\n    public const MAP = array(\n";
        foreach($model as $resource => $methods)
        {
            $out .= "        '{$resource}' => array(\n";
            foreach($methods as $name => $meta)
            {
                $out .= "            '{$name}' => array(\n";
                $out .= "                'http'    => '{$meta['http']}',\n";
                $out .= "                'path'    => '{$meta['path']}',\n";
                $out .= "                'kind'    => '{$meta['kind']}',\n";
                $out .= "                'params'  => array(" . implode(', ', array_map(function(array $p): string { return "'{$p['name']}'"; }, $meta['pathParams'])) . "),\n";
                $out .= "                'query'   => " . (!empty($meta['queryParams']) ? 'true' : 'false') . ",\n";
                $out .= "                'body'    => " . (!empty($meta['bodySchema']) && $meta['kind'] !== 'download' ? 'true' : 'false') . ",\n";
                $out .= "                'summary' => '" . $this->escapeForCode($meta['summary']) . "',\n";
                $out .= "            ),\n";
            }
            $out .= "        ),\n";
        }
        $out .= "    );\n\n";
        $out .= "    /**\n     * 取全部资源名。\n     *\n     * @access public\n     * @return array\n     */\n";
        $out .= "    public static function resources(): array\n    {\n        return array_keys(self::MAP);\n    }\n\n";
        $out .= "    /**\n     * 统计方法总数。\n     *\n     * @access public\n     * @return int\n     */\n";
        $out .= "    public static function methodCount(): int\n    {\n        \$count = 0;\n        foreach(self::MAP as \$methods) \$count += count(\$methods);\n        return \$count;\n    }\n}\n";
        return $out;
    }

    /**
     * 生成文件头部注释。
     *
     * @param  string $title
     * @access private
     * @return string
     */
    private function generatedDocblock(string $title): string
    {
        return "/**\n * ZAI PHP SDK - {$title}。\n *\n * 本文件由 misc/zai_sdk.php 生成，请勿手工修改。\n"
             . " * @generated-from {$this->specSource}\n * @openapi-version {$this->specVersion}\n * @spec-sha256 {$this->specHash}\n"
             . " *\n * @package zaisdk\n */\n";
    }

    // ---------------------------------------------------------------------
    // 文档站 / docs
    // ---------------------------------------------------------------------

    /**
     * 生成 index.html。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderIndex(array $model): string
    {
        $total = 0;
        foreach($model as $methods) $total += count($methods);

        $body  = $this->hero('禅道 ZAI PHP SDK', '把 ZAI v8 接入禅道应用：' . count($model) . ' 类资源 / ' . $total . ' 个方法，令牌自动续期、SSE 流式、文件上传下载与统一错误模型。');
        $body .= "<section id=\"quickstart\">\n<h2>快速开始</h2>\n";
        $body .= "<p>SDK 位于 <code>lib/zaisdk/</code>，随禅道发布包一起提供，无需安装依赖。</p>\n";
        $body .= "<h3>在禅道内部使用</h3>\n" . $this->code('php', <<<'PHP'
$app->loadClass('zaisdk');                 // 或 $app->loadClass('zaisdk', true) 仅导入

$client = zaiSdk::fromSetting($setting, $userID);   // 由 ZAI 设置构造（host / port / appID / token / adminToken）
$models = $client->models->list();
PHP) . "\n";
        $body .= "<h3>独立使用（不依赖禅道运行时）</h3>\n" . $this->code('php', <<<'PHP'
require_once '/path/to/lib/zaisdk/zaisdk.class.php';

$client = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.example.com/v8',
    'tokenProvider' => zaiTokenProvider::fromCredentials($appID, $appKey, $userID),
));

$agents  = $client->agents->list();
$agentID = $agents['agents'][0]['id'];

$session   = $client->sessions->create($agentID, array('title' => '文档助手'));
$sessionID = $session['session']['id'];

$content = array(array('type' => 'input_text', 'text' => '用一句话介绍自己'));
$reply   = $client->messages->send($sessionID, array('content' => $content));
PHP) . "\n";
        $body .= "<h3>一条完整的生成链路</h3>\n" . $this->code('php', <<<'PHP'
$content = array(array('type' => 'input_text', 'text' => '解释这段代码'));
foreach($client->messages->stream($sessionID, array('content' => $content)) as $event)
{
    if($event['type'] === 'done') break;
    echo $event['event'] . ': ' . $event['rawData'] . "\n";
}
PHP) . "\n";
        $body .= "</section>\n";

        $body .= "<section id=\"capability\">\n<h2>能力对照</h2>\n";
        $body .= '<p>与参考实现 <a href="https://f.sh.oop.cc/zai-sdk" target="_blank" rel="noreferrer">zai-sdk</a>（TypeScript 前端 SDK，非官方，同样基于 openapi 实现）保持一致的能力面，差异仅限语言能力：</p>' . "\n";
        $body .= $this->table(array('能力', '参考实现', '本 SDK'), array(
            array('接口面', '10 类资源 / 71 个 HTTP 操作 / 72 个方法', '完全一致（见<a href="api.html">接口参考</a>）'),
            array('Token', 'credentials 本地签发或 fetchToken 回调；默认 1000 / 60 秒', '一致，并额外支持管理密钥（ak-）'),
            array('流式', '异步迭代器事件流（data / done）', 'Generator 事件流，事件结构一致'),
            array('文件', 'Blob / FormData，下载返回 Blob', 'CURLFile / 内容字符串，下载返回二进制字符串'),
            array('错误', 'ZAIClientError：6 个稳定 code', 'zaiClientError：同 6 个 code 与附加字段'),
            array('类型', '完整 TypeScript 类型', '请求体与响应顶层 array-shape docblock'),
            array('重试', '不自动重试、不自动执行工具', '一致'),
        )) . "\n</section>\n";

        $body .= "<section id=\"next\">\n<h2>下一步</h2>\n<ul>\n";
        $body .= "<li><a href=\"guide.html\">使用指南</a>：Token 与续期、请求选项、流式、上传下载、错误处理、禅道集成。</li>\n";
        $body .= "<li><a href=\"api.html\">接口参考</a>：{$total} 个方法的签名、参数、返回字段与 PHP 示例。</li>\n";
        $body .= "</ul>\n</section>\n";

        return $this->page('index', '禅道 ZAI PHP SDK', $model, $body);
    }

    /**
     * 生成 guide.html。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderGuide(array $model): string
    {
        $body  = $this->hero('使用指南', 'Token 与自动续期、请求配置、流式响应、文件上传下载、错误处理与禅道集成。');

        $body .= "<section id=\"token\">\n<h2>Token 与自动续期</h2>\n";
        $body .= '<p>两种来源互斥：<code>credentials</code> 本地签发，或 <code>fetchToken</code> 从业务后端取 Token。</p>' . "\n";
        $body .= $this->code('php', <<<'PHP'
// 服务端本地签发
$provider = zaiTokenProvider::fromCredentials($appID, $appKey, $userID);        // expiresInSeconds 默认 1000

// 浏览器/前端场景：由业务后端下发 Token
$provider = zaiTokenProvider::fromCallback(function(): array {
    return array('token' => $token, 'expiresAt' => $expiresAt);
}, 60);

// 手动签发
$token  = zaiSdk::createToken($appID, $appKey, $userID, time() + 1000);
$admin  = zaiSdk::createAdminToken($appID, $adminKey, $userID, time() + 1000);
PHP) . "\n";
        $body .= "<ul>\n";
        $body .= "<li>首次请求取 Token；剩余有效期 ≤ <code>refreshBeforeSeconds</code>（默认 60 秒）时，在下一次请求前刷新。</li>\n";
        $body .= "<li>并发请求共享一次刷新，没有后台定时器；刷新失败后下次调用可再次尝试。</li>\n";
        $body .= "<li>新 Token 仍有效但已进入窗口时，本次调用直接使用，不会循环刷新。</li>\n";
        $body .= "<li><code>expiresAt</code> / <code>expiredTime</code> 都是 Unix <strong>秒</strong>；切换登录用户时重建提供者与客户端。</li>\n";
        $body .= "</ul>\n</section>\n";

        $body .= "<section id=\"options\">\n<h2>客户端与请求配置</h2>\n";
        $body .= $this->code('php', <<<'PHP'
$client = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.example.com/v8',   // 或以 /v8 结尾的同源路径
    'tokenProvider' => $provider,
    'timeout'       => 30,
    'headers'       => array('X-Request-ID' => 'req-123'),
));

// 每个方法最后都可传请求选项
$client->models->list(array(), array('timeout' => 10, 'headers' => array('X-Trace' => '1')));
PHP) . "\n";
        $body .= $this->table(array('选项', '类型', '说明'), array(
            array('<code>headers</code>', 'array', '追加请求头'),
            array('<code>timeout</code>', 'int', '秒；触发后按 <code>aborted</code> 处理'),
            array('<code>cancel</code>', 'callable', '返回 true 视为取消，按 <code>aborted</code> 处理'),
        )) . "\n</section>\n";

        $body .= "<section id=\"stream\">\n<h2>流式响应（SSE）</h2>\n";
        $body .= "<p><code>messages->send()</code> 固定 JSON，<code>messages->stream()</code> 固定 SSE（请求头 <code>Accept: text/event-stream</code>），调用方不需要传 stream 开关。</p>\n";
        $body .= $this->code('php', <<<'PHP'
foreach($client->messages->stream($sessionID, array('content' => array(array('type' => 'input_text', 'text' => '解释一下这段代码')))) as $event)
{
    if($event['type'] === 'done') break;     // 服务端 [DONE] 已到达
    // $event = array('type' => 'data', 'event' => 'message', 'id' => null, 'rawData' => '...', 'data' => array(...))
    echo $event['event'] . ': ' . $event['rawData'] . "\n";
}
PHP) . "\n";
        $body .= "<ul>\n";
        $body .= "<li>事件结构：<code>{type:'data', event, id?, rawData, data}</code> 与 <code>{type:'done'}</code>；<code>event</code> 默认为 <code>message</code>。</li>\n";
        $body .= "<li>SDK 保留完整 chunk（所有 choice、工具调用增量、usage 与新字段），不自动抽取文本、不自动执行工具。</li>\n";
        $body .= "<li>异常 JSON、错误事件、无效 UTF-8、超过 1 MiB 解析缓冲、未收到 <code>[DONE]</code> 就结束都会抛 <code>invalid-response</code>；网络读取失败 <code>network</code>；超时与取消 <code>aborted</code>。</li>\n";
        $body .= "<li>流不自动重试或重连；提前结束迭代即释放连接。</li>\n</ul>\n</section>\n";

        $body .= "<section id=\"files\">\n<h2>文件上传与下载</h2>\n";
        $body .= $this->code('php', <<<'PHP'
// 上传：内容或本地文件路径
$client->sessions->uploadFile($sessionID, array('path' => 'input/report.txt', 'filename' => 'report.txt', 'content' => $text));
$client->sessions->uploadFile($sessionID, array('path' => 'input/report.txt', 'file' => '/tmp/report.txt'));

// 读取（JSON 规范结构）与下载（二进制）
$file   = $client->sessions->readFile($sessionID, array('path' => 'input/report.txt'));
$binary = $client->sessions->downloadFile($sessionID, array('path' => 'input/report.txt'));
PHP) . "\n";
        $body .= "<p>上传自动构造 multipart，调用方不要设置 <code>Content-Type</code>；仓库文件同样提供 readFile / downloadFile，需额外传 Agent、工作区与仓库 ID。</p>\n</section>\n";

        $body .= "<section id=\"errors\">\n<h2>错误处理</h2>\n";
        $body .= $this->code('php', <<<'PHP'
try
{
    $client->agents->list();
}
catch(zaiClientError $e)
{
    if($e->getCode() === 'authentication') { /* 检查凭据、有效期与权限 */ }
    elseif($e->getCode() === 'aborted')    { /* 取消或超时 */ }
    else                                   { error_log($e->getCode() . ' ' . $e->status . ' ' . $e->method . ' ' . $e->path); }
}
PHP) . "\n";
        $body .= $this->table(array('code', '含义', '建议'), array(
            array('<code>authentication</code>', 'Token 获取失败、无效 Token，或 HTTP 401 / 403', '检查凭据、有效期、用户身份与权限'),
            array('<code>http</code>', '除 401 / 403 外的非成功 HTTP 响应', '检查 status、body 与接口参数'),
            array('<code>network</code>', '连接或响应读取失败', '检查网络与代理；重试前确认操作可重复'),
            array('<code>aborted</code>', '主动取消或超时', '按应用的取消或超时流程处理'),
            array('<code>invalid-input</code>', '无法构造请求、无效路径 ID、上传格式或配置错误', '修正调用参数'),
            array('<code>invalid-response</code>', '意外成功状态、错误媒体类型、无效 JSON / SSE', '核对 API 版本与服务端响应'),
        )) . "\n";
        $body .= "<p>正常 HTTP 内的业务结果（如 <code>ok: false</code>）原样返回，不抛异常；SDK 不自动重试、不重连、不执行工具。</p>\n</section>\n";

        $body .= "<section id=\"zentao\">\n<h2>禅道集成</h2>\n";
        $body .= "<ul>\n";
        $body .= '<li><code>zaiSdk::fromSetting($setting, $userID)</code> 由 ZAI 设置构造客户端：host / port 拼 baseUrl，<code>token</code> 用于 <code>ek-</code>、<code>adminToken</code> 用于 <code>ak-</code>。</li>' . "\n";
        $body .= '<li>调用方显式传 <code>$userID</code>：工作流 AI 用共享身份，普通能力用当前账号。</li>' . "\n";
        $body .= "<li><code>bin/kx</code> 在单实例模式下注入公司第一个超管以通过 <code>isLogon()</code> 校验，令牌 <code>user_id</code> 仍为共享身份。</li>\n";
        $body .= "<li>调试建议：<code>zaiClientError</code> 的 <code>status</code> / <code>body</code> / <code>path</code> 足够定位；需要完整会话轨迹时按 session id 查询服务端。</li>\n";
        $body .= "</ul>\n</section>\n";

        return $this->page('guide', '使用指南 · 禅道 ZAI PHP SDK', $model, $body);
    }

    /**
     * 生成 api.html。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderApi(array $model): string
    {
        $total = 0;
        foreach($model as $methods) $total += count($methods);

        $body = $this->hero('接口参考', $total . ' 个方法，按资源分组；路径相对 baseUrl（通常以 /v8 结尾）。');

        $body .= "<section id=\"api-index\">\n<h2>资源索引</h2>\n<ul class=\"resource-index\">\n";
        foreach($model as $resource => $methods)
        {
            $body .= '<li data-resource="' . $this->escape($resource) . '"><a href="#' . $this->anchor($resource) . '">' . $this->escape(self::RESOURCE_TITLE[$resource] ?? $resource) . '</a> <span class="muted">' . $resource . ' · ' . count($methods) . ' 个方法</span></li>' . "\n";
        }
        $body .= "</ul>\n</section>\n";

        foreach($model as $resource => $methods)
        {
            $body .= '<section id="' . $this->anchor($resource) . '" class="resource">' . "\n";
            $body .= '<h2>' . $this->escape(self::RESOURCE_TITLE[$resource] ?? $resource) . ' <span class="muted">' . $resource . ' · ' . count($methods) . ' 个方法</span></h2>' . "\n";

            foreach($methods as $name => $meta)
            {
                $body .= $this->renderMethodDoc($meta);
            }
            $body .= "</section>\n";
        }

        return $this->page('api', '接口参考 · 禅道 ZAI PHP SDK', $model, $body);
    }

    /**
     * 渲染单个方法的文档卡片。
     *
     * @param  array $meta
     * @access private
     * @return string
     */
    private function renderMethodDoc(array $meta): string
    {
        $anchor = $this->anchor($meta['resource'] . '-' . $meta['name']);
        $title  = $meta['summary'] !== '' ? $meta['summary'] : $meta['name'];

        $searchText = $meta['resource'] . ' ' . $meta['name'] . ' ' . $title . ' ' . $meta['http'] . ' ' . $meta['path'];
        if(!empty($meta['specSummary']))     $searchText .= ' ' . $meta['specSummary'];
        if(!empty($meta['specDescription'])) $searchText .= ' ' . $meta['specDescription'];
        $out  = '<article class="method" id="' . $anchor . '" data-search="' . $this->escape($searchText) . '">' . "\n";
        $out .= '<h3><span class="badge http-' . strtolower($meta['http']) . '">' . $meta['http'] . '</span> ' . $this->escape($title) . '<a class="anchor" href="#' . $anchor . '" title="该接口的锚点链接">#</a></h3>' . "\n";
        $out .= '<p class="endpoint"><code>' . $this->escape($meta['http'] . ' ' . $meta['path']) . '</code> <span class="muted">→ ' . $this->escape($meta['successCode']) . '</span></p>' . "\n";
        if($meta['description'] !== '') $out .= '<p>' . $this->escape($meta['description']) . '</p>' . "\n";
        $note = self::API_NOTES[$meta['resource'] . '.' . $meta['name']] ?? '';
        if($note !== '') $out .= '<p class="note">' . $this->escape($note) . '</p>' . "\n";

        $out .= '<h4>调用签名</h4>' . "\n" . $this->code('php', $this->signatureFor($meta), true) . "\n";
        $out .= '<h4>调用示例</h4>' . "\n" . $this->code('php', $this->exampleFor($meta)) . "\n";

        if($meta['pathParams'])
        {
            $rows = array();
            foreach($meta['pathParams'] as $param) $rows[] = array('<code>' . $this->escape($param['name']) . '</code>', 'string', '必填', $this->escape($this->text((string)($param['schema']['description'] ?? ''))));
            $out .= '<h4>路径参数</h4>' . "\n" . $this->table(array('名称', '类型', '必填', '说明'), $rows) . "\n";
        }
        if($meta['queryParams'])
        {
            $rows = array();
            foreach($meta['queryParams'] as $param) $rows[] = array('<code>' . $this->escape($param['name']) . '</code>', $this->typeLabel($param['schema'] ?? array()), !empty($param['required']) ? '必填' : '可选', $this->escape($this->text((string)($param['schema']['description'] ?? ''))));
            $out .= '<h4>查询参数</h4>' . "\n" . $this->table(array('名称', '类型', '必填', '说明'), $rows) . "\n";
        }
        if(!empty($meta['bodySchema']))
        {
            $out .= '<h4>请求体</h4>' . "\n" . $this->fieldsHtml($meta['bodySchema'], 0) . "\n";
            if($meta['kind'] === 'upload') $out .= '<p class="muted">上传接口：<code>file</code> 可传本地路径、<code>CURLFile</code>，或 <code>array(\'content\' => string, \'filename\' => string)</code>。</p>' . "\n";
        }
        if(!empty($meta['responseSchema']))
        {
            $out .= '<h4>返回结构（' . $this->escape($meta['successCode']) . '）</h4>' . "\n" . $this->fieldsHtml($meta['responseSchema'], 0) . "\n";
        }
        elseif($meta['kind'] === 'download')
        {
            $out .= '<h4>返回结构</h4>' . "\n" . '<p>二进制内容（<code>application/octet-stream</code>），以字符串返回。</p>' . "\n";
        }

        $out .= "</article>\n";
        return $out;
    }

    /**
     * 生成调用签名代码块内容。
     *
     * @param  array $meta
     * @access private
     * @return string
     */
    private function signatureFor(array $meta): string
    {
        $params = array();
        foreach($meta['pathParams'] as $param) $params[] = 'string $' . $this->phpName($param['name']);
        if($meta['queryParams']) $params[] = 'array $query = array()';
        if(!empty($meta['bodySchema']) && $meta['kind'] !== 'download') $params[] = 'array $body = array()';
        $params[] = 'array $options = array()';

        $return = $meta['kind'] === 'stream' ? 'Generator' : ($meta['kind'] === 'download' ? 'string' : 'array');
        return '$client->' . $meta['resource'] . '->' . $meta['name'] . '(' . implode(', ', $params) . '): ' . $return;
    }

    /**
     * 生成调用示例。
     *
     * @param  array $meta
     * @access private
     * @return string
     */
    private function exampleFor(array $meta): string
    {
        /* 上传接口给出可直接照抄的写法（SDK 支持 content 便捷写法，会组装成规范要求的 file 字段）。 */
        if($meta['kind'] === 'upload')
        {
            $pathArgs = array();
            foreach($meta['pathParams'] as $param)
            {
                $value    = $param['name'] === 'version' ? 'v1' : 'your-' . str_replace('_', '-', $param['name']);
                $pathArgs[] = "'" . $value . "'";
            }
            return '$client->' . $meta['resource'] . '->' . $meta['name'] . '(' . implode(', ', $pathArgs) . ', array('
                 . "\n    'path'     => 'input/report.txt',"
                 . "\n    'filename' => 'report.txt',"
                 . "\n    'content'  => \$binary,   // 也可用 'file' => '/tmp/report.txt' 传本地文件"
                 . "\n));";
        }

        $args = array();
        foreach($meta['pathParams'] as $param)
        {
            $name   = $param['name'];
            $args[] = "'" . ($name === 'version' ? 'v1' : 'your-' . str_replace('_', '-', $name)) . "'";
        }
        if(!empty($meta['bodySchema']))
        {
            $sample = $this->sampleBody($meta['bodySchema']);
            $args[] = $this->phpArray($sample, 1);
        }
        $call = '$client->' . $meta['resource'] . '->' . $meta['name'] . '(' . implode(', ', $args) . ');';
        if($meta['kind'] === 'stream') $call = 'foreach(' . rtrim($call, ';') . ' as $event) { /* $event[\'type\'] === \'done\' 结束 */ }';
        if($meta['kind'] === 'download') $call = '$binary = ' . $call;
        return $call;
    }

    /**
     * 构造请求体示例。
     *
     * @param  array $schema
     * @access private
     * @return array
     */
    private function sampleBody(array $schema): array
    {
        $props = $schema['properties'] ?? array();
        if(!$props && ($schema['type'] ?? '') === 'array') $props = $schema['items']['properties'] ?? array();

        $sample = array();
        $count  = 0;
        foreach($props as $name => $prop)
        {
            if($count++ >= 5) break;
            $sample[$name] = $this->sampleValue($prop);
        }
        return $sample;
    }

    /**
     * 依据 schema 生成示例值。
     *
     * @param  array $schema
     * @access private
     * @return mixed
     */
    private function sampleValue(array $schema)
    {
        if(isset($schema['enum']) && $schema['enum']) return $schema['enum'][0];
        $type = $schema['type'] ?? (isset($schema['oneOf']) ? 'object' : 'string');
        if(is_array($type)) $type = $type[0];
        if($type === 'boolean') return true;
        if($type === 'integer' || $type === 'number') return 1;
        if($type === 'array') return array($this->sampleValue($schema['items'] ?? array()));
        if($type === 'object') return $this->sampleBody($schema);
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
        $pad  = str_repeat('    ', $depth + 1);
        $out  = "array(\n";
        foreach($data as $key => $value)
        {
            $out .= $pad . "'" . $this->escape((string)$key) . "' => ";
            if(is_array($value)) $out .= str_replace("\n", "\n" . $pad, $this->phpArray($value, $depth + 1));
            elseif(is_bool($value))   $out .= $value ? 'true' : 'false';
            elseif(is_int($value))    $out .= (string)$value;
            else                      $out .= "'" . $this->escape((string)$value) . "'";
            $out .= ",\n";
        }
        return $out . str_repeat('    ', $depth) . ')';
    }

    /**
     * 递归渲染字段表。
     *
     * @param  array $schema
     * @param  int   $depth
     * @access private
     * @return string
     */
    private function fieldsHtml(array $schema, int $depth): string
    {
        $schema = $this->effectiveSchema($schema);
        $props  = $schema['properties'] ?? array();
        if(!$props && ($schema['type'] ?? '') === 'array') return $this->fieldsHtml($schema['items'] ?? array(), $depth);
        if(!$props) return '<p class="muted">' . $this->escape($this->typeLabel($schema)) . '</p>';
        if($depth >= self::MAX_FIELD_DEPTH) return '<p class="muted">嵌套层级已截断，完整定义见规范。</p>';

        $required = array_flip($schema['required'] ?? array());
        $rows     = array();
        foreach($props as $name => $prop)
        {
            $prop = $this->effectiveSchema($prop);
            $rows[] = array(
                '<code>' . $this->escape((string)$name) . '</code>',
                $this->escape($this->typeLabel($prop)),
                isset($required[$name]) ? '必填' : '可选',
                $this->escape($this->text((string)($prop['description'] ?? ''))),
                $this->nestedFieldHtml($prop, $depth),
            );
        }
        return $this->table(array('字段', '类型', '必填', '说明', '嵌套'), $rows);
    }

    /**
     * 嵌套字段渲染（折叠）。
     *
     * @param  array $schema
     * @param  int   $depth
     * @access private
     * @return string
     */
    private function nestedFieldHtml(array $schema, int $depth): string
    {
        $schema = $this->effectiveSchema($schema);
        $type   = $schema['type'] ?? '';
        if($type === 'array')
        {
            $items = $this->effectiveSchema($schema['items'] ?? array());
            if(empty($items['properties'])) return '<span class="muted">—</span>';
            return '<details><summary>展开</summary>' . $this->fieldsHtml($items, $depth + 1) . '</details>';
        }
        if($type === 'object' && !empty($schema['properties']))
        {
            return '<details><summary>展开</summary>' . $this->fieldsHtml($schema, $depth + 1) . '</details>';
        }
        return '<span class="muted">—</span>';
    }

    /**
     * 解析 anyOf / oneOf / allOf / \$ref。
     *
     * @param  array $schema
     * @access private
     * @return array
     */
    private function effectiveSchema(array $schema): array
    {
        if(isset($schema['$ref']))
        {
            $ref = str_replace('#/', '', (string)$schema['$ref']);
            $parts = explode('/', $ref);
            $node = $this->spec;
            foreach($parts as $part) $node = $node[$part] ?? array();
            return is_array($node) ? $node : array();
        }
        foreach(array('oneOf', 'anyOf') as $key)
        {
            if(!empty($schema[$key]) && is_array($schema[$key]))
            {
                $first = $schema[$key][0];
                if(count($schema[$key]) === 1) return $this->effectiveSchema($first);
                $merged = array('type' => 'object', 'properties' => array(), 'description' => $schema['description'] ?? '');
                $types  = array();
                foreach($schema[$key] as $variant)
                {
                    $variant = $this->effectiveSchema($variant);
                    if(isset($variant['type']) && is_string($variant['type'])) $types[] = $variant['type'];
                    foreach(($variant['properties'] ?? array()) as $name => $prop) $merged['properties'][$name] = $prop;
                }
                if($types) $merged['type'] = implode(' | ', array_unique($types));
                return $merged['properties'] ? $merged : array('type' => implode(' | ', array_unique($types)));
            }
        }
        if(!empty($schema['allOf']) && is_array($schema['allOf']))
        {
            $merged = array('type' => 'object', 'properties' => array());
            foreach($schema['allOf'] as $part)
            {
                $part = $this->effectiveSchema($part);
                foreach(($part['properties'] ?? array()) as $name => $prop) $merged['properties'][$name] = $prop;
                if(!empty($part['required'])) $merged['required'] = array_merge($merged['required'] ?? array(), $part['required']);
            }
            return $merged;
        }
        return $schema;
    }

    /**
     * 类型标签。
     *
     * @param  array $schema
     * @access private
     * @return string
     */
    private function typeLabel(array $schema): string
    {
        $schema = $this->effectiveSchema($schema);
        if(!empty($schema['enum'])) return implode(' | ', array_map(function($v): string { return '"' . $v . '"'; }, $schema['enum']));
        $type = $schema['type'] ?? '';
        if(is_array($type)) $type = implode(' | ', $type);
        if($type === 'array')
        {
            $items = $this->effectiveSchema($schema['items'] ?? array());
            return $this->typeLabel($items) . '[]';
        }
        if($type === '' && !empty($schema['properties'])) return 'object';
        $extra = array();
        if(isset($schema['default']))  $extra[] = '默认 ' . json_encode($schema['default'], JSON_UNESCAPED_UNICODE);
        if(isset($schema['minimum']))  $extra[] = '≥ ' . $schema['minimum'];
        if(isset($schema['maximum']))  $extra[] = '≤ ' . $schema['maximum'];
        if(isset($schema['minLength'])) $extra[] = '长度 ≥ ' . $schema['minLength'];
        return $type . ($extra ? '（' . implode('，', $extra) . '）' : '');
    }

    /**
     * 取 schema 顶层字段名（用于返回类型注释）。
     *
     * @param  array $schema
     * @access private
     * @return array
     */
    private function topLevelFields(array $schema): array
    {
        $schema = $this->effectiveSchema($schema);
        $fields = array();
        foreach(($schema['properties'] ?? array()) as $name => $prop)
        {
            $prop     = $this->effectiveSchema($prop);
            $fields[] = $name . ': ' . $this->typeLabel($prop);
        }
        return $fields;
    }

    // ---------------------------------------------------------------------
    // 页面骨架 / layout
    // ---------------------------------------------------------------------

    /**
     * 生成页面。
     *
     * @param  string $current
     * @param  string $title
     * @param  array  $model
     * @param  string $body
     * @access private
     * @return string
     */
    private function page(string $current, string $title, array $model, string $body): string
    {
        $nav = '';
        foreach(array('index' => '概览', 'guide' => '使用指南', 'api' => '接口参考') as $file => $label)
        {
            $active = $file === $current ? ' class="active"' : '';
            $nav .= '<a href="' . $file . '.html"' . $active . '>' . $label . '</a>' . "\n";
        }

        $footer = '本页由 <code>misc/zai_sdk.php</code> 生成 · OpenAPI ' . $this->escape($this->specVersion)
                . ' · <code>' . $this->escape(substr($this->specHash, 0, 12)) . '</code> · 来源 ' . $this->escape($this->specSource);

        return '<!doctype html>' . "\n"
             . '<html lang="zh-cn">' . "\n"
             . '<head>' . "\n" . '<meta charset="utf-8">' . "\n" . '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n"
             . '<title>' . $this->escape($title) . '</title>' . "\n"
             . '<meta name="color-scheme" content="light dark">' . "\n"
             . '<script>/* 在样式表之前恢复主题，避免深色主题下切换页面时先闪浅色。 */(function(){try{var t=localStorage.getItem("zai-doc-theme");var d=document.documentElement;if(t==="dark"||t==="light")d.setAttribute("data-theme",t);d.style.backgroundColor=d.getAttribute("data-theme")==="dark"?"#0f1116":"#ffffff";}catch(e){}})();</script>' . "\n"
             . '<link rel="stylesheet" href="assets/style.css">' . "\n"
             . "</head>\n<body>\n"
             . '<header class="topbar">' . "\n"
             . '  <div class="brand"><a href="index.html">禅道 ZAI PHP SDK</a> <span class="ver">OpenAPI ' . $this->escape($this->specVersion) . '</span></div>' . "\n"
             . '  <nav class="pages">' . $nav . '</nav>' . "\n"
             . '  <div class="tools">' . "\n"
             . '    <div class="search-box">' . "\n"
             . '      <input id="search" type="search" placeholder="搜索资源或方法…" autocomplete="off">' . "\n"
             . '      <div id="search-results" class="search-results" hidden></div>' . "\n"
             . '    </div>' . "\n"
             . '    <button id="theme" type="button" title="切换主题">◐</button>' . "\n"
             . '  </div>' . "\n"
             . "</header>\n"
             . '<div class="layout">' . "\n"
             . $this->sidebar($model, $current)
             . '<main id="content">' . "\n" . $body . "</main>\n"
             . "</div>\n"
             . '<footer class="pagefooter">' . $footer . "</footer>\n"
             . '<script src="assets/app.js"></script>' . "\n"
             . "</body>\n</html>\n";
    }

    /**
     * 侧边导航。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function sidebar(array $model, string $current = ''): string
    {
        $out  = '<details class="sidebar" id="doc-nav" open>' . "\n";
        $out .= '<summary>目录与资源</summary>' . "\n";
        $out .= '<div class="sidebar-body">' . "\n";
        $out .= '<div class="group"><div class="group-title">页面</div>' . "\n";
        foreach(array('index' => '概览与快速开始', 'guide' => '使用指南', 'api' => '接口参考') as $file => $label)
        {
            $active = $file === $current ? ' class="active"' : '';
            $out .= '<a href="' . $file . '.html"' . $active . '>' . $label . '</a>' . "\n";
        }
        $out .= "</div>\n";
        $out .= '<div class="group"><div class="group-title">资源</div>' . "\n";
        foreach($model as $resource => $methods)
        {
            $out .= '<a href="api.html#' . $this->anchor($resource) . '" data-resource="' . $this->escape($resource) . '">'
                  . '<span class="label">' . $this->escape(self::RESOURCE_TITLE[$resource] ?? $resource) . '</span>'
                  . '<span class="count">' . count($methods) . '</span></a>' . "\n";
        }
        $out .= "</div>\n";
        $out .= "</div>\n";
        $out .= "</details>\n";
        return $out;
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
        return '<section class="hero">' . "\n" . '<h1>' . $this->escape($title) . '</h1>' . "\n" . '<p>' . $desc . '</p>' . "\n" . "</section>\n";
    }

    /**
     * 代码块。
     *
     * @param  string $lang
     * @param  string $code
     * @param  bool   $inline 是否单行展示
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
     * 生成 assets/style.css。
     *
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
  --content-max: 960px; --nav-w: 250px; --shadow: 0 8px 24px rgba(16, 24, 40, .08);
  --tok-comment: #6b7280; --tok-string: #0a7f4b; --tok-var: #8250df; --tok-keyword: #cf222e; --tok-number: #0550ae; --tok-func: #6639ba; --tok-punct: #4b5563;
}
html[data-theme="dark"] {
  --bg: #0f1116; --fg: #e6e6e6; --muted: #98a2b3; --line: #262b36; --line-strong: #333a48;
  --panel: #151922; --panel-strong: #1b2130; --code-bg: #0b0e14; --accent: #7aa2ff; --accent-soft: #1b2433;
  --shadow: 0 8px 24px rgba(0, 0, 0, .5);
  --tok-comment: #8b949e; --tok-string: #7ee787; --tok-var: #d2a8ff; --tok-keyword: #ff7b72; --tok-number: #79c0ff; --tok-func: #d2a8ff; --tok-punct: #c9d1d9;
}
* { box-sizing: border-box; }
body { margin: 0; background: var(--bg); color: var(--fg); font: 15px/1.65 -apple-system, "Segoe UI", "PingFang SC", "Microsoft YaHei", sans-serif; }
a { color: var(--accent); text-decoration: none; }
a:hover { text-decoration: underline; }
code { background: var(--code-bg); border: 1px solid var(--line); border-radius: 4px; padding: 1px 4px; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: 13px; }
pre { position: relative; background: var(--code-bg); border: 1px solid var(--line-strong); border-radius: 8px; padding: 12px 14px; overflow-x: auto; }
pre code { background: none; border: 0; padding: 0; font-size: 13px; }
pre[data-lang]:not(.inline) { padding-top: 26px; }
pre[data-lang]:not(.inline)::after { content: attr(data-lang); position: absolute; top: 0; right: 0; padding: 2px 8px; font-size: 11px; color: var(--muted); background: var(--panel-strong); border-left: 1px solid var(--line); border-bottom: 1px solid var(--line); border-radius: 0 8px 0 6px; text-transform: uppercase; letter-spacing: .04em; }
pre.inline { padding: 8px 10px; }
.tok-comment { color: var(--tok-comment); font-style: italic; }
.tok-string { color: var(--tok-string); }
.tok-var { color: var(--tok-var); }
.tok-keyword { color: var(--tok-keyword); }
.tok-number { color: var(--tok-number); }
.tok-func { color: var(--tok-func); }
.tok-punct { color: var(--tok-punct); }
.hidden { display: none !important; }
.topbar { position: sticky; top: 0; z-index: 20; display: flex; gap: 16px; align-items: center; padding: 8px 20px; background: var(--bg); border-bottom: 1px solid var(--line); }
.brand { font-weight: 600; white-space: nowrap; }
.brand a { color: var(--fg); }
.brand .ver { color: var(--muted); font-size: 12px; margin-left: 6px; font-weight: 400; }
.pages { display: flex; gap: 14px; }
.pages a { color: var(--fg); padding: 2px 0; border-bottom: 2px solid transparent; }
.pages a:hover { text-decoration: none; border-bottom-color: var(--line-strong); }
.pages a.active { font-weight: 600; color: var(--accent); border-bottom-color: var(--accent); }
.tools { display: flex; gap: 8px; align-items: center; margin-left: auto; }
#search { width: 240px; padding: 6px 10px; border: 1px solid var(--line); border-radius: 6px; background: var(--panel); color: var(--fg); }
#search:focus { outline: 2px solid var(--accent-soft); border-color: var(--accent); }
.search-box { position: relative; }
.search-results { position: absolute; top: calc(100% + 6px); right: 0; width: min(460px, calc(100vw - 24px)); max-height: 60vh; overflow: auto; background: var(--bg); border: 1px solid var(--line-strong); border-radius: 8px; box-shadow: var(--shadow); z-index: 30; padding: 4px; }
.search-results a { display: block; padding: 6px 8px; border-radius: 6px; color: var(--fg); }
.search-results a:hover, .search-results a.active { background: var(--panel); text-decoration: none; }
.search-empty { padding: 6px 8px; color: var(--muted); font-size: 12px; }
#theme { cursor: pointer; border: 1px solid var(--line); background: var(--panel); color: var(--fg); border-radius: 6px; padding: 5px 9px; }
#theme:hover { border-color: var(--accent); color: var(--accent); }
.layout { display: grid; grid-template-columns: var(--nav-w) minmax(0, 1fr); gap: 28px; max-width: 1280px; margin: 0 auto; padding: 20px; }
.sidebar { position: sticky; top: 68px; align-self: start; max-height: calc(100vh - 92px); overflow: auto; font-size: 14px; background: var(--panel); border: 1px solid var(--line); border-radius: 10px; padding: 6px; }
.sidebar > summary { display: none; }
.sidebar .group { margin-bottom: 16px; }
.sidebar .group:last-child { margin-bottom: 4px; }
.sidebar .group-title { color: var(--muted); font-size: 12px; letter-spacing: .04em; margin: 0 0 6px; padding: 0 8px; }
.sidebar a { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 4px 8px; border-radius: 6px; color: var(--fg); }
.sidebar a:hover { background: var(--bg); text-decoration: none; }
.sidebar a.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }
.sidebar .count { color: var(--muted); font-size: 12px; }
.muted { color: var(--muted); font-size: 12px; }
.hero { padding: 8px 0 16px; border-bottom: 1px solid var(--line); margin-bottom: 20px; }
.hero h1 { margin: 0 0 8px; font-size: 26px; }
.hero p { margin: 0; color: var(--muted); }
#content { min-width: 0; max-width: var(--content-max); }
section { margin-bottom: 32px; }
h2 { font-size: 20px; border-bottom: 1px solid var(--line); padding-bottom: 6px; }
h3 { font-size: 16px; margin-bottom: 6px; display: flex; align-items: center; flex-wrap: wrap; gap: 2px; }
.anchor { margin-left: 8px; color: var(--muted); opacity: 0; transition: opacity .15s; }
article.method:hover .anchor, .anchor:focus { opacity: 1; }
h4 { font-size: 13px; font-weight: 600; margin: 16px 0 6px; color: var(--fg); padding-left: 8px; border-left: 3px solid var(--accent); }
article.method { border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin: 0 0 18px; background: var(--panel); scroll-margin-top: 76px; }
section.resource, section.resource > h2 { scroll-margin-top: 76px; }
article.method.hidden { display: none; }
.badge { display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 6px; border-radius: 4px; background: var(--accent-soft); color: var(--accent); margin-right: 6px; white-space: nowrap; }
.badge.http-delete { background: #fde8e8; color: #b42318; }
html[data-theme="dark"] .badge.http-delete { background: #3a1b1b; color: #ff9b9b; }
.endpoint { margin: 4px 0 10px; }
.table-wrap { overflow-x: auto; margin: 6px 0 10px; }
table.fields { width: 100%; border-collapse: collapse; font-size: 13px; }
table.fields th, table.fields td { border: 1px solid var(--line); padding: 6px 8px; text-align: left; vertical-align: top; }
table.fields th { background: var(--panel-strong); font-weight: 600; white-space: nowrap; }
details summary { cursor: pointer; color: var(--accent); }
.resource-index { columns: 2; }
.pagefooter { border-top: 1px solid var(--line); color: var(--muted); font-size: 12px; padding: 14px 20px; max-width: 1280px; margin: 0 auto; }
.no-result { color: var(--muted); }
.note { background: var(--accent-soft); border-left: 3px solid var(--accent); border-radius: 4px; padding: 8px 10px; margin: 8px 0; }
@media (max-width: 900px) {
  .topbar { flex-wrap: wrap; gap: 8px 12px; padding: 8px 12px; }
  .brand { font-size: 15px; }
  .brand .ver { display: none; }
  .pages { order: 3; width: 100%; gap: 16px; font-size: 14px; overflow-x: auto; }
  .tools { margin-left: auto; }
  #search { width: 150px; }
  .layout { grid-template-columns: minmax(0, 1fr); gap: 16px; padding: 12px; }
  #content { max-width: none; }
  details.sidebar { order: 2; position: static; max-height: none; padding: 4px; }
  details.sidebar > summary { display: block; padding: 8px 10px; font-weight: 600; color: var(--fg); list-style: none; }
  details.sidebar > summary::-webkit-details-marker { display: none; }
  details.sidebar > summary::before { content: "▸ "; color: var(--muted); }
  details.sidebar[open] > summary::before { content: "▾ "; }
  details.sidebar > summary:hover { color: var(--accent); }
  .resource-index { columns: 1; }
  article.method { padding: 14px; }
  .hero h1 { font-size: 22px; }
}
CSS;
    }

    /**
     * 生成 assets/app.js（含内联搜索索引）。
     *
     * @param  array $model
     * @access private
     * @return string
     */
    private function renderJs(array $model): string
    {
        $index = array();
        foreach($model as $resource => $methods)
        {
            foreach($methods as $name => $meta)
            {
                $index[] = array(
                    't' => ($meta['summary'] !== '' ? $meta['summary'] : $name) . '（' . $resource . '->' . $name . '）',
                    'u' => 'api.html#' . $this->anchor($resource . '-' . $name),
                    's' => $meta['summary'] !== '' ? $meta['summary'] : $name,
                    'm' => $resource . '->' . $name,
                    'h' => $meta['http'],
                    'p' => $meta['path'],
                    'k' => trim($resource . ' ' . $name . ' ' . $meta['http'] . ' ' . $meta['path'] . ' ' . $meta['summary'] . ' ' . ($meta['specSummary'] ?? '') . ' ' . ($meta['specDescription'] ?? '')),
                );
            }
        }

        $json = json_encode($index, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        /* 使用 nowdoc，避免 PHP 把 JS 正则里的 \n、\\ 等转义吃掉；索引通过占位符注入。 */
        $script = <<<'JS'
/* 禅道 ZAI PHP SDK 文档站脚本（生成物，请勿手工修改） */
/* 搜索索引内联在脚本里，保证 file:// 直接打开时也能搜索（file:// 下 fetch 本地 JSON 会被拦截）。 */
var ZAI_DOC_INDEX = __ZAI_DOC_INDEX__;

(function () {
  var root = document.documentElement;
  var stored = null;
  try { stored = localStorage.getItem('zai-doc-theme'); } catch (e) { stored = null; }
  if (stored === 'dark' || stored === 'light') root.setAttribute('data-theme', stored);

  var themeBtn = document.getElementById('theme');
  if (themeBtn) themeBtn.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('zai-doc-theme', next); } catch (e) {}
  });

  /* 窄屏默认折叠目录；桌面保持展开。 */
  var nav = document.getElementById('doc-nav');
  if (nav && window.innerWidth <= 900) nav.removeAttribute('open');

  /* 转义（高亮与搜索结果共用）。 */
  function escapeHtml(text) {
    return String(text).replace(/[&<>"]/g, function (character) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[character];
    });
  }

  /* PHP 语法高亮：零依赖内联分词器，只处理 pre[data-lang="php"]。 */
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

  var search = document.getElementById('search');
  if (!search) return;
  var results = document.getElementById('search-results');
  var onApiPage = /api\.html$/.test(window.location.pathname);

  function normalize(text) { return (text || '').toLowerCase(); }
  /* 查询按空格拆分，多个关键词为 AND 关系（全部出现才算命中）；单个关键词即子串匹配。 */
  function termsOf(keyword) {
    return normalize(keyword).split(/\s+/).filter(function (term) { return term !== ''; });
  }
  function matchTerms(haystack, terms) {
    for (var i = 0; i < terms.length; i++) { if (haystack.indexOf(terms[i]) === -1) return false; }
    return true;
  }

  /* 侧栏资源与「资源索引」跟随搜索联动：无命中的资源一并隐藏。 */
  function filterResourceNav(terms, matches) {
    var items = document.querySelectorAll('[data-resource]');
    if (!items.length) return;

    var hit = {};
    if (onApiPage)
    {
      /* 接口参考页按区块里实际可见的方法卡片判定，与卡片过滤保持同一判据。 */
      var sections = document.querySelectorAll('section.resource');
      for (var s = 0; s < sections.length; s++) {
        if (sections[s].querySelectorAll('article.method:not(.hidden)').length > 0) hit[normalize(sections[s].id)] = true;
      }
    }
    else
    {
      for (var i = 0; i < matches.length; i++) hit[normalize(matches[i].m.split('->')[0])] = true;
    }

    for (var j = 0; j < items.length; j++) {
      var resource = items[j].getAttribute('data-resource');
      items[j].classList.toggle('hidden', terms.length > 0 && !hit[normalize(resource)]);
    }
  }

  /* 接口参考页：过滤方法卡片并隐藏无命中的资源分组；其余页面：只做索引跳转。 */
  function filterCards(terms) {
    var methods = document.querySelectorAll('article.method');
    if (!methods.length) return 0;

    var hits = 0;
    for (var i = 0; i < methods.length; i++) {
      var haystack = normalize(methods[i].getAttribute('data-search') + ' ' + methods[i].textContent);
      var matched = terms.length === 0 || matchTerms(haystack, terms);
      methods[i].classList.toggle('hidden', !matched);
      if (matched) hits++;
    }
    var sections = document.querySelectorAll('section.resource');
    for (var s = 0; s < sections.length; s++) {
      var visible = sections[s].querySelectorAll('article.method:not(.hidden)').length;
      sections[s].classList.toggle('hidden', terms.length > 0 && visible === 0);
    }
    return hits;
  }

  function searchIndex(terms) {
    var matches = [];
    for (var i = 0; i < ZAI_DOC_INDEX.length; i++) {
      if (matchTerms(normalize(ZAI_DOC_INDEX[i].k), terms)) matches.push(ZAI_DOC_INDEX[i]);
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

    var shown = matches.slice(0, 8);
    for (var i = 0; i < shown.length; i++) {
      var item = shown[i];
      var link = document.createElement('a');
      link.href = item.u;
      link.innerHTML = '<span class="badge http-' + normalize(item.h) + '">' + escapeHtml(item.h) + '</span> '
        + escapeHtml(item.s) + ' <span class="muted">' + escapeHtml(item.m) + ' · ' + escapeHtml(item.p) + '</span>';
      results.appendChild(link);
    }

    var status = document.createElement('div');
    status.className = 'search-empty';
    if(onApiPage) status.textContent = '命中 ' + matches.length + ' 个方法，本页已过滤；按 Enter 打开第一个';
    else          status.textContent = '命中 ' + matches.length + ' 个方法；按 Enter 或点击打开第一个';
    if(matches.length > shown.length) status.textContent += '（仅列出前 8 条，输入更多关键字可缩小范围）';
    results.appendChild(status);
    results.hidden = false;
  }

  function apply(keyword) {
    var terms   = termsOf(keyword);
    var matches = terms.length ? searchIndex(terms) : [];
    if(onApiPage) filterCards(terms);
    filterResourceNav(terms, matches);
    renderResults(keyword, matches);
  }

  search.addEventListener('input', function () { apply(search.value.trim()); });

  search.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { search.value = ''; apply(''); search.blur(); return; }
    if (event.key !== 'Enter') return;
    var firstLink = results && results.querySelector('a');
    if (firstLink) { event.preventDefault(); window.location.href = firstLink.getAttribute('href'); }
  });

  document.addEventListener('click', function (event) {
    if (!results || results.hidden) return;
    if (search.contains(event.target) || results.contains(event.target)) return;
    results.hidden = true;
  });
})();
JS;

        return str_replace('__ZAI_DOC_INDEX__', $json, $script);
    }

    // ---------------------------------------------------------------------
    // 输出与工具方法 / output & helpers
    // ---------------------------------------------------------------------

    /**
     * 写入生成结果。
     *
     * @param  array $files
     * @access private
     * @return int
     */
    private function write(array $files): int
    {
        $written = 0;
        foreach($files as $relative => $content)
        {
            $target = $this->root . '/' . $relative;
            $dir    = dirname($target);
            if(!is_dir($dir) && !mkdir($dir, 0777, true))
            {
                fwrite(STDERR, "无法创建目录：{$dir}\n");
                return 2;
            }
            file_put_contents($target, $content);
            $written++;
            if(!$this->quiet) echo "  write  {$relative} (" . number_format(strlen($content)) . " 字节)\n";
        }
        if(!$this->quiet) echo "完成：{$written} 个文件。\n";
        return 0;
    }

    /**
     * 校验磁盘内容与生成结果是否一致。
     *
     * @param  array $files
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
        if(!$this->quiet) echo "校验通过：SDK 代码与文档站均与 " . $this->specSource . " 同步。\n";
        return 0;
    }

    /**
     * 路径参数名转 PHP 变量名。
     *
     * @param  string $raw
     * @access private
     * @return string
     */
    private function phpName(string $raw): string
    {
        if($raw === 'id') return 'id';
        $name = str_replace(' ', '', ucwords(str_replace('_', ' ', $raw)));
        $name = lcfirst($name);
        if(substr($name, -2) === 'Id') $name = substr($name, 0, -2) . 'ID';
        return $name;
    }

    /**
     * 生成锚点 id。
     *
     * @param  string $text
     * @access private
     * @return string
     */
    private function anchor(string $text): string
    {
        $anchor = strtolower(preg_replace('/[^A-Za-z0-9\-]+/', '-', $text));
        return trim($anchor, '-');
    }

    /**
     * HTML 转义。
     *
     * @param  string $text
     * @access private
     * @return string
     */
    private function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * 单引号字符串转义（用于 PHP 代码生成）。
     *
     * @param  string $text
     * @access private
     * @return string
     */
    private function escapeForCode(string $text): string
    {
        return str_replace(array('\\', "'"), array('\\\\', "\\'"), $text);
    }

    /**
     * 相对仓库根路径。
     *
     * @param  string $path
     * @access private
     * @return string
     */
    private function relativePath(string $path): string
    {
        $real = realpath($path) ?: $path;
        $root = realpath($this->root) ?: $this->root;
        return strpos($real, $root . '/') === 0 ? substr($real, strlen($root) + 1) : $path;
    }
}

/* ---------------------------------------------------------------- CLI */

$options = array('openapi' => null, 'root' => null, 'check' => false, 'docs' => false, 'quiet' => false);
foreach(array_slice($argv, 1) as $arg)
{
    if(strpos($arg, '--openapi=') === 0) $options['openapi'] = substr($arg, 10);
    elseif(strpos($arg, '--root=') === 0) $options['root'] = substr($arg, 7);
    elseif($arg === '--check') $options['check'] = true;
    elseif($arg === '--docs')  $options['docs']  = true;
    elseif($arg === '--quiet') $options['quiet'] = true;
    elseif($arg === '--help' || $arg === '-h')
    {
        echo "用法：php misc/zai_sdk.php [--openapi=<path>] [--root=<path>] [--check] [--docs] [--quiet]\n";
        exit(0);
    }
    else
    {
        fwrite(STDERR, "未知参数：{$arg}\n");
        exit(2);
    }
}

$root        = $options['root'] ?: dirname(__DIR__);
$openapiPath = $options['openapi'] ?: $root . '/misc/zai/openapi.json';

$generator = new zaiSdkGenerator($root, $openapiPath, $options['quiet']);
exit($generator->run($options['check'], $options['docs']));
