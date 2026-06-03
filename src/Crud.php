<?php
namespace tsaotai\orm;

use think\Controller;
use think\Db;
use think\db\Query;

abstract class Crud extends Controller
{
    protected $table = '';
    protected $connection = '';
    protected $primaryKey = 'id';
    protected $softDeleteField = 'delete_time';
    protected $statusField = 'status';
    protected $defaultOrder = 'sort desc, create_time desc';
    protected $requiredFields = ['title'];
    protected $relations = [];
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = $this->connection ? Db::connect($this->connection) : Db::connect();
    }

    public function list()
    {
        $page = input('page', 1);
        $limit = input('limit', 20);

        $query = $this->db->table($this->table)->where($this->softDeleteField, null);
        $this->applyFilters($query);

        $total = $query->count();
        $list = $query->order($this->defaultOrder)
            ->page($page, $limit)
            ->select()->toArray();

        $list = $this->formatList($list);

        return json([
            'code' => 0,
            'msg' => 'success',
            'count' => $total,
            'data' => $list
        ]);
    }

    public function get($id = null)
    {
        $id = $id ?? input('id');
        if (!$id) {
            return json(['code' => 1, 'msg' => '缺少ID']);
        }

        $data = $this->db->table($this->table)
            ->where($this->primaryKey, $id)
            ->where($this->softDeleteField, null)
            ->find();

        if ($data) {
            $data = $this->formatData($data);
            return json(['code' => 0, 'msg' => 'success', 'data' => $data]);
        }
        return json(['code' => 1, 'msg' => '数据不存在']);
    }

    public function save()
    {
        $id = input('id');
        $data = $this->request->post();

        foreach ($this->requiredFields as $field) {
            if (!isset($data[$field]) || (is_string($data[$field]) && trim($data[$field]) === '')) {
                return json(['code' => 1, 'msg' => "字段 {$field} 不能为空"]);
            }
        }

        $data = $this->beforeSave($data);

        if ($id) {
            $data['update_time'] = date('Y-m-d H:i:s');
            $result = $this->db->table($this->table)
                ->where($this->primaryKey, $id)
                ->update($data);
        } else {
            $data[$this->primaryKey] = $this->generate_uuid();
            $data['create_time'] = date('Y-m-d H:i:s');
            $data['update_time'] = date('Y-m-d H:i:s');
            $data[$this->statusField] = 1;
            $result = $this->db->table($this->table)->insert($data);
        }

        $this->afterSave($data);

        if ($result) {
            return json(['code' => 0, 'msg' => '保存成功', 'data' => $data]);
        }
        return json(['code' => 1, 'msg' => '保存失败']);
    }

    public function delete($id = null)
    {
        $id = $id ?? input('id');
        if (!$id) {
            return json(['code' => 1, 'msg' => '缺少ID']);
        }

        $checkResult = $this->beforeDelete($id);
        if ($checkResult !== true) {
            return json(['code' => 1, 'msg' => $checkResult ?: '删除失败']);
        }

        $result = $this->db->table($this->table)
            ->where($this->primaryKey, $id)
            ->update([
                $this->softDeleteField => date('Y-m-d H:i:s'),
                $this->statusField => 0
            ]);

        $this->afterDelete($id);

        if ($result) {
            return json(['code' => 0, 'msg' => '删除成功']);
        }
        return json(['code' => 1, 'msg' => '删除失败']);
    }

    public function all()
    {
        $query = $this->db->table($this->table)->where($this->softDeleteField, null);
        $this->applyFilters($query);

        $list = $query->order($this->defaultOrder)->select()->toArray();
        return json(['code' => 0, 'msg' => 'success', 'data' => $list]);
    }

    public function relations()
    {
        $result = [];
        foreach ($this->relations as $field => $config) {
            if (count($config) >= 3) {
                list($table, $labelField, $valueField) = $config;
                $result[$field] = $this->db->table($table)
                    ->where($this->softDeleteField, null)
                    ->where($this->statusField, 1)
                    ->order('sort desc')
                    ->select()->toArray();
            }
        }
        return json(['code' => 0, 'msg' => 'success', 'data' => $result]);
    }

    protected function applyFilters(Query $query)
    {
        $where = $this->buildWhere();
        foreach ($where as $key => $value) {
            if (is_array($value) && count($value) >= 2) {
                $query->where($key, $value[0], $value[1]);
            } else {
                $query->where($key, $value);
            }
        }
    }

    protected function buildWhere(): array
    {
        return [];
    }

    protected function formatList(array $list): array
    {
        return $list;
    }

    protected function formatData($data)
    {
        return $data;
    }

    protected function beforeSave(array $data): array
    {
        return $data;
    }

    protected function afterSave(array $data): void
    {
    }

    protected function beforeDelete($id)
    {
        return true;
    }

    protected function afterDelete($id): void
    {
    }

    protected function generate_uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    protected function getDb(): Query
    {
        return $this->db;
    }

    protected function table($table = null)
    {
        return $this->db->table($table ?: $this->table);
    }
}