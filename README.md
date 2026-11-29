# 世界杯专题站

互联网数据库开发课程实验，使用 PHP、Yii2 Basic 和 MySQL，在本地运行。

## 实验环境

以下为 2026-11-13 的实测环境：

| 项目 | 版本 / 配置 |
| --- | --- |
| 操作系统 | Windows |
| PHP CLI | 8.2.12 |
| 框架 | Yii2 Basic，Yii 2.0.55 |
| 依赖管理 | Composer 2.11.2，版本由 `composer.lock` 锁定 |
| 数据库 | MySQL Community Server 8.4.9 |
| 字符集 / 排序规则 | `utf8mb4` / `utf8mb4_unicode_ci` |
| 时区 | PHP / Yii 使用 UTC，MySQL 会话使用 `+00:00` |
| Web 根目录 | `web/` |
| 本地访问地址 | `http://127.0.0.1:8080/` |

PHP 需启用 `ctype`、`mbstring`、`openssl`、`PDO` 和 `pdo_mysql` 扩展。

## 一键部署与启动

在已创建好 MySQL 空库（`utf8mb4`）后，可直接运行根目录的一键部署脚本，自动完成依赖检查、本机配置初始化、空库导入 `data/install.sql`、环境体检、管理员创建及启动服务：

- **Windows（PowerShell）**：`.\deploy.ps1`（可选参数：`-DbPort 3307 -AppPort 8080 -NoServe`）
- **Linux / macOS（Bash）**：`bash deploy.sh`（可选环境变量：`DB_PORT=3306 APP_PORT=8080 NO_SERVE=1`）

## 手动部署与文档

环境准备、手动安装、启动和验收见[部署文档](docs/部署文档.md)。首次部署可导入 `data/install.sql` 到 MySQL 空库，也可用迁移和种子重建。每个空库选择一种方式，再初始化管理员。

- [需求文档](docs/需求文档.md)、[设计文档](docs/设计文档.md)、[实现文档](docs/实现文档.md)和[用户手册](docs/用户手册.md)
- [演示提纲](docs/showcase.md)和[展示 PPTX](data/team/星河工坊_项目展示%282412712_2410824_2410868_2413174%29.pptx)
- [赛事对阵与接口说明](docs/fixture-draw.md)
- [W01 工程初始化与验收](docs/w01-validation.md)和[历史归档](docs/history/)
