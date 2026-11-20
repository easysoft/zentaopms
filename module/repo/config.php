<?php
global $lang, $app;
$app->loadLang('deploy');
$app->loadLang('system');
$app->loadLang('codescan');

$config->repo->notSetMenuVars = array('maintain', 'create', 'createrepo', 'edit', 'import', 'group');

$config->repo->groupPrivs = array();
$config->repo->groupPrivs['import'] = 'create';

$config->repo->program = new stdclass();
$config->repo->program->suffix['c']    = "cpp";
$config->repo->program->suffix['cpp']  = "cpp";
$config->repo->program->suffix['asp']  = "asp";
$config->repo->program->suffix['php']  = "php";
$config->repo->program->suffix['cs']   =  "cs";
$config->repo->program->suffix['sh']   = "bash";
$config->repo->program->suffix['jsp']  = "java";
$config->repo->program->suffix['lua']  = "lua";
$config->repo->program->suffix['sql']  = "sql";
$config->repo->program->suffix['js']   = "javascript";
$config->repo->program->suffix['ini']  = "ini";
$config->repo->program->suffix['conf'] = "apache";
$config->repo->program->suffix['bat']  = "dos";
$config->repo->program->suffix['py']   = "python";
$config->repo->program->suffix['rb']   = "ruby";
$config->repo->program->suffix['as']   = "actionscript";
$config->repo->program->suffix['html'] = "xml";
$config->repo->program->suffix['xml']  = "xml";
$config->repo->program->suffix['htm']  = "xml";
$config->repo->program->suffix['pl']   = "perl";

$config->repo->cacheTime   = 10;
$config->repo->syncTime    = 10;
$config->repo->batchNum    = 100;
$config->repo->svnBatchNum = 10;
$config->repo->images      = '|png|gif|jpg|ico|jpeg|bmp|';
$config->repo->binary      = '|pdf|';
$config->repo->synced      = '';
$config->repo->notSyncSCM  = array('Gitlab', 'GitFox');

$config->repo->repoSyncLog = new stdclass();
$config->repo->repoSyncLog->one            = '1';
$config->repo->repoSyncLog->done           = array('done', '完成', 'git/attributes');
$config->repo->repoSyncLog->total          = array('Total', '总数');
$config->repo->repoSyncLog->fatal          = array('fatal', '致命');
$config->repo->repoSyncLog->error          = array('error', '错误');
$config->repo->repoSyncLog->failed         = array('failed', '失败');
$config->repo->repoSyncLog->finish         = 'finish';
$config->repo->repoSyncLog->emptyRepo      = array('empty repository', '空仓库');
$config->repo->repoSyncLog->finishCount    = array('Counting objects: 100%');
$config->repo->repoSyncLog->logFilePrefix  = '/repo/clone.progress.';
$config->repo->repoSyncLog->finishCompress = array('Compressing objects: 100%');

$config->repo->editor = new stdclass();
$config->repo->editor->create                   = array('id' => 'desc', 'tools' => 'simpleTools');
$config->repo->editor->edit                     = array('id' => 'desc', 'tools' => 'simpleTools');
$config->repo->editor->view                     = array('id' => 'commentText', 'tools' => 'simpleTools');
$config->repo->editor->diff                     = array('id' => 'commentText', 'tools' => 'simpleTools');
$config->repo->editor->ajaxgeteditorcontent     = array('id' => 'commentText', 'tools' => 'simpleTools');
$config->repo->editor->ajaxgetdiffeditorcontent = array('id' => 'commentText', 'tools' => 'simpleTools');

$config->repo->switcherModuleList = array('repo', 'job', 'compile', 'ppm');
$config->repo->switcherMethodList = array('browse', 'review', 'view', 'diff', 'log', 'revision', 'blame');

$config->repo->create = new stdclass();
$config->repo->create->requiredFields = 'space,product,SCM,name,encoding';

$config->repo->createRepo = new stdclass();
$config->repo->createRepo->requiredFields = 'space,product,name';

$config->repo->edit = new stdclass();
$config->repo->edit->requiredFields = 'space,product,name';

$config->repo->svn = new stdclass();
$config->repo->svn->requiredFields = 'account,password';

$config->repo->gitlab = new stdclass;
$config->repo->gitlab->perPage = 300;
$config->repo->gitlab->apiPath = "%s/api/v4/projects/%s/repository/";

$config->repo->gitea = new stdclass;
$config->repo->gitea->apiPath = "%s/api/v1/repos/%s/";

$config->repo->gitfox = new stdclass;
$config->repo->gitfox->apiPath = "%s/api/v2/repos/%s/";

$config->repo->gitServiceList     = array('gitlab', 'gitea', 'gogs', 'gitfox');
$config->repo->gitServiceTypeList = array('Gitlab', 'Gitea', 'Gogs', 'GitFox');
$config->repo->gitTypeList        = array('Gitlab', 'Gitea', 'Gogs', 'Git', 'GitFox');

$config->repo->rules['module']['task']     = 'Task';
$config->repo->rules['module']['bug']      = 'Bug';
$config->repo->rules['module']['story']    = 'Story';
$config->repo->rules['task']['start']      = 'Start';
$config->repo->rules['task']['finish']     = 'Finish';
$config->repo->rules['task']['logEfforts'] = 'Effort';
$config->repo->rules['task']['consumed']   = 'Cost';
$config->repo->rules['task']['left']       = 'Left';
$config->repo->rules['bug']['resolve']     = 'Fix';
$config->repo->rules['id']['mark']         = '#';
$config->repo->rules['id']['split']        = ',';
$config->repo->rules['mark']['consumed']   = ':';
$config->repo->rules['mark']['left']       = ':';
$config->repo->rules['unit']['consumed']   = 'h';
$config->repo->rules['unit']['left']       = 'h';

$config->repo->fileExt["abap"]             = array('.abap');
$config->repo->fileExt["apex"]             = array('.cls');
$config->repo->fileExt["azcli"]            = array('.azcli');
$config->repo->fileExt["bat"]              = array('.bat', '.cmd');
$config->repo->fileExt["c"]                = array('.c', '.h');
$config->repo->fileExt["cameligo"]         = array('.mligo');
$config->repo->fileExt["clojure"]          = array('.clj', '.cljs', '.cljc', '.edn');
$config->repo->fileExt["coffeescript"]     = array('.coffee');
$config->repo->fileExt["cpp"]              = array('.cpp', '.cc', '.cxx', '.hpp', '.hh', '.hxx');
$config->repo->fileExt["csharp"]           = array('.cs', '.csx', '.cake');
$config->repo->fileExt["css"]              = array('.css');
$config->repo->fileExt["dart"]             = array('.dart');
$config->repo->fileExt["dockerfile"]       = array('.dockerfile');
$config->repo->fileExt["ecl"]              = array('.ecl');
$config->repo->fileExt["fsharp"]           = array('.fs', '.fsi', '.ml', '.mli', '.fsx', '.fsscript');
$config->repo->fileExt["go"]               = array('.go');
$config->repo->fileExt["graphql"]          = array('.graphql', '.gql');
$config->repo->fileExt["handlebars"]       = array('.handlebars', '.hbs');
$config->repo->fileExt["hcl"]              = array('.tf', '.tfvars', '.hcl');
$config->repo->fileExt["html"]             = array('.html', '.htm', '.shtml', '.xhtml', '.mdoc', '.jsp', '.asp', '.aspx', '.jshtm');
$config->repo->fileExt["ini"]              = array('.ini', '.properties', '.gitconfig');
$config->repo->fileExt["java"]             = array('.java', '.jav');
$config->repo->fileExt["javascript"]       = array('.js', '.es6', '.jsx', '.mjs');
$config->repo->fileExt["julia"]            = array('.jl');
$config->repo->fileExt["kotlin"]           = array('.kt');
$config->repo->fileExt["less"]             = array('.less');
$config->repo->fileExt["lexon"]            = array('.lex');
$config->repo->fileExt["lua"]              = array('.lua');
$config->repo->fileExt["m3"]               = array('.m3', '.i3', '.mg', '.ig');
$config->repo->fileExt["markdown"]         = array('.md', '.markdown', '.mdown', '.mkdn', '.mkd', '.mdwn', '.mdtxt', '.mdtext');
$config->repo->fileExt["mips"]             = array('.s');
$config->repo->fileExt["msdax"]            = array('.dax', '.msdax');
$config->repo->fileExt["objective-c"]      = array('.m');
$config->repo->fileExt["pascal"]           = array('.pas', '.p', '.pp');
$config->repo->fileExt["pascaligo"]        = array('.ligo');
$config->repo->fileExt["perl"]             = array('.pl');
$config->repo->fileExt["php"]              = array('.php', '.php4', '.php5', '.phtml', '.ctp');
$config->repo->fileExt["postiats"]         = array('.dats', '.sats', '.hats');
$config->repo->fileExt["powerquery"]       = array('.pq', '.pqm');
$config->repo->fileExt["powershell"]       = array('.ps1', '.psm1', '.psd1');
$config->repo->fileExt["pug"]              = array('.jade', '.pug');
$config->repo->fileExt["python"]           = array('.py', '.rpy', '.pyw', '.cpy', '.gyp', '.gypi');
$config->repo->fileExt["r"]                = array('.r', '.rhistory', '.rmd', '.rprofile', '.rt');
$config->repo->fileExt["razor"]            = array('.cshtml');
$config->repo->fileExt["redis"]            = array('.redis');
$config->repo->fileExt["restructuredtext"] = array('.rst');
$config->repo->fileExt["ruby"]             = array('.rb', '.rbx', '.rjs', '.gemspec', '.pp');
$config->repo->fileExt["rust"]             = array('.rs', '.rlib');
$config->repo->fileExt["sb"]               = array('.sb');
$config->repo->fileExt["scala"]            = array('.scala', '.sc', '.sbt');
$config->repo->fileExt["scheme"]           = array('.scm', '.ss', '.sch', '.rkt');
$config->repo->fileExt["scss"]             = array('.scss');
$config->repo->fileExt["shell"]            = array('.sh', '.bash');
$config->repo->fileExt["sophia"]           = array('.aes');
$config->repo->fileExt["sol"]              = array('.sol');
$config->repo->fileExt["sql"]              = array('.sql');
$config->repo->fileExt["st"]               = array('.st', '.iecst', '.iecplc', '.lc3lib');
$config->repo->fileExt["swift"]            = array('.swift');
$config->repo->fileExt["systemverilog"]    = array('.sv', '.svh');
$config->repo->fileExt["tcl"]              = array('.tcl');
$config->repo->fileExt["twig"]             = array('.twig');
$config->repo->fileExt["typescript"]       = array('.ts', '.tsx');
$config->repo->fileExt["vb"]               = array('.vb');
$config->repo->fileExt["verilog"]          = array('.v', '.vh');
$config->repo->fileExt["xml"]              = array('.xml', '.dtd', '.ascx', '.csproj', '.config', '.wxi', '.wxl', '.wxs', '.xaml', '.svg', '.svgz', '.opf', '.xsl');
$config->repo->fileExt["yaml"]             = array('.yaml', '.yml');

$config->repo->search['module'] = 'repo';
$config->repo->search['fields']['name']    = $lang->repo->name;
$config->repo->search['fields']['product'] = $lang->repo->product;

$config->repo->search['params']['name']    = array('operator' => 'include', 'control' => 'input', 'values' => '');
$config->repo->search['params']['product'] = array('operator' => 'include', 'control' => 'select', 'values' => '');

$config->repo->searchCommits['module'] = 'repoCommits';
$config->repo->searchCommits['fields']['commit']    = $lang->repo->revisionA;
$config->repo->searchCommits['fields']['date']      = $lang->repo->time;
$config->repo->searchCommits['fields']['committer'] = $lang->repo->committer;

$config->repo->searchCommits['params']['commit']    = array('operator' => 'include', 'control' => 'input', 'values' => '');
$config->repo->searchCommits['params']['date']      = array('operator' => '=',       'control' => 'date',  'values' => '');
$config->repo->searchCommits['params']['committer'] = array('operator' => 'include', 'control' => 'select', 'values' => 'users');

/* Search config. */
$config->repo->system = new stdClass();
$config->repo->system->search['module']                 = 'systemSearch';
$config->repo->system->search['fields']['id']           = $lang->idAB;
$config->repo->system->search['fields']['name']         = $lang->repo->system->name;
$config->repo->system->search['fields']['product']      = $lang->repo->system->product;
$config->repo->system->search['fields']['status']       = $lang->repo->system->status;

$config->repo->system->search['params']['id']            = array('operator' => '=',       'control' => 'input',  'values' => '');
$config->repo->system->search['params']['name']          = array('operator' => 'include', 'control' => 'input',  'values' => '');
$config->repo->system->search['params']['product']       = array('operator' => '=',       'control' => 'select', 'values' => array());
$config->repo->system->search['params']['status']        = array('operator' => '=',       'control' => 'select', 'values' => $lang->system->statusList);

$config->repo->issue = new stdclass();
$config->repo->issue->typeList     = $lang->codescan->typeList;
$config->repo->issue->severityList = $lang->codescan->severityList;
