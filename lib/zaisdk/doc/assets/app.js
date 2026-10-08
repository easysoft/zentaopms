/* 禅道 ZAI PHP SDK 文档站脚本（生成物，请勿手工修改） */
/* 搜索索引内联在脚本里，保证 file:// 直接打开时也能搜索（file:// 下 fetch 本地 JSON 会被拦截）。 */
var ZAI_DOC_INDEX = [{"t":"列出 Agent（agents->list）","u":"api.html#agents-list","s":"列出 Agent","m":"agents->list","h":"GET","p":"/agents","k":"agents list GET /agents 列出 Agent List agents Return all agents available under the current integration."},{"t":"创建 Agent（agents->create）","u":"api.html#agents-create","s":"创建 Agent","m":"agents->create","h":"POST","p":"/agents","k":"agents create POST /agents 创建 Agent Create agent Create a new agent definition with business fields and prompts. If the new agent is the only agent under the integration, it will still become the default agent. Optionally provide `skills` to mount multiple existing skills during creation."},{"t":"获取 Agent（agents->get）","u":"api.html#agents-get","s":"获取 Agent","m":"agents->get","h":"GET","p":"/agents/{agent_id}","k":"agents get GET /agents/{agent_id} 获取 Agent Get agent Get a single agent by id."},{"t":"更新 Agent（agents->update）","u":"api.html#agents-update","s":"更新 Agent","m":"agents->update","h":"PUT","p":"/agents/{agent_id}","k":"agents update PUT /agents/{agent_id} 更新 Agent Update agent Update an existing agent by id."},{"t":"删除 Agent（agents->delete）","u":"api.html#agents-delete","s":"删除 Agent","m":"agents->delete","h":"DELETE","p":"/agents/{agent_id}","k":"agents delete DELETE /agents/{agent_id} 删除 Agent Delete agent Delete an agent. If needed, provide a replacement default agent id in the request body."},{"t":"获取当前用户公钥（executor->getPublicKey）","u":"api.html#executor-getpublickey","s":"获取当前用户公钥","m":"executor->getPublicKey","h":"GET","p":"/agents/{agent_id}/executor/public-key","k":"executor getPublicKey GET /agents/{agent_id}/executor/public-key 获取当前用户公钥 Get the current user's public key Return the public key of the current user on the agent's executor machine (one key per user per machine, shared by all the user's workspaces/repositories). The key is public material; the owner (ak-* or ek-*) can read it."},{"t":"轮换当前用户公钥（executor->rotatePublicKey）","u":"api.html#executor-rotatepublickey","s":"轮换当前用户公钥","m":"executor->rotatePublicKey","h":"POST","p":"/agents/{agent_id}/executor/rotate","k":"executor rotatePublicKey POST /agents/{agent_id}/executor/rotate 轮换当前用户公钥 Rotate the current user's public key Generate a new keypair for the current user and return the new public key. Rotation only affects this user's repositories (they switch to the new key until deploy keys are updated); the owner can rotate their own key."},{"t":"读取工作区 AGENTS.md（executor->getAgentsMarkdown）","u":"api.html#executor-getagentsmarkdown","s":"读取工作区 AGENTS.md","m":"executor->getAgentsMarkdown","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md","k":"executor getAgentsMarkdown GET /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md 读取工作区 AGENTS.md Get workspace AGENTS.md Read the AGENTS.md of the workspace. Returns null when the workspace has not been provisioned yet."},{"t":"更新工作区 AGENTS.md（executor->updateAgentsMarkdown）","u":"api.html#executor-updateagentsmarkdown","s":"更新工作区 AGENTS.md","m":"executor->updateAgentsMarkdown","h":"PUT","p":"/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md","k":"executor updateAgentsMarkdown PUT /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md 更新工作区 AGENTS.md Update workspace AGENTS.md Write the AGENTS.md of the workspace. The workspace is provisioned lazily if needed."},{"t":"列出工作区（workspaces->list）","u":"api.html#workspaces-list","s":"列出工作区","m":"workspaces->list","h":"GET","p":"/agents/{agent_id}/workspaces","k":"workspaces list GET /agents/{agent_id}/workspaces 列出工作区 List workspaces List workspaces visible to the current user. Lazily creates the default workspace on first access."},{"t":"创建工作区（workspaces->create）","u":"api.html#workspaces-create","s":"创建工作区","m":"workspaces->create","h":"POST","p":"/agents/{agent_id}/workspaces","k":"workspaces create POST /agents/{agent_id}/workspaces 创建工作区 Create a workspace Create a development workspace under an executor agent. One agent can have multiple workspaces (per user)."},{"t":"获取工作区（workspaces->get）","u":"api.html#workspaces-get","s":"获取工作区","m":"workspaces->get","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}","k":"workspaces get GET /agents/{agent_id}/workspaces/{workspace_id} 获取工作区 Get a workspace"},{"t":"更新工作区（workspaces->update）","u":"api.html#workspaces-update","s":"更新工作区","m":"workspaces->update","h":"PATCH","p":"/agents/{agent_id}/workspaces/{workspace_id}","k":"workspaces update PATCH /agents/{agent_id}/workspaces/{workspace_id} 更新工作区 Update a workspace"},{"t":"删除工作区（workspaces->delete）","u":"api.html#workspaces-delete","s":"删除工作区","m":"workspaces->delete","h":"DELETE","p":"/agents/{agent_id}/workspaces/{workspace_id}","k":"workspaces delete DELETE /agents/{agent_id}/workspaces/{workspace_id} 删除工作区 Delete a workspace Deletion is rejected while sessions are still bound to the workspace."},{"t":"列出仓库（repositories->list）","u":"api.html#repositories-list","s":"列出仓库","m":"repositories->list","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos","k":"repositories list GET /agents/{agent_id}/workspaces/{workspace_id}/repos 列出仓库 List repositories List repositories of a workspace."},{"t":"创建仓库（repositories->create）","u":"api.html#repositories-create","s":"创建仓库","m":"repositories->create","h":"POST","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos","k":"repositories create POST /agents/{agent_id}/workspaces/{workspace_id}/repos 创建仓库 Create repository Create a working repository inside a workspace."},{"t":"获取仓库（repositories->get）","u":"api.html#repositories-get","s":"获取仓库","m":"repositories->get","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}","k":"repositories get GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id} 获取仓库 Get repository Get repository details by repository id."},{"t":"更新仓库（repositories->update）","u":"api.html#repositories-update","s":"更新仓库","m":"repositories->update","h":"PATCH","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}","k":"repositories update PATCH /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id} 更新仓库 Update repository Update repository custom_data. Values are merged into the existing custom_data."},{"t":"删除仓库（repositories->delete）","u":"api.html#repositories-delete","s":"删除仓库","m":"repositories->delete","h":"DELETE","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}","k":"repositories delete DELETE /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id} 删除仓库 Delete repository Delete a repository by id. This also removes its local working copy."},{"t":"列出仓库文件（repositories->listFiles）","u":"api.html#repositories-listfiles","s":"列出仓库文件","m":"repositories->listFiles","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files","k":"repositories listFiles GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files 列出仓库文件 List repository files List all files and directories inside the repository recursively."},{"t":"读取仓库文件（repositories->readFile）","u":"api.html#repositories-readfile","s":"读取仓库文件","m":"repositories->readFile","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content","k":"repositories readFile GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content 读取仓库文件 Read repository file Read a text file from the repository."},{"t":"下载仓库文件（repositories->downloadFile）","u":"api.html#repositories-downloadfile","s":"下载仓库文件","m":"repositories->downloadFile","h":"GET","p":"/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download","k":"repositories downloadFile GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download 下载仓库文件 Download repository file Download a file from the repository."},{"t":"列出会话（sessions->list）","u":"api.html#sessions-list","s":"列出会话","m":"sessions->list","h":"GET","p":"/sessions","k":"sessions list GET /sessions 列出会话 List sessions List all sessions for the current external user, optionally filtered by agent, category, or model."},{"t":"列出 Agent 的会话（sessions->listForAgent）","u":"api.html#sessions-listforagent","s":"列出 Agent 的会话","m":"sessions->listForAgent","h":"GET","p":"/agents/{agent_id}/sessions","k":"sessions listForAgent GET /agents/{agent_id}/sessions 列出 Agent 的会话 List sessions List sessions that belong to the specified agent for the current external user, optionally filtered by category or model."},{"t":"创建会话（sessions->create）","u":"api.html#sessions-create","s":"创建会话","m":"sessions->create","h":"POST","p":"/agents/{agent_id}/sessions","k":"sessions create POST /agents/{agent_id}/sessions 创建会话 Create session Create a new conversation session under the specified agent. The optional `skills` field is a session-level skill_id selection: omit it or set it to null to inherit all skills mounted on the agent; set it to [] to explicitly disable all skills for this session; set it to [skill_id...] to use exactly those active skills for this session. Session-selected skills may include any active skill under the integration and do not need to be mounted on the agent."},{"t":"获取会话（sessions->get）","u":"api.html#sessions-get","s":"获取会话","m":"sessions->get","h":"GET","p":"/sessions/{session_id}","k":"sessions get GET /sessions/{session_id} 获取会话 Get session Get one session by id."},{"t":"更新会话（sessions->update）","u":"api.html#sessions-update","s":"更新会话","m":"sessions->update","h":"PUT","p":"/sessions/{session_id}","k":"sessions update PUT /sessions/{session_id} 更新会话 Update session Update mutable session fields such as title, custom data, model, and session-level skills. When `skills` is omitted, the current session skill selection is unchanged. Set `skills` to null to inherit all skills mounted on the agent, set it to [] to explicitly disable all skills for this session, or set it to [skill_id...] to use exactly those active skills for this session."},{"t":"删除会话（sessions->delete）","u":"api.html#sessions-delete","s":"删除会话","m":"sessions->delete","h":"DELETE","p":"/sessions/{session_id}","k":"sessions delete DELETE /sessions/{session_id} 删除会话 Delete session Delete a session and its related conversation data."},{"t":"重置会话上下文（sessions->resetContext）","u":"api.html#sessions-resetcontext","s":"重置会话上下文","m":"sessions->resetContext","h":"POST","p":"/sessions/{session_id}/context/reset","k":"sessions resetContext POST /sessions/{session_id}/context/reset 重置会话上下文 Reset session context Reset the agent context boundary without deleting stored session messages."},{"t":"生成会话标题（sessions->generateTitle）","u":"api.html#sessions-generatetitle","s":"生成会话标题","m":"sessions->generateTitle","h":"POST","p":"/sessions/{session_id}/generate-title","k":"sessions generateTitle POST /sessions/{session_id}/generate-title 生成会话标题 Generate session title Generate a title from the session history and save it back to the session."},{"t":"列出会话文件（sessions->listFiles）","u":"api.html#sessions-listfiles","s":"列出会话文件","m":"sessions->listFiles","h":"GET","p":"/sessions/{session_id}/files","k":"sessions listFiles GET /sessions/{session_id}/files 列出会话文件 List session files List all files and directories inside the session working directory recursively."},{"t":"读取会话文件（sessions->readFile）","u":"api.html#sessions-readfile","s":"读取会话文件","m":"sessions->readFile","h":"GET","p":"/sessions/{session_id}/files/content","k":"sessions readFile GET /sessions/{session_id}/files/content 读取会话文件 Read session file Read a text file from the session working directory."},{"t":"下载会话文件（sessions->downloadFile）","u":"api.html#sessions-downloadfile","s":"下载会话文件","m":"sessions->downloadFile","h":"GET","p":"/sessions/{session_id}/files/download","k":"sessions downloadFile GET /sessions/{session_id}/files/download 下载会话文件 Download session file Download a file from the session working directory."},{"t":"上传会话文件（sessions->uploadFile）","u":"api.html#sessions-uploadfile","s":"上传会话文件","m":"sessions->uploadFile","h":"POST","p":"/sessions/{session_id}/files/upload","k":"sessions uploadFile POST /sessions/{session_id}/files/upload 上传会话文件 Upload session file Upload a file into the session working directory using a required relative target file path."},{"t":"生成会话图片（sessions->generateImages）","u":"api.html#sessions-generateimages","s":"生成会话图片","m":"sessions->generateImages","h":"POST","p":"/sessions/{session_id}/images/generations","k":"sessions generateImages POST /sessions/{session_id}/images/generations 生成会话图片 Generate session images Generate images with an image model and store the generated files inside the current session working directory under output/images/."},{"t":"发送消息（同步 JSON）（messages->send）","u":"api.html#messages-send","s":"发送消息（同步 JSON）","m":"messages->send","h":"POST","p":"/sessions/{session_id}/messages","k":"messages send POST /sessions/{session_id}/messages 发送消息（同步 JSON） Send message Send a new message in an existing session and execute one agent turn. When `stream=true` or omitted, the response is streamed as OpenAI-style SSE chunks. When `stream=false`, the response is a compact JSON object containing `content`, `model`, `finish_reason`, optional `tool_calls`, and `usage`."},{"t":"流式发送消息（SSE）（messages->stream）","u":"api.html#messages-stream","s":"流式发送消息（SSE）","m":"messages->stream","h":"POST","p":"/sessions/{session_id}/messages","k":"messages stream POST /sessions/{session_id}/messages 流式发送消息（SSE） Send message Send a new message in an existing session and execute one agent turn. When `stream=true` or omitted, the response is streamed as OpenAI-style SSE chunks. When `stream=false`, the response is a compact JSON object containing `content`, `model`, `finish_reason`, optional `tool_calls`, and `usage`."},{"t":"列出会话消息（messages->list）","u":"api.html#messages-list","s":"列出会话消息","m":"messages->list","h":"GET","p":"/sessions/{session_id}/messages","k":"messages list GET /sessions/{session_id}/messages 列出会话消息 List messages List all messages stored in a session."},{"t":"获取消息（messages->get）","u":"api.html#messages-get","s":"获取消息","m":"messages->get","h":"GET","p":"/messages/{message_id}","k":"messages get GET /messages/{message_id} 获取消息 Get message Get one message by id."},{"t":"删除消息（messages->delete）","u":"api.html#messages-delete","s":"删除消息","m":"messages->delete","h":"DELETE","p":"/messages/{message_id}","k":"messages delete DELETE /messages/{message_id} 删除消息 Delete message Delete one message by id."},{"t":"删除会话全部消息（messages->deleteAll）","u":"api.html#messages-deleteall","s":"删除会话全部消息","m":"messages->deleteAll","h":"DELETE","p":"/sessions/{session_id}/messages","k":"messages deleteAll DELETE /sessions/{session_id}/messages 删除会话全部消息 Delete all messages Delete all messages in a session while keeping the session record."},{"t":"列出已挂载技能（agentSkills->list）","u":"api.html#agentskills-list","s":"列出已挂载技能","m":"agentSkills->list","h":"GET","p":"/agents/{agent_id}/skills","k":"agentSkills list GET /agents/{agent_id}/skills 列出已挂载技能 List agent skills List all skills mounted on the specified agent."},{"t":"挂载技能（agentSkills->mount）","u":"api.html#agentskills-mount","s":"挂载技能","m":"agentSkills->mount","h":"POST","p":"/agents/{agent_id}/skills","k":"agentSkills mount POST /agents/{agent_id}/skills 挂载技能 Mount skill Mount a skill to an agent. Request defaults: enabled=true and priority=100."},{"t":"更新技能挂载（agentSkills->update）","u":"api.html#agentskills-update","s":"更新技能挂载","m":"agentSkills->update","h":"PATCH","p":"/agents/{agent_id}/skills/{skill_id}","k":"agentSkills update PATCH /agents/{agent_id}/skills/{skill_id} 更新技能挂载 Update mounted skill Update the mount configuration for a skill already attached to an agent."},{"t":"卸载技能（agentSkills->unmount）","u":"api.html#agentskills-unmount","s":"卸载技能","m":"agentSkills->unmount","h":"DELETE","p":"/agents/{agent_id}/skills/{skill_id}","k":"agentSkills unmount DELETE /agents/{agent_id}/skills/{skill_id} 卸载技能 Unmount skill Remove a skill mount from an agent."},{"t":"列出技能（skills->list）","u":"api.html#skills-list","s":"列出技能","m":"skills->list","h":"GET","p":"/skills","k":"skills list GET /skills 列出技能 List skills List all skills under the current integration."},{"t":"创建技能（skills->create）","u":"api.html#skills-create","s":"创建技能","m":"skills->create","h":"POST","p":"/skills","k":"skills create POST /skills 创建技能 Create skill Create a skill record under the current integration."},{"t":"获取技能（skills->get）","u":"api.html#skills-get","s":"获取技能","m":"skills->get","h":"GET","p":"/skills/{skill_id}","k":"skills get GET /skills/{skill_id} 获取技能 Get skill Get one skill by id."},{"t":"更新技能（skills->update）","u":"api.html#skills-update","s":"更新技能","m":"skills->update","h":"PATCH","p":"/skills/{skill_id}","k":"skills update PATCH /skills/{skill_id} 更新技能 Update skill Update mutable skill metadata and status."},{"t":"删除技能（skills->delete）","u":"api.html#skills-delete","s":"删除技能","m":"skills->delete","h":"DELETE","p":"/skills/{skill_id}","k":"skills delete DELETE /skills/{skill_id} 删除技能 Delete skill Soft delete a skill."},{"t":"恢复技能（skills->restore）","u":"api.html#skills-restore","s":"恢复技能","m":"skills->restore","h":"POST","p":"/skills/{skill_id}/undelete","k":"skills restore POST /skills/{skill_id}/undelete 恢复技能 Restore skill Restore a soft-deleted skill."},{"t":"校验技能包（skills->validateBundle）","u":"api.html#skills-validatebundle","s":"校验技能包","m":"skills->validateBundle","h":"POST","p":"/skills/validate-bundle","k":"skills validateBundle POST /skills/validate-bundle 校验技能包 Validate skill bundle Validate a skill bundle before publishing. Choose application/json to submit text files directly in the files array, or multipart/form-data to upload a ZIP archive. Both formats produce the same normalized bundle validation result."},{"t":"发布技能版本（skills->publishRevision）","u":"api.html#skills-publishrevision","s":"发布技能版本","m":"skills->publishRevision","h":"POST","p":"/skills/{skill_id}/revisions","k":"skills publishRevision POST /skills/{skill_id}/revisions 发布技能版本 Publish revision Publish a new skill revision. Use application/json for direct text file content in the files array. Use multipart/form-data with the bundle field for a ZIP archive, especially when the skill contains binary files."},{"t":"列出技能版本（skills->listRevisions）","u":"api.html#skills-listrevisions","s":"列出技能版本","m":"skills->listRevisions","h":"GET","p":"/skills/{skill_id}/revisions","k":"skills listRevisions GET /skills/{skill_id}/revisions 列出技能版本 List revisions List all revisions for a skill."},{"t":"列出版本文件内容（skills->listRevisionContents）","u":"api.html#skills-listrevisioncontents","s":"列出版本文件内容","m":"skills->listRevisionContents","h":"GET","p":"/skills/{skill_id}/revisions/{version}/contents","k":"skills listRevisionContents GET /skills/{skill_id}/revisions/{version}/contents 列出版本文件内容 List revision contents List all files stored in a published revision."},{"t":"列出模型（models->list）","u":"api.html#models-list","s":"列出模型","m":"models->list","h":"GET","p":"/models","k":"models list GET /models 列出模型 List models List models currently available to the authenticated integration and external user. Use this before creating or updating a session with a specific model."},{"t":"列出记忆集合（memories->list）","u":"api.html#memories-list","s":"列出记忆集合","m":"memories->list","h":"GET","p":"/memories","k":"memories list GET /memories 列出记忆集合 List memory collections"},{"t":"创建记忆集合（memories->create）","u":"api.html#memories-create","s":"创建记忆集合","m":"memories->create","h":"POST","p":"/memories","k":"memories create POST /memories 创建记忆集合 Create a memory collection"},{"t":"获取记忆集合（memories->get）","u":"api.html#memories-get","s":"获取记忆集合","m":"memories->get","h":"GET","p":"/memories/{id}","k":"memories get GET /memories/{id} 获取记忆集合 Get a memory collection"},{"t":"更新记忆集合（memories->update）","u":"api.html#memories-update","s":"更新记忆集合","m":"memories->update","h":"PUT","p":"/memories/{id}","k":"memories update PUT /memories/{id} 更新记忆集合 Update a memory collection"},{"t":"删除记忆集合（memories->delete）","u":"api.html#memories-delete","s":"删除记忆集合","m":"memories->delete","h":"DELETE","p":"/memories/{id}","k":"memories delete DELETE /memories/{id} 删除记忆集合 Delete a memory collection"},{"t":"列出记忆内容（memories->listContents）","u":"api.html#memories-listcontents","s":"列出记忆内容","m":"memories->listContents","h":"GET","p":"/memories/{id}/contents","k":"memories listContents GET /memories/{id}/contents 列出记忆内容 List memory contents"},{"t":"创建或更新记忆内容（memories->upsertContent）","u":"api.html#memories-upsertcontent","s":"创建或更新记忆内容","m":"memories->upsertContent","h":"POST","p":"/memories/{id}/contents","k":"memories upsertContent POST /memories/{id}/contents 创建或更新记忆内容 Create or update memory content"},{"t":"批量创建记忆内容（memories->createContentsBatch）","u":"api.html#memories-createcontentsbatch","s":"批量创建记忆内容","m":"memories->createContentsBatch","h":"POST","p":"/memories/{id}/contents/batch","k":"memories createContentsBatch POST /memories/{id}/contents/batch 批量创建记忆内容 Create memory contents in batch Create up to 500 memory contents and enqueue their embedding jobs in one transaction."},{"t":"获取记忆内容（memories->getContent）","u":"api.html#memories-getcontent","s":"获取记忆内容","m":"memories->getContent","h":"GET","p":"/memories/{id}/contents/{content_id}","k":"memories getContent GET /memories/{id}/contents/{content_id} 获取记忆内容 Get memory content"},{"t":"更新记忆内容（memories->updateContent）","u":"api.html#memories-updatecontent","s":"更新记忆内容","m":"memories->updateContent","h":"PUT","p":"/memories/{id}/contents/{content_id}","k":"memories updateContent PUT /memories/{id}/contents/{content_id} 更新记忆内容 Update memory content"},{"t":"删除记忆内容（memories->deleteContent）","u":"api.html#memories-deletecontent","s":"删除记忆内容","m":"memories->deleteContent","h":"DELETE","p":"/memories/{id}/contents/{content_id}","k":"memories deleteContent DELETE /memories/{id}/contents/{content_id} 删除记忆内容 Delete memory content"},{"t":"列出内容分块（memories->listContentChunks）","u":"api.html#memories-listcontentchunks","s":"列出内容分块","m":"memories->listContentChunks","h":"GET","p":"/memories/{id}/contents/{content_id}/chunks","k":"memories listContentChunks GET /memories/{id}/contents/{content_id}/chunks 列出内容分块 List content chunks"},{"t":"检索记忆分块（memories->searchChunksByEmbedding）","u":"api.html#memories-searchchunksbyembedding","s":"检索记忆分块","m":"memories->searchChunksByEmbedding","h":"POST","p":"/memories/{id}/embeddings-search-chunks","k":"memories searchChunksByEmbedding POST /memories/{id}/embeddings-search-chunks 检索记忆分块 Search memory chunks by embedding"},{"t":"检索记忆内容（memories->searchContentsByEmbedding）","u":"api.html#memories-searchcontentsbyembedding","s":"检索记忆内容","m":"memories->searchContentsByEmbedding","h":"POST","p":"/memories/{id}/embeddings-search-contents","k":"memories searchContentsByEmbedding POST /memories/{id}/embeddings-search-contents 检索记忆内容 Search memory contents by embedding"},{"t":"获取向量队列状态（memories->getEmbeddingQueueStats）","u":"api.html#memories-getembeddingqueuestats","s":"获取向量队列状态","m":"memories->getEmbeddingQueueStats","h":"GET","p":"/memories/queue/stats","k":"memories getEmbeddingQueueStats GET /memories/queue/stats 获取向量队列状态 Get embedding queue status"},{"t":"列出内容的向量任务（memories->listContentEmbeddingJobs）","u":"api.html#memories-listcontentembeddingjobs","s":"列出内容的向量任务","m":"memories->listContentEmbeddingJobs","h":"GET","p":"/memories/{id}/contents/{content_id}/jobs","k":"memories listContentEmbeddingJobs GET /memories/{id}/contents/{content_id}/jobs 列出内容的向量任务 List content embedding jobs"}];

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