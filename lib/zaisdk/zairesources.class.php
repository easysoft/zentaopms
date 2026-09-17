<?php
declare(strict_types=1);
/**
 * ZAI PHP SDK - 资源类（10 个资源 / 72 个方法）。
 *
 * 本文件由 misc/zai_sdk.php 生成，请勿手工修改。
 * @generated-from misc/zai/openapi.json
 * @openapi-version 1.0.0
 * @spec-sha256 222044a74b258820cd18ffecf6887a9225598100ddcfa7d7bd59668f2d973de7
 *
 * @package zaisdk
 */


/**
 * Agent 资源（agents，共 5 个方法）。
 *
 * @package zaisdk
 */
class zaiAgentsResource extends zaiResource
{
    /**
     * 列出 Agent
     *
     * GET /agents
     * 返回当前集成下全部可用 Agent。
     *
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {agents: object[]}
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/agents', array(), array(), array(), $options);
    }

    /**
     * 创建 Agent
     *
     * POST /agents
     * 新建 Agent，可配置名称、类型、默认标记、提示词、上下文长度与技能；集成下唯一的 Agent 会自动成为默认 Agent。
     *
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {agent: object}
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents', array(), array(), $body, $options);
    }

    /**
     * 获取 Agent
     *
     * GET /agents/{agent_id}
     * 按 ID 获取单个 Agent。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {agent: object}
     */
    public function get(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}', array('agent_id' => $agentID), array(), array(), $options);
    }

    /**
     * 更新 Agent
     *
     * PUT /agents/{agent_id}
     * 按 ID 更新已有 Agent。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {agent: object}
     */
    public function update(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $options);
    }

    /**
     * 删除 Agent
     *
     * DELETE /agents/{agent_id}
     * 删除 Agent；必要时在请求体中指定替代的默认 Agent。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {deleted: object, newDefault: object | null}
     */
    public function delete(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}', array('agent_id' => $agentID), array(), $body, $options);
    }
}

/**
 * 执行器 资源（executor，共 4 个方法）。
 *
 * @package zaisdk
 */
class zaiExecutorResource extends zaiResource
{
    /**
     * 获取当前用户公钥
     *
     * GET /agents/{agent_id}/executor/public-key
     * 返回当前用户在 Agent 执行机上的公钥（同一用户在该机器的所有工作区与仓库共用一把）。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {key_type: string, public_key: string, fingerprint: string, key_generated_at: string}
     */
    public function getPublicKey(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/executor/public-key', array('agent_id' => $agentID), array(), array(), $options);
    }

    /**
     * 轮换当前用户公钥
     *
     * POST /agents/{agent_id}/executor/rotate
     * 为当前用户重新生成密钥对并返回新公钥，仅影响该用户名下的仓库。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {key_type: string, public_key: string, fingerprint: string, key_generated_at: string}
     */
    public function rotatePublicKey(string $agentID, array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/executor/rotate', array('agent_id' => $agentID), array(), array(), $options);
    }

    /**
     * 读取工作区 AGENTS.md
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md
     * 读取工作区的 AGENTS.md；工作区尚未初始化时返回 null。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {content: string | null}
     */
    public function getAgentsMarkdown(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $options);
    }

    /**
     * 更新工作区 AGENTS.md
     *
     * PUT /agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md
     * 写入工作区的 AGENTS.md；工作区会按需惰性初始化。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {content: string | null}
     */
    public function updateAgentsMarkdown(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $options);
    }
}

/**
 * 工作区 资源（workspaces，共 5 个方法）。
 *
 * @package zaisdk
 */
class zaiWorkspacesResource extends zaiResource
{
    /**
     * 列出工作区
     *
     * GET /agents/{agent_id}/workspaces
     * 列出当前用户可见的工作区；首次访问时会惰性创建默认工作区。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {workspaces: object[]}
     */
    public function list(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), array(), $options);
    }

    /**
     * 创建工作区
     *
     * POST /agents/{agent_id}/workspaces
     * 在执行器 Agent 下创建开发工作区，同一 Agent 可按用户拥有多个工作区。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, agent_id: string, name: string, description: string | null, is_default: boolean, status: "active" | "deleted", custom_data: object, created_at: string, updated_at: string}
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/workspaces', array('agent_id' => $agentID), array(), $body, $options);
    }

    /**
     * 获取工作区
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}
     * 按 ID 获取工作区。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, agent_id: string, name: string, description: string | null, is_default: boolean, status: "active" | "deleted", custom_data: object, created_at: string, updated_at: string}
     */
    public function get(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $options);
    }

    /**
     * 更新工作区
     *
     * PATCH /agents/{agent_id}/workspaces/{workspace_id}
     * 更新工作区配置。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, agent_id: string, name: string, description: string | null, is_default: boolean, status: "active" | "deleted", custom_data: object, created_at: string, updated_at: string}
     */
    public function update(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $options);
    }

    /**
     * 删除工作区
     *
     * DELETE /agents/{agent_id}/workspaces/{workspace_id}
     * 删除工作区；仍有会话绑定时会被拒绝。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {deleted: boolean}
     */
    public function delete(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $options);
    }
}

/**
 * 代码仓库 资源（repositories，共 8 个方法）。
 *
 * @package zaisdk
 */
class zaiRepositoriesResource extends zaiResource
{
    /**
     * 列出仓库
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos
     * 列出工作区下的仓库。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {repositories: object[]}
     */
    public function list(string $agentID, string $workspaceID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), array(), $options);
    }

    /**
     * 创建仓库
     *
     * POST /agents/{agent_id}/workspaces/{workspace_id}/repos
     * 在工作区内创建代码仓库。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {repository: object}
     */
    public function create(string $agentID, string $workspaceID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/workspaces/{workspace_id}/repos', array('agent_id' => $agentID, 'workspace_id' => $workspaceID), array(), $body, $options);
    }

    /**
     * 获取仓库
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * 按仓库 ID 获取详情。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {repository: object}
     */
    public function get(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $options);
    }

    /**
     * 更新仓库
     *
     * PATCH /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * 更新仓库 custom_data，新值会与现有内容合并。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {repository: object}
     */
    public function update(string $agentID, string $workspaceID, string $repositoryID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), $body, $options);
    }

    /**
     * 删除仓库
     *
     * DELETE /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}
     * 按 ID 删除仓库，同时移除本地工作副本。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {deleted: boolean}
     */
    public function delete(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $options);
    }

    /**
     * 列出仓库文件
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files
     * 递归列出仓库内全部文件与目录。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {repository: object, root: object}
     */
    public function listFiles(string $agentID, string $workspaceID, string $repositoryID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), array(), array(), $options);
    }

    /**
     * 读取仓库文件
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content
     * 读取仓库中的文本文件。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {path: string, name: string, mime_type: string, size: number, encoding: "utf-8", content: string, updated_at: string}
     */
    public function readFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, array(), $options);
    }

    /**
     * 下载仓库文件
     *
     * GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download
     * 下载仓库中的文件（二进制）。
     *
     * @param  string $agentID                 agent_id
     * @param  string $workspaceID             workspace_id
     * @param  string $repositoryID            repository_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return string 二进制内容
     */
    public function downloadFile(string $agentID, string $workspaceID, string $repositoryID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download', array('agent_id' => $agentID, 'workspace_id' => $workspaceID, 'repository_id' => $repositoryID), $query, $options);
    }
}

/**
 * 会话 资源（sessions，共 13 个方法）。
 *
 * @package zaisdk
 */
class zaiSessionsResource extends zaiResource
{
    /**
     * 列出会话
     *
     * GET /sessions
     * 列出当前外部用户的全部会话，可按 Agent、分类或模型过滤。
     *
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {sessions: object[], page: integer, page_size: integer, total: integer, has_more: boolean}
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions', array(), $query, array(), $options);
    }

    /**
     * 列出 Agent 的会话
     *
     * GET /agents/{agent_id}/sessions
     * 列出当前外部用户在指定 Agent 下的会话，可按分类或模型过滤。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {sessions: object[], page: integer, page_size: integer, total: integer, has_more: boolean}
     */
    public function listForAgent(string $agentID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/sessions', array('agent_id' => $agentID), $query, array(), $options);
    }

    /**
     * 创建会话
     *
     * POST /agents/{agent_id}/sessions
     * 在指定 Agent 下新建会话；可选 skills 为会话级技能选择，不传表示继承 Agent 的全部技能。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {session: object}
     */
    public function create(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/sessions', array('agent_id' => $agentID), array(), $body, $options);
    }

    /**
     * 获取会话
     *
     * GET /sessions/{session_id}
     * 按 ID 获取单个会话。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {session: object}
     */
    public function get(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $options);
    }

    /**
     * 更新会话
     *
     * PUT /sessions/{session_id}
     * 更新标题、custom_data、模型与会话级技能；不传 skills 表示保持当前选择。
     *
     * @param  string $sessionID               session_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: string}
     */
    public function update(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/sessions/{session_id}', array('session_id' => $sessionID), array(), $body, $options);
    }

    /**
     * 删除会话
     *
     * DELETE /sessions/{session_id}
     * 删除会话及其对话数据。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: string}
     */
    public function delete(string $sessionID, array $options = array()): array
    {
        return $this->call('DELETE', '/sessions/{session_id}', array('session_id' => $sessionID), array(), array(), $options);
    }

    /**
     * 重置会话上下文
     *
     * POST /sessions/{session_id}/context/reset
     * 重置 Agent 的上下文边界，不删除已存储的消息。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: string, context_reset_message_id: string | null}
     */
    public function resetContext(string $sessionID, array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/context/reset', array('session_id' => $sessionID), array(), array(), $options);
    }

    /**
     * 生成会话标题
     *
     * POST /sessions/{session_id}/generate-title
     * 依据会话历史生成标题并保存回会话。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {title: string}
     */
    public function generateTitle(string $sessionID, array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/generate-title', array('session_id' => $sessionID), array(), array(), $options);
    }

    /**
     * 列出会话文件
     *
     * GET /sessions/{session_id}/files
     * 递归列出会话工作目录下的文件与目录。
     *
     * @param  string $sessionID               session_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {root: object}
     */
    public function listFiles(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/files', array('session_id' => $sessionID), $query, array(), $options);
    }

    /**
     * 读取会话文件
     *
     * GET /sessions/{session_id}/files/content
     * 读取会话工作目录中的文本文件。
     *
     * @param  string $sessionID               session_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {path: string, name: string, mime_type: string, size: number, encoding: "utf-8", content: string, updated_at: string}
     */
    public function readFile(string $sessionID, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/files/content', array('session_id' => $sessionID), $query, array(), $options);
    }

    /**
     * 下载会话文件
     *
     * GET /sessions/{session_id}/files/download
     * 下载会话工作目录中的文件。
     *
     * @param  string $sessionID               session_id
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return string 二进制内容
     */
    public function downloadFile(string $sessionID, array $query = array(), array $options = array()): string
    {
        return $this->callDownload('GET', '/sessions/{session_id}/files/download', array('session_id' => $sessionID), $query, $options);
    }

    /**
     * 上传会话文件
     *
     * POST /sessions/{session_id}/files/upload
     * 用必填的相对目标路径把文件上传到会话工作目录。
     *
     * @param  string $sessionID               session_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {path: string, name: string, mime_type: string, size: number, updated_at: string}
     */
    public function uploadFile(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->callUpload('POST', '/sessions/{session_id}/files/upload', array('session_id' => $sessionID), array(), $body, $options);
    }

    /**
     * 生成会话图片
     *
     * POST /sessions/{session_id}/images/generations
     * 用图像模型生成图片，结果存放在会话工作目录的 output/images/ 下。
     *
     * @param  string $sessionID               session_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {created: number, session_id: string, data: object[]}
     */
    public function generateImages(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/images/generations', array('session_id' => $sessionID), array(), $body, $options);
    }
}

/**
 * 消息 资源（messages，共 6 个方法）。
 *
 * @package zaisdk
 */
class zaiMessagesResource extends zaiResource
{
    /**
     * 发送消息（同步 JSON）
     *
     * POST /sessions/{session_id}/messages
     * 在既有会话中发送消息并执行一轮 Agent，本方法固定同步返回 JSON。
     *
     * @param  string $sessionID               session_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {content: string | null, model: string, finish_reason: string | null, tool_calls: object[], usage: , execution_summary: object | null}
     */
    public function send(string $sessionID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), $body, $options);
    }

    /**
     * 流式发送消息（SSE）
     *
     * POST /sessions/{session_id}/messages
     * 同一端点的流式形式：以 OpenAI 风格 SSE 分块返回，SDK 暴露 data 与 done 事件。
     *
     * @param  string $sessionID               session_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return Generator<array> 事件流（data / done）
     */
    public function stream(string $sessionID, array $body = array(), array $options = array()): \Generator
    {
        return $this->callStream('POST', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), $body, $options);
    }

    /**
     * 列出会话消息
     *
     * GET /sessions/{session_id}/messages
     * 列出会话内存储的全部消息。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {messages: object[]}
     */
    public function list(string $sessionID, array $options = array()): array
    {
        return $this->call('GET', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), array(), $options);
    }

    /**
     * 获取消息
     *
     * GET /messages/{message_id}
     * 按 ID 获取单条消息。
     *
     * @param  string $messageID               message_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: object}
     */
    public function get(string $messageID, array $options = array()): array
    {
        return $this->call('GET', '/messages/{message_id}', array('message_id' => $messageID), array(), array(), $options);
    }

    /**
     * 删除消息
     *
     * DELETE /messages/{message_id}
     * 按 ID 删除单条消息。
     *
     * @param  string $messageID               message_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: string}
     */
    public function delete(string $messageID, array $options = array()): array
    {
        return $this->call('DELETE', '/messages/{message_id}', array('message_id' => $messageID), array(), array(), $options);
    }

    /**
     * 删除会话全部消息
     *
     * DELETE /sessions/{session_id}/messages
     * 删除会话内全部消息，保留会话记录本身。
     *
     * @param  string $sessionID               session_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {message: string}
     */
    public function deleteAll(string $sessionID, array $options = array()): array
    {
        return $this->call('DELETE', '/sessions/{session_id}/messages', array('session_id' => $sessionID), array(), array(), $options);
    }
}

/**
 * Agent 技能挂载 资源（agentSkills，共 4 个方法）。
 *
 * @package zaisdk
 */
class zaiAgentSkillsResource extends zaiResource
{
    /**
     * 列出已挂载技能
     *
     * GET /agents/{agent_id}/skills
     * 列出指定 Agent 已挂载的全部技能。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skills: object[]}
     */
    public function list(string $agentID, array $options = array()): array
    {
        return $this->call('GET', '/agents/{agent_id}/skills', array('agent_id' => $agentID), array(), array(), $options);
    }

    /**
     * 挂载技能
     *
     * POST /agents/{agent_id}/skills
     * 给 Agent 挂载技能，默认 enabled=true、priority=100。
     *
     * @param  string $agentID                 agent_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function mount(string $agentID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/agents/{agent_id}/skills', array('agent_id' => $agentID), array(), $body, $options);
    }

    /**
     * 更新技能挂载
     *
     * PATCH /agents/{agent_id}/skills/{skill_id}
     * 更新已挂载技能的挂载配置。
     *
     * @param  string $agentID                 agent_id
     * @param  string $skillID                 skill_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function update(string $agentID, string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/agents/{agent_id}/skills/{skill_id}', array('agent_id' => $agentID, 'skill_id' => $skillID), array(), $body, $options);
    }

    /**
     * 卸载技能
     *
     * DELETE /agents/{agent_id}/skills/{skill_id}
     * 移除 Agent 上的技能挂载。
     *
     * @param  string $agentID                 agent_id
     * @param  string $skillID                 skill_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {deleted: boolean}
     */
    public function unmount(string $agentID, string $skillID, array $options = array()): array
    {
        return $this->call('DELETE', '/agents/{agent_id}/skills/{skill_id}', array('agent_id' => $agentID, 'skill_id' => $skillID), array(), array(), $options);
    }
}

/**
 * 技能 资源（skills，共 10 个方法）。
 *
 * @package zaisdk
 */
class zaiSkillsResource extends zaiResource
{
    /**
     * 列出技能
     *
     * GET /skills
     * 列出当前集成下的全部技能。
     *
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/skills', array(), array(), array(), $options);
    }

    /**
     * 创建技能
     *
     * POST /skills
     * 在当前集成下创建技能记录。
     *
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/skills', array(), array(), $body, $options);
    }

    /**
     * 获取技能
     *
     * GET /skills/{skill_id}
     * 按 ID 获取单个技能。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, integration_id: string, key: string, name: string, description: string | null, entry_path: string, status: "draft" | "active" | "disabled" | "deleted", created_by: number | null, created_at: string, updated_at: string}
     */
    public function get(string $skillID, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}', array('skill_id' => $skillID), array(), array(), $options);
    }

    /**
     * 更新技能
     *
     * PATCH /skills/{skill_id}
     * 更新技能的可变元数据与状态。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function update(string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->call('PATCH', '/skills/{skill_id}', array('skill_id' => $skillID), array(), $body, $options);
    }

    /**
     * 删除技能
     *
     * DELETE /skills/{skill_id}
     * 软删除技能。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function delete(string $skillID, array $options = array()): array
    {
        return $this->call('DELETE', '/skills/{skill_id}', array('skill_id' => $skillID), array(), array(), $options);
    }

    /**
     * 恢复技能
     *
     * POST /skills/{skill_id}/undelete
     * 恢复被软删除的技能。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object}
     */
    public function restore(string $skillID, array $options = array()): array
    {
        return $this->call('POST', '/skills/{skill_id}/undelete', array('skill_id' => $skillID), array(), array(), $options);
    }

    /**
     * 校验技能包
     *
     * POST /skills/validate-bundle
     * 发布前校验技能包：JSON 直接提交文本文件，multipart 用于上传文件。
     *
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {ok: boolean, errors: object[], warnings: object[], summary: object}
     */
    public function validateBundle(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/skills/validate-bundle', array(), array(), $body, $options);
    }

    /**
     * 发布技能版本
     *
     * POST /skills/{skill_id}/revisions
     * 发布新的技能版本：JSON 传文本内容，multipart 用 bundle 字段上传。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {skill: object, revision: object, summary: object}
     */
    public function publishRevision(string $skillID, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/skills/{skill_id}/revisions', array('skill_id' => $skillID), array(), $body, $options);
    }

    /**
     * 列出技能版本
     *
     * GET /skills/{skill_id}/revisions
     * 列出技能的全部版本。
     *
     * @param  string $skillID                 skill_id
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function listRevisions(string $skillID, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}/revisions', array('skill_id' => $skillID), array(), array(), $options);
    }

    /**
     * 列出版本文件内容
     *
     * GET /skills/{skill_id}/revisions/{version}/contents
     * 列出某个已发布版本内的全部文件。
     *
     * @param  string $skillID                 skill_id
     * @param  string $version                 version
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function listRevisionContents(string $skillID, string $version, array $options = array()): array
    {
        return $this->call('GET', '/skills/{skill_id}/revisions/{version}/contents', array('skill_id' => $skillID, 'version' => $version), array(), array(), $options);
    }
}

/**
 * 模型 资源（models，共 1 个方法）。
 *
 * @package zaisdk
 */
class zaiModelsResource extends zaiResource
{
    /**
     * 列出模型
     *
     * GET /models
     * 列出当前集成与外部用户可用的模型，创建或更新会话指定模型前应先调用。
     *
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {models: object[]}
     */
    public function list(array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/models', array(), $query, array(), $options);
    }
}

/**
 * 记忆 资源（memories，共 16 个方法）。
 *
 * @package zaisdk
 */
class zaiMemoriesResource extends zaiResource
{
    /**
     * 列出记忆集合
     *
     * GET /memories
     * 列出记忆集合。
     *
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function list(array $options = array()): array
    {
        return $this->call('GET', '/memories', array(), array(), array(), $options);
    }

    /**
     * 创建记忆集合
     *
     * POST /memories
     * 新建记忆集合。
     *
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, integration_id: string, name: string, description: string | null, embedding_model: string | null, max_tokens_per_chunk: integer, overlap_tokens: integer, status: "enabled" | "disabled" | "deleted", metadata: object, created_at: string, updated_at: string | null}
     */
    public function create(array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories', array(), array(), $body, $options);
    }

    /**
     * 获取记忆集合
     *
     * GET /memories/{id}
     * 按 ID 获取记忆集合。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, integration_id: string, name: string, description: string | null, embedding_model: string | null, max_tokens_per_chunk: integer, overlap_tokens: integer, status: "enabled" | "disabled" | "deleted", metadata: object, created_at: string, updated_at: string | null}
     */
    public function get(string $id, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}', array('id' => $id), array(), array(), $options);
    }

    /**
     * 更新记忆集合
     *
     * PUT /memories/{id}
     * 更新记忆集合。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, integration_id: string, name: string, description: string | null, embedding_model: string | null, max_tokens_per_chunk: integer, overlap_tokens: integer, status: "enabled" | "disabled" | "deleted", metadata: object, created_at: string, updated_at: string | null}
     */
    public function update(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}', array('id' => $id), array(), $body, $options);
    }

    /**
     * 删除记忆集合
     *
     * DELETE /memories/{id}
     * 删除记忆集合。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, integration_id: string, name: string, description: string | null, embedding_model: string | null, max_tokens_per_chunk: integer, overlap_tokens: integer, status: "enabled" | "disabled" | "deleted", metadata: object, created_at: string, updated_at: string | null}
     */
    public function delete(string $id, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}', array('id' => $id), array(), array(), $options);
    }

    /**
     * 列出记忆内容
     *
     * GET /memories/{id}/contents
     * 列出集合内的记忆内容。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $query   查询参数
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function listContents(string $id, array $query = array(), array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents', array('id' => $id), $query, array(), $options);
    }

    /**
     * 创建或更新记忆内容
     *
     * POST /memories/{id}/contents
     * 按 key 写入记忆内容，已存在则更新。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {success: boolean, message: string, content_id: string}
     */
    public function upsertContent(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents', array('id' => $id), array(), $body, $options);
    }

    /**
     * 批量创建记忆内容
     *
     * POST /memories/{id}/contents/batch
     * 单事务创建（最多 500 条）记忆内容并加入向量化队列。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function createContentsBatch(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/contents/batch', array('id' => $id), array(), $body, $options);
    }

    /**
     * 获取记忆内容
     *
     * GET /memories/{id}/contents/{content_id}
     * 获取单条记忆内容。
     *
     * @param  string $id                      Memory collection ID.
     * @param  string $contentID               Memory content ID or a key prefixed with _.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {id: string, collection_id: string, integration_id: string, key: string | null, attrs: object | null, status: "enabled" | "disabled" | "deleted", embedding_status: "pending" | "processing" | "completed" | "error", metadata: object, content_type: "text" | "markdown" | "document" | "web_page", content: string, created_at: string, updated_at: string | null}
     */
    public function getContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $options);
    }

    /**
     * 更新记忆内容
     *
     * PUT /memories/{id}/contents/{content_id}
     * 更新单条记忆内容。
     *
     * @param  string $id                      Memory collection ID.
     * @param  string $contentID               Memory content ID or a key prefixed with _.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {success: boolean, message: string, content_id: string}
     */
    public function updateContent(string $id, string $contentID, array $body = array(), array $options = array()): array
    {
        return $this->call('PUT', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), $body, $options);
    }

    /**
     * 删除记忆内容
     *
     * DELETE /memories/{id}/contents/{content_id}
     * 删除单条记忆内容。
     *
     * @param  string $id                      Memory collection ID.
     * @param  string $contentID               Memory content ID or a key prefixed with _.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array {success: boolean, message: string, content_id: string}
     */
    public function deleteContent(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('DELETE', '/memories/{id}/contents/{content_id}', array('id' => $id, 'content_id' => $contentID), array(), array(), $options);
    }

    /**
     * 列出内容分块
     *
     * GET /memories/{id}/contents/{content_id}/chunks
     * 列出某条记忆内容的分块。
     *
     * @param  string $id                      Memory collection ID.
     * @param  string $contentID               Memory content ID or a key prefixed with _.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function listContentChunks(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/chunks', array('id' => $id, 'content_id' => $contentID), array(), array(), $options);
    }

    /**
     * 检索记忆分块
     *
     * POST /memories/{id}/embeddings-search-chunks
     * 按向量相似度检索记忆分块。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function searchChunksByEmbedding(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/embeddings-search-chunks', array('id' => $id), array(), $body, $options);
    }

    /**
     * 检索记忆内容
     *
     * POST /memories/{id}/embeddings-search-contents
     * 按向量相似度检索记忆内容。
     *
     * @param  string $id                      Memory collection ID.
     * @param  array  $body    请求体
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function searchContentsByEmbedding(string $id, array $body = array(), array $options = array()): array
    {
        return $this->call('POST', '/memories/{id}/embeddings-search-contents', array('id' => $id), array(), $body, $options);
    }

    /**
     * 获取向量队列状态
     *
     * GET /memories/queue/stats
     * 查看向量化队列统计。
     *
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function getEmbeddingQueueStats(array $options = array()): array
    {
        return $this->call('GET', '/memories/queue/stats', array(), array(), array(), $options);
    }

    /**
     * 列出内容的向量任务
     *
     * GET /memories/{id}/contents/{content_id}/jobs
     * 列出某条内容的向量化任务。
     *
     * @param  string $id                      Memory collection ID.
     * @param  string $contentID               Memory content ID or a key prefixed with _.
     * @param  array  $options 请求选项：headers / timeout / cancel
     * @access public
     * @return array
     */
    public function listContentEmbeddingJobs(string $id, string $contentID, array $options = array()): array
    {
        return $this->call('GET', '/memories/{id}/contents/{content_id}/jobs', array('id' => $id, 'content_id' => $contentID), array(), array(), $options);
    }
}

/**
 * SDK 资源与方法映射表（生成；供测试与文档使用）。
 *
 * @package zaisdk
 */
final class zaiResources
{
    /** @var array<string, array<string, array>> */
    public const MAP = array(
        'agents' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/agents',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => false,
                'summary' => '列出 Agent',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/agents',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => true,
                'summary' => '创建 Agent',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取 Agent',
            ),
            'update' => array(
                'http'    => 'PUT',
                'path'    => '/agents/{agent_id}',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新 Agent',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/agents/{agent_id}',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '删除 Agent',
            ),
        ),
        'executor' => array(
            'getPublicKey' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/executor/public-key',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取当前用户公钥',
            ),
            'rotatePublicKey' => array(
                'http'    => 'POST',
                'path'    => '/agents/{agent_id}/executor/rotate',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '轮换当前用户公钥',
            ),
            'getAgentsMarkdown' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '读取工作区 AGENTS.md',
            ),
            'updateAgentsMarkdown' => array(
                'http'    => 'PUT',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/executor/AGENTS.md',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新工作区 AGENTS.md',
            ),
        ),
        'workspaces' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出工作区',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/agents/{agent_id}/workspaces',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '创建工作区',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取工作区',
            ),
            'update' => array(
                'http'    => 'PATCH',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新工作区',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除工作区',
            ),
        ),
        'repositories' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出仓库',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '创建仓库',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取仓库',
            ),
            'update' => array(
                'http'    => 'PATCH',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新仓库',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除仓库',
            ),
            'listFiles' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出仓库文件',
            ),
            'readFile' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/content',
                'kind'    => 'json',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '读取仓库文件',
            ),
            'downloadFile' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}/files/download',
                'kind'    => 'download',
                'params'  => array('agent_id', 'workspace_id', 'repository_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '下载仓库文件',
            ),
        ),
        'sessions' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/sessions',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => true,
                'body'    => false,
                'summary' => '列出会话',
            ),
            'listForAgent' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/sessions',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '列出 Agent 的会话',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/agents/{agent_id}/sessions',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '创建会话',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/sessions/{session_id}',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取会话',
            ),
            'update' => array(
                'http'    => 'PUT',
                'path'    => '/sessions/{session_id}',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新会话',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/sessions/{session_id}',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除会话',
            ),
            'resetContext' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/context/reset',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '重置会话上下文',
            ),
            'generateTitle' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/generate-title',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '生成会话标题',
            ),
            'listFiles' => array(
                'http'    => 'GET',
                'path'    => '/sessions/{session_id}/files',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '列出会话文件',
            ),
            'readFile' => array(
                'http'    => 'GET',
                'path'    => '/sessions/{session_id}/files/content',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '读取会话文件',
            ),
            'downloadFile' => array(
                'http'    => 'GET',
                'path'    => '/sessions/{session_id}/files/download',
                'kind'    => 'download',
                'params'  => array('session_id'),
                'query'   => true,
                'body'    => false,
                'summary' => '下载会话文件',
            ),
            'uploadFile' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/files/upload',
                'kind'    => 'upload',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '上传会话文件',
            ),
            'generateImages' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/images/generations',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '生成会话图片',
            ),
        ),
        'messages' => array(
            'send' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/messages',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '发送消息（同步 JSON）',
            ),
            'stream' => array(
                'http'    => 'POST',
                'path'    => '/sessions/{session_id}/messages',
                'kind'    => 'stream',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '流式发送消息（SSE）',
            ),
            'list' => array(
                'http'    => 'GET',
                'path'    => '/sessions/{session_id}/messages',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出会话消息',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/messages/{message_id}',
                'kind'    => 'json',
                'params'  => array('message_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取消息',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/messages/{message_id}',
                'kind'    => 'json',
                'params'  => array('message_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除消息',
            ),
            'deleteAll' => array(
                'http'    => 'DELETE',
                'path'    => '/sessions/{session_id}/messages',
                'kind'    => 'json',
                'params'  => array('session_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除会话全部消息',
            ),
        ),
        'agentSkills' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/agents/{agent_id}/skills',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出已挂载技能',
            ),
            'mount' => array(
                'http'    => 'POST',
                'path'    => '/agents/{agent_id}/skills',
                'kind'    => 'json',
                'params'  => array('agent_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '挂载技能',
            ),
            'update' => array(
                'http'    => 'PATCH',
                'path'    => '/agents/{agent_id}/skills/{skill_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'skill_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新技能挂载',
            ),
            'unmount' => array(
                'http'    => 'DELETE',
                'path'    => '/agents/{agent_id}/skills/{skill_id}',
                'kind'    => 'json',
                'params'  => array('agent_id', 'skill_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '卸载技能',
            ),
        ),
        'skills' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/skills',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => false,
                'summary' => '列出技能',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/skills',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => true,
                'summary' => '创建技能',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/skills/{skill_id}',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取技能',
            ),
            'update' => array(
                'http'    => 'PATCH',
                'path'    => '/skills/{skill_id}',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新技能',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/skills/{skill_id}',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除技能',
            ),
            'restore' => array(
                'http'    => 'POST',
                'path'    => '/skills/{skill_id}/undelete',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '恢复技能',
            ),
            'validateBundle' => array(
                'http'    => 'POST',
                'path'    => '/skills/validate-bundle',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => true,
                'summary' => '校验技能包',
            ),
            'publishRevision' => array(
                'http'    => 'POST',
                'path'    => '/skills/{skill_id}/revisions',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '发布技能版本',
            ),
            'listRevisions' => array(
                'http'    => 'GET',
                'path'    => '/skills/{skill_id}/revisions',
                'kind'    => 'json',
                'params'  => array('skill_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出技能版本',
            ),
            'listRevisionContents' => array(
                'http'    => 'GET',
                'path'    => '/skills/{skill_id}/revisions/{version}/contents',
                'kind'    => 'json',
                'params'  => array('skill_id', 'version'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出版本文件内容',
            ),
        ),
        'models' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/models',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => true,
                'body'    => false,
                'summary' => '列出模型',
            ),
        ),
        'memories' => array(
            'list' => array(
                'http'    => 'GET',
                'path'    => '/memories',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => false,
                'summary' => '列出记忆集合',
            ),
            'create' => array(
                'http'    => 'POST',
                'path'    => '/memories',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => true,
                'summary' => '创建记忆集合',
            ),
            'get' => array(
                'http'    => 'GET',
                'path'    => '/memories/{id}',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取记忆集合',
            ),
            'update' => array(
                'http'    => 'PUT',
                'path'    => '/memories/{id}',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新记忆集合',
            ),
            'delete' => array(
                'http'    => 'DELETE',
                'path'    => '/memories/{id}',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除记忆集合',
            ),
            'listContents' => array(
                'http'    => 'GET',
                'path'    => '/memories/{id}/contents',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => true,
                'body'    => false,
                'summary' => '列出记忆内容',
            ),
            'upsertContent' => array(
                'http'    => 'POST',
                'path'    => '/memories/{id}/contents',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => true,
                'summary' => '创建或更新记忆内容',
            ),
            'createContentsBatch' => array(
                'http'    => 'POST',
                'path'    => '/memories/{id}/contents/batch',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => true,
                'summary' => '批量创建记忆内容',
            ),
            'getContent' => array(
                'http'    => 'GET',
                'path'    => '/memories/{id}/contents/{content_id}',
                'kind'    => 'json',
                'params'  => array('id', 'content_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '获取记忆内容',
            ),
            'updateContent' => array(
                'http'    => 'PUT',
                'path'    => '/memories/{id}/contents/{content_id}',
                'kind'    => 'json',
                'params'  => array('id', 'content_id'),
                'query'   => false,
                'body'    => true,
                'summary' => '更新记忆内容',
            ),
            'deleteContent' => array(
                'http'    => 'DELETE',
                'path'    => '/memories/{id}/contents/{content_id}',
                'kind'    => 'json',
                'params'  => array('id', 'content_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '删除记忆内容',
            ),
            'listContentChunks' => array(
                'http'    => 'GET',
                'path'    => '/memories/{id}/contents/{content_id}/chunks',
                'kind'    => 'json',
                'params'  => array('id', 'content_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出内容分块',
            ),
            'searchChunksByEmbedding' => array(
                'http'    => 'POST',
                'path'    => '/memories/{id}/embeddings-search-chunks',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => true,
                'summary' => '检索记忆分块',
            ),
            'searchContentsByEmbedding' => array(
                'http'    => 'POST',
                'path'    => '/memories/{id}/embeddings-search-contents',
                'kind'    => 'json',
                'params'  => array('id'),
                'query'   => false,
                'body'    => true,
                'summary' => '检索记忆内容',
            ),
            'getEmbeddingQueueStats' => array(
                'http'    => 'GET',
                'path'    => '/memories/queue/stats',
                'kind'    => 'json',
                'params'  => array(),
                'query'   => false,
                'body'    => false,
                'summary' => '获取向量队列状态',
            ),
            'listContentEmbeddingJobs' => array(
                'http'    => 'GET',
                'path'    => '/memories/{id}/contents/{content_id}/jobs',
                'kind'    => 'json',
                'params'  => array('id', 'content_id'),
                'query'   => false,
                'body'    => false,
                'summary' => '列出内容的向量任务',
            ),
        ),
    );

    /**
     * 取全部资源名。
     *
     * @access public
     * @return array
     */
    public static function resources(): array
    {
        return array_keys(self::MAP);
    }

    /**
     * 统计方法总数。
     *
     * @access public
     * @return int
     */
    public static function methodCount(): int
    {
        $count = 0;
        foreach(self::MAP as $methods) $count += count($methods);
        return $count;
    }
}
