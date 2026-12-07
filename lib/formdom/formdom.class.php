<?php
/**
 * The formdom class file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Zhu Jinyong<zhujinyong@easycorp.ltd>
 * @package     form
 * @link        https://www.zentao.net
 */

/**
 * 解析form dom为数组数据。
 * Parse Form dom to array data.
 */
class formdom
{
    /**
     * Errors
     *
     * @var array
     * @access private
     */
    private $errors = array();

    /**
     * Options
     *
     * @var array
     * @access private
     */
    private $options = array(
        'include_disabled'         => false,
        'include_empty_checkboxes' => false,
        'default_radio_value'      => null,
        'debug'                    => false
    );

    /**
     * Constructor
     *
     * @param  array  $options
     * @access public
     * @return void
     */
    public function __construct($options = array())
    {
        $this->options = array_merge($this->options, $options);
    }

    /**
     * Parse html dom
     *
     * @param  string $html
     * @param  string $formSelector
     * @access public
     * @return array
     */
    public function parse($html, $formSelector = null)
    {
        $this->errors = array();

        if(empty($html))
        {
            $this->errors[] = "HTML is empty";
            return array();
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);

        if(function_exists('mb_encode_numericentity'))
        {
            $htmlStr = mb_encode_numericentity($html, array(0x80, 0x10FFFF, 0, 0x10FFFF), 'UTF-8');
        }
        else
        {
            $htmlStr = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
        }
        @$dom->loadHTML($htmlStr);

        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        /* 查找表单 */
        $form = null;
        if($formSelector)
        {
            // 通过 id 查找
            $forms = $xpath->query("//form[@id='$formSelector']");
            if($forms->length > 0)
            {
                $form = $forms->item(0);
            }
            else
            {
                /* 通过 name 查找 */
                $forms = $xpath->query("//form[@name='$formSelector']");
                if($forms->length > 0)
                {
                    $form = $forms->item(0);
                }
            }
        } else {
            /* 获取第一个表单 */
            $forms = $xpath->query("//form");
            if ($forms->length > 0) {
                $form = $forms->item(0);
            }
        }

        if(!$form)
        {
            $this->errors[] = "Form not found";
            return array();
        }

        /* 提取表单数据 */
        $result = $this->extractFormData($xpath, $form);
        return $result;
    }

    /**
     * Extract form data
     *
     * @param  object $xpath
     * @param  object $form
     * @access private
     * @return array
     */
    private function extractFormData($xpath, $form)
    {
        $data = [];

        /* 处理所有表单元素 */
        $this->processInputs($xpath, $form, $data);
        $this->processSelects($xpath, $form, $data);
        $this->processTextareas($xpath, $form, $data);
        $this->processZinPickers($xpath, $form, $data);
        $this->processZinEditors($xpath, $form, $data);

        return $data;
    }

    /**
     * Process inputs
     *
     * @param  object $xpath
     * @param  object $form
     * @param  array  $data
     * @access private
     * @return void
     */
    private function processInputs($xpath, $form, &$data)
    {
        // 查找所有 input 元素（包括嵌套的）
        $inputs = $xpath->query(".//input[@name]", $form);

        $radioGroups = array();

        foreach($inputs as $input)
        {
            $name     = $input->getAttribute('name');
            $type     = strtolower($input->getAttribute('type') ?: 'text');
            $value    = $input->getAttribute('value');
            $disabled = $input->hasAttribute('disabled');

            /* 跳过禁用的元素（除非配置允许） */
            if(!$this->options['include_disabled'] && $disabled) continue;

            switch($type)
            {
                case 'checkbox':
                    if($input->hasAttribute('checked'))
                    {
                        $this->addValue($data, $name, $value ?: 'on');
                    }
                    elseif($this->options['include_empty_checkboxes'])
                    {
                        $this->addValue($data, $name, '');
                    }
                    break;
                case 'radio':
                    $baseName = $this->getBaseName($name);
                    if(!isset($radioGroups[$baseName]))
                    {
                        $radioGroups[$baseName] = array(
                            'selected'     => null,
                            'hasSelection' => false
                        );
                    }
                    if($input->hasAttribute('checked'))
                    {
                        $radioGroups[$baseName]['selected']     = $value;
                        $radioGroups[$baseName]['hasSelection'] = true;
                    }
                    break;
                case 'file':
                    $this->addValue($data, $name, '');
                    break;
                case 'submit':
                case 'button':
                case 'image':
                case 'reset':
                    break;

                default:
                    /* 包括 hidden, text, password, email 等所有其他类型 */
                    $this->addValue($data, $name, $value ?: '');
                    break;
            }
        }

        /* 处理 radio 组 */
        foreach ($radioGroups as $name => $group) {
            if ($group['hasSelection']) {
                $data[$name] = $group['selected'];
            } elseif ($this->options['default_radio_value'] !== null) {
                $data[$name] = $this->options['default_radio_value'];
            }
        }
    }

    /**
     * Process selects
     *
     * @param  object $xpath
     * @param  object $form
     * @param  array  $data
     * @access private
     * @return void
     */
    private function processSelects($xpath, $form, &$data)
    {
        $selects = $xpath->query(".//select[@name]", $form);

        foreach($selects as $select)
        {
            if(!$this->options['include_disabled'] && $select->hasAttribute('disabled'))  continue;

            $name = $select->getAttribute('name');
            $multiple = $select->hasAttribute('multiple');

            $options = $xpath->query(".//option", $select);

            if($multiple)
            {
                $selectedValues = [];
                foreach($options as $option)
                {
                    if($option->hasAttribute('selected'))
                    {
                        $value = $option->hasAttribute('value') ? $option->getAttribute('value') : trim($option->textContent);
                        $selectedValues[] = $value;
                    }
                }

                /* 对于多选，即使没有选中项，也要处理默认值 */
                foreach($options as $option)
                {
                    $value = $option->hasAttribute('value') ? $option->getAttribute('value') : trim($option->textContent);
                    if(!empty($value))
                    {
                        $selectedValues[] = $value;
                        break; // 只取第一个有值的选项作为默认
                    }
                }

                if(!empty($selectedValues))
                {
                    foreach($selectedValues as $val) $this->addValue($data, $name, $val);
                }
            }
            else
            {
                $selectedValue = null;
                $firstValue = null;

                foreach($options as $index => $option)
                {
                    $value = $option->hasAttribute('value')
                        ? $option->getAttribute('value')
                        : trim($option->textContent);

                    if($index === 0) $firstValue = $value;

                    if($option->hasAttribute('selected'))
                    {
                        $selectedValue = $value;
                        break;
                    }
                }

                $finalValue = $selectedValue !== null ? $selectedValue : $firstValue;
                if($finalValue !== null) $this->addValue($data, $name, $finalValue);
            }
        }
    }

    /**
     * Process textarea
     *
     * @param  object $xpath
     * @param  object $form
     * @param  array  $data
     * @access private
     * @return void
     */
    private function processTextareas($xpath, $form, &$data)
    {
        $textareas = $xpath->query(".//textarea[@name]", $form);

        foreach($textareas as $textarea)
        {
            if(!$this->options['include_disabled'] && $textarea->hasAttribute('disabled'))  continue;

            $name = $textarea->getAttribute('name');
            $value = $textarea->textContent;

            $this->addValue($data, $name, $value);
        }
    }

    /**
     * Process zin form controls which store their value in zui-create-*.
     *
     * @param  object $xpath
     * @param  object $form
     * @param  array  $data
     * @access private
     * @return void
     */
    private function processZinPickers($xpath, $form, &$data)
    {
        /* 查找所有包含 zui-create 属性的元素（通常是 div.picker-box）。 */
        $pickers = $xpath->query(".//*[@zui-create]", $form);

        $supportedPickers = array
        (
            'picker',
            'datepicker',
            'datetimepicker',
            'timepicker',
            'colorpicker',
            'pripicker',
            'severitypicker'
        );

        foreach($pickers as $picker)
        {
            /* 1. 跳过禁用的picker（如果配置不允许） */
            $pickerDisabled = $picker->hasAttribute('disabled') || $picker->getAttribute('disabled') === 'true';
            if(!$this->options['include_disabled'] && $pickerDisabled) continue;

            /* 2. 获取受支持控件的配置。DOMDocument 会将属性名转为小写。 */
            $pickerConfig = '';
            foreach($supportedPickers as $pickerName)
            {
                $attribute = "zui-create-$pickerName";
                if($picker->hasAttribute($attribute))
                {
                    $pickerConfig = $picker->getAttribute($attribute);
                    break;
                }
            }

            if(empty($pickerConfig)) continue;

            $pickerConfigData = json_decode(html_entity_decode($pickerConfig, ENT_QUOTES, 'UTF-8'), true);
            if(is_array($pickerConfigData))
            {
                $name = isset($pickerConfigData['name']) ? $pickerConfigData['name'] : '';
                if(empty($name)) continue;

                $defaultValue = array_key_exists('defaultValue', $pickerConfigData) ? $pickerConfigData['defaultValue'] : '';
                if(is_array($defaultValue))
                {
                    if(empty($defaultValue)) $data[$name] = array();

                    $arrayName = substr($name, -2) == '[]' ? $name : $name . '[]';
                    foreach($defaultValue as $value) $this->addValue($data, $arrayName, $value);
                    continue;
                }

                $this->addValue($data, $name, $defaultValue);
                continue;
            }

            /* 3. 提取name（关键：用正则匹配name字段）*/
            $name = null;
            if(preg_match('/"name"\s*:\s*"([^"]+)"/i', $pickerConfig, $nameMatches))
            {
                $name = $nameMatches[1]; // 捕获引号中的name值
            }
            elseif(preg_match("/'name'\s*:\s*'([^']+)'/i", $pickerConfig, $nameMatches))
            {
                $name = $nameMatches[1]; // 兼容单引号
            }

            if(empty($name)) continue;

            /* 4. 提取defaultValue（核心：兼容JS函数和非JSON格式）*/
            $defaultValue = '';
            /* 正则规则：匹配 "defaultValue": 值 或 'defaultValue': 值 */
            /* 支持的值类型：字符串（单/双引号）、数字、true/false/null */
            $valuePattern = '/"defaultValue"\s*:\s*(?:"([^"]+)"|\'([^\']+)\'|(\d+\.?\d*)|(true|false|null)|\[([^\]]+)\])/i';
            if(preg_match($valuePattern, $pickerConfig, $valueMatches))
            {
                /* 匹配优先级：数组 > 双引号字符串 > 单引号字符串 > 数字 > 布尔/null */
                $defaultValue = !empty($valueMatches[5]) ? $valueMatches[5]                    // 优先级1：数组内容
                    : (!empty($valueMatches[1]) ? $valueMatches[1]                             // 优先级2：双引号字符串
                    : (!empty($valueMatches[2]) ? $valueMatches[2]                             // 优先级3：单引号字符串
                    : (!empty($valueMatches[3]) || $valueMatches[3] === '0' ? $valueMatches[3] // 优先级4：数字
                    : $valueMatches[4] ?? null)));                                             // 优先级5：布尔/null


                /* 转换类型（如"true"→true，"123"→123）*/
                if ($defaultValue === 'true') $defaultValue = true;
                elseif ($defaultValue === 'false') $defaultValue = false;
                elseif ($defaultValue === 'null') $defaultValue = null;
                elseif (is_numeric($defaultValue)) $defaultValue = (float)$defaultValue;
            }

            /* 5. 写入数据 */
            $this->addValue($data, $name, $defaultValue);
        }
    }

    /**
     * Process zin editors.
     *
     * @param  object $xpath
     * @param  object $form
     * @param  array  $data
     * @access private
     * @return void
     */
    private function processZinEditors($xpath, $form, &$data)
    {
        /*
         * TODO【API编辑Bug-保留原重现步骤】
         * 现状：通过 API v2 只修改 Bug 标题时，原重现步骤会被替换成默认模板，图片占位符也会丢失。
         *       原因是 23.0 编辑器换了页面数据格式，当前程序仍按旧格式读取，导致没有取到 steps。
         * 调用链：
         *   processZinEditors()【现有】 -> getZuiConfigString()【新增，JSON 解析失败时】
         *   -> readZuiConfigString()【新增】 -> addValue()【现有】
         * 传入：
         *   $xpath：当前页面解析上下文；$form：当前编辑表单；$data：待回填的表单数据（引用）。
         * 获得：
         *   无返回值；成功后向 $data 写入编辑器字段，例如 steps 和原富文本内容。
         * 设计（伪代码）：
         *   1. 在编辑页面中找到新版富文本编辑器。
         *   2. 读取编辑器保存的字段名 name 和原内容 content。
         *   3. 优先按普通数据读取；如果配置中夹带脚本函数，则只查找最外层的 name 和 content。
         *   4. name 和 content 都有效时，把原内容回填到表单数据。
         *   5. 不再识别旧版 zen-editor 格式。
         * 备注：
         *   - 页面读取出来的内容只能还原一次，否则 &amp;、&lt; 等富文本内容会被改变。
         *   - 配置缺失或格式异常时跳过该字段，不能用空值覆盖原内容。
         *   - 只读取数据，不执行页面配置中的 JavaScript。
         */
        $editors = $xpath->query("//zen-editor", $form);

        foreach($editors as $editor)
        {
            $name  = $editor->getAttribute('name');
            $value = '';

            $contentNode = $xpath->query(".//article[@slot='content']", $editor)->item(0);
            if($contentNode)
            {
                /* 获取内部HTML内容 */
                $dom = $contentNode->ownerDocument;
                foreach($contentNode->childNodes as $child) $value .= $dom->saveHTML($child);
            }
            elseif($editor->hasAttribute('initial-content'))
            {
                $value = $editor->getAttribute('initial-content');
            }

            $this->addValue($data, $name, $value);
        }
    }

    /*
     * TODO【ZUI编辑器配置-读取顶层字段】
     * 现状：编辑器配置中包含保存模板、上传地址等辅助信息，其中也可能出现同名 content。
     *       例如：langData.saveTemplate 保存“保存模板”等提示文字，uploadUrl 保存图片上传地址，
     *       这些都属于编辑器的附加能力，不是需要回填的 name 或 content。
     *       配置里还可能夹带脚本函数，无法把整段内容直接当成普通数据读取。
     * 调用链：
     *   getZuiConfigString()【新增，当前方法】 -> readZuiConfigString()【新增】
     * 传入：
     *   $config：编辑器完整配置；$key：需要读取的字段名，例如 name 或 content。
     * 获得：
     *   找到合法字段时返回字符串；字段缺失或格式异常时返回 null。
     * 设计（伪代码）：
     *   1. 按顺序浏览配置内容。
     *   2. 只处理最外层的字段，避免拿到模板、上传地址等嵌套数据。
     *   3. 找到目标字段名后，确认后面的符号和格式正确。
     *   4. 调用 readZuiConfigString() 读取这个字段的完整文本。
     * 备注：
     *   - 找不到字段或格式不正确时不返回内容，由调用方跳过当前编辑器。
     *   - 只读取文本，不执行配置中的任何脚本。
     */
    /**
     * Get a string value from a ZUI control configuration.
     *
     * @param  string $config
     * @param  string $key
     * @access private
     * @return string|null
     */
    private function getZuiConfigString(string $config, string $key): ?string
    {
    }

    /*
     * TODO【ZUI编辑器配置-读取完整字符串】
     * 现状：富文本中可能包含引号和反斜杠等特殊字符，不能简单截取到下一个引号，
     *       否则保存下来的原内容可能不完整。
     * 调用链：
     *   无下游方法调用。
     * 传入：
     *   $config：编辑器完整配置；$start：字符串起始位置；$end：字符串结束位置（引用）。
     * 获得：
     *   成功时返回还原后的完整字符串，并通过 $end 返回结束位置；失败时返回 null。
     * 设计（伪代码）：
     *   1. 确认文本从双引号开始。
     *   2. 向后查找真正的结束双引号，前面带反斜杠的引号不算结束。
     *   3. 记录结束位置，方便调用方继续读取后续配置。
     *   4. 将完整文本还原成编辑器中的原始内容。
     * 备注：
     *   - 文本不完整或格式错误时不返回内容，由调用方跳过当前编辑器。
     *   - 只负责读取文本，不执行任何配置代码。
     */
    /**
     * Read a JSON string from a ZUI control configuration.
     *
     * @param  string    $config
     * @param  int       $start
     * @param  int       $end
     * @access private
     * @return string|null
     */
    private function readZuiConfigString(string $config, int $start, int &$end): ?string
    {
    }

    /**
     * Add value to data.
     *
     * @param  array  $data
     * @param  string $name
     * @param  mixed  $value
     * @access private
     * @return void
     */
    private function addValue(&$data, $name, $value)
    {
        /* 使用 parse_str 来处理名称 */
        if($value === null) $value = '';
        parse_str($name . '=' . urlencode($value), $temp);

        /* 合并到数据中 */
        foreach($temp as $key => $val)
        {
            if(!isset($data[$key]))
            {
                $data[$key] = $val;
            }
            elseif(is_array($data[$key]) && is_array($val))
            {
                /* 递归合并数组 */
                foreach($val as $v)
                {
                    if(!in_array($v, $data[$key])) $data[$key][] = $v;
                }
            }
            else
            {
                /* 覆盖（处理重复的非数组字段） */
                $data[$key] = $val;
            }
        }
    }

    /**
     * Get base name of field.
     *
     * @param  string $name
     * @access private
     * @return string
     */
    private function getBaseName($name)
    {
        if(preg_match('/^([^\[]+)/', $name, $matches)) return $matches[1];
        return $name;
    }

    /**
     * Get errors.
     *
     * @access public
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
