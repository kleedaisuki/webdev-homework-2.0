<?php
/**
 * 用途：星河工坊四位成员的真实姓名、学号、头像、W01-W24 Issue 分工、数据表与 MVC 成果映射。
 *      严格对齐《世界杯专题站一周开发计划.xlsx》的成员 1-4、排期与交付归属。
 * 作者：zhixiu-feng；星河工坊信息对齐
 */

$repository = 'https://github.com/kleedaisuki/webdev-homework-2.0';
return [
    'member-1' => [
        'number' => '01',
        'name' => '王子楸',
        'student_id' => '2412712',
        'avatar' => '/images/members/wangziqiu.jpg',
        'role' => '组长 · 工程基线、权限与整站整合',
        'summary' => '担任组长统筹一周 7 天迭代与整站整合；负责工程初始化、管理员认证入口、首页总览与精选集锦展示、课程作业下载中心、个人作业归档、整站视觉样本及团队项目展示。',
        'issues' => [
            ['id' => 'W01', 'day' => 'D1', 'title' => '初始化世界杯专题站工程', 'scope' => 'README、Composer 锁文件、config/、web/'],
            ['id' => 'W05', 'day' => 'D2', 'title' => '实现管理员登录与后台入口', 'scope' => 'account 迁移、Account/LoginForm、认证控制器及视图'],
            ['id' => 'W09', 'day' => 'D3', 'title' => '实现世界杯首页及前后台布局', 'scope' => '首页、精选集锦、共用布局与导航'],
            ['id' => 'W13', 'day' => 'D4', 'title' => '提供团队与个人作业下载', 'scope' => '下载控制器、视图、前台导航'],
            ['id' => 'W17', 'day' => 'D5', 'title' => '联通世界杯首页与两条用户旅程', 'scope' => '专题首页、导航、后台首页'],
            ['id' => 'W20', 'day' => 'D6', 'title' => '交付世界杯项目展示 PPT', 'scope' => '/data/team/ 下的项目展示 PPTX'],
        ],
        'tables' => ['account', 'highlight', 'migration'],
        'mvc' => [
            'model' => 'models/Account.php、models/LoginForm.php、models/Highlight.php、models/CourseworkFiles.php',
            'view' => 'views/auth/login.php、views/layouts/main.php、views/site/index.php、views/admin/index.php、views/download/index.php',
            'controller' => 'controllers/AuthController.php、controllers/AdminBaseController.php、controllers/AdminController.php、controllers/SiteController.php、controllers/DownloadController.php',
        ],
        'deliverables' => [
            '团队作业 6：星河工坊_项目展示.pptx',
            '个人作业归档（/data/personal/）与整站视觉样本',
        ],
        'scope' => [
            'D1 工程基线、整站视觉样本与 D2 管理员认证权限（W01 / W05）',
            'D3 赛事总览首页、精选集锦与整站公共导航布局（W09）',
            'D4 团队与个人作业下载中心及 /data/personal/ 归档（W13）',
            'D5 双用户旅程联通与 D6 项目展示 PPT（W17 / W20）',
        ],
        'works' => [
            ['title' => '管理员登录', 'url' => ['auth/login']],
            ['title' => '作业下载中心', 'url' => ['download/index']],
            ['title' => '工程与运行说明', 'url' => $repository . '/blob/main/README.md'],
        ],
    ],
    'member-2' => [
        'number' => '02',
        'name' => '王艺霖',
        'student_id' => '2410824',
        'avatar' => '/images/members/wangyilin.jpg',
        'role' => '数据契约、团队展示与空库验收',
        'summary' => '负责全站数据库表与路由契约冻结、团队与成员公开页开发、后台团队资料维护、系统设计文档编写、install.sql 导出及 D7 候选版独立验收。',
        'issues' => [
            ['id' => 'W02', 'day' => 'D1', 'title' => '确定世界杯与课设团队的数据契约', 'scope' => 'docs/contracts.md'],
            ['id' => 'W06', 'day' => 'D2', 'title' => '交付我们的团队主页与成员页', 'scope' => 'project_team、project_member、member_link；团队控制器及视图'],
            ['id' => 'W10', 'day' => 'D3', 'title' => '实现后台编辑我们的团队资料', 'scope' => 'project_team_link 迁移、团队后台控制器及视图'],
            ['id' => 'W14', 'day' => 'D4', 'title' => '交付设计文档', 'scope' => '/data/team/ 下的设计文档 PDF'],
            ['id' => 'W18', 'day' => 'D5', 'title' => '导出并验证 install.sql', 'scope' => '/data/install.sql、还原说明'],
            ['id' => 'W23', 'day' => 'D7', 'title' => '独立验收世界杯站候选版', 'scope' => 'docs/acceptance.md'],
        ],
        'tables' => ['project_team', 'project_member', 'member_link', 'project_team_link'],
        'mvc' => [
            'model' => 'models/ProjectTeam.php、models/ProjectMember.php、models/ProfileEditor.php',
            'view' => 'views/team/index.php、views/team/member.php、views/admin-team/update.php',
            'controller' => 'controllers/TeamController.php、controllers/AdminTeamController.php、controllers/AdminMemberController.php',
        ],
        'deliverables' => [
            '团队作业 2：星河工坊_设计文档.pdf',
            'data/install.sql 空库恢复导出与 D7 候选版独立验收',
        ],
        'scope' => [
            'D1 数据字典与整站路由契约设计（W02）',
            'D2 团队主页与成员详情展示（W06）',
            'D3 后台团队资料与链接原子编辑（W10）',
            'D4–D7 设计文档、install.sql 还原与独立验收（W14 / W18 / W23）',
        ],
        'works' => [
            ['title' => '团队与交付展示', 'url' => ['team/index']],
            ['title' => '数据结构与接口契约', 'url' => $repository . '/blob/main/docs/contracts.md'],
        ],
    ],
    'member-3' => [
        'number' => '03',
        'name' => '孙锘梵',
        'student_id' => '2410868',
        'avatar' => '/images/members/sunnuofan.jpg',
        'role' => '需求分析、赛程赛果与演示交付',
        'summary' => '负责项目需求文档编写、届次/国家队/球场/赛程核心四表建模、前后台 104 场赛程检索与演示赛果发布链路、用户手册、助教演示脚本及 D7 课程提交打包清单。',
        'issues' => [
            ['id' => 'W03', 'day' => 'D1', 'title' => '交付需求文档', 'scope' => '/data/team/ 下的需求文档 PDF'],
            ['id' => 'W07', 'day' => 'D2', 'title' => '交付世界杯赛程与赛果浏览', 'scope' => 'tournament、national_team、venue、fixture；赛事模型、控制器与视图'],
            ['id' => 'W11', 'day' => 'D3', 'title' => '后台维护赛程并发布赛果', 'scope' => '赛事后台表单、控制器及 Fixture 发布校验'],
            ['id' => 'W15', 'day' => 'D4', 'title' => '交付用户手册', 'scope' => '/data/team/ 下的用户手册 PDF'],
            ['id' => 'W21', 'day' => 'D6', 'title' => '拟定助教演示脚本', 'scope' => 'docs/demo.md'],
            ['id' => 'W24', 'day' => 'D7', 'title' => '锁定课程提交清单与打包方法', 'scope' => 'docs/release.md'],
        ],
        'tables' => ['tournament', 'national_team', 'venue', 'fixture'],
        'mvc' => [
            'model' => 'models/Fixture.php、models/FixtureForm.php、models/WorldCupPortal.php',
            'view' => 'views/world-cup/index.php、views/world-cup/view.php、views/admin-fixture/_form.php',
            'controller' => 'controllers/WorldCupController.php、controllers/AdminFixtureController.php',
        ],
        'deliverables' => [
            '团队作业 1：星河工坊_需求文档.pdf',
            '团队作业 4：星河工坊_用户手册.pdf',
            '助教演示脚本与课程最终提交打包清单',
        ],
        'scope' => [
            'D1 编号需求规格与范围边界定义（W03）',
            'D2 前台赛程检索与赛事详情浏览（W07）',
            'D3 后台演示赛程创建与赛果发布闭环（W11）',
            'D4–D7 用户手册、助教演示脚本与打包交付清单（W15 / W21 / W24）',
        ],
        'works' => [
            ['title' => '赛程与赛果', 'url' => ['world-cup/index']],
            ['title' => '项目需求文档', 'url' => $repository . '/blob/main/docs/' . rawurlencode('需求文档.md')],
        ],
    ],
    'member-4' => [
        'number' => '04',
        'name' => '郭嘉睿',
        'student_id' => '2413174',
        'avatar' => '/images/members/guojiarui.jpg',
        'role' => '仓库治理、球迷互动与实现部署',
        'summary' => '负责全仓库 GitHub 治理、PR 评审与双旅程验收；同时负责球迷留言提交及后台审核留痕闭环，以及实现文档与原生本地部署文档编写。',
        'issues' => [
            ['id' => 'W04', 'day' => 'D1', 'title' => '确定世界杯站视觉及比赛样本', 'scope' => 'docs/ui.md、data/seed/world-cup-sample.csv'],
            ['id' => 'W08', 'day' => 'D2', 'title' => '实现世界杯留言提交', 'scope' => 'guest_message；留言模型、控制器与视图'],
            ['id' => 'W12', 'day' => 'D3', 'title' => '完成世界杯留言审核闭环', 'scope' => 'guest_review 迁移、审核控制器与视图'],
            ['id' => 'W16', 'day' => 'D4', 'title' => '归档四位成员的个人作业', 'scope' => '/data/personal/'],
            ['id' => 'W19', 'day' => 'D5', 'title' => '交付实现文档', 'scope' => '/data/team/ 下的实现文档 PDF'],
            ['id' => 'W22', 'day' => 'D6', 'title' => '交付部署文档', 'scope' => '/data/team/ 下的部署文档 PDF'],
        ],
        'tables' => ['guest_message', 'guest_review'],
        'mvc' => [
            'model' => 'models/GuestMessage.php、models/GuestReview.php、models/ReviewForm.php',
            'view' => 'views/guestbook/index.php、views/admin-guestbook/index.php',
            'controller' => 'controllers/GuestbookController.php、controllers/AdminGuestbookController.php',
        ],
        'deliverables' => [
            '团队作业 3：星河工坊_实现文档.pdf',
            '团队作业 5：星河工坊_部署文档.pdf',
            '全仓库 GitHub 治理、PR 评审与双旅程验收',
        ],
        'scope' => [
            'D1 全仓库 GitHub 治理、分支规范与赛事样本校验（W04）',
            'D2 访客球迷留言 CSRF 提交与待审回执（W08）',
            'D3 后台留言审核与 guest_review 留痕闭环（W12）',
            'D4–D6 PR 评审、双旅程验收、实现文档与本地部署手册（W16 / W19 / W22）',
        ],
        'works' => [
            ['title' => '球迷留言广场', 'url' => ['guestbook/index']],
            ['title' => '页面与视觉方案', 'url' => $repository . '/blob/main/docs/ui.md'],
        ],
    ],
];
