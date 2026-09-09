<?php
declare(strict_types=1);
/**
 * The effortInput widget of zin.
 *
 * @copyright Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license   ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author    <sunguangming>sunguangming@chandao.net
 * @package   zin
 */
namespace zin;

require_once dirname(__DIR__) . DS . 'input' . DS . 'v1.php';

class effortInput extends wg
{
    protected static bool $langInited = false;

    protected static array $defineProps = array(
        'name?: string',
        'id?: string',
        'value?: string|float=0',
        'required?: bool',
        'readonly?: bool',
        'disabled?: bool',
        'mode?: string',
        'format?: string',
        'workhours?: float'
    );

    public static function getPageCSS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'css' . DS . 'v1.css');
    }

    public static function getPageJS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'js' . DS . 'v1.js');
    }

    protected function build()
    {
        global $app, $config, $lang;

        if(!static::$langInited)
        {
            static::$langInited = true;
            $app->loadLang('execution');
            jsVar('effortDayLong',    trim((string)zget($lang->execution, 'day', 'd')));
            jsVar('effortHourLong',   trim((string)zget($lang->execution, 'workHour', 'h')));
            jsVar('effortSplitGlue',  common::checkNotCN() ? ' ' : '');
        }

        list($name, $id, $value, $required, $readonly, $disabled, $mode, $format, $workhours) = $this->prop(array('name', 'id', 'value', 'required', 'readonly', 'disabled', 'mode', 'format', 'workhours'));

        $value = (float)$value;
        if(empty($mode)) $mode = zget($config->execution, 'effortUnit', 'hour');
        if(!$this->hasProp('id') && !empty($name)) $id = substr($name, -2) == '[]' ? substr($name, 0, -2) : $name;

        /* 未开启人天，还是用普通input框。 */
        if($mode != 'day')
        {
            return div
            (
                setClass('effort-input-plain form-control', $required ? 'is-required' : null),
                input
                (
                    set::name($name),
                    set::id($id),
                    set::value(helper::formatHours($value)),
                    set::readonly($readonly),
                    set::disabled($disabled),
                    set($this->getRestProps())
                ),
                span(setClass('effort-input-unit'), 'h')
            );
        }

        if(empty($workhours)) $workhours = !empty($config->execution->defaultWorkhours) ? (float)$config->execution->defaultWorkhours : 8.0;
        if(empty($format))    $format    = stripos((string)$name, 'estimate') !== false ? 'days' : 'split'; // 预计工时只填天数

        $isDaysOnly = $format == 'days';
        if($isDaysOnly)
        {
            $daysValue  = helper::formatHours($workhours > 0 ? $value / $workhours : 0, 1);
            $hoursValue = '0';
        }
        else
        {
            $parts      = helper::hoursToDays($value);
            $daysValue  = $parts->days;
            $hoursValue = helper::formatHours($parts->hours);
        }

        $wrapClass = 'effort-input form-control';
        if($isDaysOnly) $wrapClass .= ' effort-input-days-only';
        if($required)   $wrapClass .= ' is-required';

        return div
        (
            setClass($wrapClass),
            setData('mode', $mode),
            setData('format', $format),
            setData('workhours', $workhours),
            set($this->getRestProps()),
            div
            (
                setClass('effort-input-cell effort-input-days-cell'),
                input
                (
                    setClass('effort-input-days'),
                    set::type('text'),
                    set::value($daysValue),
                    set::readonly($readonly),
                    set::disabled($disabled),
                    set('autocomplete', 'off')
                ),
                span(setClass('effort-input-unit'), 'd')
            ),
            div
            (
                setClass('effort-input-cell effort-input-hours-cell'),
                input
                (
                    setClass('effort-input-hours'),
                    set::type('text'),
                    set::value($hoursValue),
                    set::readonly($readonly),
                    set::disabled($disabled),
                    set('autocomplete', 'off')
                ),
                span(setClass('effort-input-unit'), 'h')
            ),
            input
            (
                setClass('effort-input-value'),
                set::type('hidden'),
                set::name($name),
                set::id($id),
                set::value(helper::formatHours($value)),
                set::readonly($readonly),
                set::disabled($disabled)
            )
        );
    }
}
