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
$lang->aiapp->langData->noTasksTip          = 'No Digital Teammate Tasks';
$lang->aiapp->langData->noSelectChatTip     = 'Please select a Digital Teammate Task';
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
$lang->aiapp->langData->batchEditExpired    = 'This batch edit result has expired. Generate a new result on the original page.';
$lang->aiapp->langData->batchEditReport     = 'Applied {applied} fields; skipped {skipped} items; failed {failed} items.';
$lang->aiapp->langData->batchEditSkipped    = 'Some changes could not be applied. Check the form and try again.';
$lang->aiapp->langData->batchEditStepsTip   = 'Keep matching numbered steps and expected results (1., 1.1., 1.2.). Preserve groups and line breaks.';
$lang->aiapp->langData->batchEditReasons = array
(
    'expired'           => 'The original form was closed or changed. Generate a new result.',
    'invalidResult'     => 'The returned data has an invalid format.',
    'missingID'         => 'Some records have no identity.',
    'unknownID'         => 'Some records are no longer in the original form.',
    'duplicateID'       => 'The returned records contain duplicate identities.',
    'notEditable'       => 'Some fields cannot currently be edited.',
    'invalidValue'      => 'Some values do not meet the field requirements.',
    'unconfirmedOption' => 'Some choices are unconfirmed. Wait for them to load and generate a new result.',
    'dependencyError'   => 'Related choices failed to load. Later fields were not applied. Check the form and try again.',
    'pendingOptions'    => 'Related choices did not finish loading in time. Wait for loading to complete and try again.',
    'unsupportedControl'=> 'Some controls do not support automatic filling.',
    'rejected'          => 'Some values were rejected by the form controls.',
    'controlError'      => 'Some controls failed to update. Check the form.'
);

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
The ZenTao CLI skill lets agents query products, stories, tasks, and bugs through the command line, and create or update data after your confirmation. It uses ZenTao API 2.0, with every operation subject to the current account's ZenTao permissions.

#### Prerequisites

* Install Node.js 18 or later in the environment where your agent runs commands, and ensure that environment can reach your ZenTao site.
* Use ZenTao Open Source 22.0, Enterprise 13.0, Max 8.0, or IPD 5.0 or later. Some operations require newer versions; check the command's `--help` for details.
* The commands below apply to zentao-cli 0.4.4 and later.

#### Quick Start

##### Step 1: Install the CLI and Skills

Run these commands in a terminal and select your agent when prompted:

```sh
npm install -g zentao-cli
zentao skill install
```

The installer supports Claude Code, Cursor, Cherry Studio, Codex, OpenCode, VS Code, Antigravity, and Gemini. You can also specify a target directly, for example `zentao skill install codex`.

The installation includes the `zentao-cli` skill for everyday operations and the `zentao-tour` skill for guided onboarding. For other agents that support skills, export them with `zentao skill export ./skills`, then import them using that agent's procedure.

##### Step 2: Log In through Your Browser

Run this yourself or ask your agent to run it:

```sh
zentao login --web
```

Enter your ZenTao site address, account, and password on the page that opens. The CLI saves the site, account, and Token, but not your password, and selects that account as the current one. When an agent starts the login, it should keep the command running until you finish signing in.

If the browser does not open automatically, visit the local link printed by the command. When the CLI runs on a remote server or in a container, that link refers to the CLI host; you can instead run `zentao login --no-browser` in a terminal in the same execution environment and follow the prompts.

##### Step 3: Verify Access and Start a Conversation

```sh
zentao auth status --format=json
zentao product list --fields=id,name --page-size=5
```

The first command shows the effective authentication source, account, and configuration path without exposing a Token or password or verifying them online. The second queries one page of products from ZenTao to check connectivity and permissions.

Once the query succeeds, you can ask your agent:

* "Review the stories under development in product 1, list the main risks, and state the scope of the query."
* "Analyze the reproduction steps and possible causes of Bug 329, and suggest an investigation plan."
* "Draft tasks for execution 10. Show me what you plan to create, and wait for my confirmation before saving them in ZenTao."

Replace the example IDs with real ones. If you are new to ZenTao, try: "Use zentao-tour to introduce me to ZenTao, starting with viewing products."

#### Common Commands and Query Scope

The command format is `zentao <resource> <action> [target] [options]`. Use `list` for lists and `get` for details; omitting the action displays help.

| Purpose | Command |
| --- | --- |
| List product names and IDs | `zentao product list --fields=id,name` |
| Filter active bugs in product 1 | `zentao bug list --product=1 --filter 'status=active'` |
| Read bug details and convert rich text to Markdown | `zentao bug get 329 --format=markdown --html-to-markdown` |
| Return structured JSON | `zentao product list --format=json` |

Lists fetch only one page by default. `--filter`, `--search`, and `--sort` process only the fetched data. For complete results, first narrow the scope using server-side criteria such as product or project, then use `--all` on commands that support pagination. Fetching all pages increases the number of requests and the time required.

The terminal defaults to a compact table. `--format=markdown` preserves full text; `--format=json` returns `{ok,data,meta}` with original field types and HTML. Add `--html-to-markdown` explicitly when you need rich text converted.

Before creating, updating, or deleting data, ask the agent to show the targets and proposed changes for confirmation. If a write request times out or is cancelled, check the result before retrying to avoid duplicate submissions.

#### Multiple Accounts and Automation

```sh
zentao profile list
zentao profile use '<key>'
```

Replace `<key>` with the full account key from the list. `--profile <key>` selects an account for the current command only. Business commands choose credentials in this order: explicit `--profile`, complete environment credentials, then the saved current account.

For CI or containers, inject `ZENTAO_URL`, `ZENTAO_ACCOUNT`, and `ZENTAO_TOKEN` (or `ZENTAO_PASSWORD`) through the environment's secret configuration. Run login and agent commands in the same execution environment. If you use a custom configuration, keep `--config` or `ZENTAO_CONFIG_FILE` consistent.

#### Updates and Help

After updating the CLI, reinstall the skills to refresh their content:

```sh
zentao self update
zentao skill install
```

You can check supported commands, parameters, and minimum ZenTao versions directly in the terminal:

```sh
zentao help
zentao bug --help
zentao bug resolve --help
```

#### FAQ

* **The agent cannot find the command or skill:** Check that the CLI is installed where the agent runs commands, that `zentao` is available on PATH, and that the skills are installed and loaded for that agent.
* **Not logged in (`E1006`) or expired Token (`E1004`):** Check the authentication source with `zentao auth status --format=json`. For a saved account, log in again using the same configuration path. For environment credentials, update the corresponding credentials in the runtime environment.
* **Permission denied (`E2006`) or unsupported version (`E2010`):** Check the current account's ZenTao permissions and the minimum version shown in the operation's `--help`.
* **Prefer to connect without installing the CLI locally?** If your administrator has deployed a remote MCP service, follow the "MCP Service" instructions on the left to connect a compatible agent using the service address and your personal Token.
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
