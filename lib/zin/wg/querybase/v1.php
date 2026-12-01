<?php
declare(strict_types=1);
namespace zin;

class queryBase extends wg
{
    protected static array $defineProps = array(
        'title?: string',
        'titleTip?: string',
        'sql?: string',
        'cols?: array',
        'data?: array',
        'settings?: array',
        'tableOptions?: array',
        'pager?: array',
        'mode?: string=text',
        'error?: string',
        'onQuery?: function',
        'onSqlChange?: function',
        'onSaveFields?: function',
        'naturalLanguagePrompt?: string=""',
        'naturalLanguageEnabled?: bool=false',
        'naturalLanguageContextType?: string',
        'naturalLanguageContextID?: string',
        'naturalLanguageApplyCallback?: string',
        'naturalLanguageQueryCallback?: string',
        'naturalLanguageCollapsed?: bool=false',
        'naturalLanguageMaxLength?: int=1000'
    );

    protected static array $defineBlocks = array(
        'heading'     => array(),
        'formActions' => array(),
        'formFooter'  => array(),
        'builder'     => array()
    );

    public static function getPageCSS(): ?string
    {
        $widgetCSS = __DIR__ . DS . 'css' . DS . 'v1.css';
        if(!is_file($widgetCSS) || !is_readable($widgetCSS)) return null;

        $content = file_get_contents($widgetCSS);
        return is_string($content) ? $content : null;
    }

    public static function getPageJS(): ?string
    {
        $widgetJS = __DIR__ . DS . 'js' . DS . 'v1.js';
        if(!is_file($widgetJS) || !is_readable($widgetJS)) return null;

        $content = file_get_contents($widgetJS);
        return is_string($content) ? $content : null;
    }

    protected static function getNaturalLanguageAssets(): array
    {
        global $app;

        return array(
            'js'  => $app->getModuleRoot() . 'dataview' . DS . 'js' . DS . 'naturallanguagequery.js',
            'css' => $app->getModuleRoot() . 'dataview' . DS . 'css' . DS . 'naturallanguagequery.css'
        );
    }

    protected static function hasNaturalLanguageAssets(): bool
    {
        foreach(static::getNaturalLanguageAssets() as $asset)
        {
            if(!is_file($asset) || !is_readable($asset)) return false;
        }

        return true;
    }

    protected static function isNaturalLanguageAvailable(mixed $enabled, mixed $mode, mixed $contextType, mixed $contextID, mixed $applyCallback, mixed $queryCallback): bool
    {
        if(!in_array($enabled, array(true, 1, '1'), true) || $mode !== 'text' || !is_string($contextType) || trim($contextType) === '') return false;
        if(!is_string($contextID) || $contextID === '') return false;

        foreach(array($applyCallback, $queryCallback) as $callback)
        {
            if(!is_string($callback) || !preg_match('/^[A-Z_$][0-9A-Z_$]*$/i', $callback)) return false;
        }

        return static::hasNaturalLanguageAssets();
    }

    protected static function loadNaturalLanguageAssets(): bool
    {
        $context = context();
        if($context->getData('queryBaseNaturalLanguageAssetsLoaded', false)) return true;
        if(!static::hasNaturalLanguageAssets()) return false;

        $assets = static::getNaturalLanguageAssets();
        $css    = file_get_contents($assets['css']);
        $js     = file_get_contents($assets['js']);
        if(!is_string($css) || !is_string($js)) return false;

        $context->addCSS($css, 'queryBaseNaturalLanguage');
        $context->addJS($js, 'queryBaseNaturalLanguage');
        $context->setData('queryBaseNaturalLanguageAssetsLoaded', true);
        return true;
    }

    protected function buildNaturalLanguagePanel()
    {
        global $lang;
        list($enabled, $collapsed, $maxLength) = $this->prop(array('naturalLanguageEnabled', 'naturalLanguageCollapsed', 'naturalLanguageMaxLength'));
        if(!$enabled) return null;

        return array
        (
            div
            (
                setClass('natural-language-panel'),
                div(setClass('natural-language-title'), $lang->dataview->naturalLanguage),
                textarea
                (
                    setClass('natural-language-input'),
                    set::name('naturalLanguagePrompt'),
                    set::value(htmlspecialchars($this->prop('naturalLanguagePrompt') ?? '', ENT_QUOTES, 'UTF-8')),
                    set::rows(4),
                    set::placeholder($lang->dataview->naturalLanguagePlaceholder),
                    set::maxlength($maxLength),
                    set::ariaLabel($lang->dataview->naturalLanguage)
                )
            ),
            btn
            (
                set::type('ghost'),
                setClass('natural-language-toggle'),
                set::icon($collapsed ? 'angle-right' : 'angle-left'),
                set('aria-expanded', $collapsed ? 'false' : 'true'),
                set('aria-label', $collapsed ? $lang->dataview->expandNaturalLanguage : $lang->dataview->collapseNaturalLanguage),
                on::click()->do('biNaturalLanguageQuery.toggle(event)')
            )
        );
    }

    protected function buildTitleTip()
    {
        list($titleTip) = $this->prop(array('titleTip'));
        if(empty($titleTip)) return null;

        return div
        (
            setClass('sql-help-text pl-2'),
            sqlBuilderHelpIcon('', false),
            span(setClass('text-gray-500'), $titleTip)
        );
    }

    protected function buildQueryPanel()
    {
        global $lang;
        list($title, $sql, $mode, $onQuery, $onSqlChange, $error, $naturalLanguageEnabled, $naturalLanguageContextType, $naturalLanguageContextID, $naturalLanguageApplyCallback, $naturalLanguageQueryCallback, $naturalLanguageCollapsed) = $this->prop(array('title', 'sql', 'mode', 'onQuery', 'onSqlChange', 'error', 'naturalLanguageEnabled', 'naturalLanguageContextType', 'naturalLanguageContextID', 'naturalLanguageApplyCallback', 'naturalLanguageQueryCallback', 'naturalLanguageCollapsed'));
        $naturalLanguageEnabled = static::isNaturalLanguageAvailable($naturalLanguageEnabled, $mode, $naturalLanguageContextType, $naturalLanguageContextID, $naturalLanguageApplyCallback, $naturalLanguageQueryCallback);
        if($naturalLanguageEnabled) $naturalLanguageEnabled = static::loadNaturalLanguageAssets();
        $headingBlock     = $this->block('heading');
        $formActionsBlock = $this->block('formActions');
        $formFooterBlock  = $this->block('formFooter');

        return panel
        (
            setClass('mb-4 sql-panel', array('natural-language-query-root' => $naturalLanguageEnabled, 'is-natural-language-collapsed' => $naturalLanguageEnabled && $naturalLanguageCollapsed)),
            $naturalLanguageEnabled ? setData('context-type', $naturalLanguageContextType) : null,
            $naturalLanguageEnabled ? setData('context-id', $naturalLanguageContextID) : null,
            $naturalLanguageEnabled ? setData('mode', $mode) : null,
            $naturalLanguageEnabled ? setData('apply-callback', $naturalLanguageApplyCallback) : null,
            $naturalLanguageEnabled ? setData('query-callback', $naturalLanguageQueryCallback) : null,
            $naturalLanguageEnabled ? setData('query-label', $lang->dataview->query) : null,
            $naturalLanguageEnabled ? setData('translate-query-label', $lang->dataview->translateAndQuery) : null,
            $naturalLanguageEnabled ? setData('translating-label', $lang->dataview->translating) : null,
            $naturalLanguageEnabled ? setData('querying-label', $lang->dataview->queryingShort) : null,
            $naturalLanguageEnabled ? setData('failed-label', $lang->dataview->naturalLanguageFailed) : null,
            $naturalLanguageEnabled ? setData('prompt-too-long-label', $lang->dataview->naturalLanguagePromptTooLong) : null,
            $naturalLanguageEnabled ? setData('max-length', $this->prop('naturalLanguageMaxLength')) : null,
            $naturalLanguageEnabled ? setData('expand-label', $lang->dataview->expandNaturalLanguage) : null,
            $naturalLanguageEnabled ? setData('collapse-label', $lang->dataview->collapseNaturalLanguage) : null,
            set::title($title),
            to::heading
            (
                setClass('relative justify-start-important gap-0-important'),
                $this->buildTitleTip(),
                $headingBlock
            ),
            form
            (
                setID('sqlForm'),
                setClass('relative'),
                set::actionsClass('pull-left'),
                to::actions
                (
                    btn
                    (
                        setClass('query primary', array('natural-language-query-button' => $naturalLanguageEnabled)),
                        set::text($naturalLanguageEnabled && !$naturalLanguageCollapsed ? $lang->dataview->translateAndQuery : $lang->dataview->query),
                        on::click()->do($naturalLanguageEnabled ? 'biNaturalLanguageQuery.run(event)' : $onQuery)
                    ),
                    $formActionsBlock
                ),
                set::submitBtnText($lang->bi->query),
                $naturalLanguageEnabled ? div
                (
                    setClass('natural-language-editor-layout'),
                    $this->buildNaturalLanguagePanel(),
                    div
                    (
                        setClass('natural-language-sql-editor'),
                        formGroup
                        (
                            setID('querySql'),
                            setClass(array('hidden' => $mode != 'text')),
                            set::control(array('type' => 'textarea', 'rows' => 4)),
                            set::name('sql'),
                            set::value($sql),
                            on::change()->do($onSqlChange)
                        ),
                        $this->block('builder')
                    )
                ) : array
                (
                    formGroup
                    (
                        setID('querySql'),
                        setClass(array('hidden' => $mode != 'text')),
                        set::control(array('type' => 'textarea', 'rows' => 4)),
                        set::name('sql'),
                        set::value($sql),
                        on::change()->do($onSqlChange)
                    ),
                    $this->block('builder')
                ),
                formGroup
                (
                    setID('queryError'),
                    setClass('query-error', array('hidden' => empty($error))),
                    div
                    (
                        setClass('query-error-message form-tip text-danger'),
                        set('role', 'alert'),
                        set('aria-live', 'polite'),
                        $error
                    )
                ),
                $formFooterBlock
            )
        );
    }

    protected function buildTablePanel()
    {
        global $lang;
        list($sql, $cols, $data, $pager) = $this->prop(array('sql', 'cols', 'data', 'pager'));

        return panel
        (
            set::title($lang->dataview->result),
            to::headingActions
            (
                empty($sql) ? null :
                modalTrigger
                (
                    btn
                    (
                        set::type('ghost'),
                        set::icon('cog-outline'),
                        $lang->dataview->fieldSettings
                    ),
                    set::target('#fieldSettingsModal')
                )
            ),
            dtable
            (
                set::cols($cols),
                set::data($data),
                set::height(440),
                set::footPager($pager),
            )
        );
    }

    protected function buildFormBatchItem()
    {
        global $config;
        $items = array();
        foreach($config->langs as $key => $name)
        {
            $items[] = formBatchItem
            (
                set::name($key),
                set::label($name),
                set::width('120px')
            );
        }

        return $items;
    }

    protected function buildFieldSettingsModal()
    {
        global $lang, $app;
        list($cols, $settings, $tableOptions, $onSaveFields) = $this->prop(array('cols', 'settings', 'tableOptions', 'onSaveFields'));
        if(empty($cols)) return null;

        $data = array();
        foreach((array)$settings as $key => $setting)
        {
            $setting = (array)$setting;
            $setting['key'] = $key;
            $data[] = $setting;
        }

        return modal
        (
            setID('fieldSettingsModal'),
            set::title($lang->dataview->fieldSettings),
            setData('backdrop', 'static'),
            setData('tables', $tableOptions),
            set::size('lg'),
            formBatch
            (
                setID('fieldSettingsForm'),
                set::mode('read-only'),
                set::data($data),
                set::actions(array()),
                on::change('[data-name="object"]')->do('clearField(event)'),
                on::change('[name^=object]')->do('loadFields(event)'),
                on::change('[name^=field]')->do('changeFields(event)'),
                formBatchItem
                (
                    set::name('key'),
                    set::label($lang->dataview->field),
                    set::control('input'),
                    set::width('100px'),
                    set::readonly(true)
                ),
                formBatchItem
                (
                    set::name('object'),
                    set::label($lang->dataview->relatedTable),
                    set::control('picker'),
                    set::width('120px'),
                    set::items($tableOptions)
                ),
                formBatchItem
                (
                    set::name('field'),
                    set::label($lang->dataview->relatedField),
                    set::control('picker'),
                    set::width('120px'),
                    set::items(array())
                ),
                formBatchItem
                (
                    set::name('type'),
                    set::label($lang->dataview->type),
                    set::control('picker'),
                    set::width('120px'),
                    set::items($lang->bi->fieldTypeList),
                    set::required(true)
                ),
                $this->buildFormBatchItem(),
                set::onRenderRow(jsRaw('renderRow')),
            ),
            set::footerClass('form-actions gap-4 mt-4'),
            to::footer
            (
                btn
                (
                    setID('saveFields'),
                    set::type('primary'),
                    $lang->save,
                    on::click()->do($onSaveFields)
                ),
                btn
                (
                    set::type('default'),
                    set('data-dismiss', 'modal'),
                    $lang->close
                )
            )
        );
    }

    protected function build()
    {
        return array
        (
            $this->buildQueryPanel(),
            $this->buildTablePanel(),
            $this->buildFieldSettingsModal()
        );
    }
}
