#!/usr/bin/env php
<?php

/**

title=测试 buildZen::unlinkOldBranch();
timeout=0
cid=166177

- 执行buildTest模块的unlinkOldBranchTest方法，参数是$changes
 - 属性stories @,2,4
 - 属性bugs @,2,4
- 执行buildTest模块的unlinkOldBranchTest方法，参数是$changes
 - 属性stories @,2,3,4
 - 属性bugs @,2,3,4
- 执行buildTest模块的unlinkOldBranchTest方法，参数是$changes
 - 属性stories @1,2,3,4
 - 属性bugs @1,2,3,4
- 执行buildTest模块的unlinkOldBranchTest方法，参数是$changes
 - 属性stories @1,2,3,4
 - 属性bugs @1,2,3,4

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

$build = zenData('build');
$build->id->range('1-4');
$build->project->range('1');
$build->execution->range('0');
$build->product->range('1');
$build->branch->range('2,2,2,2,3');
$build->stories->range('`1,2,3,4`{4}');
$build->bugs->range('`1,2,3,4`{4}');
$build->builds->range('[]');
$build->name->range('Build{4}');
$build->deleted->range('0');
$build->gen(4);

$story = zenData('story');
$story->id->range('1-4');
$story->product->range('1');
$story->branch->range('1,2,3,0');
$story->title->range('Story{4}');
$story->version->range('1-4');
$story->gen(4);

$storySpec = zenData('storyspec');
$storySpec->story->range('1-4');
$storySpec->version->range('1-4');
$storySpec->gen(4);

$bug = zenData('bug');
$bug->id->range('1-4');
$bug->product->range('1');
$bug->branch->range('1,2,3,0');
$bug->title->range('Bug{4}');
$bug->gen(4);

zenData('action')->gen(0);
zenData('relation')->gen(0);
zenData('user')->gen(1);
su('admin');

$buildTest = new buildZenTest();

$changes = array(1 => array(
    array('field' => 'name', 'old' => 'Build1', 'new' => 'Build1-Edited'),
    array('field' => 'branch', 'old' => '1', 'new' => '2')
));
r($buildTest->unlinkOldBranchTest($changes)) && p('stories|bugs', '|') && e(',2,4|,2,4');

$changes = array(2 => array(
    array('field' => 'branch', 'old' => '1', 'new' => '2,3')
));
r($buildTest->unlinkOldBranchTest($changes)) && p('stories|bugs', '|') && e(',2,3,4|,2,3,4');

$changes = array(3 => array(
    array('field' => 'name', 'old' => 'Build3', 'new' => 'Build3-Edited')
));
r($buildTest->unlinkOldBranchTest($changes)) && p('stories|bugs', '|') && e('1,2,3,4|1,2,3,4');

$changes = array(4 => array(
    array('field' => 'branch', 'old' => '0', 'new' => '2')
));
r($buildTest->unlinkOldBranchTest($changes)) && p('stories|bugs', '|') && e('1,2,3,4|1,2,3,4');
