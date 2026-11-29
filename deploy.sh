#!/usr/bin/env bash
# 「非FA 世界杯 2026」Linux / macOS 一键部署与启动脚本
# 用法：./deploy.sh  或  APP_PORT=8081 NO_SERVE=1 ./deploy.sh
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_NAME="${DB_NAME:-world_cup_dev}"
DB_USER="${DB_USER:-world_cup_dev}"
DB_PASS="${DB_PASS:-}"
APP_PORT="${APP_PORT:-8080}"
NO_SERVE="${NO_SERVE:-0}"

step() { printf '\n==> %s\n' "$1"; }

step "1/6 检测 PHP 与 MySQL 环境"
command -v php >/dev/null 2>&1 || { echo "错误：未找到 php，请先安装 PHP 8.2+。" >&2; exit 1; }
php -v | head -n 1

step "2/6 检查 Composer 依赖"
if [ ! -f "$ROOT/vendor/autoload.php" ]; then
    command -v composer >/dev/null 2>&1 || { echo "错误：缺少 vendor/autoload.php 且未找到 composer。" >&2; exit 1; }
    composer install --prefer-dist --no-interaction
else
    echo "vendor/autoload.php 已就绪，跳过 composer install。"
fi

step "3/6 初始化本机配置 (config/web.local.php & config/db.local.php)"
php "$ROOT/init.php"

if [ -n "$DB_PASS" ] || grep -Eq 'REPLACE_WITH_LOCAL_DB_PASSWORD|your_password' "$ROOT/config/db.local.php"; then
    if [ -z "$DB_PASS" ]; then
        read -rp "MySQL Host [$DB_HOST]: " v; DB_HOST="${v:-$DB_HOST}"
        read -rp "MySQL Port [$DB_PORT]: " v; DB_PORT="${v:-$DB_PORT}"
        read -rp "Database Name [$DB_NAME]: " v; DB_NAME="${v:-$DB_NAME}"
        read -rp "MySQL Username [$DB_USER]: " v; DB_USER="${v:-$DB_USER}"
        read -rsp "MySQL Password: " DB_PASS; echo
    fi
    cat > "$ROOT/config/db.local.php" <<EOF
<?php
return [
    'dsn' => 'mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_NAME}',
    'username' => '${DB_USER}',
    'password' => '${DB_PASS}',
];
EOF
    echo "已更新 config/db.local.php。"
fi

step "4/6 检测数据库状态并按需导入 data/install.sql"
DB_INFO="$(php -r '
$db = require "config/db.local.php";
$pdo = new PDO($db["dsn"], $db["username"], $db["password"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$accounts = in_array("account", $tables, true) ? (int)$pdo->query("SELECT COUNT(*) FROM account")->fetchColumn() : 0;
preg_match("/host=([^;]+)/", $db["dsn"], $mh);
preg_match("/port=([^;]+)/", $db["dsn"], $mp);
preg_match("/dbname=([^;]+)/", $db["dsn"], $md);
printf("%d\t%d\t%s\t%s\t%s\t%s\t%s", count($tables), $accounts, $mh[1] ?? "127.0.0.1", $mp[1] ?? "3306", $md[1] ?? "", $db["username"], $db["password"]);
')"
IFS=$'\t' read -r TABLE_COUNT ACCOUNT_COUNT CFG_HOST CFG_PORT CFG_NAME CFG_USER CFG_PASS <<< "$DB_INFO"

if [ "$TABLE_COUNT" -eq 0 ]; then
    echo "检测到空库 ($CFG_NAME)，正在导入 data/install.sql ..."
    if command -v mysql >/dev/null 2>&1; then
        MYSQL_PWD="$CFG_PASS" mysql -h "$CFG_HOST" -P "$CFG_PORT" -u "$CFG_USER" --default-character-set=utf8mb4 "$CFG_NAME" < "$ROOT/data/install.sql"
    else
        php -r '$db = require "config/db.local.php"; $pdo = new PDO($db["dsn"], $db["username"], $db["password"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); $pdo->exec(file_get_contents("data/install.sql"));'
    fi
    echo "data/install.sql 导入完成！"
else
    echo "数据库 $CFG_NAME 已有 $TABLE_COUNT 张表，跳过 SQL 导入。"
fi

step "5/6 运行环境体检与管理员账号检查"
php yii environment/check

if [ "$ACCOUNT_COUNT" -eq 0 ]; then
    echo "当前数据库尚无管理员账号，下面进入交互式创建管理员："
    php yii account/create-admin
else
    echo "已存在 $ACCOUNT_COUNT 个管理员账号，跳过创建。"
fi

if [ "$NO_SERVE" = "1" ]; then
    echo "部署完成（NO_SERVE=1，未启动开发服务器）。"
    exit 0
fi

step "6/6 启动本地服务 -> http://127.0.0.1:${APP_PORT}/"
echo "访问首页：http://127.0.0.1:${APP_PORT}/"
echo "管理后台：http://127.0.0.1:${APP_PORT}/admin/login"
exec php yii serve 127.0.0.1 --port="$APP_PORT"
