# 更新日志

本文档记录 TsaoTai ORM 通用 CRUD 扩展包的所有重要更新。格式参考 [Keep a Changelog](https://keepachangelog.com/zh-CN/1.0.0/) 规范。

***

## [2026.1.2] - 2026-06-03

### ✨ 新增

- ✅ **CrudController 基类**：直接控制器继承方式，无需额外创建 Model
  - 支持配置表名、必填字段、关联关系
  - 内置完整 CRUD 方法：list()、get()、save()、delete()、all()、relations()
  - 支持软删除、状态字段、自定义排序
  - 提供钩子方法：beforeSave、afterSave、beforeDelete、afterDelete
  - 支持关联数据加载，用于下拉选择

- ✅ **CrudModel 基类**：Model 继承方式，适合复杂业务逻辑
  - 基于 ThinkORM，支持链式调用
  - 内置分页列表、单条查询、保存、软删除等方法
  - 支持关联数据加载

- ✅ **全局辅助函数**：提供便捷的函数调用方式
  - `crud_list()` - 分页列表
  - `crud_get()` - 获取单条
  - `crud_save()` - 保存数据
  - `crud_delete()` - 删除数据
  - `crud_all()` - 获取全部

- ✅ **服务提供者**：支持 ThinkPHP 8 自动注册

### 📚 文档更新

- ✅ 新增 README.md，包含完整的使用说明
- ✅ 新增 CHANGELOG.md，记录版本更新

### 🔧 技术实现

- ✅ **零配置启动**：只需继承基类并配置表名即可使用
- ✅ **约定优于配置**：默认遵循统一表结构规范（delete_time 软删除、status 状态字段）
- ✅ **数据库无关**：使用 ThinkPHP Db 抽象层，支持 SQLite/MySQL/PostgreSQL
- ✅ **钩子机制**：通过钩子方法实现特殊业务逻辑扩展
- ✅ **关联数据支持**：内置关联数据加载方法，用于表单下拉选择

---

## [2026.1.1] - 2026-06-02

### ✨ 项目初始化

- ✅ 创建 tsaotai-orm 扩展包结构
- ✅ 配置 composer.json，支持 ThinkPHP 8
- ✅ 定义命名空间和自动加载规则