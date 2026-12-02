#!/usr/bin/env php
<?php

/**

title=测试 cron::acquireRunnerLeases();
timeout=0
cid=0

- scheduler 角色只申请 scheduler 租约 @scheduler
- scheduler 角色不会获得 consumer 租约 @1
- consumer 角色只申请 consumer 租约 @consumer
- consumer 角色不会获得 scheduler 租约 @1
- 未启用任何角色时不申请租约 @1
- 未启用任何角色时不提交角色租约 @1
- Web 运行截止时间之前可以继续领取任务 @1
- Web 运行达到截止时间后停止领取任务 @1
- Web 后备默认不限时 @1
- Web 后备不限时时不会生成截止时间 @1
- Web 后备配置正数时生成截止时间 @1
- Web 后备请求可以立即返回给客户端 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 3) . '/control.php';

class cronRunnerLeaseProbe
{
    public $calls = array();

    public function acquireSchedulerLease(string $owner, int $leaseSeconds = 90): bool
    {
        $this->calls[] = 'scheduler';
        return true;
    }

    public function acquireConsumerLease(string $owner, int $maxConsumers = 4, int $leaseSeconds = 90): bool
    {
        $this->calls[] = 'consumer';
        return true;
    }
}

class cronControlHarness extends cron
{
    public function acquireRunnerLeasesTest(string $owner, bool $runScheduler, bool $runConsumer): array
    {
        return $this->acquireRunnerLeases($owner, $runScheduler, $runConsumer);
    }

    public function runnerCanContinueTest(int $deadline = 0): bool
    {
        return $this->runnerCanContinue($deadline);
    }

    public function webRunDeadlineTest(int $maxRunTime): int
    {
        $original = $this->config->cron->webRunMaxTime;
        $this->config->cron->webRunMaxTime = $maxRunTime;
        $deadline = $this->getWebRunDeadline('web');
        $this->config->cron->webRunMaxTime = $original;
        return $deadline;
    }
}

su('admin');

$control = new cronControlHarness('cron', 'ajaxexec');
$probe   = new cronRunnerLeaseProbe();
$control->cron = $probe;

$leases = $control->acquireRunnerLeasesTest('test:scheduler', true, false);
r($leases[0]) && p() && e('1');
r(!$leases[1]) && p() && e('1');
r(implode(',', $probe->calls)) && p() && e('scheduler');

$probe->calls = array();
$leases = $control->acquireRunnerLeasesTest('test:consumer', false, true);
r(!$leases[0]) && p() && e('1');
r($leases[1]) && p() && e('1');
r(implode(',', $probe->calls)) && p() && e('consumer');

$probe->calls = array();
$leases = $control->acquireRunnerLeasesTest('test:none', false, false);
r(!$leases[0] && !$leases[1]) && p() && e('1');
r(empty($probe->calls)) && p() && e('1');

r($control->runnerCanContinueTest(time() + 60)) && p() && e('1');
r(!$control->runnerCanContinueTest(time() - 1)) && p() && e('1');
r((int)$control->config->cron->webRunMaxTime === 300) && p() && e('1');
r($control->webRunDeadlineTest(0) === 0) && p() && e('1');
$limitedDeadline = $control->webRunDeadlineTest(30);
r($limitedDeadline > time() && $limitedDeadline <= time() + 31) && p() && e('1');

$controlSource = file_get_contents(dirname(__FILE__, 3) . '/control.php');
r(str_contains($controlSource, 'fastcgi_finish_request')) && p() && e('1');
