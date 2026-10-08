#!/usr/bin/env php
<?php

/**

title=测试 executionTao::processTeamOrderBy();
timeout=0
cid=0

- 步骤1：空排序字段，返回空 @0
- 步骤2：姓名（realname）直接使用查询别名 @realname_asc
- 步骤3：总工时（total）映射到统计别名 totalHours @totalHours_desc
- 步骤4：普通字段统一添加 t1. 前缀 @t1.role_asc
- 步骤5：join 为 MySQL 保留字，需限定表别名 @t1.join_desc
- 步骤6：无排序方向时同样添加前缀 @t1.limited
- 步骤7：多字段组合排序 @t1.days_desc,t1.hours_asc
- 步骤8：其它可排序字段统一添加前缀 @t1.account_desc

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

// 2. 用户登录（选择合适角色）
su('admin');

// 3. 创建测试实例（变量名与模块名一致）
$executionTest = new executionTaoTest();

// 4. processTeamOrderBy 为纯函数，无需准备数据，直接按用例断言
r($executionTest->processTeamOrderByTest(''))                    && p() && e('0');                         // 步骤1：空排序字段，返回空
r($executionTest->processTeamOrderByTest('realname_asc'))        && p() && e('realname_asc');              // 步骤2：姓名直接使用查询别名
r($executionTest->processTeamOrderByTest('total_desc'))          && p() && e('totalHours_desc');           // 步骤3：总工时映射到统计别名
r($executionTest->processTeamOrderByTest('role_asc'))            && p() && e('t1.role_asc');               // 步骤4：普通字段统一添加 t1. 前缀
r($executionTest->processTeamOrderByTest('join_desc'))           && p() && e('t1.join_desc');              // 步骤5：join 限定表别名
r($executionTest->processTeamOrderByTest('limited'))             && p() && e('t1.limited');                // 步骤6：无排序方向时添加前缀
r($executionTest->processTeamOrderByTest('days_desc,hours_asc')) && p() && e('t1.days_desc,t1.hours_asc'); // 步骤7：多字段组合排序
r($executionTest->processTeamOrderByTest('account_desc'))        && p() && e('t1.account_desc');           // 步骤8：其它字段统一添加前缀
