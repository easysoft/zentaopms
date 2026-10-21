#!/usr/bin/env php
<?php

/**

title=测试 zaiModel->searchKnowledgesByKeyword();
timeout=0
cid=0

- 相同过滤条件合并查询并保留所有知识库 @1
- 按空白拆分关键词并保留特殊字符及零 @1
- 转发全部匹配模式和分页限制 @1
- 无类型过滤的知识库不增加类型限制 @1
- 结果按知识编号降序排列 @1
- 结果保留完整正文标题知识库和统一字段结构 @1
- 所有分组合并去重排序后再限制总条数 @1
- 重复类型不重复发起查询 @1
- 需求分组只合并支持需求类型的知识库 @1
- 文档分组不包含只允许需求的知识库 @1
- 转发文本知识类型过滤 @1
- 转发文件知识类型过滤 @1
- 需求分组保持匹配模式和总条数限制 @1
- 文档分组保持匹配模式和总条数限制 @1
- 文本分组保持匹配模式和总条数限制 @1
- 文件分组保持匹配模式和总条数限制 @1
- 无匹配结果返回空列表 @1
- 默认采用任一关键词匹配 @1
- 知识类型与来源对象类型取交集 @1
- 空关键词在查询前拒绝 @1
- 纯空白关键词在查询前拒绝 @1
- 非法字符编码在查询前拒绝 @1
- 二十个不同关键词及两百字符边界可查询 @1
- 关键词去重后再检查数量并转发 @1
- 四字节Unicode字符按字符数计算长度 @1
- 超过二十个不同关键词在加载模型前拒绝 @1
- 超过两百字符的关键词在加载模型前拒绝 @1
- 超过两百个四字节字符的关键词拒绝 @1
- 超过两百个ASCII字符的关键词拒绝 @1
- 原始关键词字符串六十四KiB边界可查询 @1
- 超过六十四KiB的原始关键词字符串拒绝 @1
- 空知识库范围在查询前拒绝 @1
- 非法匹配模式在查询前拒绝 @1
- 零条数限制在查询前拒绝 @1
- 超出上限的条数在查询前拒绝 @1
- 全局知识库范围在查询前拒绝 @1
- 零知识库编号在查询前拒绝 @1
- 负知识库编号在查询前拒绝 @1
- 非数字知识库编号在查询前拒绝 @1
- 空过滤条件在查询前拒绝 @1
- 未知过滤字段在查询前拒绝 @1
- 空属性过滤在查询前拒绝 @1
- 非数组属性过滤在查询前拒绝 @1
- 不支持的对象编号过滤在查询前拒绝 @1
- 不支持的对象键过滤在查询前拒绝 @1
- 空对象类型在查询前拒绝 @1
- 空字符串对象类型在查询前拒绝 @1
- 空白对象类型在查询前拒绝 @1
- 空对象类型数组在查询前拒绝 @1
- 空类型集合在查询前拒绝 @1
- 非字符串类型集合在查询前拒绝 @1
- 混合有效和空类型的集合在查询前拒绝 @1
- 非列表类型集合在查询前拒绝 @1
- 多运算符类型过滤在查询前拒绝 @1
- 后续知识库过滤非法时不查询前面的知识库 @1
- 一百个知识库合并查询并保留全部范围 @1
- 超过一百个知识库在加载模型前拒绝 @1
- 类型集合二十项边界完整转发 @1
- 对象类型集合超过二十项拒绝 @1
- 知识类型集合原始项数超限时拒绝 @1
- 类型名称两百字节边界保持原值 @1
- 超长标量类型名称拒绝 @1
- 集合内超长类型名称拒绝 @1
- 一百个类型组合边界可查询 @1
- 单库笛卡尔积超过一百分组时拒绝 @1
- 跨库累计超过一百分组时整次拒绝 @1
- 相同组合跨知识库复用分组额度且不丢范围 @1
- 非数组响应拒绝 @1
- 缺失响应状态和数据拒绝 @1
- 缺失响应状态拒绝 @1
- 失败响应不转换为空结果且隐藏内部错误 @1
- 失败响应即使带数据也拒绝 @1
- 成功响应缺失数据拒绝 @1
- 空数据字段拒绝 @1
- 非数组数据字段拒绝 @1
- 非列表数据字段拒绝 @1
- 字符串知识条目返回受控异常 @1
- 空知识条目返回受控异常 @1
- 缺少知识编号拒绝 @1
- 缺少知识库编号拒绝 @1
- 缺少知识正文拒绝 @1
- 缺少知识标题拒绝 @1
- 缺少知识类型拒绝 @1
- 缺少对象类型拒绝 @1
- 知识编号必须为正整数 @1
- 知识库编号必须为正整数 @1
- 知识正文必须为字符串 @1
- 知识标题必须为字符串 @1
- 知识类型必须为字符串 @1
- 对象类型必须为字符串 @1
- 合法空标题正文和对象类型可返回 @1
- 去重覆盖不能隐藏非法条目 @1
- 总条数限制外的非法条目仍拒绝 @1
- 后续分组失败响应不返回已有部分结果 @1
- 后续分组非法条目不返回已有部分结果 @1
- 后续分组无权限时保留原异常且不返回部分结果 @1
- 后续分组不存在时保留原异常且不返回部分结果 @1
- 后续分组调用失败时保留原异常且不返回部分结果 @1
- 缺少知识库接口的版本返回明确错误 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
require_once dirname(__DIR__, 2) . '/model.php';

set_error_handler(function(int $severity, string $message, string $file, int $line)
{
    throw new ErrorException($message, 0, $severity, $file, $line);
});

class keywordKnowledgeAPI
{
    public array $requests = array();
    public array $responses = array();
    public bool $rawResponses = false;

    public function searchKnowledgesByKeywordForAPI(array $params): mixed
    {
        $this->requests[] = $params;
        if(!$this->responses) throw new LogicException('Unexpected keyword search.');
        $response = array_shift($this->responses);
        if($response instanceof Throwable) throw $response;
        return $this->rawResponses ? $response : array('status' => 'success', 'data' => $response);
    }
}

class keywordKnowledgeSearchModel extends zaiModel
{
    public object $ai;
    public array $loads = array();

    public function __construct()
    {
        $this->ai = new keywordKnowledgeAPI();
    }

    public function loadModel($name, $appName = ''): object|bool
    {
        $this->loads[] = $name;
        if($name !== 'ai') throw new LogicException('Unexpected model lookup.');
        return $this->ai;
    }

    public function callAdminAPI($path, $method = 'POST', $params = null, $postData = null, $basePath = null, $setting = null)
    {
        throw new LogicException('Keyword search must not call the vector service.');
    }
}

function rejectsKeywordSearch(array $args): bool
{
    $zai = new keywordKnowledgeSearchModel();
    try
    {
        $zai->searchKnowledgesByKeyword(...$args);
    }
    catch(DomainException $error)
    {
        return $zai->loads === array();
    }
    return false;
}

function propagatesKeywordSearchFailure(Throwable $failure): bool
{
    $zai = new keywordKnowledgeSearchModel();
    $zai->ai->responses = array(array(keywordSearchItem(9, 1)), $failure);
    try
    {
        $zai->searchKnowledgesByKeyword('发布', array(1 => array(), 2 => array('attrs' => array('objectType' => 'story'))), 'any', 1);
    }
    catch(DomainException|RuntimeException $error)
    {
        return $error === $failure && count($zai->ai->requests) === 2;
    }
    return false;
}

function keywordSearchItem(int $id, int $libID, string $type = 'text', string $objectType = ''): array
{
    return array('id' => $id, 'libID' => $libID, 'title' => '知识标题 ' . $id, 'content' => '完整正文 ' . $id, 'contentType' => 'markdown', 'type' => $type, 'objectType' => $objectType);
}

function rejectsKeywordSearchResponse(mixed $response, bool $afterValidGroup = false): bool
{
    $zai = new keywordKnowledgeSearchModel();
    $zai->ai->rawResponses = true;
    $zai->ai->responses = $afterValidGroup
        ? array(array('status' => 'success', 'data' => array(keywordSearchItem(9, 1))), $response)
        : array($response);
    $filters = $afterValidGroup ? array(1 => array(), 2 => array('attrs' => array('objectType' => 'story'))) : array(1 => array());
    try
    {
        $zai->searchKnowledgesByKeyword('发布', $filters, 'any', 1);
    }
    catch(RuntimeException $error)
    {
        return $error->getMessage() === 'Knowledge search failed.' && count($zai->ai->requests) === ($afterValidGroup ? 2 : 1);
    }
    return false;
}

function rejectsKeywordSearchField(string $field, bool $missing = false): bool
{
    $values = array(null, array(), new stdClass(), true, 1.5);
    $values = array_merge($values, in_array($field, array('id', 'libID'), true) ? array(0, -1, '1', 1.0) : array(1));
    if($missing) $values = array(null);
    foreach($values as $value)
    {
        $item = keywordSearchItem(9, 1);
        if($missing) unset($item[$field]);
        else $item[$field] = $value;
        if(!rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array($item)))) return false;
    }
    return true;
}

/* Multiple unrestricted libraries share one API call; keywords remain separate literals. */
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array(keywordSearchItem(8, 2), keywordSearchItem(3, 1)));
$result = $zai->searchKnowledgesByKeyword(" \t发布\u{3000}回滚\n100%  user_name C:\\logs 0 ", array(1 => array(), 2 => array('attrs' => array())), 'all', 2);
$request = $zai->ai->requests[0];
r(count($zai->ai->requests) === 1 && $request['libIDs'] === array(1, 2)) && p() && e('1'); // 相同过滤条件合并查询并保留所有知识库
r($request['keywords'] === array('发布', '回滚', '100%', 'user_name', 'C:\\logs', '0')) && p() && e('1'); // 按空白拆分关键词并保留特殊字符及零
r($request['matchMode'] === 'all' && $request['recPerPage'] === 2 && $request['pageID'] === 1) && p() && e('1'); // 转发全部匹配模式和分页限制
r($request['type'] === '' && $request['objectType'] === '') && p() && e('1'); // 无类型过滤的知识库不增加类型限制
r(array_column($result, 'id') === array(8, 3)) && p() && e('1'); // 结果按知识编号降序排列
$expected = array(
    'key' => 'knowledge-8', 'id' => 8, 'similarity' => null, 'content' => '完整正文 8',
    'attrs' => array('knowledgeID' => 8, 'knowledgeLib' => 2, 'knowledgeTitle' => '知识标题 8', 'knowledgeType' => 'text', 'objectType' => '')
);
r($result[0] === $expected) && p() && e('1'); // 结果保留完整正文标题知识库和统一字段结构

/* Type filters apply per library; union results must be deduplicated before the global limit. */
$zai = new keywordKnowledgeSearchModel();
$filters = array(
    1 => array('attrs' => array('objectType' => array('$in' => array('story', 'doc', 'story')))),
    2 => array('attrs' => array('objectType' => 'story')),
    3 => array('attrs' => array('knowledgeType' => array('$in' => array('text', 'file'))))
);
$zai->ai->responses = array(
    array(keywordSearchItem(14, 2, 'object', 'story'), keywordSearchItem(5, 1, 'object', 'story')),
    array(keywordSearchItem(12, 1, 'object', 'doc')),
    array(keywordSearchItem(20, 3), keywordSearchItem(17, 3)),
    array(keywordSearchItem(20, 3, 'file'), keywordSearchItem(16, 3, 'file'))
);
$result = $zai->searchKnowledgesByKeyword('发布 回滚', $filters, 'any', 3);
r(array_column($result, 'id') === array(20, 17, 16)) && p() && e('1'); // 所有分组合并去重排序后再限制总条数
r(count($zai->ai->requests) === 4) && p() && e('1'); // 重复类型不重复发起查询
r($zai->ai->requests[0]['libIDs'] === array(1, 2) && $zai->ai->requests[0]['objectType'] === 'story') && p() && e('1'); // 需求分组只合并支持需求类型的知识库
r($zai->ai->requests[1]['libIDs'] === array(1) && $zai->ai->requests[1]['objectType'] === 'doc') && p() && e('1'); // 文档分组不包含只允许需求的知识库
r($zai->ai->requests[2]['libIDs'] === array(3) && $zai->ai->requests[2]['type'] === 'text') && p() && e('1'); // 转发文本知识类型过滤
r($zai->ai->requests[3]['libIDs'] === array(3) && $zai->ai->requests[3]['type'] === 'file') && p() && e('1'); // 转发文件知识类型过滤
r($zai->ai->requests[0]['matchMode'] === 'any' && $zai->ai->requests[0]['recPerPage'] === 3) && p() && e('1'); // 需求分组保持匹配模式和总条数限制
r($zai->ai->requests[1]['matchMode'] === 'any' && $zai->ai->requests[1]['recPerPage'] === 3) && p() && e('1'); // 文档分组保持匹配模式和总条数限制
r($zai->ai->requests[2]['matchMode'] === 'any' && $zai->ai->requests[2]['recPerPage'] === 3) && p() && e('1'); // 文本分组保持匹配模式和总条数限制
r($zai->ai->requests[3]['matchMode'] === 'any' && $zai->ai->requests[3]['recPerPage'] === 3) && p() && e('1'); // 文件分组保持匹配模式和总条数限制

$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
r($zai->searchKnowledgesByKeyword('无匹配', array(1 => array())) === array()) && p() && e('1'); // 无匹配结果返回空列表
r($zai->ai->requests[0]['matchMode'] === 'any') && p() && e('1'); // 默认采用任一关键词匹配

$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array(keywordSearchItem(6, 1, 'object', 'story')));
$zai->searchKnowledgesByKeyword('发布', array(1 => array('attrs' => array('knowledgeType' => 'object', 'objectType' => 'story'))));
r($zai->ai->requests[0]['type'] === 'object' && $zai->ai->requests[0]['objectType'] === 'story') && p() && e('1'); // 知识类型与来源对象类型取交集

/* Invalid or unsupported restrictions must never widen the requested search. */
r(rejectsKeywordSearch(array('', array(1 => array())))) && p() && e('1'); // 空关键词在查询前拒绝
r(rejectsKeywordSearch(array(" \t\n\u{3000}", array(1 => array())))) && p() && e('1'); // 纯空白关键词在查询前拒绝
r(rejectsKeywordSearch(array("\xC3\x28", array(1 => array())))) && p() && e('1'); // 非法字符编码在查询前拒绝

/* Enforce the tool's keyword limits before loading any model or grouping filters. */
$twentyKeywords = array_map(fn(int $id): string => (string)$id . str_repeat('知', 198), range(1, 20));
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword(implode(' ', $twentyKeywords), array(1 => array()));
r($zai->ai->requests[0]['keywords'] === $twentyKeywords) && p() && e('1'); // 二十个不同关键词及两百字符边界可查询
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword(str_repeat('发布 ', 21) . '回滚', array(1 => array()));
r($zai->ai->requests[0]['keywords'] === array('发布', '回滚')) && p() && e('1'); // 关键词去重后再检查数量并转发
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword(str_repeat('😀', 200), array(1 => array()));
r($zai->ai->requests[0]['keywords'] === array(str_repeat('😀', 200))) && p() && e('1'); // 四字节Unicode字符按字符数计算长度
r(rejectsKeywordSearch(array(implode(' ', range(1, 21)), array(1 => array())))) && p() && e('1'); // 超过二十个不同关键词在加载模型前拒绝
r(rejectsKeywordSearch(array(str_repeat('知', 201), array(1 => array())))) && p() && e('1'); // 超过两百字符的关键词在加载模型前拒绝
r(rejectsKeywordSearch(array(str_repeat('😀', 201), array(1 => array())))) && p() && e('1'); // 超过两百个四字节字符的关键词拒绝
r(rejectsKeywordSearch(array(str_repeat('a', 201), array(1 => array())))) && p() && e('1'); // 超过两百个ASCII字符的关键词拒绝
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword(str_repeat(' ', 65535) . '0', array(1 => array()));
r($zai->ai->requests[0]['keywords'] === array('0')) && p() && e('1'); // 原始关键词字符串六十四KiB边界可查询
r(rejectsKeywordSearch(array(str_repeat(' ', 65536) . '0', array(1 => array())))) && p() && e('1'); // 超过六十四KiB的原始关键词字符串拒绝

r(rejectsKeywordSearch(array('发布', array()))) && p() && e('1'); // 空知识库范围在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array()), 'invalid'))) && p() && e('1'); // 非法匹配模式在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array()), 'any', 0))) && p() && e('1'); // 零条数限制在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array()), 'any', 101))) && p() && e('1'); // 超出上限的条数在查询前拒绝
r(rejectsKeywordSearch(array('发布', array('global' => array())))) && p() && e('1'); // 全局知识库范围在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(0 => array())))) && p() && e('1'); // 零知识库编号在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(-1 => array())))) && p() && e('1'); // 负知识库编号在查询前拒绝
r(rejectsKeywordSearch(array('发布', array('1x' => array())))) && p() && e('1'); // 非数字知识库编号在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => null)))) && p() && e('1'); // 空过滤条件在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('unknown' => 'value'))))) && p() && e('1'); // 未知过滤字段在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => null))))) && p() && e('1'); // 空属性过滤在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => 'invalid'))))) && p() && e('1'); // 非数组属性过滤在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectID' => 7)))))) && p() && e('1'); // 不支持的对象编号过滤在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectKey' => 'story-7')))))) && p() && e('1'); // 不支持的对象键过滤在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => null)))))) && p() && e('1'); // 空对象类型在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => '')))))) && p() && e('1'); // 空字符串对象类型在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => ' ')))))) && p() && e('1'); // 空白对象类型在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array())))))) && p() && e('1'); // 空对象类型数组在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array('$in' => array()))))))) && p() && e('1'); // 空类型集合在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array('$in' => array(1)))))))) && p() && e('1'); // 非字符串类型集合在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array('$in' => array('story', '')))))))) && p() && e('1'); // 混合有效和空类型的集合在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array('$in' => array('named' => 'story')))))))) && p() && e('1'); // 非列表类型集合在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array('attrs' => array('objectType' => array('$in' => array('story'), '$ne' => 'doc'))))))) && p() && e('1'); // 多运算符类型过滤在查询前拒绝
r(rejectsKeywordSearch(array('发布', array(1 => array(), 2 => array('attrs' => array('unknown' => 'value')))))) && p() && e('1'); // 后续知识库过滤非法时不查询前面的知识库

/* Bound library lists, individual filters and cross-library groups before any API call. */
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword('发布', array_fill(1, 100, array()));
r(count($zai->ai->requests) === 1 && $zai->ai->requests[0]['libIDs'] === range(1, 100)) && p() && e('1'); // 一百个知识库合并查询并保留全部范围
r(rejectsKeywordSearch(array('发布', array_fill(1, 101, array())))) && p() && e('1'); // 超过一百个知识库在加载模型前拒绝
$twentyTypes = array_map(fn(int $id): string => 'type-' . $id, range(1, 20));
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array_fill(0, 20, array());
$zai->searchKnowledgesByKeyword('发布', array(1 => array('attrs' => array('objectType' => array('$in' => $twentyTypes)))));
r(array_column($zai->ai->requests, 'objectType') === $twentyTypes) && p() && e('1'); // 类型集合二十项边界完整转发
$oversizedValues = array(1 => array('attrs' => array('objectType' => array('$in' => array_merge($twentyTypes, array('extra'))))));
r(rejectsKeywordSearch(array('发布', $oversizedValues))) && p() && e('1'); // 对象类型集合超过二十项拒绝
$oversizedValues = array(1 => array('attrs' => array('knowledgeType' => array('$in' => array_fill(0, 21, 'text')))));
r(rejectsKeywordSearch(array('发布', $oversizedValues))) && p() && e('1'); // 知识类型集合原始项数超限时拒绝
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
$zai->searchKnowledgesByKeyword('发布', array(1 => array('attrs' => array('objectType' => str_repeat('a', 200)))));
r($zai->ai->requests[0]['objectType'] === str_repeat('a', 200)) && p() && e('1'); // 类型名称两百字节边界保持原值
$oversizedValue = array(1 => array('attrs' => array('objectType' => str_repeat('a', 201))));
r(rejectsKeywordSearch(array('发布', $oversizedValue))) && p() && e('1'); // 超长标量类型名称拒绝
$oversizedValue = array(1 => array('attrs' => array('knowledgeType' => array('$in' => array(str_repeat('a', 201))))));
r(rejectsKeywordSearch(array('发布', $oversizedValue))) && p() && e('1'); // 集合内超长类型名称拒绝
$tenTypes = array_slice($twentyTypes, 0, 10);
$hundredGroups = array(1 => array('attrs' => array('knowledgeType' => array('$in' => $tenTypes), 'objectType' => array('$in' => $tenTypes))));
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array_fill(0, 100, array());
$zai->searchKnowledgesByKeyword('发布', $hundredGroups);
r(count($zai->ai->requests) === 100 && $zai->ai->requests[99]['type'] === 'type-10' && $zai->ai->requests[99]['objectType'] === 'type-10') && p() && e('1'); // 一百个类型组合边界可查询
$oversizedGroups = $hundredGroups;
$oversizedGroups[1]['attrs']['objectType']['$in'][] = 'extra';
r(rejectsKeywordSearch(array('发布', $oversizedGroups))) && p() && e('1'); // 单库笛卡尔积超过一百分组时拒绝
$oversizedGroups = $hundredGroups + array(2 => array('attrs' => array('objectType' => 'story')));
r(rejectsKeywordSearch(array('发布', $oversizedGroups))) && p() && e('1'); // 跨库累计超过一百分组时整次拒绝
$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array_fill(0, 100, array());
$zai->searchKnowledgesByKeyword('发布', $hundredGroups + array(2 => $hundredGroups[1]));
$groupLibraries = array_column($zai->ai->requests, 'libIDs');
r(count($zai->ai->requests) === 100 && $groupLibraries === array_fill(0, 100, array(1, 2))) && p() && e('1'); // 相同组合跨知识库复用分组额度且不丢范围

/* Invalid responses fail explicitly, including rows that deduplication or limits would hide. */
r(rejectsKeywordSearchResponse(null)) && p() && e('1'); // 非数组响应拒绝
r(rejectsKeywordSearchResponse(array())) && p() && e('1'); // 缺失响应状态和数据拒绝
r(rejectsKeywordSearchResponse(array('data' => array()))) && p() && e('1'); // 缺失响应状态拒绝
r(rejectsKeywordSearchResponse(array('status' => 'fail', 'message' => 'private error'))) && p() && e('1'); // 失败响应不转换为空结果且隐藏内部错误
r(rejectsKeywordSearchResponse(array('status' => 'fail', 'data' => array(keywordSearchItem(9, 1))))) && p() && e('1'); // 失败响应即使带数据也拒绝
r(rejectsKeywordSearchResponse(array('status' => 'success'))) && p() && e('1'); // 成功响应缺失数据拒绝
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => null))) && p() && e('1'); // 空数据字段拒绝
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => 'invalid'))) && p() && e('1'); // 非数组数据字段拒绝
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array(9 => keywordSearchItem(9, 1))))) && p() && e('1'); // 非列表数据字段拒绝
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array('invalid')))) && p() && e('1'); // 字符串知识条目返回受控异常
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array(null)))) && p() && e('1'); // 空知识条目返回受控异常
r(rejectsKeywordSearchField('id', true)) && p() && e('1'); // 缺少知识编号拒绝
r(rejectsKeywordSearchField('libID', true)) && p() && e('1'); // 缺少知识库编号拒绝
r(rejectsKeywordSearchField('content', true)) && p() && e('1'); // 缺少知识正文拒绝
r(rejectsKeywordSearchField('title', true)) && p() && e('1'); // 缺少知识标题拒绝
r(rejectsKeywordSearchField('type', true)) && p() && e('1'); // 缺少知识类型拒绝
r(rejectsKeywordSearchField('objectType', true)) && p() && e('1'); // 缺少对象类型拒绝
r(rejectsKeywordSearchField('id')) && p() && e('1'); // 知识编号必须为正整数
r(rejectsKeywordSearchField('libID')) && p() && e('1'); // 知识库编号必须为正整数
r(rejectsKeywordSearchField('content')) && p() && e('1'); // 知识正文必须为字符串
r(rejectsKeywordSearchField('title')) && p() && e('1'); // 知识标题必须为字符串
r(rejectsKeywordSearchField('type')) && p() && e('1'); // 知识类型必须为字符串
r(rejectsKeywordSearchField('objectType')) && p() && e('1'); // 对象类型必须为字符串
$zai = new keywordKnowledgeSearchModel();
$emptyItem = array_replace(keywordSearchItem(9, 1), array('title' => '', 'content' => ''));
$zai->ai->responses = array(array($emptyItem));
$result = $zai->searchKnowledgesByKeyword('发布', array(1 => array()));
r($result[0]['content'] === '' && $result[0]['attrs']['knowledgeTitle'] === '' && $result[0]['attrs']['objectType'] === '') && p() && e('1'); // 合法空标题正文和对象类型可返回
$invalidDuplicate = array_replace(keywordSearchItem(9, 1), array('title' => array()));
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array($invalidDuplicate, keywordSearchItem(9, 1))))) && p() && e('1'); // 去重覆盖不能隐藏非法条目
$invalidLastItem = array_replace(keywordSearchItem(1, 1), array('title' => null));
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array(keywordSearchItem(9, 1), $invalidLastItem)))) && p() && e('1'); // 总条数限制外的非法条目仍拒绝
r(rejectsKeywordSearchResponse(array('status' => 'fail'), true)) && p() && e('1'); // 后续分组失败响应不返回已有部分结果
r(rejectsKeywordSearchResponse(array('status' => 'success', 'data' => array($invalidDuplicate)), true)) && p() && e('1'); // 后续分组非法条目不返回已有部分结果

/* Later authorization failures must reject the entire result, even after enough matches. */
r(propagatesKeywordSearchFailure(new DomainException('denied', 403))) && p() && e('1'); // 后续分组无权限时保留原异常且不返回部分结果
r(propagatesKeywordSearchFailure(new DomainException('not found', 404))) && p() && e('1'); // 后续分组不存在时保留原异常且不返回部分结果
r(propagatesKeywordSearchFailure(new RuntimeException('failed'))) && p() && e('1'); // 后续分组调用失败时保留原异常且不返回部分结果

$zai = new keywordKnowledgeSearchModel();
$zai->ai = new stdClass();
$unavailable = false;
try
{
    $zai->searchKnowledgesByKeyword('发布', array(1 => array()));
}
catch(RuntimeException $error)
{
    $unavailable = $error->getMessage() === 'Keyword knowledge search is unavailable.';
}
r($unavailable) && p() && e('1'); // 缺少知识库接口的版本返回明确错误

restore_error_handler();
