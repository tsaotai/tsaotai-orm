<?php

if (!function_exists('crud_list')) {
    function crud_list(string $modelClass, array $where = [], int $page = 1, int $limit = 20): array
    {
        $controller = new $modelClass();
        return $controller->list($where, $page, $limit);
    }
}

if (!function_exists('crud_get')) {
    function crud_get(string $modelClass, $id)
    {
        $controller = new $modelClass();
        return $controller->get($id);
    }
}

if (!function_exists('crud_save')) {
    function crud_save(string $modelClass, array $data, $id = null)
    {
        $controller = new $modelClass();
        return $controller->save($data, $id);
    }
}

if (!function_exists('crud_delete')) {
    function crud_delete(string $modelClass, $id): bool
    {
        $controller = new $modelClass();
        return $controller->delete($id);
    }
}

if (!function_exists('crud_all')) {
    function crud_all(string $modelClass, array $where = []): array
    {
        $controller = new $modelClass();
        return $controller->all($where);
    }
}