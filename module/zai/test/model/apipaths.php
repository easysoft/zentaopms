#!/usr/bin/env php
<?php

/**

title=测试 zaiModel 业务方法的新旧 API 路径;
timeout=0
cid=0

- Agent 和向量化入口只添加一次 v1/zai 前缀
 -  @POST /v1/zai/agents
 - 属性1 @POST /v1/zai/memories
- 单条和批量同步使用正确的新接口
 - 属性2 @POST /v1/zai/memories/memory-test/contents
 - 属性3 @POST /v1/zai/memories/memory-test/contents/batch
- 知识库增删使用正确的新接口
 - 属性4 @POST /v1/zai/memories
 - 属性5 @DELETE /v1/zai/memories/memory-test
- 内容更新、回查和删除均不重复添加版本
 - 属性6 @POST /v1/zai/memories/memory-test/contents
 - 属性7 @POST /v1/zai/memories/memory-test/contents
 - 属性8 @GET /v1/zai/memories/memory-test/contents
 - 属性9 @DELETE /v1/zai/memories/memory-test/contents/content-test
- 知识块读取与两种检索使用正确的新接口
 - 属性10 @GET /v1/zai/memories/memory-test/contents/content-test/chunks
 - 属性11 @POST /v1/zai/memories/memory-test/embeddings-search-contents
 - 属性12 @POST /v1/zai/memories/memory-test/embeddings-search-chunks
- 路径迁移后仍返回并持久化正确的对象标识
 - 属性agent @agent-test
 - 属性savedAgent @agent-test
 - 第library条的id属性 @memory-test
 - 属性update @content-test
 - 属性lookup @lookup-content
 - 属性deleteLibrary @1
 - 属性deleteItem @1
- 向量化入口保留上游的鉴权错误
 - 属性result @fail
 - 属性code @401
- 单条同步返回目标及远端内容标识
 - 属性result @success
 - 属性id @1
 - 第data条的content_id属性 @bug-content
- 单条同步实际发送对应 Bug 的 Markdown 内容 @1
- 批量同步保留请求内容与返回标识 @1
- 创建知识库保留名称、描述和附加选项 @1
- 读取知识块保留实际内容
 - 第0条的id属性 @chunk-test
 - 第0条的content属性 @Chunk body
- 内容检索保留过滤条件与阈值 @1
- 知识块检索保留参数 @1
- 旧配置下 Agent 和向量化使用 v8 前缀
 -  @POST /v8/agents
 - 属性1 @POST /v8/memories
- 旧配置下单条和批量同步使用旧接口
 - 属性2 @POST /v8/memories/memory-test/contents
 - 属性3 @POST /v8/memories/memory-test/contents/batch
- 旧配置下知识库增删使用旧接口
 - 属性4 @POST /v8/memories
 - 属性5 @DELETE /v8/memories/memory-test
- 旧配置下内容更新、回查和删除不混入 v1/zai
 - 属性6 @POST /v8/memories/memory-test/contents
 - 属性7 @POST /v8/memories/memory-test/contents
 - 属性8 @GET /v8/memories/memory-test/contents
 - 属性9 @DELETE /v8/memories/memory-test/contents/content-test
- 旧配置下知识块读取和检索兼容旧路径
 - 属性10 @GET /v8/memories/memory-test/contents/content-test/chunks
 - 属性11 @POST /v8/memories/memory-test/embeddings-search-contents
 - 属性12 @POST /v8/memories/memory-test/embeddings-search-chunks
- 旧协议继续保留业务返回值
 - 属性agent @agent-test
 - 属性savedAgent @agent-test
 - 第library条的id属性 @memory-test
 - 属性update @content-test
 - 属性lookup @lookup-content
 - 属性deleteLibrary @1
 - 属性deleteItem @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/apiserver.class.php';

zenData('config')->gen(0);
zenData('user')->gen(1);
zenData('ai_useragent')->gen(0);
zenData('bug')->gen(1);
su('admin');

$zai = (new zaiModelTest())->instance;
$server = new zaiTestAPIServer();
$originalServer = $_SERVER;
unset($_SERVER['HTTPS'], $_SERVER['HTTP_X_FORWARDED_PROTO'], $_SERVER['SERVER_PORT']);

/** Exercise the real business methods and inspect requests at the HTTP boundary. */
function exerciseZaiPaths($zai, $server, $setting): array
{
    $server->reset();
    $zai->setSetting($setting);
    $server->respond(array('agent' => array('id' => 'agent-test')));
    $results['agent'] = $zai->createUserAgent('admin', 'executor');
    $results['savedAgent'] = $zai->dao->select('agent')->from(TABLE_AI_USERAGENT)->where('account')->eq('admin')->andWhere('type')->eq('executor')->fetch('agent');

    /* A rejected creation verifies the URL without resetting the vector queue. */
    $server->respond(array('error' => 'denied'), 401);
    $results['vectorization'] = $zai->enableVectorization();

    $server->respond(array('content_id' => 'bug-content'));
    $results['sync'] = $zai->syncNextTarget('memory-test', 'bug', 1);
    $server->respond(array('ids' => array('batch-content')));
    $results['batch'] = $zai->batchSyncTargets('memory-test', array(array('key' => 'bug-1', 'content' => 'batch body')));

    $server->respond(array('id' => 'memory-test'));
    $results['library'] = $zai->createKnowledgeLib('Library', 'Description', array('type' => 'knowledge'));
    $server->respond(array());
    $results['deleteLibrary'] = $zai->deleteKnowledgeLib('memory-test');

    $server->respond(array('content_id' => 'content-test'));
    $results['update'] = $zai->updateKnowledgeItem('memory-test', 'item-key', 'Item body');
    $server->respond(array());
    $server->respond(array(array('key' => 'other-key', 'id' => 'other-content'), array('key' => 'lookup-key', 'id' => 'lookup-content')));
    $results['lookup'] = $zai->updateKnowledgeItem('memory-test', 'lookup-key', 'Lookup body');
    $server->respond(array());
    $results['deleteItem'] = $zai->deleteKnowledgeItem('memory-test', 'content-test');

    $server->respond(array(array('id' => 'chunk-test', 'content' => 'Chunk body')));
    $results['chunks'] = $zai->getKnowledgeChunks('memory-test', 'content-test');
    $server->respond(array());
    $results['search'] = $zai->searchKnowledges('find content', 'memory-test', array('objectType' => 'bug'), 5, 0.7, false);
    $server->respond(array());
    $results['searchChunks'] = $zai->searchKnowledgeChunks('find chunk', 'memory-test', array(), 3, 0.8, false);

    $requests = $server->requests();
    $results['paths'] = array_map(fn($request) => $request['method'] . ' ' . $request['uri'], $requests);
    $results['syncPayload'] = json_decode($requests[2]['body'], true);
    $results['batchPayload'] = json_decode($requests[3]['body'], true);
    $results['libraryPayload'] = json_decode($requests[4]['body'], true);
    $results['searchPayload'] = json_decode($requests[11]['body'], true);
    $results['chunkSearchPayload'] = json_decode($requests[12]['body'], true);
    return $results;
}

$new = exerciseZaiPaths($zai, $server, $server->setting());
r($new['paths']) && p('0,1') && e('POST /v1/zai/agents,POST /v1/zai/memories'); // Agent 和向量化入口只添加一次 v1/zai 前缀
r($new['paths']) && p('2,3') && e('POST /v1/zai/memories/memory-test/contents,POST /v1/zai/memories/memory-test/contents/batch'); // 单条和批量同步使用正确的新接口
r($new['paths']) && p('4,5') && e('POST /v1/zai/memories,DELETE /v1/zai/memories/memory-test'); // 知识库增删使用正确的新接口
r($new['paths']) && p('6,7,8,9') && e('POST /v1/zai/memories/memory-test/contents,POST /v1/zai/memories/memory-test/contents,GET /v1/zai/memories/memory-test/contents,DELETE /v1/zai/memories/memory-test/contents/content-test'); // 内容更新、回查和删除均不重复添加版本
r($new['paths']) && p('10,11,12') && e('GET /v1/zai/memories/memory-test/contents/content-test/chunks,POST /v1/zai/memories/memory-test/embeddings-search-contents,POST /v1/zai/memories/memory-test/embeddings-search-chunks'); // 知识块读取与两种检索使用正确的新接口
r($new) && p('agent,savedAgent;library:id;update,lookup,deleteLibrary,deleteItem') && e('agent-test,agent-test;memory-test;content-test,lookup-content,1,1'); // 路径迁移后仍返回并持久化正确的对象标识
r($new['vectorization']) && p('result,code') && e('fail,401'); // 向量化入口保留上游的鉴权错误
r($new['sync']) && p('result,id;data:content_id') && e('success,1;bug-content'); // 单条同步返回目标及远端内容标识
r($new['syncPayload'] === $new['sync']['syncedData'] && $new['syncPayload']['key'] === 'bug-1' && $new['syncPayload']['content_type'] === 'markdown') && p() && e('1'); // 单条同步实际发送对应 Bug 的 Markdown 内容
r($new['batch']['data'] === array('ids' => array('batch-content')) && $new['batchPayload'] === array('contents' => array(array('key' => 'bug-1', 'content' => 'batch body')))) && p() && e('1'); // 批量同步保留请求内容与返回标识
r($new['libraryPayload'] === array('name' => 'Library', 'description' => 'Description', 'type' => 'knowledge')) && p() && e('1'); // 创建知识库保留名称、描述和附加选项
r($new['chunks']) && p('0:id,content') && e('chunk-test,Chunk body'); // 读取知识块保留实际内容
r($new['searchPayload'] === array('query' => 'find content', 'limit' => 5, 'min_similarity' => 0.7, 'content_filter' => array('objectType' => 'bug'))) && p() && e('1'); // 内容检索保留过滤条件与阈值
r($new['chunkSearchPayload'] === array('query' => 'find chunk', 'limit' => 3, 'min_similarity' => 0.8, 'content_filter' => array())) && p() && e('1'); // 知识块检索保留参数

$legacy = exerciseZaiPaths($zai, $server, $server->setting(true));
r($legacy['paths']) && p('0,1') && e('POST /v8/agents,POST /v8/memories'); // 旧配置下 Agent 和向量化使用 v8 前缀
r($legacy['paths']) && p('2,3') && e('POST /v8/memories/memory-test/contents,POST /v8/memories/memory-test/contents/batch'); // 旧配置下单条和批量同步使用旧接口
r($legacy['paths']) && p('4,5') && e('POST /v8/memories,DELETE /v8/memories/memory-test'); // 旧配置下知识库增删使用旧接口
r($legacy['paths']) && p('6,7,8,9') && e('POST /v8/memories/memory-test/contents,POST /v8/memories/memory-test/contents,GET /v8/memories/memory-test/contents,DELETE /v8/memories/memory-test/contents/content-test'); // 旧配置下内容更新、回查和删除不混入 v1/zai
r($legacy['paths']) && p('10,11,12') && e('GET /v8/memories/memory-test/contents/content-test/chunks,POST /v8/memories/memory-test/embeddings-search-contents,POST /v8/memories/memory-test/embeddings-search-chunks'); // 旧配置下知识块读取和检索兼容旧路径
r($legacy) && p('agent,savedAgent;library:id;update,lookup,deleteLibrary,deleteItem') && e('agent-test,agent-test;memory-test;content-test,lookup-content,1,1'); // 旧协议继续保留业务返回值

$_SERVER = $originalServer;
$server->stop();