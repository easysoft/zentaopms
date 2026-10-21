#!/usr/bin/env php
<?php
/**
 * Standalone regression tests for the keyword knowledge search adapter.
 * Run: php module/zai/test/model/searchknowledgesbykeyword.php
 * Only the existing knowledge API is stubbed; no database or network is used.
 */

class model {}
foreach(array('STORY', 'DEMAND', 'BUG', 'DOC', 'DESIGN', 'FEEDBACK') as $table) define('TABLE_' . $table, strtolower($table));
require dirname(__DIR__, 2) . '/model.php';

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

    public function loadModel($name)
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

$checks = 0;
function checkKeywordSearch(bool $condition, string $message): void
{
    global $checks;
    $checks++;
    if(!$condition) throw new RuntimeException($message);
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
checkKeywordSearch(count($zai->ai->requests) === 1 && $request['libIDs'] === array(1, 2), 'Equivalent filters must retain every library in a single search.');
checkKeywordSearch($request['keywords'] === array('发布', '回滚', '100%', 'user_name', 'C:\\logs', '0'), 'Whitespace separates keywords without rewriting literal characters or dropping zero.');
checkKeywordSearch($request['matchMode'] === 'all' && $request['recPerPage'] === 2 && $request['pageID'] === 1, 'The API receives the requested match mode and limit.');
checkKeywordSearch($request['type'] === '' && $request['objectType'] === '', 'An unrestricted library must not acquire a type restriction.');
checkKeywordSearch(array_column($result, 'id') === array(8, 3), 'Visible records remain ordered by descending knowledge ID.');
checkKeywordSearch($result[0] === array(
    'key' => 'knowledge-8', 'id' => 8, 'similarity' => null, 'content' => '完整正文 8',
    'attrs' => array('knowledgeID' => 8, 'knowledgeLib' => 2, 'knowledgeTitle' => '知识标题 8', 'knowledgeType' => 'text', 'objectType' => '')
), 'Keyword results retain the common content shape, local title, complete body and library identity.');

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
checkKeywordSearch(array_column($result, 'id') === array(20, 17, 16), 'Merge and deduplicate all type groups before limiting, including later groups.');
checkKeywordSearch(count($zai->ai->requests) === 4, 'Duplicate types do not cause duplicate searches.');
checkKeywordSearch($zai->ai->requests[0]['libIDs'] === array(1, 2) && $zai->ai->requests[0]['objectType'] === 'story', 'Matching object-type filters share only their own libraries.');
checkKeywordSearch($zai->ai->requests[1]['libIDs'] === array(1) && $zai->ai->requests[1]['objectType'] === 'doc', 'A library restricted to stories must not join the document search.');
checkKeywordSearch($zai->ai->requests[2]['libIDs'] === array(3) && $zai->ai->requests[2]['type'] === 'text', 'Text knowledge restrictions are forwarded.');
checkKeywordSearch($zai->ai->requests[3]['libIDs'] === array(3) && $zai->ai->requests[3]['type'] === 'file', 'File knowledge restrictions are forwarded.');
foreach($zai->ai->requests as $request)
{
    checkKeywordSearch($request['matchMode'] === 'any' && $request['recPerPage'] === 3, 'Every group receives the same match mode and enough records for the overall limit.');
}

$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array());
checkKeywordSearch($zai->searchKnowledgesByKeyword('无匹配', array(1 => array())) === array(), 'A valid search with no matches returns an empty list.');
checkKeywordSearch($zai->ai->requests[0]['matchMode'] === 'any', 'The default match mode is any.');

$zai = new keywordKnowledgeSearchModel();
$zai->ai->responses = array(array(keywordSearchItem(6, 1, 'object', 'story')));
$zai->searchKnowledgesByKeyword('发布', array(1 => array('attrs' => array('knowledgeType' => 'object', 'objectType' => 'story'))));
checkKeywordSearch($zai->ai->requests[0]['type'] === 'object' && $zai->ai->requests[0]['objectType'] === 'story', 'Knowledge and source type filters remain an intersection.');

/* Invalid or unsupported restrictions must never widen the requested search. */
$invalid = array(
    array('', array(1 => array())),
    array(" \t\n\u{3000}", array(1 => array())),
    array("\xC3\x28", array(1 => array())),
    array('发布', array()),
    array('发布', array(1 => array()), 'invalid'),
    array('发布', array(1 => array()), 'any', 0),
    array('发布', array(1 => array()), 'any', 101)
);
foreach(array(
    array('global' => array()),
    array(0 => array()),
    array(-1 => array()),
    array('1x' => array()),
    array(1 => null),
    array(1 => array('unknown' => 'value')),
    array(1 => array('attrs' => null)),
    array(1 => array('attrs' => 'invalid')),
    array(1 => array('attrs' => array('objectID' => 7))),
    array(1 => array('attrs' => array('objectKey' => 'story-7'))),
    array(1 => array('attrs' => array('objectType' => null))),
    array(1 => array('attrs' => array('objectType' => ''))),
    array(1 => array('attrs' => array('objectType' => ' '))),
    array(1 => array('attrs' => array('objectType' => array()))),
    array(1 => array('attrs' => array('objectType' => array('$in' => array())))),
    array(1 => array('attrs' => array('objectType' => array('$in' => array(1))))),
    array(1 => array('attrs' => array('objectType' => array('$in' => array('story', ''))))),
    array(1 => array('attrs' => array('objectType' => array('$in' => array('named' => 'story'))))),
    array(1 => array('attrs' => array('objectType' => array('$in' => array('story'), '$ne' => 'doc')))),
    array(1 => array(), 2 => array('attrs' => array('unknown' => 'value')))
) as $filters) $invalid[] = array('发布', $filters);

foreach($invalid as $index => $args)
{
    $zai = new keywordKnowledgeSearchModel();
    try
    {
        $zai->searchKnowledgesByKeyword(...$args);
        throw new LogicException("Invalid request $index was accepted.");
    }
    catch(DomainException $error)
    {
        checkKeywordSearch($zai->loads === array(), "Invalid request $index must fail before searching any library.");
    }
}

/* Later authorization failures must reject the entire result, even after enough matches. */
foreach(array(new DomainException('denied', 403), new DomainException('not found', 404), new RuntimeException('failed')) as $failure)
{
    $zai = new keywordKnowledgeSearchModel();
    $zai->ai->responses = array(array(keywordSearchItem(9, 1)), $failure);
    try
    {
        $zai->searchKnowledgesByKeyword('发布', array(1 => array(), 2 => array('attrs' => array('objectType' => 'story'))), 'any', 1);
        throw new LogicException('A partial search result escaped a later failure.');
    }
    catch(DomainException|RuntimeException $error)
    {
        checkKeywordSearch($error === $failure && count($zai->ai->requests) === 2, 'The original API failure must propagate without returning partial matches.');
    }
}

$zai = new keywordKnowledgeSearchModel();
$zai->ai = new stdClass();
try
{
    $zai->searchKnowledgesByKeyword('发布', array(1 => array()));
    throw new LogicException('An unavailable extension must not succeed.');
}
catch(RuntimeException $error)
{
    checkKeywordSearch($error->getMessage() === 'Keyword knowledge search is unavailable.', 'Editions without the knowledge API fail without calling an undefined method.');
}

echo "OK: $checks keyword knowledge search checks passed.\n";
