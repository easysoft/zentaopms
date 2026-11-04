<?php
declare(strict_types=1);
namespace zin;

class textarea extends wg
{
    protected static array $defineProps = array(
        'name?: string',
        'id?: string',
        'class?: string',
        'required?: bool',
        'placeholder?: string',
        'rows?: int',
        'cols?: int',
        'value?: string',
        'autoHeight?: bool',
        'maxlength?: int',
        'ariaLabel?: string',
        'disabled?: bool',
        'readonly?: bool'
    );

    protected static array $defaultProps = array(
        'class' => 'form-control',
        'rows' => 10
    );

    protected function onAddChild(mixed $child)
    {
        if(is_string($child) && !$this->props->has('value'))
        {
            $this->setProp('value', $child);
            return false;
        }

        return $child;
    }

    protected function build()
    {
        $autoHeight = $this->prop('autoHeight');
        if($autoHeight) $this->setProp('rows', null);

        $props = $this->props->pick(array('name', 'id', 'class', 'placeholder', 'rows', 'cols', 'maxlength', 'disabled', 'readonly'));
        if($this->props->has('ariaLabel')) $props['aria-label'] = $this->prop('ariaLabel');

        return h::textarea
        (
            set($props),
            $this->prop('required') ? setClass('is-required') : null,
            $this->prop('value'),
            $autoHeight ? on::init()->do('$element.autoHeight()') : null,
            $this->children()
        );
    }
}
