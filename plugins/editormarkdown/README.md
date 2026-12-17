# 禅道编辑器 Markdown 与 Mermaid 插件

`editormarkdown` 1.0.0 面向禅道开源版 22.7。在需求的描述、验收标准和其他使用 Zin `editor` 的字段中，每个字段都能独立选择富文本或 Markdown。新字段默认使用富文本。切换到 Markdown 后可插入 Mermaid 代码块、预览和继续编辑。详情页、只读字段和动态加载的预览都会绘制图表。语法错误时保留原代码。

## 安装

未使用旧版补丁的 22.7 站点可以直接从第 1 步开始。已部署 `f18d2a50b47` 的站点请先完成下节迁移，避免两套编辑器逻辑同时运行。

1. 从项目根目录运行以下命令。构建需要 PHP CLI 和 Zip 扩展。生成的 `release/editormarkdown.zip` 位于仓库已有的构建产物忽略目录，可随时重建。

   ```sh
   php plugins/editormarkdown/build.php
   php plugins/editormarkdown/test.php
   ```

2. 登录禅道后台，进入「插件」的「本地安装」，上传 `editormarkdown.zip`，按提示完成安全验证、权限检查和安装。若提示目录不可写，只为运行禅道的服务账户授权安装器列出的必要路径。遇到文件冲突先检查旧插件，避免强制覆盖。
3. 强制刷新浏览器，打开新建需求，确认描述和验收标准均有切换按钮。若站点开启了服务端缓存，按站点的部署方式刷新缓存。

### macOS 测试站的目录权限

在本机 Apache 使用 `_www`、站点根目录为 `/Library/WebServer/Documents`，且下面两个目录均由 `root:wheel` 所有、权限为 `755` 时，禅道无法写入插件。站点管理员可在安装前临时授予服务组写权限。命令只作用于这两个目录，不递归修改已有文件。

```sh
ext=/Library/WebServer/Documents/extension
sudo chgrp _www "$ext" "$ext/custom" &&
sudo chmod g+w "$ext" "$ext/custom"
```

在后台完成本地安装后，或中止安装时，恢复这两个目录原来的权限和所属组。

```sh
ext=/Library/WebServer/Documents/extension
sudo chmod g-w "$ext" "$ext/custom" &&
sudo chgrp wheel "$ext" "$ext/custom"
```

## 已部署旧分支的测试站

在项目根目录运行下列命令。参数是包含 `config`、`lib`、`module` 和 `www` 的站点根目录。

```sh
bash plugins/editormarkdown/prepare-migration.sh /Library/WebServer/Documents
```

脚本只读站点，逐项比对原版 `394a2c0932f` 和旧分支 `f18d2a50b47` 涉及的 13 个文件。完整回退会恢复 12 个原版文件并移除旧版新增的 `lib/zin/wg/editor/js/markdown.js`。站点的 `config/my.php`、附件和数据库不在补丁范围内。

| 检查结果 | 操作 |
| --- | --- |
| 13 项均已恢复 | 直接安装插件，不再应用旧补丁。脚本不会生成新的备份或补丁。 |
| 仍有待恢复的文件 | 将本次备份保存到安全位置。暂停写入，由有权限的管理员执行脚本最新打印的命令，再运行同一脚本确认 13 项均已恢复。安装插件后恢复写入。 |
| 文件有其他改动、缺失、不可读、为符号链接，或站点位于 Git 工作树中 | 脚本会停止。先核对具体文件和部署方式，保留站点的独立修改。 |

如果上次执行因权限问题中断，或再次应用旧补丁时报 `config/config.php:175`，请重新运行上面的脚本。它会跳过已恢复的文件和已经移除的旧版 `markdown.js`，只为待恢复文件生成新的 `before.tar.gz` 和 `restore-22.7.patch`，并用 `git apply --check` 预检。

请保留首次迁移的完整备份。每次重试的备份只覆盖当次待恢复的文件。业务数据需要单独备份。如需退回旧版功能，请先从后台卸载插件，确认站点仍为同一版本且这些文件没有其他修改，再将首次完整备份解压到站点根目录并刷新缓存。

## 插件接入方式

禅道支持在 `extension/custom` 下添加模型钩子、语言、配置和页面脚本。本插件按当前仓库安装器的目录规则打包。ZIP 顶层为插件代号，`doc/zh-cn.yaml` 和 `doc/en.yaml` 声明兼容版本，12 个运行文件全部位于 `extension/custom` 下。插件没有数据库脚本，安装和卸载由禅道的插件管理器记录。

| 位置（相对于 extension/custom） | 作用 |
| --- | --- |
| `common/ext/model/hook/sendheader.editormarkdown.php` | 请求进入业务控制器前加载插件。钩子代码会合并到缓存中的公共模型，使用站点的扩展根目录定位插件。 |
| `common/ext/editormarkdown/boot.php` | 通过现有的过滤接口为 HTMLPurifier 登记源码属性。为 Zin 页面加入图表脚本，在页面首次构建编辑器时加载编辑脚本和样式。 |
| `common/ext/config`、`common/ext/lang` | 补充关闭 HTMLPurifier 时所需的标签，提供简中、繁中、英文、法文和德文界面。 |
| `story/ext/js/create/editormarkdown.ui.js` | 更新需求描述和验收标准的临时值，配合父需求切换。 |

- 表单沿用 ZenEditor 的原字段。Markdown 保存为经过过滤的 HTML，UTF-8 源文以 Base64 存入外层 `div` 的 `data-zt-markdown` 属性。可以继续编辑旧分支保存的记录。原生 Markdown 文档仍提交纯文本。
- 使用禅道已有的 Marked、Turndown 和 Mermaid，按需加载。Mermaid 采用严格模式，以图片展示 SVG，表单提交代码块。富文本独有的样式在转换并编辑 Markdown 后可能无法还原。
- 未使用该 Zin 组件的独立块编辑器不在扩展范围内。停用或卸载后，已保存的 HTML 仍可阅读，图表显示为代码。此时用原生编辑器重存可能移除源码属性，需要保留源码的记录请在重新启用插件后再编辑。

## 验证与升级

运行 `bash plugins/editormarkdown/test-migration.sh` 可在临时目录验证完整回退、中断后重试、重复执行以及对自定义修改、缺失文件和符号链接的保护。测试不访问实际站点。

1. `test.php` 在隔离临时站点使用仓库中的解压、配置解析、安装复制、模型合并、Zin 渲染、过滤和卸载逻辑。它用内存记录代替插件数据库记录，不登录实际站点。
2. 运行 `php test/zin/editor.php > /tmp/zentao-editor.html`，在浏览器打开生成的页面，检查结果为 `PASS`。测试页使用本地源码和站点自带的前端库。
3. 在测试站的用户需求中，一栏输入下面的示例，另一栏保留富文本。核对保存、详情、再次编辑、只改标题重存、模板和父需求联动。再核对任务、缺陷、评论和弹窗中的共用字段。

   ````markdown
   ## 验收
   **通过** 后允许发布。

   ```mermaid
   flowchart LR
       A[提交] --> B{验收}
       B -->|通过| C[发布]
       B -->|退回| A
   ```
   ````

4. 升级前备份数据、源码和插件包，在测试站先验证停用、重新启用和卸载。升级后检查扩展目录、插件状态和模型缓存。重点复核 `sendHeader`、Zin 资源回调、HTMLPurifier、ZenEditor 的 `coreLoaded`、`internals`、`updateInputValue`、`getHTML`、`setHTML` 及模板容器。新版试验包需同步调整两份 YAML 并重新构建，通过回归测试后再发布。扩展目录能减少升级覆盖风险，不能保证未来接口保持不变。

## 参考

[扩展机制](https://www.zentao.net/book/extension-dev/extension-summary-1322.html) · [模型钩子](https://www.zentao.net/book/extension-dev/ext-model-1334.html) · [语言和配置](https://www.zentao.net/book/extension-dev/ext-lang-config-1337.html) · [样式与脚本](https://www.zentao.net/book/extension-dev/ext-css-js-1336.html) · [打包规范](https://www.zentao.net/book/api/144.html) · [插件管理](https://www.zentao.net/book/zentaopms/988.html)
