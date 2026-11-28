# wa-mongo-demo

MongoDB + PHP Git 部署演示站。

## 面板创建站点

- 网站 → 添加站点 → Git 部署
- 仓库：`https://github.com/qdnice/wa-mongo-demo.git`
- 分支：`main`
- 根目录留空或自定义
- PHP 版本：8.5

站点创建后安装 PHP MongoDB 扩展：

```bash
apt install php8.5-mongodb
systemctl reload php8.5-fpm
```

本地 MongoDB 默认连接：

```text
mongodb://127.0.0.1:27017
数据库：mongo_demo
集合：posts
```

## 数据库演示内容

将仓库 `database/mongo_demo.json` 通过面板：

```text
数据库 → MongoDB → 数据库 → 点击备份 → 导入备份
```

导入到 `mongo_demo` 数据库。

也可以直接访问页面右侧「发布文章」写入演示数据。

## 修改连接

编辑 `config.php` 或设置环境变量：

```text
MONGO_URI
MONGO_DB
```
