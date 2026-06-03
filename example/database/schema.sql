-- ==============================================
-- TsaoTai ORM 使用示例 - 数据库表结构
-- ==============================================

-- 岗位序列表
CREATE TABLE IF NOT EXISTS `tsaotai_position_series` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `intro` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);

-- 岗位表
CREATE TABLE IF NOT EXISTS `tsaotai_position` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `intro` TEXT,
    `series_id` TEXT NOT NULL,
    `level` TEXT,
    `stage` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);

-- 协同层级表
CREATE TABLE IF NOT EXISTS `tsaotai_position_level` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `level` TEXT,
    `intro` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);

-- 业务阶段表
CREATE TABLE IF NOT EXISTS `tsaotai_position_stage` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `intro` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);

-- 传统部门表
CREATE TABLE IF NOT EXISTS `tsaotai_position_department` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `intro` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);

-- 传统岗位表
CREATE TABLE IF NOT EXISTS `tsaotai_position_traditional` (
    `id` TEXT PRIMARY KEY,
    `title` TEXT NOT NULL,
    `department_id` TEXT,
    `intro` TEXT,
    `sort` INTEGER DEFAULT 0,
    `status` INTEGER DEFAULT 1,
    `create_time` TEXT,
    `update_time` TEXT,
    `delete_time` TEXT
);