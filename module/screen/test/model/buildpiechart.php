#!/usr/bin/env php
<?php
/**
title=测试 screenModel::buildPieChart();
timeout=0
cid=18215

- 执行$result属性key @PieCommon
- 执行$result->chartConfig属性chartKey @VPieCommon
- 执行$result->option属性type @nomal
- 执行option模块的dataset方法  @0
- 执行$result->option->dataset->dimensions @0
- 执行$result->option->dataset->dimensions
 -  @状态
 - 属性1 @id
- 执行$result->option->dataset->source
 - 第0条的状态属性 @open
 - 第0条的id属性 @2
 - 第1条的状态属性 @closed
 - 第1条的id属性 @1
*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**
 * 隔离 BI 查询的测试替身。
 */
class buildPieChartBiTestDouble
{
    /**
     * 返回固定的饼图查询结果。
     *
     * @param  string $driver
     * @param  string $sql
     * @access public
     * @return array
     */
    public function queryWithDriver($driver, $sql)
    {
        return array(
            (object)array('status' => 'open'),
            (object)array('status' => 'open'),
            (object)array('status' => 'closed')
        );
    }
}

su('admin');

$screenTest = new screenModelTest();

$component = new stdclass();
$component->option = new stdclass();

$chart = new stdclass();
$chart->settings = '';
$chart->sql      = '';

$result = $screenTest->buildPieChartTest($component, $chart);
r($result) && p('key') && e('PieCommon');
r($result->chartConfig) && p('chartKey') && e('VPieCommon');
r($result->option) && p('type') && e('nomal');

$component = new stdclass();
$component->option = new stdclass();

$chart = new stdclass();
$chart->id       = 0;
$chart->driver   = 'mysql';
$chart->settings = json_encode(array(
    'group'  => array(array('field' => 'status', 'name' => '状态')),
    'metric' => array(array('field' => 'id', 'agg' => 'count'))
));
$chart->sql = '';

$result = $screenTest->buildPieChartTest($component, $chart);
r(isset($result->option->dataset)) && p('') && e('0');

$component = new stdclass();
$component->option = new stdclass();
$component->option->dataset = new stdclass();

$chart = new stdclass();
$chart->id       = 0;
$chart->driver   = 'mysql';
$chart->settings = 'invalid json';
$chart->sql      = 'SELECT status FROM zt_task';

$result = $screenTest->buildPieChartTest($component, $chart);
r(count($result->option->dataset->dimensions)) && p('') && e('0');

$component = new stdclass();
$component->option = new stdclass();
$component->option->dataset = new stdclass();

$chart = new stdclass();
$chart->id       = 0;
$chart->driver   = 'mysql';
$chart->settings = json_encode(array(
    'group'  => array(array('field' => 'status', 'name' => '状态')),
    'metric' => array(array('field' => 'id', 'agg' => 'count'))
));
$chart->sql = 'SELECT status FROM zt_task';

$screenTest->instance->bi = new buildPieChartBiTestDouble();
$result = $screenTest->buildPieChartTest($component, $chart);
r($result->option->dataset->dimensions) && p('0,1') && e('状态,id');
r($result->option->dataset->source) && p('0:状态,id;1:状态,id') && e('open,2;closed,1');
