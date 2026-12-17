# 禅道开源版开发与重构指南

[禅道开源版 22.7](VERSION) · `main` · `394a2c0932` · 2026-11-04

[改动定位](#1-按改动定位代码) · [请求与分层](#2-请求如何到达业务代码) · [业务示例](#3-三条常用业务路径) · [数据与扩展](#4-数据配置和扩展) · [技术栈与依赖](#5-技术栈与依赖清单) · [编码规范](#6-代码风格与约定) · [测试](#7-测试与验证) · [重构建议](#8-重构顺序与影响范围) · [模块索引](#9-模块索引)

禅道把**产品要做什么**、**项目如何交付**、**测试如何验收**分别建模。产品通过计划和需求组织范围，项目关联产品与需求，在执行中拆分任务、记录工时、生成构建版本。测试单组织用例执行，缺陷可以关联需求、任务和版本，修复后再验证和发布。项目可以采用 Scrum、瀑布或看板等管理方式，部分项目由系统在内部维护默认执行。

这是一个基于 **PHP 和自研 ZenTaoPHP 框架的模块化单体应用**。框架在 MVC 基础上将控制器与模型的内部逻辑进一步分到 Zen 和 Tao，数据访问使用 DAO 和 PDO。常规页面由 PHP 的 Zin 组件生成，浏览器端由 ZUI 3 和模块脚本接管交互。下文统计以该提交的文件为准，实际可用功能取决于版本、扩展和部署配置。

## 1. 按改动定位代码

| 目录 | 负责什么 |
| --- | --- |
| [www/](www/)、[api/v1/](api/v1/)、[sdk/](sdk/)、[bin/](bin/)、[roadrunner/](roadrunner/) | Web 入口和静态资源、v1 接口实现、客户端、命令行、调度与消费 |
| [framework/](framework/)、[lib/](lib/) | 框架基类和业务适配、API 分派、DAO、表单、Zin、工具库和第三方依赖 |
| [module/](module/)、[extension/](extension/) | 业务模块，以及版本、界面和定制扩展 |
| [config/](config/)、[db/](db/) | 全局配置、路由、权限、表映射、安装和升级 SQL |
| [test/](test/)、[misc/](misc/)、[build/](build/)、[doc/](doc/) | 测试框架与数据、维护工具、打包资源、规范和变更记录。多数业务用例在模块自己的 `test/` 下 |

### 从一个需求找入口

| 想改什么 | 先看哪里 | 还要核对什么 |
| --- | --- | --- |
| 创建或编辑任务的字段 | [公共字段](module/task/ui/common.field.php)、[创建字段](module/task/ui/create.field.php)、[编辑字段](module/task/ui/edit.field.php) | [接收字段与类型](module/task/config/form.php)、[必填与默认值](module/task/config.php)、[组装和校验](module/task/zen.php)、编辑、批量、复制和 API |
| 执行里的任务列表 | [execution::task()](module/execution/control.php)、[任务列表页面](module/execution/ui/task.html.php) | [列别名](module/datatable/config.php)、[任务列](module/task/config/dtable.php)、个人列设置、普通筛选与搜索两条查询路径 |
| 需求创建、变更或状态 | [story](module/story/)、[requirement](module/requirement/control.php)、[epic](module/epic/control.php) | `storyType`、需求版本、阶段、父子关系及项目关联。后两个入口通过 `fetch()` 复用多个 story 动作 |
| 解决 Bug | [bug::resolve()](module/bug/control.php)、[表单准备](module/bug/zen.php)、[写入与联动](module/bug/model.php) | 重复 Bug、解决版本、看板、附件、动态、通知和 [v1 入口](api/v1/entries/bugresolve.php) |
| 菜单、按钮或访问权限 | [菜单](module/common/lang/menu.php)、[权限资源](module/group/lang/resource.php)、[公共鉴权](module/common/model.php) | [方法权限及 AJAX 依赖](config/privilege.php)、[可见范围](config/userview.php)、[动作图标](config/actionsmap.php)和对象权限。隐藏按钮仅改变显示 |
| 外部调用 | [API 入口](www/api.php)、[v1 路由](config/apiv1.php)、[v2 路由](config/apiv2.php) | [API 路由器](framework/api/router.class.php) 和 [API 控制器基类](framework/api/control.class.php)。[module/api](module/api/) 主要管理接口文档和空间 |
| 增加持久化字段 | [建库 SQL](db/zentao.sql)、[表常量](config/zentaopms.php)、[升级逻辑](module/upgrade/model.php) | 增量 SQL、历史数据、表单、读写、搜索、导入导出、测试数据与不同入口的返回字段 |

排查菜单归属时查 [appGroup](module/index/config.php)。例如任务归入执行菜单，而执行内的任务列表入口也在 `execution` 控制器中。

## 2. 请求如何到达业务代码

### Web 与 API

1. [www/index.php](www/index.php) 加载框架，调用 `router::createApp()`，检查安装和升级状态。`loadCommon()` 经 [commonModel::setUserConfig()](module/common/model.php) 装入公司、用户、数据库配置和授权信息。
2. [baseRouter](framework/base/router.class.php) 的 `parseRequest()` 解析模块、动作和视图。`setParams()` 经 `getDefaultParams()` 加载并实例化控制器，反射方法参数。默认 `PATH_INFO` 以连字符分段，按参数顺序传值，另有 `GET` 模式（`m`、`f`、`t`）。**公开方法的参数名、顺序、类型和默认值都可能影响现有调用。**
3. 入口依次检查维护状态、权限和 iframe，再由 [router::loadModule()](framework/router.class.php) 调用基类分派方法。构造函数在动作鉴权之前就可能执行，写操作放在权限检查后的业务路径。
4. Web 的 `display()` 负责页面或数据渲染，`send()` 常用于表单响应。`EndResponseException` 可用于结束响应，重构异常处理时应保留它的控制流。

下图只展开创建普通任务的主路径。API 标注的是版本内的路由，省略部署前缀和异常分支。

```mermaid
flowchart TD
    Web["Web · task/create"] --> C["task::create"]
    V1["v1 · POST /executions/:id/tasks"] --> Entry["tasks 入口整理字段"]
    Entry --> C
    V2["v2 · POST /projects/:projectID/tasks"] --> Route["路由转发并注入 project"]
    Route --> C
    C --> Branch{"是否提交表单"}
    Branch -->|否| Page["assignCreateVars → Zin 页面"]
    Branch -->|是| Form["buildTaskForCreate → 校验"]
    Form --> Tx["控制器开启事务"]
    Tx --> Write["模型写入任务和版本并提交"]
    Write --> Action["动态、提醒、文件和积分"]
    Action --> After["afterCreate 与看板等联动"]
    After --> Reply["按页面或 API 生成响应"]
```

- **v1** 在 [api/v1/entries/tasks.php](api/v1/entries/tasks.php) 的 `post()` 中有独立的字段列表、多人检查和 `requireFields()`，再调用任务控制器。成功后读取返回的 `id`，查回任务、格式化并返回 HTTP 201。
- **v2** 使用 [config/apiv2.php](config/apiv2.php) 的路由规则和 [framework/api/](framework/api/) 的分派逻辑。项目下创建任务映射到 `/task/create?executionID=0`，将项目 ID 放入 `project`。若项目不启用多执行，控制器会查找内部默认执行。启用多执行时，需要指定执行 ID。还要检查路由的 `response`、`transform` 和权限目标。
- **其他入口** 包括 [PHP SDK](sdk/php/zentao.php)、[进程内 v2 调用](lib/apiv2invoker/README.md)、[命令行](bin/ztcli)、[计划任务](www/cron.php) 和 [Worker](www/worker.php)。直接调用模型、页面 `fetch()` 和完整 HTTP 请求经过的检查及输出处理各有差异。

### 模块内的分工

| 位置 | 通常承担的职责 | task 的例子 |
| --- | --- | --- |
| [control.php](module/task/control.php) | 路由可调用的 public 方法、取参、对象权限、分支、跳转与响应 | `task extends control`，含 `create()`、`edit()`、`finish()` |
| [zen.php](module/task/zen.php) | 控制器内部的页面数据、表单整理、校验与响应准备 | `taskZen extends task`，通过 `$this->taskZen` 使用 |
| [model.php](module/task/model.php) | 模块对外提供的查询与业务写入，跨模块联动 | `taskModel extends model`，通过 `$this->loadModel('task')` 加载 |
| [tao.php](module/task/tao.php) | 模型内部的查询、计算和小粒度操作 | `taskTao extends taskModel`，例如 `fetchExecutionTasks()` |
| [ui/](module/task/ui/) 和 [view/](module/task/view/) | Zin 页面、字段定义，以及保留的传统模板 | `ui/create.html.php` 负责创建，`view/sendmail.html.php` 用于邮件 |

[baseControl](framework/base/control.class.php) 按约定加载模型和 Zen，并让 Zen 共享 `$view`。[baseModel](framework/base/model.class.php) 尝试加载 Tao。[baseRouter::loadTarget()](framework/base/router.class.php) 按应用、模块和类别缓存实例。Zen 与 Tao 分别继承所在控制器和模型，调用可以跳过某层。追踪状态时要看属性注入、共享视图和多次加载的对象。

**方法名还可能由框架转发。** [control::__call()](framework/control.class.php) 和 [model::__call()](framework/model.class.php) 分别尝试调用 Zen 与 Tao 对象上的方法。例如[进度测试](module/task/test/tao/computetaskprogress.php)调用 `$tester->task->computeTaskProgress()`，实现却在 [taskTao](module/task/tao.php) 中。改名时同时搜索直接调用、转发调用和测试。

102 个模块中有 97 个含控制器、100 个含模型、71 个含 Zen、43 个含 Tao。例如 [projectbuild](module/projectbuild/control.php) 将创建转发给 `build`，自身没有 `model.php`。遇到相似入口，先查 `fetch()`、`loadModel()` 和别名。

## 3. 三条常用业务路径

### 创建任务，先分清字段、事务和后续动作

- **打开表单时**，`taskZen::assignCreateVars()` 准备数据。[create.html.php](module/task/ui/create.html.php) 用 `useFields('task.create')` 取得字段，`orders()` 和 `fullModeOrders()` 决定两种布局，`autoLoad()` 指定联动刷新。字段来自 [common.field.php](module/task/ui/common.field.php) 和 [create.field.php](module/task/ui/create.field.php)。交互见 [create.ui.js](module/task/js/create.ui.js)，样式见 [create.ui.css](module/task/css/create.ui.css)。
- **提交表单时**，`taskZen::buildTaskForCreate()` 按任务类型调整 [form 配置](module/task/config/form.php)，调用 [form::data()](lib/form/form.class.php) 设置默认值和条件值，处理图片并校验。例如工时 `estimate` 会影响剩余工时 `left`，需求关联会写入 `storyVersion`。界面字段、服务端接收字段和 `requiredFields` 分别控制不同环节。
- **写入路径取决于任务类型**。控制器校验后调用 `begin()`。普通任务走 `taskModel::create()`，测试子任务、事务类任务、多人任务分别走 `createTaskOfTest()`、`createTaskOfAffair()`、`createMultiTask()`。批量创建另有 `batchCreate()`。
- **事务在模型内部提交**。普通路径在 [taskModel::create()](module/task/model.php) 内写 `TABLE_TASK`、处理父子路径、写 `TABLE_TASKSPEC`，随后就调用 `commit()`。动态、提及提醒、文件归属和积分在这之后执行。控制器还会调用 `afterCreate()` 处理附件、Bug 转任务、待办和需求阶段，并按需更新看板。**后续失败时，外层回滚无法撤销已提交的任务。** [dbh](lib/dbh/dbh.class.php) 已在事务中时不会再开启嵌套事务。改变边界前，应先测写入失败、提交后失败和重试，核对是否有重复任务或通知。
- **返回值随入口变化**。`taskZen::responseAfterCreate()` 执行 Hook，根据 JSON、弹窗、看板和普通页面选择 `id`、`closeModal`、`callback` 或 `load`，控制器再补 `changes`。只验证数据库会漏掉弹窗关闭、看板刷新和 API 取 ID。

### 执行中的任务列表，数据和列配置分开追

| 环节 | 代码路径 | 调整时的检查点 |
| --- | --- | --- |
| 入口 | [execution::task()](module/execution/control.php) → [executionModel::getTasks()](module/execution/model.php) | 执行、产品、模块、状态、排序和分页 |
| 普通浏览 | [taskModel::getExecutionTasks()](module/task/model.php) → [taskTao::fetchExecutionTasks()](module/task/tao.php) | 需求联表、优先级和状态排序、父任务与团队成员补全 |
| 搜索 | `executionModel::getTasks()` → `searchModel::getQuery()` → `executionModel::getSearchTasks()` | 已保存条件、会话、跨执行范围、逻辑删除和分页 |
| 展示 | [task.html.php](module/execution/ui/task.html.php) → [datatableModel::getSetting()](module/datatable/model.php) | [别名表](module/datatable/config.php) 将 `execution-task` 映射到 `task`，读取 [任务列定义](module/task/config/dtable.php)，再考虑已保存的个人设置 |

若新增列在部分账号看不到，先比较默认列和用户保存的列。若只在搜索结果里空白，比较两条查询返回的字段名、别名和补全逻辑。同类映射还有 `product-browse → story` 和 `execution-bug → bug`。列配置文件名也因模块而异，例如 [需求列用 dtable.php](module/story/config/dtable.php)，[Bug 列用 table.php](module/bug/config/table.php)。

### 解决 Bug，检查状态之外的结果

[解决页面](module/bug/ui/resolve.html.php) 读取 [bug.resolve 字段](module/bug/ui/resolve.field.php)。[bug::resolve()](module/bug/control.php) 先读取旧记录、检查执行权限，再经 [bugZen](module/bug/zen.php) 的 `buildBugForResolve()` 和 `checkRequiredForResolve()` 准备及校验，必要时创建构建版本。[bugModel::resolve()](module/bug/model.php) 对 `duplicate` 校验重复对象，对 `fixed` 校验解决版本。写入后还涉及积分、看板、版本关联、文件、`Resolved` 动态、字段历史和提及提醒。控制器最后还会执行 Hook。

[操作记录](module/action/model.php) 的 `create()` 会调用 [messageModel::send()](module/message/model.php) 并更新索引。邮件、Webhook 等按设置触发。提取公共写入方法时，检查是否漏记或重复触发这些动作。

## 4. 数据、配置和扩展

### 数据模型

[config/zentaopms.php](config/zentaopms.php) 定义 `TABLE_*` 和 `$config->objectTables`。以下表名使用默认前缀 `zt_`，代码里用常量以兼容自定义前缀。[db/zentao.sql](db/zentao.sql) 中有 301 个不同的建表名称，包含按版本或功能使用的表，实际安装范围由安装流程和配置决定。

| 业务对象 | 主要表 | 对重构的影响 |
| --- | --- | --- |
| 产品、分支和计划 | `zt_product`、`zt_branch`、`zt_productplan`、`zt_planstory` | 同时看产品、分支与计划关联，避免混入其他范围的数据 |
| 项目集、项目、执行 | `TABLE_PROGRAM`、`TABLE_PROJECT`、`TABLE_EXECUTION` 都指向 `zt_project` | `type` 可为 `program`、`project`、`sprint`、`stage`、`kanban` 等。结合 `project`、`parent`、`path` 理解层级 |
| 三类需求 | `zt_story`、`zt_storyspec`、`zt_storystage` | `epic`、`requirement`、`story` 同表。核对类型、版本、阶段与 `zt_projectstory`，项目产品关系另见 `zt_projectproduct` |
| 任务与工时 | `zt_task`、`zt_taskspec`、`zt_taskteam`、`zt_taskestimate`、`zt_effort` | 区分 `project` 和 `execution`，检查父子任务、多人模式、工时和版本快照 |
| 质量与发布 | `zt_bug`、`zt_case`、`zt_testtask`、`zt_testrun`、`zt_testresult`、`zt_build`、`zt_release` | 测试单、用例执行、结果各有记录，构建版本和产品发布各有关联 |
| 文档与变更 | `zt_doclib`、`zt_doc`、`zt_doccontent`、`zt_file`、`zt_action`、`zt_history` | 关注正文版本、文件归属、操作记录与字段级差异 |

默认业务库是 MySQL。连接由 [路由器](framework/base/router.class.php) 和 [DBH](lib/dbh/dbh.class.php) 管理，链式 SQL 与校验主要在 [baseDAO](lib/base/dao/dao.class.php)，[dao](lib/dao/dao.class.php) 增加业务行为。[lib/dao/](lib/dao/) 还包含 MySQL 和 OceanBase 类。仓库有 DM、PostgreSQL 相关 SQL，SQLite 开关默认关闭，[DuckDB](module/bi/config.php) 用于可选 BI 场景。其他数据库的可用性需结合驱动、扩展和部署验证。

**升级脚本以起始版本命名。** [getVersionsToUpdate() 和 execute()](module/upgrade/model.php) 读取 [版本表](module/upgrade/lang/version.php)，按含起始、不含目标的区间执行。例如 22.6 升 22.7 会读取 [update22.6.sql](db/update22.6.sql)，再按 [upgradeflow.php](module/upgrade/config/upgradeflow.php) 的 `22_6` 执行数据处理。新增字段要同时验证全新安装与存量升级，检查默认值、空值、索引、回填、权限和历史数据。已发布的升级步骤应保持可追溯。

### 配置为何会与源码默认值不同

- [config/config.php](config/config.php) 设定请求、语言、数据库和框架默认项，按环境读取容器变量和本地 `config/my.php`，再包含表名、权限、可见范围、表格动作、缓存等配置和 `config/ext/*.php`。运行测试时另读 `test/config/my.php`。本地实例配置和上传目录由 [.gitignore](.gitignore) 排除。
- [router::loadModuleConfig()](framework/router.class.php) 加载模块 `config.php`、`config/*.php` 和扩展配置，通常再合并数据库里的系统、个人配置。用户差异还要看 [setting](module/setting/model.php)、会话和当前界面。全局缓存在 [cache.php](config/cache.php) 默认关闭，可选 file、Yac、APCu、Redis。
- `edition` 表示版本，默认 `open`。`vision` 表示界面，例如 `rnd`、`lite`、`gitfox`。[extension/](extension/) 随库有 lite、gitfox、xuanxuan 等内容，`extension/custom/` 的本地实现默认不入库。具体加载路径由 `getModuleExtPath()` 决定。
- 扩展排查从 `extension/<范围>/<模块>/ext/<类型>/` 开始。[setTargetFile()](framework/base/router.class.php) 在有扩展时合并模型、Zen、Tao 及 Hook 到临时目录，视图覆盖与 Hook 则查 [control::setViewFile()](framework/control.class.php)。修改源文件，避免直接改 `tmp/` 下的合并结果。

## 5. 技术栈与依赖清单

### 运行和构建环境

| 范围 | 当前仓库的依据 | 开发时的选择 |
| --- | --- | --- |
| PHP 源码 | [编码规范](doc/standard.php) 使用 PHP 8.1，[ci.json](ci.json) 中镜像 PHP 为 8.1.29，代码使用联合类型、`mixed`、属性等语法 | 以 PHP 8.1 作为对齐开发和 CI 的起点。README 徽章写 ≥5.6，安装检查还有历史值，这些信息不足以判断本分支原始源码的最低版本 |
| PHP 扩展 | [安装环境检查](module/install/zen.php) 涵盖 PDO、pdo_mysql、JSON、OpenSSL、mbstring、zlib、cURL、filter、iconv 等 | 按实际数据库和功能检查 CLI 与 Web 的扩展差异 |
| Web 与长期进程 | [www/](www/) 为公开入口，另有 [Caddyfile](Caddyfile) 的 FrankenPHP 配置、[framework/zand/](framework/zand/) 的 RoadRunner 适配和 [调度、消费脚本](roadrunner/) | 按部署选择入口。改全局变量、静态缓存或 Session 时，复查 Worker 的请求初始化和清理 |
| 构建 | [Makefile](Makefile)、[misc/](misc/)、[build/](build/)、[GitFox CI](.gitfox/) | `common` 准备发行目录，`pms` 参与打包，另有 deb/rpm。CI 包括 Sonar、降级检查、单测和 UI 测试 |
| 版本转换 | [misc/rector.php](misc/rector.php)、[misc/composer.json](misc/composer.json)、[lint 流程](.gitfox/lint.yaml) | Rector 0.16.* 用于代码降级。`ci.json` 的 8.4、8.1、7.2、7.1、7.0 是构建目标，`lib/composer.json` 的平台 PHP 7.0.33 用于依赖解析 |

### PHP 库

项目使用分目录 Composer。主库的 [composer.json](lib/composer.json)、[锁文件](lib/composer.lock) 与 [已安装记录](lib/vendor/composer/installed.json) 在基线中匹配。下表是 `require` 的全部 24 项，列出源码树的版本。许多调用经 [baseDelegate](lib/base/delegate/delegate.class.php) 适配，例如 [phpExcel](lib/phpexcel/phpexcel.class.php) 实际调用 PhpSpreadsheet，邮件和 HTTP 分别有 [phpmailer](lib/phpmailer/phpmailer.class.php) 与 [requests](lib/requests/requests.class.php) 包装。

| 用途 | 包和版本 |
| --- | --- |
| 电子表格、文档和压缩 | `phpoffice/phpspreadsheet` 1.8.2、`phpoffice/phpword` 0.18.3、`box/spout` 3.3.0、`pclzip/pclzip` 2.8.2 |
| 邮件、HTTP、计划任务和加密 | `phpmailer/phpmailer` 6.11.1、`rmccue/requests` 2.0.15、`dragonmantank/cron-expression` 2.3.1、`phpseclib/phpseclib` 3.0.47 |
| Markdown、HTML、差异和 YAML | `erusev/parsedown` 1.7.4、`ezyang/htmlpurifier` 4.18.0、`gorhill/php-fine-diff` 0.1.0、`mustangostang/spyc` 0.6.3 |
| 验证码、缩略图、设备识别和拼音 | `gregwar/captcha` 1.3.0、`masterexploder/phpthumb` 2.1、`mobiledetect/mobiledetectlib` 2.8.45、`overtrue/pinyin` 4.0.5 |
| 转义、兼容与文件查找 | `laminas/laminas-escaper` 2.6.1、`laminas/laminas-zendframework-bridge` 1.1.1、`symfony/finder` 3.4.47 |
| 计算、编码和缓存接口 | `markbaker/complex` 1.5.0、`markbaker/matrix` 1.2.3、`paragonie/constant_time_encoding` 2.7.0、`paragonie/random_compat` 9.99.100、`psr/simple-cache` 1.0.1 |

升级依赖时先看三处差异。

1. **主库有本地补丁**。`require-dev` 中的 `cweagans/composer-patches` 在锁文件中为 1.7.3，`extra.patches` 给 8 个包配置了 [16 个补丁](lib/patches/)，包括命名空间、返回类型、日期和兼容修正。重新安装时对照补丁应用结果、自动加载和业务包装类。
2. **各子目录分别管理依赖**。[SQL 解析器](lib/sqlparser/) 自带 phpMyAdmin SQL Parser 5.9.0。[Zand](framework/zand/composer.json) 的依赖树含 Spiral RoadRunner 2.0.0、Jobs、KV、Goridge 和 Nyholm PSR-7。[bin/roadrunner](bin/roadrunner/composer.json) 另声明 `^2023.1`。[WebDriver 测试](test/lib/webdriver/composer.json) 单独声明 `php-webdriver/webdriver` 1.12.1.0。
3. **发行包会裁剪依赖**。`make common` 会从复制出来的目录去掉部分 vendor 包、补丁和开发文件，运行 [自动加载清理](misc/cleanup_autoload.php) 与 [可空类型修正](misc/fix_nullable_types.php)，还会把源码默认开启的 MySQL 严格模式改为关闭。依赖变化要在源码和打包产物各验证一次。

### 前端

[baseControl::display()](framework/base/control.class.php) 对普通 HTML 默认走 `render()`。`zin=0` 或 [oldPages](module/index/config.php) 列出的动作走传统解析路径。应核对实际模板是否存在。85 个模块含 `ui/`，31 个含 `view/`，其中 26 个两者都有。当前 [Zin 组件库](lib/zin/wg/) 有 260 个 `v1.php` 组件入口。仅按 `view/` 的存在判断页面技术会误把邮件模板算成旧页面。

| 场景 | 技术与证据 | 如何修改 |
| --- | --- | --- |
| 主界面 | [Zin 核心](lib/zin/core/)、[组件目录](lib/zin/wg/)、[字段加载](lib/zin/zentao/field.func.php) 和 [ZUI 3](www/js/zui3/) | `namespace zin` 中用 `formPanel()`、`dtable()`、`set::…`、`jsVar()` 等组织页面。优先改模块 UI 和 `*.ui.js`、`*.ui.css` |
| DOM 和组件 | [pageBase](lib/zin/wg/pagebase/v1.php) 引入 `zui.zentao.js` 与主题。当前包导出 `VERSION=3.0.0`，`window.$` 和 `zui.cash` 指向同一实现 | 先确认页面使用的 `$` 和组件实例。新页面可参考 `.zui('picker')`，迁移旧 jQuery 插件时逐项核对 API |
| 传统页面 | [旧页头](module/common/view/header.lite.html.php)、[jQuery](www/js/jquery/)、[ZUI 1.10.0](www/js/zui/) 与 [主题](www/theme/) | 查 `view/*.html.php`、同名 `.js` 和 `.css`，也要看合并后的资源 |
| 图表与编辑器 | [ECharts 5.4.2](www/js/echarts/)、[Chart.js](www/js/chartjs/)、[dhtmlxGantt 7.1.12](www/js/dhtmlxgantt/)、[KindEditor 4.1.9](www/js/kindeditor/)、[Monaco 0.34.0](www/js/monaco-editor/)、[CodeMirror](www/js/codemirror/) | 可从 [ECharts 组件](lib/zin/wg/echarts/v1.php) 看按需加载方式。替换前核实调用页面、版本和随附许可 |
| 其他随库资源 | [Vue 2.6.14 与 Ant Design Vue](www/js/vue/)、[SheetJS 0.19.2](www/js/sheetjs/)、[Moment 2.29.3](www/js/moment/)、[xterm](www/js/xterm/)、[Mermaid](www/js/zui3/mermaid/) | 资源存在只说明仓库包含它。根目录没有统一的 npm 应用构建清单，查具体页面的 import 和组件依赖 |

前端版本来自仓库内文件头或导出值。`make common` 还会按 `ci.json` 拉取 BlockSuite 0.19.5 和白板 0.18.1，运行 [minifyfront.php](misc/minifyfront.php) 合并资源。完整打包依赖制品服务和压缩工具配置。`make all` 会先执行 `clean`，清理临时目录和多类文件，日常查阅或单模块修改无需执行。

## 6. 代码风格与约定

以 [.editorconfig](.editorconfig) 和 [doc/standard.php](doc/standard.php) 为起点，具体调用和格式参照相邻文件。后者含多代规范和示例，属于说明文档。

| 维度 | 写新代码时的做法 |
| --- | --- |
| 排版 | UTF-8、LF，默认 4 空格，YAML 2 空格，Makefile 用 Tab。PHP 和 JS 多行代码块的大括号通常独占一行，相邻赋值对齐，简单判断常提前返回 |
| 命名 | 目录和动作文件通常全小写，类与变量用小驼峰，例如 `taskModel`、`executionID`。常量用大写下划线。`getByID` 表示单个对象，`getList` 表示列表，`getPairs` 表示键值映射，`batch*` 表示批量动作 |
| PHP 类型 | 新逻辑优先 `declare(strict_types=1)`，标注参数、返回类型和精确失败值，如 `int\|false`。保留旧调用的 `false`、空数组、对象和错误集合语义。优先单引号，参考现有 `array()` 或短数组写法 |
| 组织和注释 | 方法按相近功能分组，面向其他模块的接口用 public，内部逻辑优先 protected 或 private。规范建议常规方法 ≤50 行、Zen/Tao ≤30 行。以中英文 PHPDoc 交代业务含义、参数和返回结构 |
| 数据和校验 | 表单用 `form::data()` 或 `form::batchData()`。查询沿用 DAO 的 `select → from → where → fetch*`，写入核对 `autoCheck()`、`batchCheck()`、`checkFlow()` 和 `dao::isError()`。工作流校验随版本配置生效 |
| 前端和语言 | JS 函数、变量用小驼峰。用 `$lang` 提供文案，错误与提示按模块归类。检查 [简中、繁中、英文、德文和法文](module/task/lang/) 的对应键。链接用 `createLink()` 或同模块 `inlink()`，避免写死 URL |

**严格类型的采用程度因文件而异。** 模块顶层的 `control.php` 有 71/97 使用严格类型，`zen.php` 为 64/71，`model.php` 为 70/100，`tao.php` 为 42/43。规范希望请求数据在控制器边界处理，但 `taskZen::buildTaskForCreate()` 和 `taskModel::create()` 仍读取 `$this->post`。将逻辑改成显式传参前，先覆盖复制、批量、API 和后台调用所依赖的默认值。单独提交格式调整可以让行为变化更容易审查。

## 7. 测试与验证

在仓库根目录可以执行两项无数据库检查。第一条只检查 PHP 语法，第二条用模拟数据检查代码仓库、空间和个人设置相关的 API v2 接口。

```sh
php -l module/task/model.php
php -d display_errors=stderr test/api/v2/coder.php
```

本次使用 PHP 8.5.12 CLI 对 311 个模块顶层控制器、Zen、模型和 Tao 文件，以及 19 个入口和框架文件执行了 `php -l`，全部通过语法检查。[tree 控制器](module/tree/control.php) 和 [mail 模型](module/mail/model.php) 的反引号运算符、[Zand 响应类](framework/zand/response.class.php) 的隐式可空参数共触发 6 处弃用提示。

在该环境直接运行 `php test/api/v2/coder.php` 会出现 `http_response_code()` 与已设置的 HTTP 状态头相关的警告。警告混入输出后，`/spaces` 断言失败。改用上面的 `stderr` 方式后报告 138 项通过，警告仍存在。此结果仅代表这组离线检查。当前工作区未配备独立测试库配置和 ZTF、ZenData 运行文件，未执行依赖这些环境的模块与 UI 测试。

### 模块测试需要独立环境

[测试初始化](test/lib/init.php) 使用 `RUN_MODE=test`，按 [测试配置示例](test/config/README) 准备独立的 `test/config/my.php` 和可重建的测试库。需要 `test/runtime/ztf`、`test/runtime/zd` 及其运行配置。ZenData 会写入并可能清理数据，初始化脚本还包含重建数据库的逻辑。不要连接业务库。UI 用例另外需要 [WebDriver](test/lib/webdriver/composer.json)、浏览器服务和可访问的测试站点。

```sh
# 仅在配好的独立测试环境中运行
php module/task/test/model/create.php
test/runtime/ztf module/task/test/model/create.php
test/runtime/ztf module/task/test/zen/buildtaskforcreate.php
test/runtime/ztf module/task/test/tao/fetchexecutiontasks.php
```

用例通常通过 `zenData()->gen()` 准备数据、`su()` 切换用户、`r() && p() && e()` 表达断言。[test/ztest](test/ztest) 是批量包装器，例如 `php test/ztest task` 会把模块测试目录传给 ZTF。新增或调整用例时也检查模块 `test/lib/` 下的测试类、YAML 数据与 [公共数据](test/data/)。[API 测试](test/api/)、[单测流水线](.gitfox/unittest.yaml) 和 [UI 流水线](.gitfox/uitest.yaml) 各有入口。

| 改动 | 现有用例入口 | 建议补验 |
| --- | --- | --- |
| 创建任务 | [组装](module/task/test/zen/buildtaskforcreate.php)、[写入](module/task/test/model/create.php)、[后续联动](module/task/test/model/aftercreate.php)、[多人](module/task/test/model/createmultitask.php)、[UI](module/task/test/ui/createtask.php) | 必填缺失、无执行项目、父子与多人、Bug 转任务、提交后失败、两个 API 版本和弹窗返回 |
| 任务列表 | [普通查询](module/task/test/tao/fetchexecutiontasks.php)、[列表分支](module/execution/test/model/gettasks.php)、[搜索](module/execution/test/model/getsearchtasks.php)、[列设置](module/datatable/test/model/getsetting.php)、[UI](module/execution/test/ui/taskexecution.php) | 不同可见范围、空列表、已保存的搜索与列设置、分页、排序和已删除记录 |
| 解决 Bug | [字段校验](module/bug/test/zen/checkrequiredforresolve.php)、[解决](module/bug/test/model/resolve.php)、[UI](module/bug/test/ui/resolvebug.php) | 重复对象无效、缺解决版本、看板拖动、附件、动态和通知次数 |

## 8. 重构顺序与影响范围

为估计公共方法改动的影响，在 102 个模块的顶层 `control.php`、`zen.php`、`model.php`、`tao.php` 中，对去掉注释和空白的 PHP 词法单元统计 `->loadModel('模块名')` 这类直接调用。每对模块只计一次，排除自身和仓库中不存在的目标。动态模块名、已注入属性、`fetch()`、扩展、页面和 API 入口都可能带来额外调用。

| 模块 | 显式加载它的其他模块数 | 它显式加载的其他模块数 | 修改时优先检查 |
| --- | ---: | ---: | --- |
| user | 66 | 24 | 账号键、用户映射、权限和停用账号 |
| action | 59 | 22 | 动态类型、字段历史、通知与索引 |
| product | 48 | 30 | 可见产品、分支、产品与项目关系 |
| project | 45 | 31 | 项目类型、成员及默认执行 |
| execution | 40 | 36 | 项目上下文、筛选、看板和分页 |
| file | 36 | 8 | 上传临时 ID、文件归属、富文本图片 |
| story | 32 | 31 | 三类需求、版本与阶段 |
| task | 26 | 27 | 父子、多人与工时、事务和返回字段 |
| bug | 23 | 33 | 版本、缺陷状态、任务、测试与通知 |

建议每次围绕一个可验证的行为推进。

1. **用测试记录现有行为**，覆盖入口、参数、角色、数据范围、返回值及副作用。先补一条成功和一条失败用例，跨模块方法再补调用方测试。
2. **先验证独立计算**，例如 [taskTao::computeTaskProgress()](module/task/tao.php)。按[已有用例](module/task/test/tao/computetaskprogress.php)，已消耗和剩余都为零时返回 0，已消耗 15、剩余 1 时返回 94。重构时保留原方法签名和舍入顺序。
3. **分别验证读写路径**，列表调整先核对普通查询与搜索的一致性。写入调整单独处理事务、历史、通知与 Hook，避免同一次改动又切换 UI 或改变接口返回。
4. **公共层改动放在业务行为稳定后进行**，补查动态入口、扩展覆盖、全新安装与升级，以及打包后行为。

可用 `rg` 反查现有调用。查其他模块时替换示例中的 `task` 和方法名。

```sh
# 找方法定义、直调、动态加载和跨模块转发
rg -n 'function (create|afterCreate|buildTaskForCreate)\(' module/task
rg -n -g '*.php' -g '!**/test/**' -- "loadModel\\('task'\\)|->task->create\\(|fetch\\('task', 'create'" module api extension

# 找路由、权限、页面字段、表常量与测试
rg -n 'task/create|task\.create|/tasks|resource->task->create' config module/group/lang/resource.php module/task/ui
rg -n 'TABLE_TASK(SPEC|TEAM)?\b' module/task config/zentaopms.php
rg --files module/task/test | rg 'create|fetchexecutiontasks|computetaskprogress'
```

## 9. 模块索引

按主要用途将 [module/](module/) 下每个目录归入一组，点击目录名可打开源码。分组用于查找代码，实际菜单和功能可见性还取决于版本、界面、权限与部署配置。

| 业务范围 | 目录 | 主要用途 |
| --- | --- | --- |
| 个人工作与导航 | [index](module/index/)、[my](module/my/)、[block](module/block/)、[todo](module/todo/)、[weekly](module/weekly/)、[tutorial](module/tutorial/)、[score](module/score/)、[mark](module/mark/) | 首页、工作台、区块、待办、周报、引导、积分和标记 |
| 产品与计划 | [product](module/product/)、[branch](module/branch/)、[productplan](module/productplan/)、[tree](module/tree/)、[release](module/release/) | 产品、分支、模块树、产品计划与发布 |
| 需求与设计 | [epic](module/epic/)、[requirement](module/requirement/)、[story](module/story/)、[design](module/design/) | 业务需求、用户需求、研发需求及设计 |
| 项目集与项目 | [program](module/program/)、[project](module/project/)、[programplan](module/programplan/)、[stage](module/stage/)、[stakeholder](module/stakeholder/)、[personnel](module/personnel/)、[workestimation](module/workestimation/) | 项目集、项目、阶段计划、干系人、人员访问和估算 |
| 项目内的产品操作 | [projectplan](module/projectplan/)、[projectstory](module/projectstory/)、[projectbuild](module/projectbuild/)、[projectrelease](module/projectrelease/) | 项目上下文中的计划、需求、版本和发布。注意跨模块转调 |
| 执行与交付 | [execution](module/execution/)、[task](module/task/)、[kanban](module/kanban/)、[build](module/build/) | 迭代、阶段、看板、任务流转、工时和构建版本 |
| 质量管理 | [qa](module/qa/)、[bug](module/bug/)、[testcase](module/testcase/)、[caselib](module/caselib/)、[testsuite](module/testsuite/)、[testtask](module/testtask/)、[testreport](module/testreport/) | 缺陷、用例、用例库、套件、测试单与报告 |
| 文档和数据交换 | [doc](module/doc/)、[file](module/file/)、[transfer](module/transfer/)、[convert](module/convert/) | 文档库与正文、附件、导入导出和从其他系统迁移 |
| 协作与通知 | [action](module/action/)、[message](module/message/)、[mail](module/mail/)、[webhook](module/webhook/)、[feedback](module/feedback/) | 操作动态、变更历史、消息、邮件、回调和反馈关联 |
| 组织和身份 | [company](module/company/)、[dept](module/dept/)、[user](module/user/)、[group](module/group/)、[sso](module/sso/) | 公司、部门、账号、权限分组与单点登录 |
| 仓库与评审 | [repo](module/repo/)、[repobranchrule](module/repobranchrule/)、[repobranchtype](module/repobranchtype/)、[reporeviewflow](module/reporeviewflow/)、[ppm](module/ppm/)、[gitfox](module/gitfox/)、[gitlab](module/gitlab/)、[space](module/space/) | 代码库、分支策略、评审请求与流程、托管平台和空间 |
| 构建与自动化 | [ci](module/ci/)、[pipeline](module/pipeline/)、[provider](module/provider/)、[runner](module/runner/)、[jenkins](module/jenkins/)、[codescan](module/codescan/)、[artifact](module/artifact/)、[zahost](module/zahost/)、[zanode](module/zanode/) | 流水线、服务接入、运行器、扫描、制品、宿主机与执行节点 |
| 分析与度量 | [bi](module/bi/)、[dimension](module/dimension/)、[dataview](module/dataview/)、[chart](module/chart/)、[pivot](module/pivot/)、[screen](module/screen/)、[metric](module/metric/)、[report](module/report/) | 数据源、维度、数据表、图表、透视表、大屏、度量与报表 |
| AI | [ai](module/ai/)、[aiapp](module/aiapp/)、[aitask](module/aitask/)、[zai](module/zai/) | AI 配置、应用、数字人任务和向量化 |
| 接口和扩展 | [api](module/api/)、[entry](module/entry/)、[dev](module/dev/)、[extension](module/extension/)、[editor](module/editor/) | 接口文档、应用接入、二次开发、插件和扩展编辑器 |
| 公共能力与配置 | [common](module/common/)、[search](module/search/)、[datatable](module/datatable/)、[setting](module/setting/)、[custom](module/custom/)、[holiday](module/holiday/)、[misc](module/misc/) | 公共初始化、搜索、表格列、设置、自定义与节假日 |
| 后台和运维 | [admin](module/admin/)、[system](module/system/)、[install](module/install/)、[upgrade](module/upgrade/)、[backup](module/backup/)、[cron](module/cron/)、[cache](module/cache/)、[errorlog](module/errorlog/) | 管理入口、系统配置、安装升级、备份、计划任务、缓存与日志 |
