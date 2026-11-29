# 课程提交清单与打包方法

本文件锁定课程设计的最终提交内容、从哪个提交打包、以及由谁寄送。部署与启动步骤不在这里重复，见 `docs/部署文档.md`。

**当前状态：清单与步骤已定稿，最终 SHA 待 W23 独立验收通过后填写。**

## 1. 适用范围

- 打包对象是 main 分支上通过 W23 验收的那个提交，不是随手一次 push。
- 本文件只交清单和步骤，不含任何压缩包；发行 ZIP 不进仓库。
- 前提：`data/team/` 六项、`data/personal/` 十二份已经合并到 main。

## 2. 提交内容一览

| 类别 | 路径 | 数量 | 说明 |
| --- | --- | --- | --- |
| 源码 | 仓库根目录（`controllers/`、`models/`、`views/`、`config/`、`commands/`、`migrations/`、`web/`、`tests/`） | — | PHP 8.2 + Yii2 Basic；依赖由 `composer.lock` 锁定 |
| 数据库 | `data/install.sql` | 1 | 12 张业务表（另含 Yii 的 `migration` 表）建表与初始数据，空库可一次恢复 |
| 样本 | `data/seed/` | 5 | `world-cup-2026.csv`、`world-cup-sample.csv`、`national-teams-2026.csv`、`venues-2026.csv`、`highlights-2026.csv` |
| 团队交付 | `data/team/` | 6 | 需求、设计、实现、用户手册、部署、项目展示 |
| 个人作业 | `data/personal/` | 12 | 四位成员各三份 |

## 3. 核对清单

### 3.1 六项团队交付

命名规则：`队名_交付物(学号1_学号2_学号3_学号4)`，四位学号顺序固定为 2412712、2410824、2410868、2413174。

| 交付物 | 文件 | 大小 |
| --- | --- | --- |
| 需求文档 | `星河工坊_需求文档(2412712_2410824_2410868_2413174).pdf` | 1.27 MB |
| 设计文档 | `星河工坊_设计文档(2412712_2410824_2410868_2413174).pdf` | 1.84 MB |
| 实现文档 | `星河工坊_实现文档(2412712_2410824_2410868_2413174).pdf` | 2.02 MB |
| 用户手册 | `星河工坊_用户手册(2412712_2410824_2410868_2413174).pdf` | 2.79 MB |
| 部署文档 | `星河工坊_部署文档(2412712_2410824_2410868_2413174).pdf` | 1.50 MB |
| 项目展示 | `星河工坊_项目展示(2412712_2410824_2410868_2413174).pptx` | 6.86 MB |

逐项确认：文件名不含占位符（`队名`、`学号1`）、队名是「星河工坊」、四个学号与本人一致、每个 PDF 能翻到最后一页不报错。

### 3.2 十二份个人作业

| 学号 | 姓名 | 作业1 | 作业2 | 作业3 |
| --- | --- | --- | --- | --- |
| 2412712 | 王子楸 | ✓ | ✓ | ✓ |
| 2410824 | 王艺霖 | ✓ | ✓ | ✓ |
| 2410868 | 孙锘梵 | ✓ | ✓ | ✓ |
| 2413174 | 郭嘉睿 | ✓ | ✓ | ✓ |

命名统一为 `作业N(学号_姓名).zip`，目录内另有 `README.md` 记录归档清单。

### 3.3 代码与 SQL

- `composer.json` 与 `composer.lock` 都在，两者版本一致，可用 `composer validate --strict` 复核。
- `data/install.sql` 覆盖 12 张业务表（另含 `migration` 表），导入空库后 `php yii migrate` 应提示无事可做。
- 仓库内检索不到数据库密码、`cookieValidationKey` 与 GitHub token：`git grep -n -i -E "password|secret|token"` 只看配置模板，不含真实值。
- 本机配置文件 `config/db.local.php`、`config/web.local.php` 被 `.gitignore` 忽略，不在提交里。

### 3.4 样本来源

- 赛事实样本的来源 URL 与核对日期写在 `data/seed/world-cup-2026.csv` 的 `source_url`、`source_checked_at` 两列，页面上以「官方来源 · 核对于 2026-11-13（UTC）」显示。
- 演示样本（`demo-classroom` 与后台新建的 `demo-*`）在页面上始终标「演示数据」。
- 赛制与淘汰赛映射见 `docs/fixture-draw.md`，演示操作顺序见 `docs/demo.md`。

## 4. 从最终提交打包

先确认 W23 已通过，再记录打包用的提交：

```bash
git switch main
git pull
git log -1 --format='%H %s'
```

用该 SHA 出包，不带工作区改动、不带 `.git`：

```bash
git archive --format=zip --output="星河工坊_课程提交(2412712_2410824_2410868_2413174).zip" <SHA>
```

Windows 上若 `git archive` 的中文文件名解压后乱码，改用克隆副本打包：

```powershell
git clone --depth 1 https://github.com/kleedaisuki/webdev-homework-2.0.git release-copy
Remove-Item release-copy\.git -Recurse -Force
Compress-Archive -Path release-copy\* -DestinationPath "星河工坊_课程提交(2412712_2410824_2410868_2413174).zip"
```

打包后核对：

```bash
unzip -l 星河工坊_课程提交\(2412712_2410824_2410868_2413174\).zip | wc -l
sha256sum 星河工坊_课程提交\(2412712_2410824_2410868_2413174\).zip
```

## 5. 发行包结构

```text
星河工坊_课程提交(2412712_2410824_2410868_2413174)/
├─ README.md                启动方式与环境表
├─ composer.json / composer.lock
├─ config/ controllers/ models/ views/ commands/ migrations/ web/ tests/
├─ data/
│  ├─ install.sql           12 张业务表 + 初始数据
│  ├─ seed/                 五个 CSV 样本
│  ├─ team/                 六项团队交付
│  └─ personal/             十二份个人作业
└─ docs/                    设计、实现、部署、演示、验收记录
```

## 6. 不提交的东西

- `config/db.local.php`、`config/web.local.php`：含本机数据库密码与随机 `cookieValidationKey`。
- `vendor/`、`runtime/`、`web/assets/`、`*.log`、`.env`、`auth.json`：可重新生成，或在本地泄漏信息。
- 发行 ZIP 本身：只交给课程邮箱，不提交进仓库。
- 个人作业里的隐私：作业 1 的抓包截图、作业 3 的 WordPress 配置页若出现账号、邮箱或内网地址，提交前先打码。

## 7. 提交与责任

- 收件地址：`nkdbis_homework@163.com`
- 期限：2026 年 11 月 30 日
- 组长负责寄送邮件，并在寄出后联系助教约定演示时间；组员在组长寄出前确认清单无缺项。
- 邮件正文建议写四项：队名与四位学号、仓库地址与打包提交 SHA、六项团队交付与十二份个人作业的份数、演示可用的时间窗口。

## 8. 已知边界

- 项目展示交付的是 `.pptx` 而非 PDF，课程未强制转 PDF，评审若需 PDF 可在 PowerPoint 里另存。
- 作业 3 的 WordPress 包体积较大，邮件附件通常放不下，需要网盘链接或学校邮箱的大附件功能。
- W23 未通过之前不打包：W23 若发现问题（下载入口、命名、可解压性），打包要等修复合并后重做。
