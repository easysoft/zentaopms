#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('actionrecent')->gen(0);
zenData('action')->gen(0);
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(6);
su('admin');

/**

title=测试 codescanModel->changeIssueStatusByPPMID();
timeout=0
cid=0

- 步骤1：按合并请求更新待处理问题为已解决，并记录操作历史 @1,0,1:solved:admin:100,codescanissue:solvedscanissue
- 步骤2：重复更新已解决问题时不产生重复操作历史 @1,0,1:solved:admin:100|2:solved:admin:000,codescanissue:solvedscanissue
- 步骤3：按合并请求关闭待处理问题并记录关闭时间 @1,0,3:closed:admin:010,codescanissue:closedscanissue
- 步骤4：合并请求ID为0时返回失败 @0,0,~~,~~
- 步骤5：状态值无效时不修改问题 @0,0,4:wait::000,~~
- 步骤6：已删除问题不更新也不记录操作历史 @1,0,5:wait::000,~~
- 步骤7：人工问题忽略时记录scanissue操作历史 @1,0,6:ignore:admin:001,scanissue:ignorescanissue

*/

$codescan = new codescanModelTest();
r($codescan->changeIssueStatusByPPMIDTest(101, 'solved', '修复完成')) && p('result,error,issues,actions') && e('1,0,1:solved:admin:100|2:solved::000,codescanissue:solvedscanissue'); // 步骤1：按合并请求更新待处理问题为已解决，并记录操作历史
r($codescan->changeIssueStatusByPPMIDTest(101, 'solved', '再次更新')) && p('result,error,issues,actions') && e('1,0,1:solved:admin:000|2:solved::000,codescanissue:solvedscanissue'); // 步骤2：重复更新已解决问题时不产生重复操作历史
r($codescan->changeIssueStatusByPPMIDTest(102, 'closed', '确认关闭')) && p('result,error,issues,actions') && e('1,0,3:closed:admin:010,codescanissue:closedscanissue'); // 步骤3：按合并请求关闭待处理问题并记录关闭时间
r($codescan->changeIssueStatusByPPMIDTest(0, 'solved')) && p('result,error,issues,actions') && e('0,0,~~,~~'); // 步骤4：合并请求ID为0时返回失败
r($codescan->changeIssueStatusByPPMIDTest(105, 'fixed')) && p('result,error,issues,actions') && e('0,0,6:wait::000,~~'); // 步骤5：状态值无效时不修改问题
r($codescan->changeIssueStatusByPPMIDTest(104, 'ignore')) && p('result,error,issues,actions') && e('1,0,5:wait::000,~~'); // 步骤6：已删除问题不更新也不记录操作历史
r($codescan->changeIssueStatusByPPMIDTest(103, 'ignore', '暂不处理')) && p('result,error,issues,actions') && e('1,0,4:ignore:admin:001,scanissue:ignorescanissue'); // 步骤7：人工问题忽略时记录scanissue操作历史
