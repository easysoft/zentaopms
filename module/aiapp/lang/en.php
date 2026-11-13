<?php

/**
 * The ai module en lang file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Wenrui LI <liwenrui@easycorp.ltd>
 * @package     ai
 * @link        https://www.zentao.net
 */
$lang->aiapp->common           = 'AI';
$lang->aiapp->squareCategories = array('collection' => 'My collection', 'discovery' => 'Discovery', 'latest' => 'Latest');
$lang->aiapp->newVersionTip    = 'The mini-program has been updated on %s. The above is the past record.';
$lang->aiapp->noMiniProgram    = 'The mini program you visited does not exist.';
$lang->aiapp->title            = 'Mini Programs';
$lang->aiapp->unpublishedTip   = 'The mini program you are using is not published.';
$lang->aiapp->noModelError     = 'No language model is configured, please contact the administrator.';
$lang->aiapp->chatNoResponse   = 'Something went wrong.';
$lang->aiapp->more             = 'More';
$lang->aiapp->collect          = 'Collect';
$lang->aiapp->deleted          = 'Deleted';
$lang->aiapp->clear            = 'Reset';
$lang->aiapp->modelCurrent     = 'Current Model';
$lang->aiapp->categoryList     = array('work' => 'Work', 'personal' => 'Personal', 'life' => 'Life', 'creative' => 'Creative', 'others' => 'Others');
$lang->aiapp->generate         = 'Generate';
$lang->aiapp->regenerate       = 'Regenerate';
$lang->aiapp->emptyNameWarning = '「%s」 cannot be empty';
$lang->aiapp->chatTip          = 'Please enter the field content on the left and try generating the results.';
$lang->aiapp->noModel          = array('The language model has not been configured yet. Please contact the administrator or go to the backend to configure <a id="to-language-model"> the language model.</a>。', 'If the relevant configuration has been completed, please try <a id="reload-current">reloading</a> the page.');
$lang->aiapp->clearContext     = 'The context content has been cleared.';
$lang->aiapp->newChatTip       = 'Please enter the fields on the left to start a new conversation.';
$lang->aiapp->disabledTip      = 'The current mini program is disabled.';
$lang->aiapp->continueasking   = 'Continue asking';

$lang->aiapp->miniProgramSquare  = 'Browse General Agent List';
$lang->aiapp->collectMiniProgram = 'Collect General Agent';
$lang->aiapp->miniProgramChat    = 'Execute General Agent';
$lang->aiapp->view               = 'View General Agent Details';
$lang->aiapp->browseConversation = 'Browse Conversation';
$lang->aiapp->manageGeneralAgent = 'Manage General Agent';
$lang->aiapp->models             = 'Browse Model List';
$lang->aiapp->toolkit            = 'AI Toolkit';
$lang->aiapp->viewAiToolkit      = 'View AI Toolkit';

$lang->aiapp->id                 = 'ID';
$lang->aiapp->model              = 'Model Name';
$lang->aiapp->modelID            = 'Model ID';
$lang->aiapp->abilities          = 'Abilities';
$lang->aiapp->converse           = 'Converse';
$lang->aiapp->pageSummary        = 'Total %s items.';
$lang->aiapp->searchModels       = 'Search Models';
$lang->aiapp->abilityTypes       = [];

$lang->aiapp->abilityTypes['chat']             = 'Chat';
$lang->aiapp->abilityTypes['function-calling'] = 'Function Calling';
$lang->aiapp->abilityTypes['reasoning']        = 'Reasoning';
$lang->aiapp->abilityTypes['embedding']        = 'Embedding';

$lang->aiapp->tips = new stdClass();
$lang->aiapp->tips->noData = 'No data';

$lang->aiapp->langData                     = new stdClass();
$lang->aiapp->langData->name               = 'ZenTao';
$lang->aiapp->langData->storyReview        = 'Story Review';
$lang->aiapp->langData->storyReviewHint    = 'Review the story on the current page';
$lang->aiapp->langData->storyReviewMessage = "Here is the story to be reviewed:\n\n### Story Title\n\n{title}\n\n### Story Description\n\n{spec}\n\n### Acceptance Criteria\n\n{verify}";
$lang->aiapp->langData->aiReview           = 'AI Review';
$lang->aiapp->langData->currentPage        = 'Current Page';
$lang->aiapp->langData->story              = 'Story';
$lang->aiapp->langData->demand             = 'Demand Pool Story';
$lang->aiapp->langData->bug                = 'Bug';
$lang->aiapp->langData->doc                = 'Document';
$lang->aiapp->langData->design             = 'Design';
$lang->aiapp->langData->feedback           = 'Feedback';
$lang->aiapp->langData->currentDocContent  = 'Current Document';
$lang->aiapp->langData->globalMemoryTitle  = 'All';
$lang->aiapp->langData->zaiConfigNotValid  = 'ZAI configuration has not been set up yet. Please contact the administrator to <a href="{zaiConfigUrl}">configure ZAI</a>.<br>If the configuration has been completed, please try reloading the page.';
$lang->aiapp->langData->unauthorizedError  = 'Authorization failed, invalid API key. Please contact the administrator to <a href="{zaiConfigUrl}">configure ZAI</a>.<br>If the configuration has been completed, please try reloading the page.';
$lang->aiapp->langData->processDataPrefix  = "The data to be processed is as follows:\n{data}";
$lang->aiapp->langData->promptExtraLimit   = 'Usually tool `{toolName}` only needs to be called once, unless the user requires multiple solutions.';
$lang->aiapp->langData->promptResultReturn = 'The processed data has been displayed on the interface. No need to repeat the display, nor further describe or explain it. Do not show the raw JSON data of the processed result to the user. Just remind me that I can use this data by clicking the "Apply to {formName} form" button.';
$lang->aiapp->langData->goTesting          = 'Go Testing';
$lang->aiapp->langData->notSupportPreview  = 'Not support preview this content';
$lang->aiapp->langData->dataListSizeInfo   = 'Total %s items';
$lang->aiapp->langData->promptTestDataIntro= 'Here is the example {type} of {name}:';
$lang->aiapp->langData->searchingKLibs     = 'Searching knowledge libraries...';
$lang->aiapp->langData->knowledgeLibsPrompt = 'This conversation references knowledge libraries `{knowledgeLibs}`. When knowledge is needed, call `{toolName}` and answer using the returned titles, content and sources. The libraries and object types saved in the conversation determine the scope; tool arguments cannot change it. Object IDs may be search terms but are not ID filters. No matches do not prove that relevant knowledge is absent, and a search failure is not an empty result. Report these accurately; do not invent content.';
$lang->aiapp->langData->searchZentaoKnowledges     = 'Search ZenTao knowledge';
$lang->aiapp->langData->searchZentaoKnowledgesDesc = 'Search the referenced ZenTao libraries using semantic vectors or literal keywords in titles and content. Returns titles, content and source attributes. The conversation supplies the library and object type filters.';
$lang->aiapp->langData->knowledgeSearchStrategy   = 'For known title fragments, names, identifiers or error text, prefer type=keyword with keywords for literal substring matching. For concepts, synonyms or natural language questions, use type=chunk with prompt for semantic vector matching; use type=content with prompt when full content is needed. The default type is chunk. In keyword mode, matchMode=any (default) suits alternative terms; all requires every term in the same knowledge item. Different terms may match its title and body separately, but matches cannot be combined across items or across concatenated title/body boundaries. If results are empty or irrelevant, reduce keywords, change all to any, rephrase the semantic query or switch to another available mode. Stop when sufficient evidence is available; both modes need not be called every time. Keyword results contain the complete saved body, have similarity=null and are ordered by descending knowledge ID, not semantic relevance.';
$lang->aiapp->langData->knowledgeSearchPrompt     = 'Required only for chunk/content vector modes: a natural language question or semantic search description relevant to the current question. Keyword mode uses keywords and does not need prompt.';
$lang->aiapp->langData->knowledgeSearchKeywords   = 'Required only for keyword mode: space-separated literal keywords, for example "login password", not an array. At most 20 distinct terms, each at most 200 Unicode characters. Spaces split terms; percent signs and underscores are literal characters, not wildcards.';
$lang->aiapp->langData->knowledgeSearchType       = 'chunk: semantic vector search returning excerpts (default); content: semantic vector search returning full content; keyword: literal title and saved-body search returning full content in specific knowledge libraries, excluding global.';
$lang->aiapp->langData->knowledgeSearchMatchMode  = 'Applies only to keyword. any (default): OR between terms, at least one must match. all: AND between terms, every term must match the same knowledge item. Check title and body separately; do not concatenate fields or combine matches from different items.';
$lang->aiapp->langData->knowledgeSearchLimit      = 'Maximum number of results, an integer from 1 to 100. Defaults to 5.';
$lang->aiapp->langData->knowledgeSearchInvalidArgs= 'type must be chunk, content or keyword; limit must be an integer from 1 to 100. chunk/content require a nonempty prompt. keyword requires nonempty space-separated keywords, at most 20 distinct terms of up to 200 characters each, and matchMode must be any or all (default any).';
$lang->aiapp->langData->knowledgeSearchVectorOnly = 'The current references include global, so keyword mode is unavailable. Use type=chunk or type=content with prompt and retain the current conversation scope.';
$lang->aiapp->langData->knowledgeSearchNoReferences = 'This conversation has no knowledge references. Select a knowledge library first.';
$lang->aiapp->langData->knowledgeReferencesInvalid  = 'The knowledge filters for this conversation could not be recognized. Select the knowledge libraries again and create a new conversation.';
$lang->aiapp->langData->knowledgeSearchEmpty      = 'No accessible matches were found in the referenced knowledge libraries.';
$lang->aiapp->langData->knowledgeSearchFailed     = 'Knowledge search failed. Please try again later.';
$lang->aiapp->langData->codingKnowledgeUnavailable = 'The current coding component cannot save knowledge references. Upgrade the component and retry, or use an ordinary conversation.';
$lang->aiapp->langData->recentChats        = 'Recent Chats';
$lang->aiapp->langData->coding             = 'Coding';
$lang->aiapp->langData->codingWorkspaceName        = 'ZenTao Coding · {scope}';
$lang->aiapp->langData->codingWorkspaceProduct     = 'Product #{id}';
$lang->aiapp->langData->codingWorkspaceProject     = 'Project #{id}';
$lang->aiapp->langData->codingWorkspaceExecution   = 'Execution #{id}';
$lang->aiapp->langData->codingUnavailable          = 'Coding is unavailable. Please check the ZAI service version and frontend components.';
$lang->aiapp->langData->codingAgentUnavailable     = 'No coding agent is available. Please check the ZAI configuration.';
$lang->aiapp->langData->codingContextChanged       = 'The coding service or user has changed. Please run the agent again.';
$lang->aiapp->langData->codingWorkspaceUnavailable = 'The coding workspace is unavailable. Please try again or check the workspace status.';
$lang->aiapp->langData->codingStartFailed          = 'Unable to start the coding session. Please try again later.';
$lang->aiapp->langData->aiTeammateTasks    = 'Digital Teammate Tasks';

$lang->aiapp->langData->processedDataResult = "The processed data is as follows:\n```json\n{data}\n```";
$lang->aiapp->langData->agentResultSummary  = 'Explain the data changes in the solution with a short, easy-to-understand sentence. Do not use line breaks.';
$lang->aiapp->langData->promptResultTitle   = 'Solution title, if no suitable title can be omitted';
$lang->aiapp->langData->searchTasks         = 'Search Digital Teammate Tasks';
$lang->aiapp->langData->formFillTitle       = 'Form Filling';
$lang->aiapp->langData->formFillUserMessage = 'Please fill in the form based on the current page information';
$lang->aiapp->langData->formPageContext     = 'Current page context';
$lang->aiapp->langData->formCurrentData     = 'Current form data';
$lang->aiapp->langData->formFillableFields  = 'Fillable fields';
$lang->aiapp->langData->formFieldDefinition = 'Field definitions';
$lang->aiapp->langData->formRequiredField   = 'Required';
$lang->aiapp->langData->formReturnJSONArray = 'Please return a JSON array, each array element corresponds to a row of data, keys correspond to the fillable field names. Required fields must have values.';
$lang->aiapp->langData->formZentaoAPITip    = "Please first use the zentao-api-readonly tool to obtain the required context data, then use the submitFormData tool to return the filled form data. Required fields must have values.\nUsually submitFormData only needs to be called once, unless the user requires multiple solutions.";
$lang->aiapp->langData->formResultGenerated = 'Form data has been generated.';
$lang->aiapp->langData->formCurrentTarget   = 'Current';
$lang->aiapp->langData->stepDescription     = 'Step description';
$lang->aiapp->langData->expectDescription   = 'Expected result';

$lang->aiapp->langData->submitFormDisplayName = 'Submit Form Data';
$lang->aiapp->langData->submitFormDescription = 'Return the filled form data to the user';
$lang->aiapp->langData->vectorizedData        = 'Vectorized Data';

$lang->aiapp->langData->processTextFailed     = 'AI text processing failed. Please try again later.';
$lang->aiapp->langData->processTextCommands   = [];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'translate', 'text' => 'Translate', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'polish', 'text' => 'Polish', 'edit' => 'replace'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'continue', 'text' => 'Continue', 'edit' => 'insertAfter'];
$lang->aiapp->langData->processTextCommands[] = ['key' => 'extend', 'text' => 'Expand', 'edit' => 'replace'];

$lang->aiapp->toolkitTitle = 'ZenTao Toolkit';
$lang->aiapp->toolkitItems = array();
$lang->aiapp->toolkitItems['cli']    = array('title' => 'CLI Skill');
$lang->aiapp->toolkitItems['mcp']    = array('title' => 'MCP Service');
$lang->aiapp->toolkitItems['cli']['image']    = 'static/images/zentao-cli.png';
$lang->aiapp->toolkitItems['cli']['subtitle'] = 'Let Agents tools use ZenTao through command line';
$lang->aiapp->toolkitItems['cli']['intro']    = <<<'MARKDOWN'
ZenTao CLI is more than a command-line tool. It connects AI agents with your R&D management data.

After installing the ZenTao skill, AI agents such as Cursor and Claude Code can check project status, assess bug risks, and even generate requirements documents. The skill reads and writes ZenTao data through ZenTao CLI, turning your LLM-powered tools into practical R&D management assistants.

#### Key Features

* Built on ZenTao RESTful API 2.0
* Run instantly with a single command: `npx zentao-cli`
* Secure authentication with multi-user switching
* Filter, sort, and process data with automatic HTML-to-Markdown conversion
* AI Agent-friendly with built-in help documentation and native Markdown output
* Use as an AI skill — install to any Agent with `zentao add-skill`
* Built-in MCP service — start with `npx zentao-cli mcp`

#### Supported Agent Tools

ZenTao CLI can be used in all agent tools that support skills or MCP. The table below lists common options sorted by ease of use, from easiest to most advanced:

| Beginner-Friendly | Developer-Friendly | Advanced/Premium |
|:-----------------:|:------------------:|:----------------:|
| [Cursor](https://www.cursor.com/) | [Cline](https://cline.bot/) | [Trae](https://www.trae.ai/) |
| [VS Code Copilot](https://code.visualstudio.com/docs/copilot/overview) | [OpenClaw](https://www.openclaw.ai/) | [Codex](https://openai.com/codex/) |
| [Cherry Studio](https://www.cherry-ai.com/) | [OpenCode](https://www.opencode.ai/) | [Antigravity](https://antigravity.google/) |
| | [Claude Code](https://docs.anthropic.com/en/docs/claude-code.md) | [Codex CLI](https://developers.openai.com/codex/cli/reference) |

#### Quick Start

##### Step 1: Install the Skill

**1. Let your agent install it automatically**: Most modern Agent tools support automatic discovery and installation of skills. Simply send the following message to the Agent:

```
Please install the ZenTao CLI skill from https://cn.clawhub-mirror.com/catouse/zentao-cli and set up the required zentao-cli command-line tool.
```

**2. Manual installation**: Developers can also install directly via the terminal:

```
# Install zentao-cli globally
$ npm install -g zentao-cli
# Other installation and runtime options
# bun install -g zentao-cli  # ← Install with bun
# npx zentao-cli             # ← Run without installation via npx
# pnpm dlx zentao-cli        # ← Run without installation via pnpm

# After installation, install the skill to the Agent with one command
$ zentao add-skill
Please select the AI Agent to install:
  1) Claude Code
  2) Cursor
  3) Cherry Studio
  4) Codex
  5) OpenCode
  6) VS Code
  7) Antigravity
  8) Gemini
  9) Install all
Enter a number (1-9):9
```

##### Step 2: Account Login and Authentication

After installation, you need to log in once. For account security, it is strongly recommended not to share your account credentials with AI Agents. Instead, use the following local configuration methods:

1. Environment variables (recommended): Set the ZenTao URL, username, and password as environment variables. The tool will automatically log in and refresh tokens.

```sh
export ZENTAO_URL=https://zentao.example.com
export ZENTAO_ACCOUNT=admin
export ZENTAO_PASSWORD=123456
```

2. Command-line login: You can also log in manually via the command line:

```sh
zentao login -s https://zentao.example.com -u admin -p 123456
```

##### Step 3: Conversations in Practice

Once configured, you can use ZenTao in the corresponding Agent tool just like chatting with a colleague. Here are some practical examples:

* Requirements & Planning: "I want to create a product to collect user information online. Please help me organize my thoughts and generate the first version of requirements and plans. Feel free to ask me any questions."
* Progress Tracking: "What new requirements were added last week? Which ones are more challenging? I'd like to develop plans for the difficult ones in advance."
* Defect Analysis: "What is Bug 329 about? What are the possible causes? Are there any solutions?"
* Risk Analysis: "How is Sprint 10 progressing? What are the risks?"

#### Upgrades and Maintenance

When new versions of ZenTao CLI or the skill are available, you can upgrade as follows:

```sh
# Upgrade the CLI itself
zentao upgrade
# Reinstall the skill with the add-skill command
zentao add-skill
```

You can also ask the Agent to help you upgrade:

```
Please help me upgrade zentao-cli and reinstall the latest skill using the zentao add-skill command.
```

#### FAQ

##### Q: How is the ZenTao CLI skill different from the earlier ZenTao API skill? Which one should I use?

A: We strongly recommend the ZenTao CLI skill. It wraps the lower-level API details, supports more capabilities such as data filtering and Markdown conversion, and uses tokens more efficiently. With the CLI skill, LLMs can focus on solving real tasks instead of managing API calls directly. The ZenTao API skill gives the model direct access to the APIs, but that approach is more error-prone.

##### Q: I'm not familiar with agents or skills. How should I get started?

A: No worries. You don't need to master everything on day one. Given the current limitations of AI agents, they cannot fully replace the ZenTao GUI yet. We recommend starting with simple queries first, or trying the built-in ZenTao Tour skill, which guides you through common workflows step by step.

##### Q: Can I use this in ZenTao AI?

A: Direct CLI usage inside ZenTao is not supported yet. ZenTao [Biz 13.5](https://www.zentao.net/download/biz13.5-86523.html), [Max 8.5](https://www.zentao.net/download/max8.5-86524.html), and [IPD 5.5](https://www.zentao.net/download/ipd5.5-86525.html) already include built-in AI capabilities to access and manage ZenTao data. You can use these capabilities, equivalent to those of the CLI, directly in the ZenTao web interface.

##### Q: Why can't I perform certain operations, such as module operations or reading and writing documents?

A: The CLI currently relies on ZenTao API 2.0, and some API endpoints are still being improved. More capabilities will be added in future updates.

#### Related Resources

* ZenTao Official Skill Library: https://github.com/easysoft/zentao-skills
* ZenTao CLI Open Source Repository: https://github.com/easysoft/zentao-cli
MARKDOWN;

$lang->aiapp->toolkitItems['mcp']['image']    = 'static/images/zentao-mcp.png';
$lang->aiapp->toolkitItems['mcp']['subtitle'] = 'Let Agents tools use ZenTao through MCP protocol';
$lang->aiapp->toolkitItems['mcp']['intro']    = <<<'MARKDOWN'
The ZenTao MCP service is provided by ZenTao CLI. The `zentao mcp-server` command exposes ZenTao API 2.0 to agents through MCP (Model Context Protocol). An administrator deploys the service once, and users connect their agents with the service URL and their personal tokens, without installing zentao-cli locally. The service does not store accounts, passwords, or tokens. Each request uses the user's own permissions in ZenTao.

#### Core Features

* **Central deployment**: Provides ZenTao tools over Streamable HTTP to agents that support remote MCP services.
* **Personal permissions**: Each request carries the user's own ZenTao token and respects their access permissions.
* **Configurable scope**: Restrict the service to read-only operations or selected modules, or split read and write tools for separate authorization.
* **Guided setup**: The built-in `/start` page helps users obtain a token and generate configuration for their agents.

#### Administrator Deployment

The server must be able to access the ZenTao site and have Node.js 18.14.1 or later installed (Bun is also supported). Agents must be able to reach the service's HTTPS address. Agents running in a vendor's cloud cannot access a service deployed only on an internal network.

The examples use `https://zentao.example.com` for the ZenTao site and `https://mcp.example.com` for the MCP service. Replace these with your actual addresses. If ZenTao is installed in a subdirectory, include it in the site URL.

##### Step 1: Install and Test

```sh
npm install -g zentao-cli
zentao mcp-server https://zentao.example.com
```

The service runs in the foreground on `127.0.0.1:9090` by default. There is no need to run `zentao login` on the server or configure an administrator account or shared token. Check the process from another terminal:

```sh
curl http://127.0.0.1:9090/healthz
```

A response of `{"status":"ok"}` only confirms that the process is running; it does not validate the ZenTao connection or a token.

| Option | Purpose |
| --- | --- |
| `--host <host>`, `--port <port>` | Change the listening address and port; the default is `127.0.0.1:9090` |
| `--read-only` | Expose query operations only |
| `--modules product,story,task,bug` | Expose selected modules; all modules are enabled by default |
| `--split-tools` | Split each module into `_read` and `_write` tools for separate authorization |

Global options must precede `mcp-server`. Restart the service after changing startup options. For example, set the request timeout and restrict the available operations:

```sh
zentao --timeout 20000 mcp-server https://zentao.example.com --read-only --modules product,story,task,bug
```

##### Step 2: Keep the Service Running

After the test succeeds, use a process manager such as systemd to start the service at boot and restart it on failure. The service account must be able to execute zentao and Node.js. See the [deployment guide](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md) for a systemd configuration example.

##### Step 3: Configure an HTTPS Reverse Proxy

Keep the MCP process listening on localhost and use a reverse proxy such as Nginx to provide HTTPS access. Forward `/mcp`, `/start`, and `/start/token`.

* Preserve the `token`, `Authorization`, `Host`, `Origin`, and `X-Zentao-Start` request headers. Do not hardcode a token in the proxy or log authentication headers, request bodies, or response bodies.
* `/mcp` returns results as an SSE stream. Disable proxy buffering and set the read timeout higher than both 60 seconds and `--timeout`.
* `/start/token` uses the submitted account and password to obtain a token. Apply rate limiting by IP address.
* When using a URL prefix, forward the entire prefix and strip it before forwarding. With multiple instances for the same site, route `/start` and `/start/token` to the same instance. Run a separate service instance for each ZenTao site.

See the deployment guide for the complete Nginx configuration. If ZenTao uses a self-signed certificate or an internal CA, set `NODE_EXTRA_CA_CERTS` to the CA certificate file.

##### Step 4: Verify and Announce

Open `https://mcp.example.com/start` from an external network, confirm the ZenTao address, and obtain a token with a regular user account. Complete an agent query as described under "User Setup" below. Once it returns actual business data, share the setup page, MCP URL, network requirements, and available features with users.

##### Step 5: Upgrade and Maintain

Replace `<version>` with the version you want to install:

```sh
npm install -g zentao-cli@<version>
sudo systemctl restart zentao-mcp
curl http://127.0.0.1:9090/healthz
```

The restart command above applies to the systemd service in the deployment guide. Repeat a read-only call after an upgrade or configuration change. Users must refresh any open setup pages after a restart.

#### User Setup

##### Step 1: Open the Setup Page

Open the `https://mcp.example.com/start` address provided by your administrator and follow the instructions to obtain a token with your own ZenTao account. The page generates agent configuration or setup instructions you can send directly to your agent. No local CLI installation is required.

Treat your token like your ZenTao password. Enter it only in your local agent configuration; do not send it to AI or commit it to a project repository. When the token expires, obtain a new one on the setup page and update your configuration.

##### Step 2: Configure Your Agent

Select **Streamable HTTP**, use a service URL that includes `/mcp`, and authenticate with the `token` request header. For Cursor (`~/.cursor/mcp.json`) and Claude Code (`~/.claude.json`), merge the following into the user-level configuration file, replacing the service URL and token:

```json
{
  "mcpServers": {
    "zentao-remote": {
      "type": "http",
      "url": "https://mcp.example.com/mcp",
      "headers": { "token": "<your-zentao-token>" }
    }
  }
}
```

Keep other services already configured in the file. For other agents, see "Manual configuration" on the setup page. Each request must carry either one non-empty `token` header or one `Authorization: Bearer <token>` header, never both.

##### Step 3: Verify a Query

Reload your agent and send:

```text
Use the zentao-remote MCP service to list the products I can access, showing only their IDs and names.
```

Setup is successful only when the agent calls a ZenTao tool and returns actual business data. A "Connected" status or a list of tools does not prove that the token is valid. If the product module is not enabled, query an available module instead.

Before creating, changing, or deleting data, ask the agent to show the proposed changes and wait for your confirmation. If a write operation times out, check its result before retrying. The MCP service does not support uploading local attachments; use ZenTao CLI locally when needed.

#### FAQ

| Symptom | Action |
| --- | --- |
| Cannot connect or HTTP 502 | Check the full `/mcp` URL, internal network or VPN access, service process, and reverse proxy |
| HTTP 401 | Configure only one authentication header, remove extra whitespace and URL query parameters, and ensure the proxy forwards the header |
| HTTP 405 or `/sse` returns 404 | Select Streamable HTTP and use `/mcp`; opening `/mcp` directly in a browser normally returns 405 |
| A tool returns `E1004` | The token is invalid or expired; obtain a new one on the setup page |
| A tool returns `E2006` or tools are missing | Check account permissions and the service's `--read-only` and `--modules` restrictions |
| A tool returns `E2010` | The current ZenTao version does not support the operation |
| A tool returns `E5001` or `E5002` | Check the network connection from the service to ZenTao, the request timeout, or CA certificate configuration |
| The setup page reports an incorrect origin or a service restart | Refresh the page; if the problem persists, ask the administrator to check proxy headers and session affinity across instances |

#### Related Links

* [ZenTao MCP Service Deployment Guide](https://github.com/easysoft/zentao-cli/blob/main/docs/mcp-server-standalone.md)
* [ZenTao CLI Source Code](https://github.com/easysoft/zentao-cli)
MARKDOWN;
