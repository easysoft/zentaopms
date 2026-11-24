<?php
declare(strict_types=1);
/**
 * ZAI PHP SDK - 2.0.0 资源类。
 *
 * 本文件由 misc/zai_sdk.php 生成，请勿手工修改。
 * @generated-from misc/zai/2.0.0/openapi.json
 * @openapi-version 1.0.0
 * @spec-sha256 afa09172ebd60e2398b69709d4d09bc620901892f933e4ef85da713e04ac3935
 *
 * @package zaisdk
 */

/**
 * Agent 技能挂载 资源（agentSkills，4 个方法）。
 *
 * @package zaisdk
 */
class zai20AgentSkillsResource extends zaiResource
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
class zai20AgentsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List agents
     *
     * GET /agents
     * Return all agents available under the current app.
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
     * Create a new agent definition with business fields and prompts. If the new agent is the only agent under the app, it will still become the default agent. Optionally provide `skills` to mount multiple existing skills during creation. Requires an ak-* app admin token for every agent type.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents', array(), array(), $body, $this->auth('admin', $options));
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
     * Update an existing agent by id. Requires an ak-* app admin token for every agent type.
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Delete agent
     *
     * DELETE /agents/{agent_id}
     * Delete an agent. If needed, provide a replacement default agent id in the request body. Requires an ak-* app admin token for every agent type.
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $this->auth('admin', $options));
    }
}

/**
 * Chat 资源（chat，2 个方法）。
 *
 * @package zaisdk
 */
class zai20ChatResource extends zaiResource
{
    /** @var zai20ChatConversationsResource */
    public $conversations;
    /** @var zai20ChatMessagesResource */
    public $messages;

    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
        $this->conversations = new zai20ChatConversationsResource($client);
        $this->messages = new zai20ChatMessagesResource($client);
    }

    /**
     * Send a message without building a conversation id
     *
     * POST /chat/conversation
     * Simplified endpoint: pass `conversation_id` to continue, or omit it to auto-create a conversation.
     *
     * @access public
     * @return array
     */
    public function send(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/chat/conversation', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Send a message without building a conversation id
     *
     * POST /chat/conversation
     * Simplified endpoint: pass `conversation_id` to continue, or omit it to auto-create a conversation.
     *
     * @access public
     * @return \Generator
     */
    public function stream(array $body = array(), array $options = array()): \Generator
    {
        return $this->callStream('POST', '/chat/conversation', array(), array(), $body, $this->auth('any', $options), true);
    }
}

/**
 * Chat 会话 资源（chat.conversations，6 个方法）。
 *
 * @package zaisdk
 */
class zai20ChatConversationsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List conversations
     *
     * GET /chat/conversations
     * List conversations of the authenticated external user, ordered by `updated_at` desc. Paged: `page` defaults to 1, `page_size` defaults to 20.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/chat/conversations', array(), $query, array(), $this->auth('any', $options));
    }

    /**
     * Create a conversation
     *
     * POST /chat/conversations
     * All body fields are optional. `settings.model` selects the model; `reference_settings` configures memory/QA retrieval.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/chat/conversations', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a conversation
     *
     * GET /chat/conversations/{id}
     *
     * @access public
     * @return array
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/chat/conversations/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update conversation title and custom data
     *
     * PUT /chat/conversations/{id}
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/chat/conversations/{id}', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete a conversation (soft delete)
     *
     * DELETE /chat/conversations/{id}
     *
     * @access public
     * @return array
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/chat/conversations/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Generate a title for the conversation
     *
     * POST /chat/conversations/{id}/generate-title
     *
     * @access public
     * @return array
     */
    public function generateTitle(string $id, array $options = array()): array
    {
        return $this->call('POST', '/chat/conversations/{id}/generate-title', array('id' => $id), array(), array(), $this->auth('any', $options));
    }
}

/**
 * Chat 消息 资源（chat.messages，6 个方法）。
 *
 * @package zaisdk
 */
class zai20ChatMessagesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Send a message and get the AI response
     *
     * POST /chat/conversations/{id}/messages
     * `stream` defaults to true. With `tools` and default runtime-execute mode, `tool_bindings` is required.
     *
     * @access public
     * @return array
     */
    public function send(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/chat/conversations/{id}/messages', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Send a message and get the AI response
     *
     * POST /chat/conversations/{id}/messages
     * `stream` defaults to true. With `tools` and default runtime-execute mode, `tool_bindings` is required.
     *
     * @access public
     * @return \Generator
     */
    public function stream(string $id, array $body = array(), array $options = array()): \Generator
    {
        return $this->callStream('POST', '/chat/conversations/{id}/messages', array('id' => $id), array(), $body, $this->auth('any', $options), true);
    }

    /**
     * List messages of a conversation
     *
     * GET /chat/conversations/{id}/messages
     *
     * @access public
     * @return array
     */
    public function list(string $id, array $options = array()): array
    {
        return $this->call('GET', '/chat/conversations/{id}/messages', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Get a single message
     *
     * GET /chat/conversations/{id}/messages/{message_id}
     *
     * @access public
     * @return array
     */
    public function get(string $id, string $messageID, array $options = array()): array
    {
        return $this->call('GET', '/chat/conversations/{id}/messages/{message_id}', array('id' => $id, 'message_id' => $messageID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Delete a single message
     *
     * DELETE /chat/conversations/{id}/messages/{message_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $id, string $messageID, array $options = array()): array
    {
        return $this->call('DELETE', '/chat/conversations/{id}/messages/{message_id}', array('id' => $id, 'message_id' => $messageID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Delete all messages of a conversation
     *
     * DELETE /chat/conversations/{id}/messages
     *
     * @access public
     * @return array
     */
    public function deleteAll(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/chat/conversations/{id}/messages', array('id' => $id), array(), array(), $this->auth('any', $options));
    }
}

/**
 * Coding 资源（coding，0 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingResource extends zaiResource
{
    /** @var zai20CodingAgentsResource */
    public $agents;
    /** @var zai20CodingEventsResource */
    public $events;
    /** @var zai20CodingGitResource */
    public $git;
    /** @var zai20CodingInteractionsResource */
    public $interactions;
    /** @var zai20CodingKeysResource */
    public $keys;
    /** @var zai20CodingModelsResource */
    public $models;
    /** @var zai20CodingModesResource */
    public $modes;
    /** @var zai20CodingRepositoriesResource */
    public $repositories;
    /** @var zai20CodingRunnersResource */
    public $runners;
    /** @var zai20CodingSessionsResource */
    public $sessions;
    /** @var zai20CodingToolCallsResource */
    public $toolCalls;
    /** @var zai20CodingTurnsResource */
    public $turns;
    /** @var zai20CodingWorkspacesResource */
    public $workspaces;

    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
        $this->agents = new zai20CodingAgentsResource($client);
        $this->events = new zai20CodingEventsResource($client);
        $this->git = new zai20CodingGitResource($client);
        $this->interactions = new zai20CodingInteractionsResource($client);
        $this->keys = new zai20CodingKeysResource($client);
        $this->models = new zai20CodingModelsResource($client);
        $this->modes = new zai20CodingModesResource($client);
        $this->repositories = new zai20CodingRepositoriesResource($client);
        $this->runners = new zai20CodingRunnersResource($client);
        $this->sessions = new zai20CodingSessionsResource($client);
        $this->toolCalls = new zai20CodingToolCallsResource($client);
        $this->turns = new zai20CodingTurnsResource($client);
        $this->workspaces = new zai20CodingWorkspacesResource($client);
    }
}

/**
 * Coding Agent 资源（coding.agents，8 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingAgentsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List coding agents
     *
     * GET /coding/agents
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/coding/agents', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create a coding agent
     *
     * POST /coding/agents
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents', array(), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get a coding agent
     *
     * GET /coding/agents/{agent_id}
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update or rebind a coding agent
     *
     * PATCH /coding/agents/{agent_id}
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/coding/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Soft delete an unused coding agent
     *
     * DELETE /coding/agents/{agent_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/agents/{agent_id}', array('agent_id' => $agentID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Get the current user runner availability
     *
     * GET /coding/agents/{agent_id}/status
     *
     * @access public
     * @return array
     */
    public function getStatus(string $agentID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/status', array('agent_id' => $agentID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Ensure the authenticated user runner instance
     *
     * POST /coding/agents/{agent_id}/runner-instance
     *
     * @access public
     * @return array
     */
    public function ensureRunnerInstance(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/runner-instance', array('agent_id' => $agentID), array(), $body, $this->auth('user', $options));
    }

    /**
     * Stream the current user runner availability
     *
     * GET /coding/agents/{agent_id}/status/stream
     *
     * @access public
     * @return \Generator
     */
    public function streamStatus(string $agentID, array $query = array(), array $options = array()): \Generator
    {
        return $this->callStream('GET', '/coding/agents/{agent_id}/status/stream', array('agent_id' => $agentID), $query, array(), $this->auth('any', $options), false);
    }
}

/**
 * Coding 事件 资源（coding.events，2 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingEventsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List session events
     *
     * GET /coding/sessions/{session_id}/events
     * Replay persisted events after a given seq. Events belonging to turns removed by Rewind are omitted by default. Set include_superseded=true for the complete audit log. A session.rewound event remains visible so live clients can remove previously received turns.
     *
     * @access public
     * @return array
     */
    public function list(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/events', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Stream session events as server-sent events
     *
     * GET /coding/sessions/{session_id}/stream
     * Replays current-conversation events after after_seq (or the Last-Event-ID header), then follows live events. Events from turns removed by Rewind are omitted by default; include_superseded=true selects the complete audit log. session.rewound remains visible so live clients can remove previously received turns. Each SSE message carries the event sequence as its id; `: keep-alive` comments are sent every 20 seconds and the stream closes after about 60 seconds, so reconnect with the last received ID.
     *
     * @access public
     * @return \Generator
     */
    public function stream(string $sessionID, array $query = array(), array $options = array()): \Generator
    {
        return $this->callStream('GET', '/coding/sessions/{session_id}/stream', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options), false);
    }
}

/**
 * Coding Git 资源（coding.git，6 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingGitResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Get the uncommitted diff
     *
     * GET /coding/sessions/{session_id}/diff
     * Read-only query; never provisions repositories. Returns ready, no_repository or not_ready. Offline runners return 409; timeouts return 503 with Retry-After; Git command failures return 400 git_diff_failed.
     *
     * @access public
     * @return array
     */
    public function diff(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/diff', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Commit coding session changes
     *
     * POST /coding/sessions/{session_id}/commit
     * Commit uncommitted changes in the session workspace. `message` defaults to the turn/session identifier.
     *
     * @access public
     * @return array
     */
    public function commit(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/commit', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Push coding session changes
     *
     * POST /coding/sessions/{session_id}/push
     * Push committed changes to the remote repository using the user's deploy key.
     *
     * @access public
     * @return array
     */
    public function push(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/push', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Create a pull request
     *
     * POST /coding/sessions/{session_id}/pull-request
     * Push changes and open a pull request (requires git provider integration on the runner).
     *
     * @access public
     * @return array
     */
    public function createPullRequest(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/pull-request', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get the current user's Git commit identity
     *
     * GET /coding/agents/{agent_id}/git/identity
     * User token required. Stored per application and user. Does not start an instance. Applied on the next task or Git operation.
     *
     * @access public
     * @return array
     */
    public function getIdentity(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/git/identity', array('agent_id' => $agentID), array(), array(), $this->auth('user', $options));
    }

    /**
     * Set the current user's Git commit identity
     *
     * PUT /coding/agents/{agent_id}/git/identity
     * User token required. Stored per application and user. Does not start an instance. Applied on the next task or Git operation.
     *
     * @access public
     * @return array
     */
    public function updateIdentity(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/coding/agents/{agent_id}/git/identity', array('agent_id' => $agentID), array(), $body, $this->auth('user', $options));
    }
}

/**
 * Coding 交互 资源（coding.interactions，2 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingInteractionsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List interactions
     *
     * GET /coding/sessions/{session_id}/interactions
     * List pending (or historical) interactions of a coding session. Payload mirrors the runner approval request.
     *
     * @access public
     * @return array
     */
    public function list(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/interactions', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Resolve an interaction
     *
     * POST /coding/sessions/{session_id}/interactions/{interaction_id}/resolve
     * Answer a pending interaction. The body is the approval response: { behavior: allow | deny, selectedActionId?, updatedInput?, message? }. Success means the decision was accepted and queued, not that implementation finished. Observe session.updated for actual plan mode and turn.completed for completion.
     *
     * @access public
     * @return array
     */
    public function resolve(string $sessionID, string $interactionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/interactions/{interaction_id}/resolve', array('session_id' => $sessionID, 'interaction_id' => $interactionID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * Coding 密钥 资源（coding.keys，3 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingKeysResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Read the user's SSH public key without creating it
     *
     * GET /coding/agents/{agent_id}/keys/public
     * User token required. Credentials are scoped to application and external user. Updates persist before container synchronization; failed synchronization is retried automatically. New SSH-dependent commands wait until synchronization succeeds. Private keys are never returned.
     *
     * @access public
     * @return array
     */
    public function getPublic(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/keys/public', array('agent_id' => $agentID), array(), array(), $this->auth('user', $options));
    }

    /**
     * Rotate the user's SSH key using its current fingerprint
     *
     * POST /coding/agents/{agent_id}/keys/rotate
     * User token required. Credentials are scoped to application and external user. Updates persist before container synchronization; failed synchronization is retried automatically. New SSH-dependent commands wait until synchronization succeeds. Private keys are never returned.
     *
     * @access public
     * @return array
     */
    public function rotate(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/keys/rotate', array('agent_id' => $agentID), array(), $body, $this->auth('user', $options));
    }

    /**
     * Ensure the user's SSH key without creating a Runner
     *
     * POST /coding/agents/{agent_id}/keys
     * User token required. Credentials are scoped to application and external user. Updates persist before container synchronization; failed synchronization is retried automatically. New SSH-dependent commands wait until synchronization succeeds. Private keys are never returned.
     *
     * @access public
     * @return array
     */
    public function ensure(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/keys', array('agent_id' => $agentID), array(), $body, $this->auth('user', $options));
    }
}

/**
 * Coding 模型 资源（coding.models，1 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingModelsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List models available on the runner
     *
     * GET /coding/models
     * List application-authorized models compatible with the agent engine, without creating or starting an instance. Optional session_id uses its pinned engine/profile and is scoped to the same application, agent and user. Models can change per turn; provider switching is not supported.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/models', array(), $query, array(), $this->auth('any', $options));
    }
}

/**
 * Coding 执行模式 资源（coding.modes，1 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingModesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List cached provider execution modes
     *
     * GET /coding/modes
     * Returns the latest persisted catalog for the provider, or the built-in catalog before discovery. Works offline without creating, starting, or querying a runner. default_mode is the platform initial choice.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/modes', array(), $query, array(), $this->auth('any', $options));
    }
}

/**
 * Coding 仓库 资源（coding.repositories，9 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingRepositoriesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List repositories
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos
     *
     * @access public
     * @return array
     */
    public function list(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Add a repository
     *
     * POST /coding/agents/{agent_id}/workspaces/{workspace_id}/repos
     * Add a repository to the workspace. A remote URL can be registered only once per workspace, even with a different repo_key. `url` empty means a platform-managed empty repository materialized by the runner.
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a repository
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a repository
     *
     * PUT /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, string $workspaceID, string $repositoryID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete a repository
     *
     * DELETE /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List repository files
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files
     * List files and directories inside the repository as materialized on the runner.
     *
     * @access public
     * @return array
     */
    public function listFiles(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Read a repository file
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content
     *
     * @access public
     * @return array
     */
    public function readFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, array(), $this->auth('any', $options));
    }

    /**
     * Download a repository file as a binary stream
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download
     *
     * @access public
     * @return string
     */
    public function downloadFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, $this->auth('any', $options));
    }

    /**
     * Retry repository preparation
     *
     * POST /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/sync
     * Asynchronously clone a missing repository or configure an existing one. Preserves local files; does not pull, reset or merge. Reuses an in-progress task. Query the repository for completion and sanitized errors. Chat remains available during synchronization.
     *
     * @access public
     * @return array
     */
    public function sync(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/sync', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * Runner 配置 资源（coding.runners，6 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingRunnersResource extends zaiResource
{
    /** @var zai20CodingRunnersInstancesResource */
    public $instances;

    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
        $this->instances = new zai20CodingRunnersInstancesResource($client);
    }

    /**
     * List application runner profiles
     *
     * GET /coding/runners
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/coding/runners', array(), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Create an application runner profile
     *
     * POST /coding/runners
     * Legacy profile creation is no longer supported; returns 503 runner_legacy_policy_unsupported. Use application Coding settings.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/runners', array(), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get an application runner profile
     *
     * GET /coding/runners/{profile_id}
     *
     * @access public
     * @return array
     */
    public function get(string $profileID, array $options = array()): array
    {
        return $this->call('GET', '/coding/runners/{profile_id}', array('profile_id' => $profileID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Update an application runner profile
     *
     * PATCH /coding/runners/{profile_id}
     * Existing profile metadata can be maintained. Supplying image_policy_id returns 503 runner_legacy_policy_unsupported; configure images through application Coding settings.
     *
     * @access public
     * @return array
     */
    public function update(string $profileID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/coding/runners/{profile_id}', array('profile_id' => $profileID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Delete an unused runner profile
     *
     * DELETE /coding/runners/{profile_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $profileID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/runners/{profile_id}', array('profile_id' => $profileID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * List allowed runner image policies
     *
     * GET /coding/runner-image-policies
     * Legacy policy-file deployment has been removed. Returns 503 runner_legacy_policy_unsupported. Use application Coding settings.
     *
     * @access public
     * @return array
     */
    public function listImagePolicies(array $options = array()): array
    {
        return $this->call('GET', '/coding/runner-image-policies', array(), array(), array(), $this->auth('admin', $options));
    }
}

/**
 * Runner 实例 资源（coding.runners.instances，5 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingRunnersInstancesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List user runner instances
     *
     * GET /coding/runners/{profile_id}/instances
     *
     * @access public
     * @return array
     */
    public function list(string $profileID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/runners/{profile_id}/instances', array('profile_id' => $profileID), $query, array(), $this->auth('admin', $options));
    }

    /**
     * Create an instance for an application user
     *
     * POST /coding/runners/{profile_id}/instances
     *
     * @access public
     * @return array
     */
    public function create(string $profileID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/runners/{profile_id}/instances', array('profile_id' => $profileID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get user runner instance
     *
     * GET /coding/runners/{profile_id}/instances/{instance_id}
     *
     * @access public
     * @return array
     */
    public function get(string $profileID, string $instanceID, array $options = array()): array
    {
        return $this->call('GET', '/coding/runners/{profile_id}/instances/{instance_id}', array('profile_id' => $profileID, 'instance_id' => $instanceID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Start, stop or reprovision an instance
     *
     * PATCH /coding/runners/{profile_id}/instances/{instance_id}
     *
     * @access public
     * @return array
     */
    public function update(string $profileID, string $instanceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/coding/runners/{profile_id}/instances/{instance_id}', array('profile_id' => $profileID, 'instance_id' => $instanceID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Soft delete an instance and retain its volume
     *
     * DELETE /coding/runners/{profile_id}/instances/{instance_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $profileID, string $instanceID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/runners/{profile_id}/instances/{instance_id}', array('profile_id' => $profileID, 'instance_id' => $instanceID), array(), array(), $this->auth('admin', $options));
    }
}

/**
 * Coding 会话 资源（coding.sessions，17 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingSessionsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Create a coding session
     *
     * POST /coding/agents/{agent_id}/sessions
     * Ensure the current user's instance and freeze its profile, instance ID and revision. Caller runner/provider overrides are rejected. Creation is allowed while the instance starts. After creation, waits up to 120 seconds for pending repository preparation; failure or timeout still returns the session, and pending tasks continue in the background.
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/sessions', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * List coding sessions
     *
     * GET /coding/sessions
     * List coding sessions of the current user, optionally filtered by agent, workspace and status.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions', array(), $query, array(), $this->auth('any', $options));
    }

    /**
     * Get a coding session
     *
     * GET /coding/sessions/{session_id}
     *
     * @access public
     * @return array
     */
    public function get(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update session metadata, title, model, execution mode or primary repository
     *
     * PUT /coding/sessions/{session_id}
     * Update session settings atomically. Title and business custom_data changes are allowed during a turn. Model, mode, plan_mode, thinking_option_id and primary repository changes require an idle session (otherwise 409). Mode is a Codex mode ID; null restores inherited defaults.
     *
     * @access public
     * @return array
     */
    public function update(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/coding/sessions/{session_id}', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Archive a coding session
     *
     * DELETE /coding/sessions/{session_id}
     * Archive the session and ask the runner to archive its Codex session. Events and turns are kept.
     *
     * @access public
     * @return array
     */
    public function archive(string $sessionID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Get the effective custom tool set of a session
     *
     * GET /coding/sessions/{session_id}/tools
     * Returns the agent-level tools and built-in zai_publish_asset and zai_register_repository tools in the same shape sent to the runner: mode=zai tools carry no binding/secret.
     *
     * @access public
     * @return array
     */
    public function getTools(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/tools', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List slash commands
     *
     * GET /coding/sessions/{session_id}/commands
     *
     * @access public
     * @return array
     */
    public function listCommands(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/commands', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Read, pause or clear a goal without starting inference
     *
     * POST /coding/sessions/{session_id}/goal
     *
     * @access public
     * @return array
     */
    public function controlGoal(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/goal', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Read the inherited history of a forked session
     *
     * GET /coding/sessions/{session_id}/fork-history
     * Returns a read-only, frozen list of source turns. These turns are not billed or replayed as new turns.
     *
     * @access public
     * @return array
     */
    public function getForkHistory(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/fork-history', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Ensure the current session's bound runner instance
     *
     * POST /coding/sessions/{session_id}/runner-instance
     * Requests startup of the authenticated user's existing session-bound instance without creating a turn or changing its workspace. Reuses pending recovery and preserves backoff. Disabled/deleted instances and credential repair blockers remain blocked.
     *
     * @access public
     * @return array
     */
    public function ensureRunnerInstance(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/runner-instance', array('session_id' => $sessionID), array(), $body, $this->auth('user', $options));
    }

    /**
     * Generate a coding session title
     *
     * POST /coding/sessions/{session_id}/generate-title
     * Generate and save a title using the session model and up to 20 initial turns. Does not start a runner. Explicit invocation incurs model usage. Returns 409 if the title changed during generation.
     *
     * @access public
     * @return array
     */
    public function generateTitle(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/generate-title', array('session_id' => $sessionID), $query, array(), $this->auth('any', $options));
    }

    /**
     * List the session workspace directory
     *
     * GET /coding/sessions/{session_id}/files
     *
     * @access public
     * @return array
     */
    public function listFiles(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/files', array('session_id' => $sessionID), $query, array(), $this->auth('user', $options));
    }

    /**
     * Upload a file to the session workspace
     *
     * POST /coding/sessions/{session_id}/files
     * Stream a binary file (up to 50 MiB) to the session workspace. Filename is supplied in the name query parameter. Returns a stable file ID; send it in attachment_ids when creating a turn. Unreferenced uploads expire after 24 hours.
     *
     * @access public
     * @return array
     */
    public function uploadFile(string $sessionID, array $query = array(), array $body = array(), array $options = array()): array
    {
        return $this->callBinaryUpload('POST', '/coding/sessions/{session_id}/files', array('session_id' => $sessionID), $query, $body, $this->auth('user', $options));
    }

    /**
     * Create or replace a repository file
     *
     * POST /coding/sessions/{session_id}/repository-files
     * Upload binary content up to 50 MiB. repo_key explicitly selects a registered repository; path includes the filename relative to that repository. Creates parent directories and atomically replaces existing regular files, preserving their permissions. Rejects symlinks and .git paths. Does not create a message attachment or commit changes. Requires an updated Runner.
     *
     * @access public
     * @return array
     */
    public function writeRepositoryFile(string $sessionID, array $query = array(), array $body = array(), array $options = array()): array
    {
        return $this->callBinaryUpload('POST', '/coding/sessions/{session_id}/repository-files', array('session_id' => $sessionID), $query, $body, $this->auth('user', $options));
    }

    /**
     * Preview a session workspace file (up to 128 KiB)
     *
     * GET /coding/sessions/{session_id}/files/content
     *
     * @access public
     * @return array
     */
    public function readFile(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/files/content', array('session_id' => $sessionID), $query, array(), $this->auth('user', $options));
    }

    /**
     * Download a workspace file or an immutable attachment as a binary stream
     *
     * GET /coding/sessions/{session_id}/files/download
     * Use file_id (the ID in asset://ID) to download a stored original without starting the Runner. Use path for a workspace file. Exactly one is required.
     *
     * @access public
     * @return string
     */
    public function downloadFile(string $sessionID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/coding/sessions/{session_id}/files/download', array('session_id' => $sessionID), $query, $this->auth('user', $options));
    }

    /**
     * Prepare a single-use browser download
     *
     * POST /coding/sessions/{session_id}/files/download-link
     *
     * @access public
     * @return array
     */
    public function createDownloadLink(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/files/download-link', array('session_id' => $sessionID), array(), $body, $this->auth('user', $options));
    }
}

/**
 * Coding 客户端工具 资源（coding.toolCalls，1 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingToolCallsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Resolve a client function call
     *
     * POST /coding/sessions/{session_id}/tool-calls/{tool_call_id}/result
     *
     * @access public
     * @return array
     */
    public function resolve(string $sessionID, string $toolCallID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/tool-calls/{tool_call_id}/result', array('session_id' => $sessionID, 'tool_call_id' => $toolCallID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * Coding Turn 资源（coding.turns，5 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingTurnsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Start a turn
     *
     * POST /coding/sessions/{session_id}/turns
     * Queue a turn for the coding session. The turn runs asynchronously; subscribe to the session stream for events.
     *
     * @access public
     * @return array
     */
    public function start(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/turns', array('session_id' => $sessionID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a turn
     *
     * GET /coding/sessions/{session_id}/turns/{turn_id}
     * Returns a turn by ID, including one removed from the current conversation by Rewind. Check superseded_at before showing it in the active conversation.
     *
     * @access public
     * @return array
     */
    public function get(string $sessionID, string $turnID, array $options = array()): array
    {
        return $this->call('GET', '/coding/sessions/{session_id}/turns/{turn_id}', array('session_id' => $sessionID, 'turn_id' => $turnID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Cancel a turn
     *
     * POST /coding/sessions/{session_id}/turns/{turn_id}/cancel
     * Cancel a queued or running turn. The runner interrupts the provider run and emits turn.canceled.
     *
     * @access public
     * @return array
     */
    public function cancel(string $sessionID, string $turnID, array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/turns/{turn_id}/cancel', array('session_id' => $sessionID, 'turn_id' => $turnID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Steer the running turn
     *
     * POST /coding/sessions/{session_id}/turns/{turn_id}/steer
     * 把追加指令发给正在跑这一轮的 Codex 会话，不新开 turn。只对 running 的 turn 有效；steer 文本会作为 `steer.accepted` 事件进入会话时间线。
     *
     * @access public
     * @return array
     */
    public function steer(string $sessionID, string $turnID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/turns/{turn_id}/steer', array('session_id' => $sessionID, 'turn_id' => $turnID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Rewind the current conversation before a turn
     *
     * POST /coding/sessions/{session_id}/turns/{turn_id}/rewind
     * Mark the selected and later turns outside the current ZAI context. The next turn creates a new agent with the retained history. Workspace files remain unchanged.
     *
     * @access public
     * @return array
     */
    public function rewind(string $sessionID, string $turnID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/sessions/{session_id}/turns/{turn_id}/rewind', array('session_id' => $sessionID, 'turn_id' => $turnID), array(), $body, $this->auth('any', $options));
    }
}

/**
 * Coding 工作区 资源（coding.workspaces，7 个方法）。
 *
 * @package zaisdk
 */
class zai20CodingWorkspacesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Read workspace AGENTS.md
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md
     * Returns the workspace-level AGENTS.md, or null when it has not been written yet.
     *
     * @access public
     * @return array
     */
    public function getAgentsMarkdown(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Write workspace AGENTS.md
     *
     * PUT /coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md
     * Store AGENTS.md for new sessions and push it to the runner when it is online.
     *
     * @access public
     * @return array
     */
    public function updateAgentsMarkdown(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }

    /**
     * List workspaces
     *
     * GET /coding/agents/{agent_id}/workspaces
     * Read development workspaces of the current user without creating a workspace or runner instance.
     *
     * @access public
     * @return array
     */
    public function list(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create a workspace
     *
     * POST /coding/agents/{agent_id}/workspaces
     *
     * @access public
     * @return array
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/coding/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a workspace
     *
     * GET /coding/agents/{agent_id}/workspaces/{workspace_id}
     *
     * @access public
     * @return array
     */
    public function get(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/coding/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a workspace
     *
     * PUT /coding/agents/{agent_id}/workspaces/{workspace_id}
     *
     * @access public
     * @return array
     */
    public function update(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/coding/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $this->auth('any', $options));
    }

    /**
     * Delete a workspace
     *
     * DELETE /coding/agents/{agent_id}/workspaces/{workspace_id}
     *
     * @access public
     * @return array
     */
    public function delete(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('DELETE', '/coding/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $this->auth('any', $options));
    }
}

/**
 * 文件提取 资源（files，1 个方法）。
 *
 * @package zaisdk
 */
class zai20FilesResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Extract text from an uploaded file
     *
     * POST /files/extract
     * multipart/form-data upload with a `file` field. The parser is selected from the file extension. Supported: pdf, docx, doc, txt, md, xlsx, xls, csv, pptx, html, htm, json, yaml, yml.
     *
     * @access public
     * @return array
     */
    public function extract(array $body = array(), array $options = array()): array
    {
        return $this->callUpload('POST', '/files/extract', array(), array(), $body, $this->auth('any', $options));
    }
}

/**
 * 当前用户 资源（me，1 个方法）。
 *
 * @package zaisdk
 */
class zai20MeResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Get the authenticated app user's token allowance
     *
     * GET /me/quota
     * Available with ek-* or ak-* tokens. Identity comes from the authenticated token. Exhausted or expired allowances do not block this query. A new external user receives the current application default allowance on the first authenticated request, if a rule is configured. Later rule changes do not affect existing users. Deleting a limit never deletes historical usage or reapplies the default rule.
     *
     * @access public
     * @return array
     */
    public function getQuota(array $options = array()): array
    {
        return $this->call('GET', '/me/quota', array(), array(), array(), $this->auth('any', $options));
    }
}

/**
 * 记忆 资源（memories，20 个方法）。
 *
 * @package zaisdk
 */
class zai20MemoriesResource extends zaiResource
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
     * Create a memory collection (admin only)
     *
     * POST /memories
     * Only name is required; omitted optional parameters use creation defaults. The app must have a default embedding model configured.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories', array(), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get a memory collection
     *
     * GET /memories/{id}
     * Includes model availability and content synchronization counts. Use GET /memories/{id}/failures for failed content IDs and redacted Worker reasons.
     *
     * @access public
     * @return array
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a memory collection (admin only)
     *
     * PUT /memories/{id}
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Delete a memory collection (admin only)
     *
     * DELETE /memories/{id}
     *
     * @access public
     * @return array
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}', array('id' => $id), array(), array(), $this->auth('admin', $options));
    }

    /**
     * List memory contents
     *
     * GET /memories/{id}/contents
     * Returns non-deleted contents, including disabled ones, newest first. Does not check collection status; an unknown collection returns an empty array.
     *
     * @access public
     * @return array
     */
    public function listContents(string $id, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents', array('id' => $id), $query, array(), $this->auth('any', $options));
    }

    /**
     * Create or update memory content (admin only)
     *
     * POST /memories/{id}/contents
     * Writes source content and starts asynchronous embedding; 200 is not embedding completion and can still be returned if enqueueing fails. An existing matching key updates that content and clears its previous vectors; it does not restore deleted content. Poll collection status and failures for embedding results.
     *
     * @access public
     * @return array
     */
    public function upsertContent(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Create memory contents in batch (admin only)
     *
     * POST /memories/{id}/contents/batch
     * Creates 1–500 source contents and their embedding jobs in one transaction. Keys do not perform upserts or deduplication. Returned IDs follow request order. 200 accepts the source write; embeddings complete asynchronously.
     *
     * @access public
     * @return array
     */
    public function createContentsBatch(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents/batch', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get memory content
     *
     * GET /memories/{id}/contents/{content_id}
     * Returns matching content without filtering its status, including logically deleted content. Missing content returns 200 with an empty body, not 404.
     *
     * @access public
     * @return array
     */
    public function getContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update memory content (admin only)
     *
     * PUT /memories/{id}/contents/{content_id}
     * Updates source content, clears its previous vectors and queues embedding again. Omitted content_type/key/attrs use their defaults rather than preserving old values. 200 is not embedding completion and can still be returned if enqueueing fails; poll collection status and failures. Missing content currently returns 500, not 404.
     *
     * @access public
     * @return array
     */
    public function updateContent(string $id, string $contentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Delete memory content (admin only)
     *
     * DELETE /memories/{id}/contents/{content_id}
     * Logically deletes content, removes its vectors and cancels active embedding jobs. A content_id prefixed with _ selects by key instead of ID. Missing content or key returns the same 200 success response.
     *
     * @access public
     * @return array
     */
    public function deleteContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * List content chunks (admin only)
     *
     * GET /memories/{id}/contents/{content_id}/chunks
     * Returns chunks only for enabled contents whose embedding_status is completed. Missing, disabled, deleted or unfinished contents return an empty array. Chunk order is unspecified; indices and token counts are in payload.
     *
     * @access public
     * @return array
     */
    public function listContentChunks(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/chunks', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Search memory chunks by embedding
     *
     * POST /memories/{id}/embeddings-search-chunks
     * Embeds the query and returns enabled, completed content chunks in descending similarity order. Uses the model of an enabled collection, otherwise the app default; does not reject disabled/deleted collections. May incur embedding charges. Upstream embedding failures/timeouts return 500.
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
     * Embeds the query and returns enabled, completed contents, using each content's highest matching chunk similarity. Results are ordered and limited by content ID, not globally by similarity. Uses the enabled collection's model, otherwise the app default. May incur charges; upstream failures/timeouts return 500.
     *
     * @access public
     * @return array
     */
    public function searchContentsByEmbedding(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/embeddings-search-contents', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get embedding queue status (admin only)
     *
     * GET /memories/queue/stats
     * Queue-wide counts across all apps and target types, plus this process's worker state. Counts also return all zero if the statistics query fails. Use collection status for completion; these counts do not prove a specific content has finished.
     *
     * @access public
     * @return array
     */
    public function getEmbeddingQueueStats(array $options = array()): array
    {
        return $this->call('GET', '/memories/queue/stats', array(), array(), array(), $this->auth('admin', $options));
    }

    /**
     * List content embedding jobs (admin only)
     *
     * GET /memories/{id}/contents/{content_id}/jobs
     * Returns stored memory jobs newest first, including failed jobs retained by manual retry; rebuild removes previous jobs. Errors are raw stored diagnostics, unlike redacted failures. Lookup failures also return an empty array. Legacy limitation: lookup uses content_id only and does not validate the collection path or app ownership; use collection failures for app-scoped diagnostics.
     *
     * @access public
     * @return array
     */
    public function listContentEmbeddingJobs(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/jobs', array('id' => $id, 'content_id' => $contentID), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Rebuild memory collection embeddings (admin only)
     *
     * POST /memories/{id}/rebuild
     * All parameters are optional; omitted parameters keep the current configuration. Send {} to rebuild without changing configuration. Clears this collection's old jobs/history and vectors/chunks, preserves source contents, and queues all non-deleted contents, including disabled ones. Repeated requests restart the rebuild; retrieval may be incomplete while rebuilding. Poll GET /memories/{id} for completion; calls may incur charges.
     *
     * @access public
     * @return array
     */
    public function rebuild(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/rebuild', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * List failed memory contents and embedding reasons
     *
     * GET /memories/{id}/failures
     * Available to app user and admin tokens. Lists current failed, non-deleted contents with redacted latest embedding reasons, including disabled contents/collections. Queued retries leave this list. Manual retry preserves old job history; rebuilding clears it.
     *
     * @access public
     * @return array
     */
    public function listFailures(string $id, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/failures', array('id' => $id), $query, array(), $this->auth('any', $options));
    }

    /**
     * Retry only failed memory contents (admin only)
     *
     * POST /memories/{id}/retry-failed
     * Select content_ids or all_failed: true. Queues only failed, non-deleted contents without active jobs, including disabled contents/collections. Keeps source text, configuration, current vectors and old job history; does not rebuild successful contents. Repeated/concurrent requests do not create duplicate active embedding jobs. All-failed covers current failures, not future ones. New jobs keep the existing automatic retry policy. Poll collection status and failures for completion; calls may incur charges.
     *
     * @access public
     * @return array
     */
    public function retryFailed(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/retry-failed', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Filter memory contents with advanced operators
     *
     * POST /memories/{id}/contents-filter
     *
     * @access public
     * @return array
     */
    public function filterContents(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents-filter', array('id' => $id), array(), $body, $this->auth('any', $options));
    }
}

/**
 * 普通消息 资源（messages，6 个方法）。
 *
 * @package zaisdk
 */
class zai20MessagesResource extends zaiResource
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
 * 问答 QA 资源（qa，8 个方法）。
 *
 * @package zaisdk
 */
class zai20QaResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List QA pairs
     *
     * GET /qa/pairs
     * List all non-deleted QA pairs of the current app.
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/qa/pairs', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Create a QA pair (upsert by key)
     *
     * POST /qa/pairs
     * Creates a QA pair. When `key` is supplied and a pair with that key already exists, the existing pair is updated (200) instead of creating a new one (201). Requires an embedding model available to the app, otherwise 400.
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/qa/pairs', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get a QA pair
     *
     * GET /qa/pairs/{id}
     *
     * @access public
     * @return array
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/qa/pairs/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Update a QA pair
     *
     * PUT /qa/pairs/{id}
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/qa/pairs/{id}', array('id' => $id), array(), $body, $this->auth('any', $options));
    }

    /**
     * Soft-delete a QA pair
     *
     * DELETE /qa/pairs/{id}
     *
     * @access public
     * @return array
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/qa/pairs/{id}', array('id' => $id), array(), array(), $this->auth('any', $options));
    }

    /**
     * Batch soft-delete QA pairs
     *
     * POST /qa/batch/delete
     * Deletes pairs matching any of the supplied conditions (`ids`, `keys`, `attrs_filter`) combined with OR logic. At least one condition is required. `attrs_filter` only supports exact value matches (no comparison operators).
     *
     * @access public
     * @return array
     */
    public function batchDelete(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/qa/batch/delete', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Search matching QA pairs
     *
     * POST /qa/search
     * `attrs` supports comparison operators; requires an embedding model available to the app, otherwise 400.
     *
     * @access public
     * @return array
     */
    public function search(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/qa/search', array(), array(), $body, $this->auth('any', $options));
    }

    /**
     * Get the best matching QA pair
     *
     * GET /qa/match
     * Requires an embedding model available to the app, otherwise 400.
     *
     * @access public
     * @return array
     */
    public function match(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/qa/match', array(), $query, array(), $this->auth('any', $options));
    }
}

/**
 * 普通会话 资源（sessions，14 个方法）。
 *
 * @package zaisdk
 */
class zai20SessionsResource extends zaiResource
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
     * Create a new conversation session under the specified agent. The optional `skills` field is a session-level skill_id selection: omit it or set it to null to inherit all skills mounted on the agent; set it to [] to explicitly disable all skills for this session; set it to [skill_id...] to use exactly those active skills for this session. Session-selected skills may include any active skill under the app and do not need to be mounted on the agent.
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
     * List available skill commands
     *
     * GET /sessions/{session_id}/commands
     *
     * @access public
     * @return array
     */
    public function listCommands(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/commands', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
    }

    /**
     * List session files
     *
     * GET /sessions/{session_id}/files
     * List all files and directories inside the session working directory recursively. This endpoint takes no query parameters.
     *
     * @access public
     * @return array
     */
    public function listFiles(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/files', array('session_id' => $sessionID), array(), array(), $this->auth('any', $options));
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
     * Upload an immutable attachment (omit path), or write a workspace file using a legacy relative target path.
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
 * 应用设置 资源（settings，0 个方法）。
 *
 * @package zaisdk
 */
class zai20SettingsResource extends zaiResource
{
    /** @var zai20SettingsChannelsResource */
    public $channels;
    /** @var zai20SettingsModelsResource */
    public $models;
    /** @var zai20SettingsSigningSecretResource */
    public $signingSecret;

    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
        $this->channels = new zai20SettingsChannelsResource($client);
        $this->models = new zai20SettingsModelsResource($client);
        $this->signingSecret = new zai20SettingsSigningSecretResource($client);
    }
}

/**
 * 渠道管理 资源（settings.channels，2 个方法）。
 *
 * @package zaisdk
 */
class zai20SettingsChannelsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List channels created by this app
     *
     * GET /channels
     * API keys are returned masked. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/channels', array(), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Rotate channel base_url / api_key
     *
     * PUT /channels/{id}
     * Used for credential rotation only. Channels are shared by the models bound to them; changes affect all of them. Creating channels is done via POST /v1/zai/models. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/channels/{id}', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }
}

/**
 * 模型目录与管理 资源（settings.models，6 个方法）。
 *
 * @package zaisdk
 */
class zai20SettingsModelsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List models available to this app
     *
     * GET /models
     * App admin tokens (ak-*) list app-owned models for management. Regular user tokens (ek-*) list models available to the app, filtered by application scope, the app owner's user group, enabled abilities and enabled channels. Runtime availability does not grant model management permissions. Both catalogs use the same response shape.
     *
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/models', array(), array(), array(), $this->auth('any', $options));
    }

    /**
     * Test whether given models actually work against their upstreams
     *
     * POST /models/test
     * Takes the model ids to test and reports two independent facts for each. `access` is authorization, resolved from the database and always checked first: a model that is not_configured / model_not_found / unauthorized is never probed, so no billable request is issued for it. `probe` is live upstream connectivity, null when the model was not probed. The upstream path is derived from the model's own capabilities: chat models via /chat/completions (or /responses when the model declares Native Responses API), embedding models via /embeddings. Requires an app admin token (ak-*). This endpoint is billable — each probed model issues exactly one real upstream request, and charged_calls reports how many were actually issued.
     *
     * @access public
     * @return array
     */
    public function test(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/models/test', array(), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Register a model with a dedicated OpenAI-compatible channel
     *
     * POST /models
     * One-call registration of an upstream model: a dedicated OpenAI-compatible channel, the model, one ability and the app ownership are created in the same transaction. Each model gets exactly one channel. Replaying the same model_id is idempotent: existing fields are left untouched and only missing ownership / ability rows are recreated. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/models', array(), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Get a model owned by this app
     *
     * GET /models/{id}
     * Returns 404 for models that do not exist or are not owned by this app. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/models/{id}', array('id' => $id), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Update model capability configuration
     *
     * PATCH /models/{id}
     * Merges capabilities / features / chat_features into the existing config: omitted fields keep their current value and unrelated config keys are preserved. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/models/{id}', array('id' => $id), array(), $body, $this->auth('admin', $options));
    }

    /**
     * Release this app's ownership of a model
     *
     * DELETE /models/{id}
     * Removes the ownership row, deletes this app's ability rows for the model, and recycles the channel when it no longer serves any model. The model and channel records themselves are NOT deleted, because other apps may still own them; the platform cleans them up via /api. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/models/{id}', array('id' => $id), array(), array(), $this->auth('admin', $options));
    }
}

/**
 * 签名密钥管理 资源（settings.signingSecret，2 个方法）。
 *
 * @package zaisdk
 */
class zai20SettingsSigningSecretResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * Get the ek-* signing secret for this app
     *
     * GET /signing_secret
     * Returns this app's signing secret (`signing_secret`), the value used to sign ek-* (external user) tokens on the app side: md5(signing_secret + app_id + user_id + expired_time). Sensitive key material; reads are audit-logged. api_key is never returned. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function get(array $options = array()): array
    {
        return $this->call('GET', '/signing_secret', array(), array(), array(), $this->auth('admin', $options));
    }

    /**
     * Regenerate the ek-* signing secret for this app
     *
     * POST /signing_secret/generate
     * Generates a new signing secret and persists it immediately. The previous secret is invalidated, so any ek-* tokens signed with it will stop verifying. The new secret can be read back at any time via GET /v1/zai/signing_secret. Generation is audit-logged. Requires an app admin token (ak-*).
     *
     * @access public
     * @return array
     */
    public function regenerate(array $options = array()): array
    {
        return $this->call('POST', '/signing_secret/generate', array(), array(), array(), $this->auth('admin', $options));
    }
}

/**
 * 技能 资源（skills，10 个方法）。
 *
 * @package zaisdk
 */
class zai20SkillsResource extends zaiResource
{
    public function __construct(zaiClient $client)
    {
        parent::__construct($client);
    }

    /**
     * List skills
     *
     * GET /skills
     * List accessible application and personal skills under the current app. Filters do not grant access to another owner.
     *
     * @access public
     * @return array
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/skills', array(), $query, array(), $this->auth('any', $options));
    }

    /**
     * Create skill
     *
     * POST /skills
     * Create a skill record under the current app.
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
 * SDK 资源、方法、认证与响应形状映射（生成；供测试与文档使用）。
 *
 * @package zaisdk
 */
final class zaiResources20
{
    public const MAP = array(
        'me' => array(
                    'getQuota' => array(
                                    'http' => 'GET',
                                    'path' => '/me/quota',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get the authenticated app user\'s token allowance',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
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
                                    'auth' => 'admin',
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
                                    'auth' => 'admin',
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
                                    'auth' => 'admin',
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
                    'listCommands' => array(
                                    'http' => 'GET',
                                    'path' => '/sessions/{session_id}/commands',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List available skill commands',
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
                                    'query' => false,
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
        'chat.conversations' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/chat/conversations',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List conversations',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversations',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a conversation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/chat/conversations/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a conversation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/chat/conversations/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update conversation title and custom data',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/chat/conversations/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete a conversation (soft delete)',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'generateTitle' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversations/{id}/generate-title',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Generate a title for the conversation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'chat.messages' => array(
                    'send' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversations/{id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send a message and get the AI response',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'stream' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversations/{id}/messages',
                                    'kind' => 'stream',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send a message and get the AI response',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/chat/conversations/{id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List messages of a conversation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/chat/conversations/{id}/messages/{message_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'message_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a single message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/chat/conversations/{id}/messages/{message_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                        'message_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete a single message',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'deleteAll' => array(
                                    'http' => 'DELETE',
                                    'path' => '/chat/conversations/{id}/messages',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete all messages of a conversation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'chat' => array(
                    'send' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversation',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send a message without building a conversation id',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'stream' => array(
                                    'http' => 'POST',
                                    'path' => '/chat/conversation',
                                    'kind' => 'stream',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Send a message without building a conversation id',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.workspaces' => array(
                    'getAgentsMarkdown' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Read workspace AGENTS.md',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'updateAgentsMarkdown' => array(
                                    'http' => 'PUT',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/AGENTS.md',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Write workspace AGENTS.md',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces',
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
                                    'path' => '/coding/agents/{agent_id}/workspaces',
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
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}',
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
                                    'http' => 'PUT',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}',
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
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}',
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
        'coding.repositories' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos',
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
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Add a repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update a repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete a repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listFiles' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List repository files',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'readFile' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Read a repository file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'downloadFile' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download',
                                    'kind' => 'download',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Download a repository file as a binary stream',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'sync' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/sync',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                        'workspace_id',
                                                        'repository_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Retry repository preparation',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.keys' => array(
                    'getPublic' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/keys/public',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Read the user\'s SSH public key without creating it',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'rotate' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents/{agent_id}/keys/rotate',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Rotate the user\'s SSH key using its current fingerprint',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'ensure' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents/{agent_id}/keys',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Ensure the user\'s SSH key without creating a Runner',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                ),
        'coding.runners' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/runners',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List application runner profiles',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/runners',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create an application runner profile',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/runners/{profile_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get an application runner profile',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/coding/runners/{profile_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update an application runner profile',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/coding/runners/{profile_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Delete an unused runner profile',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'listImagePolicies' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/runner-image-policies',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List allowed runner image policies',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                ),
        'coding.runners.instances' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/runners/{profile_id}/instances',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List user runner instances',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/runners/{profile_id}/instances',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create an instance for an application user',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/runners/{profile_id}/instances/{instance_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                        'instance_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get user runner instance',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/coding/runners/{profile_id}/instances/{instance_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                        'instance_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Start, stop or reprovision an instance',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/coding/runners/{profile_id}/instances/{instance_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'profile_id',
                                                        'instance_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Soft delete an instance and retain its volume',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                ),
        'coding.agents' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List coding agents',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a coding agent',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a coding agent',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/coding/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update or rebind a coding agent',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/coding/agents/{agent_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Soft delete an unused coding agent',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'getStatus' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/status',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Get the current user runner availability',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'ensureRunnerInstance' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents/{agent_id}/runner-instance',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Ensure the authenticated user runner instance',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'streamStatus' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/status/stream',
                                    'kind' => 'stream',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Stream the current user runner availability',
                                    'auth' => 'any',
                                    'requireDone' => false,
                                ),
                ),
        'coding.sessions' => array(
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/agents/{agent_id}/sessions',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a coding session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List coding sessions',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a coding session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/coding/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update session metadata, title, model, execution mode or primary repository',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'archive' => array(
                                    'http' => 'DELETE',
                                    'path' => '/coding/sessions/{session_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Archive a coding session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getTools' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/tools',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get the effective custom tool set of a session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listCommands' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/commands',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List slash commands',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'controlGoal' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/goal',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Read, pause or clear a goal without starting inference',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getForkHistory' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/fork-history',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Read the inherited history of a forked session',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'ensureRunnerInstance' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/runner-instance',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Ensure the current session\'s bound runner instance',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'generateTitle' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/generate-title',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Generate a coding session title',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'listFiles' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/files',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List the session workspace directory',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'uploadFile' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/files',
                                    'kind' => 'binary-upload',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => true,
                                    'summary' => 'Upload a file to the session workspace',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'writeRepositoryFile' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/repository-files',
                                    'kind' => 'binary-upload',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => true,
                                    'summary' => 'Create or replace a repository file',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'readFile' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/files/content',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Preview a session workspace file (up to 128 KiB)',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'downloadFile' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/files/download',
                                    'kind' => 'download',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Download a workspace file or an immutable attachment as a binary stream',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'createDownloadLink' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/files/download-link',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Prepare a single-use browser download',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                ),
        'coding.toolCalls' => array(
                    'resolve' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/tool-calls/{tool_call_id}/result',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'tool_call_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Resolve a client function call',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.turns' => array(
                    'start' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/turns',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Start a turn',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/turns/{turn_id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'turn_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a turn',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'cancel' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/turns/{turn_id}/cancel',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'turn_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Cancel a turn',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'steer' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/turns/{turn_id}/steer',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'turn_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Steer the running turn',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'rewind' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/turns/{turn_id}/rewind',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'turn_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Rewind the current conversation before a turn',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.events' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/events',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List session events',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'stream' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/stream',
                                    'kind' => 'stream',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Stream session events as server-sent events',
                                    'auth' => 'any',
                                    'requireDone' => false,
                                ),
                ),
        'coding.interactions' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/interactions',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List interactions',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'resolve' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/interactions/{interaction_id}/resolve',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                        'interaction_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Resolve an interaction',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.git' => array(
                    'diff' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/sessions/{session_id}/diff',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Get the uncommitted diff',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'commit' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/commit',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Commit coding session changes',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'push' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/push',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Push coding session changes',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'createPullRequest' => array(
                                    'http' => 'POST',
                                    'path' => '/coding/sessions/{session_id}/pull-request',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'session_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a pull request',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'getIdentity' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/agents/{agent_id}/git/identity',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get the current user\'s Git commit identity',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                    'updateIdentity' => array(
                                    'http' => 'PUT',
                                    'path' => '/coding/agents/{agent_id}/git/identity',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'agent_id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Set the current user\'s Git commit identity',
                                    'auth' => 'user',
                                    'requireDone' => true,
                                ),
                ),
        'coding.models' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/models',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List models available on the runner',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'coding.modes' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/coding/modes',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List cached provider execution modes',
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
                                    'query' => true,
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
                                    'summary' => 'Create a memory collection (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Update a memory collection (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Delete a memory collection (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Create or update memory content (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Create memory contents in batch (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Update memory content (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Delete memory content (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'List content chunks (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'Get embedding queue status (admin only)',
                                    'auth' => 'admin',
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
                                    'summary' => 'List content embedding jobs (admin only)',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'rebuild' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/rebuild',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Rebuild memory collection embeddings (admin only)',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'listFailures' => array(
                                    'http' => 'GET',
                                    'path' => '/memories/{id}/failures',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'List failed memory contents and embedding reasons',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'retryFailed' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/retry-failed',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Retry only failed memory contents (admin only)',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'filterContents' => array(
                                    'http' => 'POST',
                                    'path' => '/memories/{id}/contents-filter',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Filter memory contents with advanced operators',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'qa' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/qa/pairs',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List QA pairs',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/qa/pairs',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Create a QA pair (upsert by key)',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/qa/pairs/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a QA pair',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/qa/pairs/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update a QA pair',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/qa/pairs/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Soft-delete a QA pair',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'batchDelete' => array(
                                    'http' => 'POST',
                                    'path' => '/qa/batch/delete',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Batch soft-delete QA pairs',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'search' => array(
                                    'http' => 'POST',
                                    'path' => '/qa/search',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Search matching QA pairs',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'match' => array(
                                    'http' => 'GET',
                                    'path' => '/qa/match',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => true,
                                    'body' => false,
                                    'summary' => 'Get the best matching QA pair',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'files' => array(
                    'extract' => array(
                                    'http' => 'POST',
                                    'path' => '/files/extract',
                                    'kind' => 'upload',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Extract text from an uploaded file',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                ),
        'settings.models' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/models',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List models available to this app',
                                    'auth' => 'any',
                                    'requireDone' => true,
                                ),
                    'test' => array(
                                    'http' => 'POST',
                                    'path' => '/models/test',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Test whether given models actually work against their upstreams',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'create' => array(
                                    'http' => 'POST',
                                    'path' => '/models',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Register a model with a dedicated OpenAI-compatible channel',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/models/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get a model owned by this app',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PATCH',
                                    'path' => '/models/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Update model capability configuration',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'delete' => array(
                                    'http' => 'DELETE',
                                    'path' => '/models/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Release this app\'s ownership of a model',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                ),
        'settings.channels' => array(
                    'list' => array(
                                    'http' => 'GET',
                                    'path' => '/channels',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'List channels created by this app',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'update' => array(
                                    'http' => 'PUT',
                                    'path' => '/channels/{id}',
                                    'kind' => 'json',
                                    'params' => array(
                                                        'id',
                                                    ),
                                    'query' => false,
                                    'body' => true,
                                    'summary' => 'Rotate channel base_url / api_key',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                ),
        'settings.signingSecret' => array(
                    'get' => array(
                                    'http' => 'GET',
                                    'path' => '/signing_secret',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Get the ek-* signing secret for this app',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                    'regenerate' => array(
                                    'http' => 'POST',
                                    'path' => '/signing_secret/generate',
                                    'kind' => 'json',
                                    'params' => array(),
                                    'query' => false,
                                    'body' => false,
                                    'summary' => 'Regenerate the ek-* signing secret for this app',
                                    'auth' => 'admin',
                                    'requireDone' => true,
                                ),
                ),
    );

    public const GROUPS = array(
        'agentSkills' => array(
                    'class' => 'zai20AgentSkillsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'agents' => array(
                    'class' => 'zai20AgentsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'chat' => array(
                    'class' => 'zai20ChatResource',
                    'children' => array(
                                    'chat.conversations',
                                    'chat.messages',
                                ),
                    'container' => false,
                ),
        'chat.conversations' => array(
                    'class' => 'zai20ChatConversationsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'chat.messages' => array(
                    'class' => 'zai20ChatMessagesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding' => array(
                    'class' => 'zai20CodingResource',
                    'children' => array(
                                    'coding.agents',
                                    'coding.events',
                                    'coding.git',
                                    'coding.interactions',
                                    'coding.keys',
                                    'coding.models',
                                    'coding.modes',
                                    'coding.repositories',
                                    'coding.runners',
                                    'coding.sessions',
                                    'coding.toolCalls',
                                    'coding.turns',
                                    'coding.workspaces',
                                ),
                    'container' => true,
                ),
        'coding.agents' => array(
                    'class' => 'zai20CodingAgentsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.events' => array(
                    'class' => 'zai20CodingEventsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.git' => array(
                    'class' => 'zai20CodingGitResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.interactions' => array(
                    'class' => 'zai20CodingInteractionsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.keys' => array(
                    'class' => 'zai20CodingKeysResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.models' => array(
                    'class' => 'zai20CodingModelsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.modes' => array(
                    'class' => 'zai20CodingModesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.repositories' => array(
                    'class' => 'zai20CodingRepositoriesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.runners' => array(
                    'class' => 'zai20CodingRunnersResource',
                    'children' => array(
                                    'coding.runners.instances',
                                ),
                    'container' => false,
                ),
        'coding.runners.instances' => array(
                    'class' => 'zai20CodingRunnersInstancesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.sessions' => array(
                    'class' => 'zai20CodingSessionsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.toolCalls' => array(
                    'class' => 'zai20CodingToolCallsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.turns' => array(
                    'class' => 'zai20CodingTurnsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'coding.workspaces' => array(
                    'class' => 'zai20CodingWorkspacesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'files' => array(
                    'class' => 'zai20FilesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'me' => array(
                    'class' => 'zai20MeResource',
                    'children' => array(),
                    'container' => false,
                ),
        'memories' => array(
                    'class' => 'zai20MemoriesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'messages' => array(
                    'class' => 'zai20MessagesResource',
                    'children' => array(),
                    'container' => false,
                ),
        'qa' => array(
                    'class' => 'zai20QaResource',
                    'children' => array(),
                    'container' => false,
                ),
        'sessions' => array(
                    'class' => 'zai20SessionsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'settings' => array(
                    'class' => 'zai20SettingsResource',
                    'children' => array(
                                    'settings.channels',
                                    'settings.models',
                                    'settings.signingSecret',
                                ),
                    'container' => true,
                ),
        'settings.channels' => array(
                    'class' => 'zai20SettingsChannelsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'settings.models' => array(
                    'class' => 'zai20SettingsModelsResource',
                    'children' => array(),
                    'container' => false,
                ),
        'settings.signingSecret' => array(
                    'class' => 'zai20SettingsSigningSecretResource',
                    'children' => array(),
                    'container' => false,
                ),
        'skills' => array(
                    'class' => 'zai20SkillsResource',
                    'children' => array(),
                    'container' => false,
                ),
    );

    public const ROOT_GROUPS = array(
        'agentSkills',
        'agents',
        'chat',
        'coding',
        'files',
        'me',
        'memories',
        'messages',
        'qa',
        'sessions',
        'settings',
        'skills',
    );

    public const RESPONSE_NORMALIZE = array(
        'GET /agents' => 'agents',
        'POST /agents' => 'agent',
        'GET /agents/{agent_id}' => 'agent',
        'PUT /agents/{agent_id}' => 'agent',
        'GET /sessions' => 'sessions',
        'GET /agents/{agent_id}/sessions' => 'sessions',
        'POST /agents/{agent_id}/sessions' => 'session',
        'GET /sessions/{session_id}' => 'session',
        'GET /sessions/{session_id}/commands' => 'commands',
        'GET /sessions/{session_id}/files' => 'root',
        'POST /sessions/{session_id}/images/generations' => 'data',
        'GET /sessions/{session_id}/messages' => 'messages',
        'GET /messages/{message_id}' => 'message',
        'GET /coding/agents/{agent_id}/workspaces' => 'workspaces',
        'POST /coding/agents/{agent_id}/workspaces' => 'custom_data',
        'GET /coding/agents/{agent_id}/workspaces/{workspace_id}' => 'custom_data',
        'PUT /coding/agents/{agent_id}/workspaces/{workspace_id}' => 'custom_data',
        'DELETE /coding/agents/{agent_id}/workspaces/{workspace_id}' => 'custom_data',
        'GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos' => 'repositories',
        'POST /coding/agents/{agent_id}/workspaces/{workspace_id}/repos' => 'repository',
        'GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}' => 'repository',
        'PUT /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}' => 'repository',
        'GET /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files' => 'entries',
        'POST /coding/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/sync' => 'repository',
        'GET /coding/runners' => 'runners',
        'GET /coding/runners/{profile_id}' => 'instances',
        'GET /coding/runner-image-policies' => 'policies',
        'GET /coding/runners/{profile_id}/instances' => 'instances',
        'GET /coding/agents' => 'agents',
        'GET /coding/sessions' => 'sessions',
        'GET /coding/sessions/{session_id}/fork-history' => 'turns',
        'GET /coding/sessions/{session_id}/files' => 'entries',
        'POST /coding/sessions/{session_id}/turns/{turn_id}/rewind' => 'rewound_turn_ids',
        'GET /coding/sessions/{session_id}/events' => 'events',
        'GET /coding/sessions/{session_id}/interactions' => 'interactions',
        'GET /coding/models' => 'models',
        'GET /coding/modes' => 'modes',
        'GET /agents/{agent_id}/skills' => 'skills',
        'POST /agents/{agent_id}/skills' => 'skill',
        'PATCH /agents/{agent_id}/skills/{skill_id}' => 'skill',
        'POST /skills' => 'skill',
        'PATCH /skills/{skill_id}' => 'skill',
        'DELETE /skills/{skill_id}' => 'skill',
        'POST /skills/{skill_id}/undelete' => 'skill',
        'POST /memories' => 'metadata',
        'PUT /memories/{id}' => 'metadata',
        'DELETE /memories/{id}' => 'metadata',
        'POST /memories/{id}/contents/batch' => 'content_ids',
        'GET /memories/{id}/failures' => 'contents',
        'POST /qa/batch/delete' => 'deleted_ids',
        'GET /qa/match' => 'attrs',
        'POST /files/extract' => 'metadata',
        'GET /models' => 'models',
        'POST /models/test' => 'results',
        'POST /models' => 'model',
        'GET /models/{id}' => 'model',
        'PATCH /models/{id}' => 'model',
        'GET /channels' => 'channels',
        'PUT /channels/{id}' => 'channel',
    );

    public static function attach(zaiClient $client): void
    {
        $client->agentSkills = new zai20AgentSkillsResource($client);
        $client->agents = new zai20AgentsResource($client);
        $client->chat = new zai20ChatResource($client);
        $client->coding = new zai20CodingResource($client);
        $client->files = new zai20FilesResource($client);
        $client->me = new zai20MeResource($client);
        $client->memories = new zai20MemoriesResource($client);
        $client->messages = new zai20MessagesResource($client);
        $client->qa = new zai20QaResource($client);
        $client->sessions = new zai20SessionsResource($client);
        $client->settings = new zai20SettingsResource($client);
        $client->skills = new zai20SkillsResource($client);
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
