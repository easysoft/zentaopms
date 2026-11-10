<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class variableZenTest extends baseTest
{
    protected $moduleName = 'variable';
    protected $className  = 'zen';

    /**
     * 测试表单校验，并返回各字段的校验结果。
     *
     * @param  object $formData
     * @access public
     * @return object
     */
    public function checkFormDataTest(object $formData): object
    {
        dao::$errors = array();
        $valid  = $this->invokeArgs('checkFormData', array($formData));
        $errors = (array)dao::getError();

        return (object)array(
            'valid'      => $valid ? 1 : 0,
            'nameError'  => empty($errors['name']) ? 0 : 1,
            'keyError'   => empty($errors['key']) ? 0 : 1,
            'valueError' => empty($errors['value']) ? 0 : 1,
        );
    }
}
