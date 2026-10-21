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

    public function searchKnowledgesByKeywordForAPI(array $params): array
    {
        $this->requests[] = $params;
        if(!$this->responses) throw new LogicException('Unexpected keyword search.');
        $response = array_shift($this->responses);
        if($response instanceof Throwable) throw $response;
        return array('status' => 'success', 'data' => $response);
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
