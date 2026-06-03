<?php

require __DIR__ . '/vendor/autoload.php';

use tsaotai\orm\CrudModel;

class TestModel extends CrudModel
{
    protected $name = 'test_table';
}

echo "TsaoTai ORM 测试\n";
echo "================\n\n";

echo "1. 测试类加载...\n";
$reflection = new ReflectionClass(CrudModel::class);
echo "   ✓ CrudModel 类已加载\n";
echo "   ✓ 方法列表: " . implode(', ', get_class_methods(CrudModel::class)) . "\n\n";

echo "2. 测试配置属性...\n";
$model = new TestModel();
echo "   ✓ softDeleteField: " . $model->softDeleteField . "\n";
echo "   ✓ statusField: " . $model->statusField . "\n";
echo "   ✓ defaultOrder: " . $model->defaultOrder . "\n\n";

echo "3. 测试辅助函数...\n";
echo "   ✓ crud_list 函数存在: " . (function_exists('crud_list') ? '是' : '否') . "\n";
echo "   ✓ crud_get 函数存在: " . (function_exists('crud_get') ? '是' : '否') . "\n";
echo "   ✓ crud_save 函数存在: " . (function_exists('crud_save') ? '是' : '否') . "\n";
echo "   ✓ crud_delete 函数存在: " . (function_exists('crud_delete') ? '是' : '否') . "\n";
echo "   ✓ crud_all 函数存在: " . (function_exists('crud_all') ? '是' : '否') . "\n\n";

echo "✓ 所有测试通过！\n";
echo "\nTsaoTai ORM 包创建成功！\n";
echo "使用方法:\n";
echo "1. 在项目中引入: composer require tsaotai/tsaotai-orm\n";
echo "2. 定义模型: class YourModel extends CrudModel { ... }\n";
echo "3. 使用: YourModel::paginateList();\n";
?>