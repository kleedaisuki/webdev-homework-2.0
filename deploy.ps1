<#
.SYNOPSIS
    「非FA 世界杯 2026」Windows 一键部署与启动脚本。
.DESCRIPTION
    自动完成：环境检测 -> 依赖安装(按需) -> 生成本机配置 -> 空库自动导入 data/install.sql
    -> 环境体检 -> 交互创建管理员(若尚无账号) -> 启动本地 Yii2 服务。
.EXAMPLE
    .\deploy.ps1
    .\deploy.ps1 -DbPort 3307 -AppPort 8080
    .\deploy.ps1 -NoServe
#>
[CmdletBinding()]
param(
    [string]$DbHost = '127.0.0.1',
    [int]$DbPort = 3306,
    [string]$DbName = 'world_cup_dev',
    [string]$DbUser = 'world_cup_dev',
    [string]$DbPassword = '',
    [int]$AppPort = 8080,
    [switch]$SkipInstallSql,
    [switch]$NoServe
)

$ErrorActionPreference = 'Stop'
$Root = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $Root

function Write-Step([string]$msg) {
    Write-Host "`n==> $msg" -ForegroundColor Cyan
}

function Find-Executable([string]$name, [string[]]$fallbacks) {
    $cmd = Get-Command $name -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    foreach ($p in $fallbacks) {
        if (Test-Path $p) { return $p }
    }
    return $null
}

Write-Step '1/6 检测 PHP 与 MySQL 环境'
$php = Find-Executable 'php' @(
    'A:\xmapp\php\php.exe',
    'C:\xampp\php\php.exe',
    'D:\xampp\php\php.exe',
    'C:\php\php.exe'
)
if (-not $php) {
    throw '未找到 php.exe，请先安装 PHP 8.2+ 并加入 PATH。'
}
Write-Host "使用 PHP: $php"
& $php -v | Select-Object -First 1

$mysql = Find-Executable 'mysql' @(
    'C:\Program Files\MySQL\MySQL Server 8.4\bin\mysql.exe',
    'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe',
    'A:\xmapp\mysql\bin\mysql.exe',
    'C:\xampp\mysql\bin\mysql.exe'
)

Write-Step '2/6 检查 Composer 依赖'
if (-not (Test-Path (Join-Path $Root 'vendor\autoload.php'))) {
    $composer = Find-Executable 'composer' @('C:\ProgramData\ComposerSetup\bin\composer.bat')
    if (-not $composer) {
        throw '缺少 vendor/autoload.php 且未找到 composer，请先安装 Composer 或补齐 vendor 目录。'
    }
    & $composer install --prefer-dist --no-interaction
} else {
    Write-Host 'vendor/autoload.php 已就绪，跳过 composer install。'
}

Write-Step '3/6 初始化本机配置 (config/web.local.php & config/db.local.php)'
& $php (Join-Path $Root 'init.php')

$dbLocalPath = Join-Path $Root 'config\db.local.php'
$dbLocalContent = Get-Content $dbLocalPath -Raw -Encoding UTF8
$needsConfig = $DbPassword -ne '' -or ($dbLocalContent -match 'REPLACE_WITH_LOCAL_DB_PASSWORD|your_password')
if ($needsConfig) {
    if ($DbPassword -eq '') {
        Write-Host '检测到 config/db.local.php 尚未填写有效密码，请输入本机数据库连接信息（直接回车使用括号内默认值）：' -ForegroundColor Yellow
        $inHost = Read-Host "MySQL Host ($DbHost)"
        if ($inHost) { $DbHost = $inHost }
        $inPort = Read-Host "MySQL Port ($DbPort)"
        if ($inPort) { $DbPort = [int]$inPort }
        $inName = Read-Host "Database Name ($DbName)"
        if ($inName) { $DbName = $inName }
        $inUser = Read-Host "MySQL Username ($DbUser)"
        if ($inUser) { $DbUser = $inUser }
        $secPwd = Read-Host 'MySQL Password' -AsSecureString
        $bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secPwd)
        try { $DbPassword = [Runtime.InteropServices.Marshal]::PtrToStringAuto($bstr) } finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr) }
    }
    $phpConfig = @"
<?php
return [
    'dsn' => 'mysql:host=$DbHost;port=$DbPort;dbname=$DbName',
    'username' => '$DbUser',
    'password' => '$DbPassword',
];
"@
    Set-Content -Path $dbLocalPath -Value $phpConfig -Encoding UTF8
    Write-Host '已更新 config/db.local.php。'
}

Write-Step '4/6 检测数据库状态并按需导入 data/install.sql'
$dbCheckCode = @'
$db = require "config/db.local.php";
$pdo = new PDO($db["dsn"], $db["username"], $db["password"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$accounts = in_array("account", $tables, true) ? (int)$pdo->query("SELECT COUNT(*) FROM account")->fetchColumn() : 0;
preg_match("/host=([^;]+)/", $db["dsn"], $mh);
preg_match("/port=([^;]+)/", $db["dsn"], $mp);
preg_match("/dbname=([^;]+)/", $db["dsn"], $md);
echo json_encode([
    "tables" => count($tables),
    "accounts" => $accounts,
    "host" => $mh[1] ?? "127.0.0.1",
    "port" => $mp[1] ?? "3306",
    "dbname" => $md[1] ?? "",
    "user" => $db["username"],
    "pass" => $db["password"],
]);
'@
$dbInfoJson = & $php -r $dbCheckCode
if ($LASTEXITCODE -ne 0) {
    throw '无法连接 MySQL，请先确认 MySQL 已启动且 config/db.local.php 中的库名、端口和账号密码正确。'
}
$dbInfo = $dbInfoJson | ConvertFrom-Json

if ($dbInfo.tables -eq 0 -and (-not $SkipInstallSql)) {
    $sqlFile = Join-Path $Root 'data\install.sql'
    if (-not (Test-Path $sqlFile)) {
        throw "未找到 $sqlFile"
    }
    Write-Host "检测到空库 ($($dbInfo.dbname))，正在导入 data/install.sql ..." -ForegroundColor Yellow
    if ($mysql) {
        $env:MYSQL_PWD = $dbInfo.pass
        try {
            Get-Content $sqlFile -Raw -Encoding UTF8 | & $mysql -h $dbInfo.host -P $dbInfo.port -u $dbInfo.user --default-character-set=utf8mb4 $dbInfo.dbname
            if ($LASTEXITCODE -ne 0) { throw 'mysql 导入失败。' }
        } finally {
            Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
        }
    } else {
        & $php -r '$db = require "config/db.local.php"; $pdo = new PDO($db["dsn"], $db["username"], $db["password"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); $pdo->exec(file_get_contents("data/install.sql"));'
        if ($LASTEXITCODE -ne 0) { throw 'PDO 导入 data/install.sql 失败。' }
    }
    Write-Host 'data/install.sql 导入完成！' -ForegroundColor Green
} else {
    Write-Host "数据库 $($dbInfo.dbname) 已有 $($dbInfo.tables) 张表，跳过 SQL 导入（防止覆盖已有数据）。"
}

Write-Step '5/6 运行环境体检与管理员账号检查'
& $php yii environment/check
if ($LASTEXITCODE -ne 0) {
    throw 'environment/check 未通过，请根据上方提示修正后再重试。'
}

if ($dbInfo.accounts -eq 0) {
    Write-Host '当前数据库尚无管理员账号，下面进入交互式创建管理员：' -ForegroundColor Yellow
    & $php yii account/create-admin
} else {
    Write-Host "已存在 $($dbInfo.accounts) 个管理员账号，跳过创建（如需新增可运行 php yii account/create-admin）。"
}

if ($NoServe) {
    Write-Host "`n部署完成（已指定 -NoServe，未启动开发服务器）。" -ForegroundColor Green
    exit 0
}

Write-Step "6/6 启动本地服务 -> http://127.0.0.1:$AppPort/"
Write-Host "访问首页：http://127.0.0.1:$AppPort/" -ForegroundColor Green
Write-Host "管理后台：http://127.0.0.1:$AppPort/admin/login" -ForegroundColor Green
Write-Host "按 Ctrl+C 停止服务。`n"
& $php yii serve 127.0.0.1 --port=$AppPort
