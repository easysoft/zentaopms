#!/usr/bin/env php
<?php

/**

title=测试 searchTao::getSummary();
timeout=0
cid=18329

- 步骤1：短内容有关键词 @短内容<span class='text-danger'>测试</span>
- 步骤2：短内容无关键词 @这是一个测试文档内容，用于验证摘要功能
- 步骤3：长内容按词窗口截取 @a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a <span class='text-danger'>keyword</span>  b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b
- 步骤4：长内容无关键词按字节截取 @这是一个非常长的测试文档内容，包含很多信息和详细描述。文档中没有特殊词汇需要被搜
- 步骤5：多个关键词只保留最长匹配 @pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad aa  <span class='text-danger'>bbbbbb</span>  pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

// 清空搜索字典，避免 decode 按库里的词条改写摘要。
zenData('searchdict')->gen(0);

su('admin');

$searchTest = new searchTaoTest();

$before = implode(' ', array_fill(0, 70, 'a'));
$after  = implode(' ', array_fill(0, 70, 'b'));
$pad    = implode(' ', array_fill(0, 20, 'pad'));

r($searchTest->getSummaryTest('短内容测试', '测试')) && p() && e("短内容<span class='text-danger'>测试</span>"); // 步骤1：不超过摘要长度时整段高亮
r($searchTest->getSummaryTest('这是一个测试文档内容，用于验证摘要功能', '')) && p() && e('这是一个测试文档内容，用于验证摘要功能'); // 步骤2：无关键词时返回原文
r($searchTest->getSummaryTest($before . ' keyword ' . $after, 'keyword')) && p() && e("a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a a <span class='text-danger'>keyword</span>  b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b b"); // 步骤3：超长内容按空格分词，保留关键词前后的窗口
r($searchTest->getSummaryTest('这是一个非常长的测试文档内容，包含很多信息和详细描述。文档中没有特殊词汇需要被搜索和高亮显示。这个功能对于用户快速找到相关内容非常重要，可以提高搜索效率和用户体验。整个文档的长度超过了默认的摘要长度限制，因此需要进行截取处理。', '')) && p() && e('这是一个非常长的测试文档内容，包含很多信息和详细描述。文档中没有特殊词汇需要被搜'); // 步骤4：无命中时按 summaryLength 字节截取
r($searchTest->getSummaryTest($pad . ' aa bbbbbb ' . $pad, 'aa bbbbbb')) && p() && e("pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad aa  <span class='text-danger'>bbbbbb</span>  pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad pad"); // 步骤5：多个命中时只保留更长的关键词高亮
