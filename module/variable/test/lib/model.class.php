<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class variableModelTest extends baseTest
{
    protected $moduleName = 'variable';
    protected $className  = 'model';

    /**
     * 调用模型方法并清理上一步的错误状态。
     *
     * @param  string $method
     * @param  array  $args
     * @access protected
     * @return mixed
     */
    protected function invokeMethod(string $method, array $args = array())
    {
        dao::$errors = array();
        return $this->invokeArgs($method, $args);
    }

    /**
     * 测试获取变量列表。
     *
     * @param  string  $orderBy
     * @param  ?object $pager
     * @access public
     * @return array
     */
    public function getListTest(string $orderBy = 'id_desc', ?object $pager = null): array
    {
        return $this->invokeMethod('getList', array($orderBy, $pager));
    }

    /**
     * 测试创建变量。
     *
     * @param  object $formData
     * @access public
     * @return int|false
     */
    public function createTest(object $formData): int|false
    {
        $result = $this->invokeMethod('create', array($formData));
        return $result === false ? false : (int)$result;
    }

    /**
     * 测试修改变量。
     *
     * @param  int    $id
     * @param  object $formData
     * @access public
     * @return bool
     */
    public function updateTest(int $id, object $formData): bool
    {
        return (bool)$this->invokeMethod('update', array($id, $formData));
    }

    /**
     * 获取变量字段，用于验证创建和修改结果。
     *
     * @param  int    $id
     * @param  string $field
     * @access public
     * @return mixed
     */
    public function getByIDFieldTest(int $id, string $field): mixed
    {
        dao::$errors = array();
        $variable = $this->instance->fetchByID($id);
        return empty($variable) ? '' : zget($variable, $field, '');
    }

    /**
     * 创建变量并返回指定字段。
     *
     * @param  object $formData
     * @param  string $field
     * @access public
     * @return mixed
     */
    public function createAndGetFieldTest(object $formData, string $field): mixed
    {
        $id = $this->createTest($formData);
        if($id === false) return '';

        return $this->getByIDFieldTest($id, $field);
    }

    /**
     * 修改变量并返回指定字段。
     *
     * @param  int    $id
     * @param  object $formData
     * @param  string $field
     * @access public
     * @return mixed
     */
    public function updateAndGetFieldTest(int $id, object $formData, string $field): mixed
    {
        if(!$this->updateTest($id, $formData)) return '';

        return $this->getByIDFieldTest($id, $field);
    }
}
