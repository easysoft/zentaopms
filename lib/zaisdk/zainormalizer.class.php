<?php
declare(strict_types=1);
/**
 * The zaiNormalizer class file of ZenTaoPMS.
 *
 * 保留服务端声明的字段，只补充禅道侧长期使用的兼容字段。
 *
 * @package zaisdk
 */
final class zaiNormalizer
{
    /**
     * 2.0 模型记录同时带数字配置 id 与字符串 model_id；工作流下拉统一读取 id。
     *
     * @param  array $data
     * @access public
     * @return array
     */
    public static function models(array $data): array
    {
        if(!isset($data['models']) || !is_array($data['models'])) return $data;

        foreach($data['models'] as $index => $model)
        {
            if(!is_array($model)) continue;
            if(isset($model['model_id'])) $model['id'] = $model['model_id'];
            $data['models'][$index] = $model;
        }
        return $data;
    }
}
