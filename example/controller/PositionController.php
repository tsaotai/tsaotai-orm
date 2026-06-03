<?php
// ==============================================
// TsaoTai ORM 使用示例 - 岗位控制器
// ==============================================

namespace app\controller\position;

use tsaotai\orm\Crud;

class Position extends Crud
{
    protected $table = 'tsaotai_position';
    protected $requiredFields = ['title', 'series_id'];
    
    protected $relations = [
        'series_id' => ['tsaotai_position_series', 'title', 'id'],
        'level' => ['tsaotai_position_level', 'title', 'id'],
        'stage' => ['tsaotai_position_stage', 'title', 'id'],
    ];
    
    protected function beforeDelete($id)
    {
        $count = $this->db->table('tsaotai_position')
            ->where('parent_id', $id)->count();
        return $count == 0 ? true : '该岗位下存在子岗位，无法删除';
    }
    
    protected function applyFilters($query)
    {
        if ($seriesId = input('series_id')) {
            $query->where('series_id', $seriesId);
        }
        if ($level = input('level')) {
            $query->where('level', $level);
        }
        if ($keyword = input('keyword')) {
            $query->where('title', 'like', "%{$keyword}%");
        }
    }
}

class Series extends Crud
{
    protected $table = 'tsaotai_position_series';
    
    protected function beforeDelete($id)
    {
        $count = $this->db->table('tsaotai_position')
            ->where('series_id', $id)->count();
        return $count == 0 ? true : '该序列下存在岗位，无法删除';
    }
}