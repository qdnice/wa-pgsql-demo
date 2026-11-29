# wa-pgsql-demo

PostgreSQL + PHP Git 部署演示站。

## 功能

- 自动创建 `posts` 表
- 自动初始化演示文章
- 发布文章
- 文章详情页

## 默认连接

```text
主机：127.0.0.1
端口：5432
数据库：pg_demo
用户：pgdemo
密码：pgdemo_pass
```

## 面板部署

- 网站 → 添加站点 → Git 部署
- 仓库：`https://github.com/qdnice/wa-pgsql-demo.git`
- 分支：`main`
- PHP 版本：8.5

需要 PHP pgsql 扩展：

```bash
apt install php8.5-pgsql
systemctl reload php8.5-fpm
```

## 数据库初始化

```bash
runuser -u postgres -- psql -f init.sql
```
