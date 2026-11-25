<?php
/**
 * 内置图表 DuckDB SQL 特例。
 *
 * 大多数内置 SQL 可以由 olapCompiler 生成；这里仅保存需要人工调整语义的 SQL。
 */
$config->bi->duckdbSqlOverrides = array(
    'chart:macro_useZentao' => <<<'SQL'
SELECT
  CASE WHEN years > 0
    THEN CONCAT(CAST(years AS BIGINT), '年', CAST(days AS BIGINT), '天')
    ELSE CONCAT(CAST(days AS BIGINT), '天')
  END AS period
FROM (
  SELECT
    "firstDay",
    CURRENT_DATE AS today,
    CAST(EXTRACT(YEAR FROM CURRENT_DATE) - EXTRACT(YEAR FROM "firstDay") AS BIGINT) AS years,
    CAST(MOD(
        CAST(
            (EXTRACT(MONTH FROM CURRENT_DATE) - EXTRACT(MONTH FROM "firstDay")) * 30 +
            (EXTRACT(DAY FROM CURRENT_DATE) - EXTRACT(DAY FROM "firstDay")) + 365
            AS DECIMAL
        ),
        365
    ) AS BIGINT) AS "days"
  FROM (
      SELECT CAST("value" AS DATE) AS "firstDay"
      FROM zt_config
      WHERE "owner" = 'system' AND "key" = 'installedDate'
  ) AS subquery
) AS "data"
SQL,
    'chart:annualSummary_caseResult' => <<<'SQL'
SELECT ANY_VALUE(count) AS count, t2."caseResult" AS status, t2."year", t1.account, realname, dept
FROM zt_user t1
LEFT JOIN (
    SELECT t21."lastRunner", YEAR(t21."date") AS "year", t21."caseResult", COUNT(DISTINCT t21."id") AS count
    FROM zt_testresult t21
    LEFT JOIN zt_case t22 ON t21.case = t22.id
    WHERE t22.deleted = '0'
    GROUP BY t21."lastRunner", "year", t21."caseResult"
) t2 ON t1.account = t2."lastRunner"
WHERE t1.deleted = '0'
GROUP BY t2."caseResult", t2."year", t1.account, realname, dept
SQL,
    'chart:annualDoingProject_countExecution_good' => <<<'SQL'
SELECT id, prograss, "planPrograss", "end"
FROM (
    SELECT t1.id,
           ROUND(DATEDIFF(NOW(), t1."begin") * 1.0 / DATEDIFF(t1."end", t1."begin") * 100, 2) AS "planPrograss",
           t1."end",
           ROUND(IF(SUM(t2.consumed) + SUM(IF(t2.status NOT IN ('closed', 'cancel'), t2."left", 0)) > 0,
                    SUM(t2.consumed) * 1.0 / (SUM(t2.consumed) + SUM(IF(t2.status NOT IN ('closed', 'cancel'), t2."left", 0))),
                    0) * 100, 2) AS prograss
    FROM zt_project AS t1
    LEFT JOIN zt_task AS t2 ON t1.id = t2.execution
    WHERE t1.deleted = '0' AND t1.type IN ('sprint', 'stage', 'kanban') AND t1.status = 'doing' AND t1.multiple = '1'
      AND t2.deleted = '0' AND t2.parent < 1
    GROUP BY t1.id, t1."begin", t1."end"
) AS t
WHERE prograss >= "planPrograss" AND DATEDIFF("end", NOW()) >= 0
SQL,
    'chart:annualDoingProject_countExecution_bad' => <<<'SQL'
SELECT id, prograss, "planPrograss"
FROM (
    SELECT t1.id,
           ROUND(DATEDIFF(NOW(), t1."begin") * 1.0 / DATEDIFF(t1."end", t1."begin") * 100, 2) AS "planPrograss",
           ROUND(IF(SUM(t2.consumed) + SUM(IF(t2.status NOT IN ('closed', 'cancel'), t2."left", 0)) > 0,
                    SUM(t2.consumed) * 1.0 / (SUM(t2.consumed) + SUM(IF(t2.status NOT IN ('closed', 'cancel'), t2."left", 0))),
                    0) * 100, 2) AS prograss
    FROM zt_project AS t1
    LEFT JOIN zt_task AS t2 ON t1.id = t2.execution
    WHERE t1.deleted = '0' AND t1.type IN ('sprint', 'stage', 'kanban') AND t1.status = 'doing' AND t1.multiple = '1'
      AND DATEDIFF(t1."end", NOW()) >= 0
      AND t2.deleted = '0' AND t2.parent < 1
    GROUP BY t1.id, t1."begin", t1."end"
) AS t
WHERE prograss < "planPrograss"
SQL,
    'chart:annualDoingProject_executionLeftPivot' => <<<'SQL'
SELECT
  t1.id,
  t1.name AS execution,
  IFNULL(t2.name, '/') AS project,
  IFNULL(t3.story, 0) AS story,
  IFNULL(t3.estimate, 0) AS estimate,
  IFNULL(t4.task, 0) AS task,
  IFNULL(t4.workhour, 0) AS workhour
FROM zt_project AS t1
LEFT JOIN zt_project AS t2 ON t1.project = t2.id AND t2.type = 'project'
LEFT JOIN (
  SELECT t1.id AS execution, COUNT(t3.id) AS story, ROUND(SUM(t3.estimate), 1) AS estimate
  FROM zt_project AS t1
  LEFT JOIN zt_projectstory AS t2 ON t1.id = t2.project
  LEFT JOIN zt_story AS t3 ON t2.story = t3.id AND t3.deleted = '0' AND t3.stage NOT IN ('verified', 'released', 'closed')
  WHERE t1.deleted = '0' AND t1.type IN ('sprint', 'stage', 'kanban') AND t1.status = 'doing' AND t1.multiple = '1'
  GROUP BY t1.id
) AS t3 ON t1.id = t3.execution
LEFT JOIN (
  SELECT t1.id AS execution, SUM(IF(t2.status IN ('wait', 'doing'), 1, 0)) AS task, ROUND(SUM(IF(t2.status IN ('wait', 'doing', 'pause'), t2.left, 0)), 1) AS workhour
  FROM zt_project AS t1
  LEFT JOIN zt_task AS t2 ON t1.id = t2.execution AND t2.deleted = '0' AND t2.parent < 1
  WHERE t1.deleted = '0' AND t1.type IN ('sprint', 'stage', 'kanban') AND t1.status = 'doing' AND t1.multiple = '1'
  GROUP BY t1.id
) AS t4 ON t1.id = t4.execution
WHERE t1.deleted = '0' AND t1.type IN ('sprint', 'stage', 'kanban') AND t1.status = 'doing' AND t1.multiple = '1'
ORDER BY t2.id ASC, t1.id ASC
LIMIT 999999
SQL,
);
