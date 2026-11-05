<?php
declare(strict_types=1);
/**
 * ZAI PHP SDK - 1.3.x 资源类。
 *
 * 本文件由 misc/zai_sdk.php 生成，请勿手工修改。
 * @generated-from misc/zai/1.3.8/openapi.json
 * @openapi-version 1.0.0
 * @spec-sha256 9c8791bc99dbb8358ec0b3555d5c492c2cf89c6d377f9dd724d667a5df379d6e
 *
 * @package zaisdk
 */

/**
 * Agent 技能挂载 资源（agentSkills，4 个方法）。
 *
 * @package zaisdk
 */
class zaiAgentSkillsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List agent skills
     *
     * GET /agents/{agent_id}/skills
     * List all skills mounted on the specified agent.
     *
     * @access public
     * @return array
     */
    public function list(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/skills', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Mount skill
     *
     * POST /agents/{agent_id}/skills
     * Mount a skill to an agent. Request defaults: enabled=true and priority=100.
     *
     * @access public
     * @return array
     */
    public function mount(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/skills', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Update mounted skill
     *
     * PATCH /agents/{agent_id}/skills/{skill_id}
     * Update the mount configuration for a skill already attached to an agent.
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/skills/{skill_id}', array('agent_id' => $agentID, 'skill_id' => $skillID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Unmount skill
     *
     * DELETE /agents/{agent_id}/skills/{skill_id}
     * Remove a skill mount from an agent.
     *
     * @access public
     * @return array
     */
    public function unmount(string $agentID, string $skillID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/skills/{skill_id}', array('agent_id' => $agentID, 'skill_id' => $skillID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * Agent 资源（agents，5 个方法）。
 *
 * @package zaisdk
 */
class zaiAgentsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List agents
     *
     * GET /agents
     * Return all agents available under the current integration.
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/agents', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create agent
     *
     * POST /agents
     * Create a new agent definition with business fields and prompts. If the new agent is the only agent under the integration, it will still become the default agent. Optionally provide `skills` to mount multiple existing skills during creation.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get agent
     *
     * GET /agents/{agent_id}
     * Get a single agent by id.
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update agent
     *
     * PUT /agents/{agent_id}
     * Update an existing agent by id.
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete agent
     *
     * DELETE /agents/{agent_id}
     * Delete an agent. If needed, provide a replacement default agent id in the request body.
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * 执行器 资源（executor，4 个方法）。
 *
 * @package zaisdk
 */
class zaiExecutorResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Get the current user's public key
     *
     * GET /agents/{agent_id}/executor/public-key
     * Return the public key of the current user on the agent's executor machine (one key per user per machine, shared by all the user's workspaces/repositories). The key is public material; the owner (ak-* or ek-*) can read it.
     *
     * @access public
     * @return array
     */
    public function getPublicKey(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/executor/public-key', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Rotate the current user's public key
     *
     * POST /agents/{agent_id}/executor/rotate
     * Generate a new keypair for the current user and return the new public key. Rotation only affects this user's repositories (they switch to the new key until deploy keys are updated); the owner can rotate their own key.
     *
     * @access public
     * @return array
     */
    public function rotatePublicKey(string $agentID, array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/executor/rotate', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Get workspace AGENTS.md
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md
     * Read the AGENTS.md of the workspace. Returns null when the workspace has not been provisioned yet.
     *
     * @access public
     * @return array
     */
    public function getAgentsMarkdown(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update workspace AGENTS.md
     *
     * PUT /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md
     * Write the AGENTS.md of the workspace. The workspace is provisioned lazily if needed.
     *
     * @access public
     * @return array
     */
    public function updateAgentsMarkdown(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * 记忆 资源（memories，16 个方法）。
 *
 * @package zaisdk
 */
class zaiMemoriesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List memory collections
     *
     * GET /memories
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/memories', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create a memory collection
     *
     * POST /memories
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a memory collection
     *
     * GET /memories/{id}
     *
     * @access public
     * @return array
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a memory collection
     *
     * PUT /memories/{id}
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete a memory collection
     *
     * DELETE /memories/{id}
     *
     * @access public
     * @return array
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * List memory contents
     *
     * GET /memories/{id}/contents
     *
     * @access public
     * @return array
     */
    public function listContents(string $id, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents', array('id' => $id), $query, array(), $this->auth('any', $options));
    }

    /**
     * Create or update memory content
     *
     * POST /memories/{id}/contents
     *
     * @access public
     * @return array
     */
    public function upsertContent(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Create memory contents in batch
     *
     * POST /memories/{id}/contents/batch
     * Create up to 500 memory contents and enqueue their embedding jobs in one transaction.
     *
     * @access public
     * @return array
     */
    public function createContentsBatch(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents/batch', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get memory content
     *
     * GET /memories/{id}/contents/{content_id}
     *
     * @access public
     * @return array
     */
    public function getContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update memory content
     *
     * PUT /memories/{id}/contents/{content_id}
     *
     * @access public
     * @return array
     */
    public function updateContent(string $id, string $contentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete memory content
     *
     * DELETE /memories/{id}/contents/{content_id}
     *
     * @access public
     * @return array
     */
    public function deleteContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List content chunks
     *
     * GET /memories/{id}/contents/{content_id}/chunks
     *
     * @access public
     * @return array
     */
    public function listContentChunks(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/chunks', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Search memory chunks by embedding
     *
     * POST /memories/{id}/embeddings-search-chunks
     *
     * @access public
     * @return array
     */
    public function searchChunksByEmbedding(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/embeddings-search-chunks', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Search memory contents by embedding
     *
     * POST /memories/{id}/embeddings-search-contents
     *
     * @access public
     * @return array
     */
    public function searchContentsByEmbedding(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/embeddings-search-contents', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get embedding queue status
     *
     * GET /memories/queue/stats
     *
     * @access public
     * @return array
     */
    public function getEmbeddingQueueStats(array $options = array()): array
    {
        return $this->call('GET', '/memories/queue/stats', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * List content embedding jobs
     *
     * GET /memories/{id}/contents/{content_id}/jobs
     *
     * @access public
     * @return array
     */
    public function listContentEmbeddingJobs(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/jobs', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * 普通消息 资源（messages，6 个方法）。
 *
 * @package zaisdk
 */
class zaiMessagesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Send message
     *
     * POST /sessions/{session_id}/messages
     * Send a new message in an existing session and execute one agent turn. When `stream=true` or omitted, the response is streamed as OpenAI-style SSE chunks. When `stream=false`, the response is a compact JSON object containing `content`, `model`, `finish_reason`, optional `tool_calls`, and `usage`.
     *
     * @access public
     * @return array
     */
    public function send(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Send message
     *
     * POST /sessions/{session_id}/messages
     * Send a new message in an existing session and execute one agent turn. When `stream=true` or omitted, the response is streamed as OpenAI-style SSE chunks. When `stream=false`, the response is a compact JSON object containing `content`, `model`, `finish_reason`, optional `tool_calls`, and `usage`.
     *
     * @access public
     * @return \Generator
     */
    public function stream(string $sessionID, array $body = array(), array $options = array()): \Generator
    {
        return $this->callStream('POST', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options), true);
    }

    /**
     * List messages
     *
     * GET /sessions/{session_id}/messages
     * List all messages stored in a session.
     *
     * @access public
     * @return array
     */
    public function list(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Get message
     *
     * GET /messages/{message_id}
     * Get one message by id.
     *
     * @access public
     * @return array
     */
    public function get(string $messageID, array $options = array()): array
    {
        return $this->call('GET', '/messages/{message_id}', array('message_id' => $messageID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Delete message
     *
     * DELETE /messages/{message_id}
     * Delete one message by id.
     *
     * @access public
     * @return array
     */
    public function delete(string $messageID, array $options = array()): array
    {
        return $this->call('DELETE', '/messages/{message_id}', array('message_id' => $messageID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Delete all messages
     *
     * DELETE /sessions/{session_id}/messages
     * Delete all messages in a session while keeping the session record.
     *
     * @access public
     * @return array
     */
    public function deleteAll(string $sessionID, array $options = array()): array
    {
        return $this->call('DELETE', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * 模型 资源（models，1 个方法）。
 *
 * @package zaisdk
 */
class zaiModelsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List models
     *
     * GET /models
     * List models currently available to the authenticated integration and external user. Use this before creating or updating a session with a specific model.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/models', array(), $query, array(), $this->auth('any', $options));
    }
}

/**
 * 代码仓库 资源（repositories，8 个方法）。
 *
 * @package zaisdk
 */
class zaiRepositoriesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List repositories
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos
     * List repositories of a workspace.
     *
     * @access public
     * @return array
     */
    public function list(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create repository
     *
     * POST /agents/{agent_id}/workspaces/{workspace_id}/repos
     * Create a working repository inside a workspace.
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get repository
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * Get repository details by repository id.
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update repository
     *
     * PATCH /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * Update repository custom_data. Values are merged into the existing custom_data.
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, string $workspaceID, string $repositoryID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete repository
     *
     * DELETE /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * Delete a repository by id. This also removes its local working copy.
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List repository files
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files
     * List all files and directories inside the repository recursively.
     *
     * @access public
     * @return array
     */
    public function listFiles(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Read repository file
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content
     * Read a text file from the repository.
     *
     * @access public
     * @return array
     */
    public function readFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Download repository file
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download
     * Download a file from the repository.
     *
     * @access public
     * @return string
     */
    public function downloadFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, $this->auth('any', $options));
    }
}

/**
 * 普通会话 资源（sessions，13 个方法）。
 *
 * @package zaisdk
 */
class zaiSessionsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List sessions
     *
     * GET /sessions
     * List all sessions for the current external user, optionally filtered by agent, category, or model.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions', array(), $query, array(), $this->auth('any', $options));
    }

    /**
     * List sessions
     *
     * GET /agents/{agent_id}/sessions
     * List sessions that belong to the specified agent for the current external user, optionally filtered by category or model.
     *
     * @access public
     * @return array
     */
    public function listForAgent(string $agentID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/sessions', array('agent_id' => $agentID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Create session
     *
     * POST /agents/{agent_id}/sessions
     * Create a new conversation session under the specified agent. The optional `skills` field is a session-level skill_id selection: omit it or set it to null to inherit all skills mounted on the agent; set it to [] to explicitly disable all skills for this session; set it to [skill_id...] to use exactly those active skills for this session. Session-selected skills may include any active skill under the integration and do not need to be mounted on the agent.
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/sessions', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get session
     *
     * GET /sessions/{session_id}
     * Get one session by id.
     *
     * @access public
     * @return array
     */
    public function get(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update session
     *
     * PUT /sessions/{session_id}
     * Update mutable session fields such as title, custom data, model, and session-level skills. When `skills` is omitted, the current session skill selection is unchanged. Set `skills` to null to inherit all skills mounted on the agent, set it to [] to explicitly disable all skills for this session, or set it to [skill_id...] to use exactly those active skills for this session.
     *
     * @access public
     * @return array
     */
    public function update(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/sessions/{session_id}', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete session
     *
     * DELETE /sessions/{session_id}
     * Delete a session and its related conversation data.
     *
     * @access public
     * @return array
     */
    public function delete(string $sessionID, array $options = array()): array
    {
        return $this->call('DELETE', '/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Reset session context
     *
     * POST /sessions/{session_id}/context/reset
     * Reset the agent context boundary without deleting stored session messages.
     *
     * @access public
     * @return array
     */
    public function resetContext(string $sessionID, array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/context/reset', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Generate session title
     *
     * POST /sessions/{session_id}/generate-title
     * Generate a title from the session history and save it back to the session.
     *
     * @access public
     * @return array
     */
    public function generateTitle(string $sessionID, array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/generate-title', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List session files
     *
     * GET /sessions/{session_id}/files
     * List all files and directories inside the session working directory recursively.
     *
     * @access public
     * @return array
     */
    public function listFiles(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/files', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Read session file
     *
     * GET /sessions/{session_id}/files/content
     * Read a text file from the session working directory.
     *
     * @access public
     * @return array
     */
    public function readFile(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/files/content', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Download session file
     *
     * GET /sessions/{session_id}/files/download
     * Download a file from the session working directory.
     *
     * @access public
     * @return string
     */
    public function downloadFile(string $sessionID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/sessions/{session_id}/files/download', array('session_id' => $sessionID), $query, $this->auth('any', $options));
    }

    /**
     * Upload session file
     *
     * POST /sessions/{session_id}/files/upload
     * Upload a file into the session working directory using a required relative target file path.
     *
     * @access public
     * @return array
     */
    public function uploadFile(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->callUpload('POST', '/sessions/{session_id}/files/upload', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Generate session images
     *
     * POST /sessions/{session_id}/images/generations
     * Generate images with an image model and store the generated files inside the current session working directory under output/images/.
     *
     * @access public
     * @return array
     */
    public function generateImages(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/images/generations', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * 技能 资源（skills，10 个方法）。
 *
 * @package zaisdk
 */
class zaiSkillsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List skills
     *
     * GET /skills
     * List all skills under the current integration.
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/skills', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create skill
     *
     * POST /skills
     * Create a skill record under the current integration.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/skills', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get skill
     *
     * GET /skills/{skill_id}
     * Get one skill by id.
     *
     * @access public
     * @return array
     */
    public function get(string $skillID, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}', array('skill_id' => $skillID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update skill
     *
     * PATCH /skills/{skill_id}
     * Update mutable skill metadata and status.
     *
     * @access public
     * @return array
     */
    public function update(string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/skills/{skill_id}', array('skill_id' => $skillID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete skill
     *
     * DELETE /skills/{skill_id}
     * Soft delete a skill.
     *
     * @access public
     * @return array
     */
    public function delete(string $skillID, array $options = array()): array
    {
        return $this->call('DELETE', '/skills/{skill_id}', array('skill_id' => $skillID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Restore skill
     *
     * POST /skills/{skill_id}/undelete
     * Restore a soft-deleted skill.
     *
     * @access public
     * @return array
     */
    public function restore(string $skillID, array $options = array()): array
    {
        return $this->call('POST', '/skills/{skill_id}/undelete', array('skill_id' => $skillID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Validate skill bundle
     *
     * POST /skills/validate-bundle
     * Validate a skill bundle before publishing. Choose application/json to submit text files directly in the files array, or multipart/form-data to upload a ZIP archive. Both formats produce the same normalized bundle validation result.
     *
     * @access public
     * @return array
     */
    public function validateBundle(array $body = array(), array $options = array()): array
    {
        return $this->callUpload('POST', '/skills/validate-bundle', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Publish revision
     *
     * POST /skills/{skill_id}/revisions
     * Publish a new skill revision. Use application/json for direct text file content in the files array. Use multipart/form-data with the bundle field for a ZIP archive, especially when the skill contains binary files.
     *
     * @access public
     * @return array
     */
    public function publishRevision(string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->callUpload('POST', '/skills/{skill_id}/revisions', array('skill_id' => $skillID), array(), $body, $this->auth('any', $options));
    }

    /**
     * List revisions
     *
     * GET /skills/{skill_id}/revisions
     * List all revisions for a skill.
     *
     * @access public
     * @return array
     */
    public function listRevisions(string $skillID, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}/revisions', array('skill_id' => $skillID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List revision contents
     *
     * GET /skills/{skill_id}/revisions/{version}/contents
     * List all files stored in a published revision.
     *
     * @access public
     * @return array
     */
    public function listRevisionContents(string $skillID, string $version, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}/revisions/{version}/contents', array('skill_id' => $skillID, 'version' => $version), array(), array(), $this->auth('any', $options));
    }
}

/**
 * 工作区 资源（workspaces，5 个方法）。
 *
 * @package zaisdk
 */
class zaiWorkspacesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List workspaces
     *
     * GET /agents/{agent_id}/workspaces
     * List workspaces visible to the current user. Lazily creates the default workspace on first access.
     *
     * @access public
     * @return array
     */
    public function list(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create a workspace
     *
     * POST /agents/{agent_id}/workspaces
     * Create a development workspace under an executor agent. One agent can have multiple workspaces (per user).
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a workspace
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a workspace
     *
     * PATCH /agents/{agent_id}/workspaces/{workspace_id}
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete a workspace
     *
     * DELETE /agents/{agent_id}/workspaces/{workspace_id}
     * Deletion is rejected while sessions are still bound to the workspace.
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * SDK 资源、方法、认证与响应形状映射（生成；供测试与文档使用）。
 *
 * @package zaisdk
 */
final class zaiResources
{
    public const MAP = array(
        'agents' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/agents',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List agents',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/agents',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create agent',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get agent',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update agent',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Delete agent',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'executor' => array(
                    'getPublicKey' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/executor/public-key',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get the current user\'s public key',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'rotatePublicKey' => array(
                                    'http' => 'POST',
                                    'path' => '/agents/{agent_id}/executor/rotate',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Rotate the current user\'s public key',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getAgentsMarkdown' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get workspace AGENTS.md',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'updateAgentsMarkdown' => array(
                                    'http' => 'PUT',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update workspace AGENTS.md',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'workspaces' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List workspaces',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/agents/{agent_id}/workspaces',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a workspace',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a workspace',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update a workspace',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete a workspace',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'repositories' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List repositories',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listFiles' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List repository files',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'readFile' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Read repository file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'downloadFile' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download',
                                    'kind' => 'download',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Download repository file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'sessions' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List sessions',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listForAgent' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/sessions',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List sessions',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/agents/{agent_id}/sessions',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'resetContext' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/context/reset',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Reset session context',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'generateTitle' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/generate-title',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Generate session title',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listFiles' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}/files',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List session files',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'readFile' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}/files/content',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Read session file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'downloadFile' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}/files/download',
                                    'kind' => 'download',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Download session file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'uploadFile' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/files/upload',
                                    'kind' => 'upload',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Upload session file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'generateImages' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/images/generations',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Generate session images',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'messages' => array(
                    'send' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'stream' => array(
                                    'http' => 'POST',
                                    'path' => '/sessions/{session_id}/messages',
                                    'kind' => 'stream',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List messages',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/messages/{message_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'message_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/messages/{message_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'message_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'deleteAll' => array(
                                    'http' => 'DELETE',
                                    'path' => '/sessions/{session_id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete all messages',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'agentSkills' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/agents/{agent_id}/skills',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List agent skills',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'mount' => array(
                                    'http' => 'POST',
                                    'path' => '/agents/{agent_id}/skills',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Mount skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/agents/{agent_id}/skills/{skill_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update mounted skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'unmount' => array(
                                    'http' => 'DELETE',
                                    'path' => '/agents/{agent_id}/skills/{skill_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Unmount skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'skills' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/skills',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List skills',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/skills',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/skills/{skill_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/skills/{skill_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/skills/{skill_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'restore' => array(
                                    'http' => 'POST',
                                    'path' => '/skills/{skill_id}/undelete',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Restore skill',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'validateBundle' => array(
                                    'http' => 'POST',
                                    'path' => '/skills/validate-bundle',
                                    'kind' => 'upload',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Validate skill bundle',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'publishRevision' => array(
                                    'http' => 'POST',
                                    'path' => '/skills/{skill_id}/revisions',
                                    'kind' => 'upload',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Publish revision',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listRevisions' => array(
                                    'http' => 'GET',
                                    'path' => '/skills/{skill_id}/revisions',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List revisions',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listRevisionContents' => array(
                                    'http' => 'GET',
                                    'path' => '/skills/{skill_id}/revisions/{version}/contents',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'skill_id',
                                                        'version',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List revision contents',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'models' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/models',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List models',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'memories' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/memories',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List memory collections',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/memories',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a memory collection',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a memory collection',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/memories/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update a memory collection',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/memories/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete a memory collection',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listContents' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}/contents',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List memory contents',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'upsertContent' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/contents',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create or update memory content',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'createContentsBatch' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/contents/batch',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create memory contents in batch',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getContent' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}/contents/{content_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'content_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get memory content',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'updateContent' => array(
                                    'http' => 'PUT',
                                    'path' => '/memories/{id}/contents/{content_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'content_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update memory content',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'deleteContent' => array(
                                    'http' => 'DELETE',
                                    'path' => '/memories/{id}/contents/{content_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'content_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete memory content',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listContentChunks' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}/contents/{content_id}/chunks',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'content_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List content chunks',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'searchChunksByEmbedding' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/embeddings-search-chunks',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Search memory chunks by embedding',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'searchContentsByEmbedding' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/embeddings-search-contents',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Search memory contents by embedding',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getEmbeddingQueueStats' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/queue/stats',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get embedding queue status',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listContentEmbeddingJobs' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}/contents/{content_id}/jobs',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'content_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List content embedding jobs',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
    );

    public const GROUPS = array(
        'agentSkills' => array(
                    'class' => 'zaiAgentSkillsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'agents' => array(
                    'class' => 'zaiAgentsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'executor' => array(
                    'class' => 'zaiExecutorResource',
                    'children' => array(),
                    'container' => false,
                ),
        'memories' => array(
                    'class' => 'zaiMemoriesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'messages' => array(
                    'class' => 'zaiMessagesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'models' => array(
                    'class' => 'zaiModelsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'repositories' => array(
                    'class' => 'zaiRepositoriesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'sessions' => array(
                    'class' => 'zaiSessionsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'skills' => array(
                    'class' => 'zaiSkillsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'workspaces' => array(
                    'class' => 'zaiWorkspacesResource',
                    'children' => array(),
                    'container' => false,
                ),
    );

    public const ROOT_GROUPS = array(
        'agentSkills',
        'agents',
        'executor',
        'memories',
        'messages',
        'models',
        'repositories',
        'sessions',
        'skills',
        'workspaces',
    );

    public const RESPONSE_NORMALIZE = array(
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

    public static function attach(zaiClient $client): void
    {
        $client->agentSkills = new zaiAgentSkillsResource($client);
        $client->agents = new zaiAgentsResource($client);
        $client->executor = new zaiExecutorResource($client);
        $client->memories = new zaiMemoriesResource($client);
        $client->messages = new zaiMessagesResource($client);
        $client->models = new zaiModelsResource($client);
        $client->repositories = new zaiRepositoriesResource($client);
        $client->sessions = new zaiSessionsResource($client);
        $client->skills = new zaiSkillsResource($client);
        $client->workspaces = new zaiWorkspacesResource($client);
    }

    public static function resources(): array
    {
        return array_keys(self::MAP);
    }

    public static function methodCount(): int
    {
        $count = 0;
        foreach(self::MAP as $methods) $count += count($methods);
        return $count;
    }
}
