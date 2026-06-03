<?php
// ==============================================
// TsaoTai ORM 使用示例 - 路由配置
// ==============================================

use think\facade\Route;

// ==============================================
// 方式一：自动资源路由（推荐）
// ==============================================

// 岗位管理路由
Route::resource('position', 'position/PositionController');

// 岗位序列路由
Route::resource('series', 'position/SeriesController');

// ==============================================
// 方式二：手动路由（如需自定义）
// ==============================================

/*
// 岗位管理
Route::get('position', 'position/PositionController@list');
Route::get('position/:id', 'position/PositionController@get');
Route::post('position', 'position/PositionController@save');
Route::put('position/:id', 'position/PositionController@save');
Route::delete('position/:id', 'position/PositionController@delete');
Route::get('position/all', 'position/PositionController@all');
Route::get('position/relations', 'position/PositionController@relations');

// 岗位序列
Route::get('series', 'position/SeriesController@list');
Route::get('series/:id', 'position/SeriesController@get');
Route::post('series', 'position/SeriesController@save');
Route::put('series/:id', 'position/SeriesController@save');
Route::delete('series/:id', 'position/SeriesController@delete');
Route::get('series/all', 'position/SeriesController@all');
*/

// ==============================================
// 生成的 API 接口列表
// ==============================================

/*
GET    /position          → 分页列表
GET    /position/:id      → 获取单条
POST   /position          → 新增
PUT    /position/:id      → 更新
DELETE /position/:id      → 删除
GET    /position/all      → 获取全部（下拉选择）
GET    /position/relations → 获取关联数据

GET    /series            → 分页列表
GET    /series/:id        → 获取单条
POST   /series            → 新增
PUT    /series/:id        → 更新
DELETE /series/:id        → 删除
GET    /series/all        → 获取全部（下拉选择）
GET    /series/relations  → 获取关联数据
*/