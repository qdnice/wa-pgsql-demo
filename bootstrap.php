<?php
/**
 * PostgreSQL 演示站数据库引导：
 * 数据库被删除后，首次访问自动创建，避免重新部署后 08006 错误。
 */
function pg_demo_pdo(array $config): PDO
{
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $config['host'], $config['port'], $config['database']);
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        return new PDO($dsn, $config['user'], $config['password'], $options);
    } catch (PDOException $e) {
        $message = $e->getMessage();
        if (strpos($message, 'does not exist') === false && strpos($message, '08006') === false) {
            throw $e;
        }
        // 连接 postgres 维护库，创建演示数据库。
        $adminDsn = sprintf('pgsql:host=%s;port=%d;dbname=postgres', $config['host'], $config['port']);
        $admin = new PDO($adminDsn, $config['user'], $config['password'], $options);
        $db = str_replace('"', '""', $config['database']);
        $user = str_replace('"', '""', $config['user']);
        try {
            $admin->exec('CREATE DATABASE "' . $db . '" OWNER "' . $user . '"');
        } catch (PDOException $createError) {
            if (strpos($createError->getMessage(), 'already exists') === false) {
                throw $createError;
            }
        }
        return new PDO($dsn, $config['user'], $config['password'], $options);
    }
}
