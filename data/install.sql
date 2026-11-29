-- World Cup 2026 project: clean MySQL 8.4 schema and repository seed data.
-- Includes 12 business tables (with highlight & enriched teams/venues) + migration history.
-- Excludes account, guest_message, and guest_review rows for clean deployment.
-- Import into a new, empty utf8mb4 database, or run deploy.ps1 / deploy.sh.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auth_key` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_account_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fixture` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `sample_key` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '稳定导入标识：official-2026-* / demo-*',
  `tournament_id` int unsigned NOT NULL COMMENT 'FK -> tournament.id',
  `venue_id` int unsigned NOT NULL COMMENT 'FK -> venue.id',
  `home_team_id` int unsigned NOT NULL COMMENT 'FK -> national_team.id',
  `away_team_id` int unsigned NOT NULL COMMENT 'FK -> national_team.id，不得等于主队',
  `stage` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'group' COMMENT '本期仅 group',
  `group_name` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '如 A，演示可空',
  `kickoff_at` datetime NOT NULL COMMENT 'UTC 开球时间，秒精度',
  `match_status` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled' COMMENT 'scheduled / finished',
  `publication_status` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft' COMMENT 'draft / published',
  `home_score` smallint unsigned DEFAULT NULL COMMENT '0-99，未开赛为 NULL',
  `away_score` smallint unsigned DEFAULT NULL COMMENT '0-99，未开赛为 NULL',
  `is_demo` smallint unsigned NOT NULL DEFAULT '1' COMMENT '0 / 1，新建默认演示',
  `source_url` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '正式样本必填 FIFA 来源，演示为空',
  `source_checked_at` datetime DEFAULT NULL COMMENT '正式样本核对时间，UTC',
  `published_at` datetime DEFAULT NULL COMMENT '首次发布 UTC 时间，草稿为空',
  `score_updated_at` datetime DEFAULT NULL COMMENT '完赛比分录入/变更时间，未开赛为空',
  `created_at` datetime NOT NULL COMMENT 'UTC',
  `updated_at` datetime NOT NULL COMMENT 'UTC',
  `home_source` varchar(87) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `away_source` varchar(87) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `winner_side` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decided_by` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `home_penalties` smallint unsigned DEFAULT NULL,
  `away_penalties` smallint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fixture_sample_key` (`sample_key`),
  KEY `idx_fixture_public_status_time` (`publication_status`,`match_status`,`kickoff_at`,`id`),
  KEY `idx_fixture_result_update` (`publication_status`,`match_status`,`score_updated_at`,`id`),
  KEY `idx_fixture_tournament` (`tournament_id`),
  KEY `idx_fixture_venue` (`venue_id`),
  KEY `idx_fixture_home` (`home_team_id`),
  KEY `idx_fixture_away` (`away_team_id`),
  CONSTRAINT `fk_fixture_away_team` FOREIGN KEY (`away_team_id`) REFERENCES `national_team` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_fixture_home_team` FOREIGN KEY (`home_team_id`) REFERENCES `national_team` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_fixture_tournament` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_fixture_venue` FOREIGN KEY (`venue_id`) REFERENCES `venue` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `chk_fixture_is_demo` CHECK ((`is_demo` in (0,1))),
  CONSTRAINT `chk_fixture_match_status` CHECK ((`match_status` in (_utf8mb4'scheduled',_utf8mb4'finished'))),
  CONSTRAINT `chk_fixture_publication_status` CHECK ((`publication_status` in (_utf8mb4'draft',_utf8mb4'published'))),
  CONSTRAINT `chk_fixture_published_at` CHECK ((((`publication_status` = _utf8mb4'draft') and (`published_at` is null)) or ((`publication_status` = _utf8mb4'published') and (`published_at` is not null)))),
  CONSTRAINT `chk_fixture_score_pair` CHECK ((((`home_score` is null) and (`away_score` is null)) or ((`home_score` between 0 and 99) and (`away_score` between 0 and 99)))),
  CONSTRAINT `chk_fixture_source` CHECK (((`is_demo` = 1) or ((`is_demo` = 0) and (`source_url` is not null) and (`source_checked_at` is not null)))),
  CONSTRAINT `chk_fixture_status_score` CHECK ((((`match_status` = _utf8mb4'scheduled') and (`home_score` is null) and (`away_score` is null) and (`score_updated_at` is null)) or ((`match_status` = _utf8mb4'finished') and (`home_score` is not null) and (`away_score` is not null) and (`score_updated_at` is not null)))),
  CONSTRAINT `chk_fixture_teams_differ` CHECK ((`home_team_id` <> `away_team_id`))
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guest_message` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nickname` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_guest_message_status_created` (`status`,`created_at`,`id`),
  CONSTRAINT `chk_guest_message_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'approved',_utf8mb4'rejected')))
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guest_review` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `message_id` int unsigned NOT NULL,
  `reviewer_id` int unsigned NOT NULL,
  `decision` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_guest_review_message_time` (`message_id`,`created_at`,`id`),
  KEY `idx_guest_review_reviewer` (`reviewer_id`),
  CONSTRAINT `fk_guest_review_message` FOREIGN KEY (`message_id`) REFERENCES `guest_message` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_guest_review_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `account` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `chk_guest_review_decision` CHECK ((`decision` in (_utf8mb4'approved',_utf8mb4'rejected')))
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `highlight` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `highlight_key` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '稳定导入标识',
  `fixture_id` int unsigned DEFAULT NULL COMMENT 'FK -> fixture.id，可空',
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '战报或集锦标题',
  `tag` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '看点标签',
  `summary` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '赛况提要',
  `video_url` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'FIFA 官方视频或战报链接',
  `cover_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '本地封面图路径，为空时回落到球场实景',
  `is_featured` smallint unsigned NOT NULL DEFAULT '0' COMMENT '是否首页推荐',
  `sort_order` int unsigned NOT NULL DEFAULT '0' COMMENT '排序权重',
  `publication_status` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published' COMMENT 'draft / published',
  `created_at` datetime NOT NULL COMMENT 'UTC',
  `updated_at` datetime NOT NULL COMMENT 'UTC',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_highlight_key` (`highlight_key`),
  KEY `idx_highlight_fixture` (`fixture_id`),
  KEY `idx_highlight_public` (`publication_status`,`is_featured`,`sort_order`,`id`),
  CONSTRAINT `fk_highlight_fixture` FOREIGN KEY (`fixture_id`) REFERENCES `fixture` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `chk_highlight_featured` CHECK ((`is_featured` in (0,1))),
  CONSTRAINT `chk_highlight_status` CHECK ((`publication_status` in (_utf8mb4'draft',_utf8mb4'published')))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_link` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_member_id` int unsigned NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(2048) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_member_link_member_sort` (`project_member_id`,`sort_order`,`id`),
  CONSTRAINT `fk_member_link_member` FOREIGN KEY (`project_member_id`) REFERENCES `project_member` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migration` (
  `version` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apply_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `national_team` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `code` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '三位大写代码，正式样本沿用来源代码',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '国家队展示名称',
  `created_at` datetime NOT NULL COMMENT 'UTC',
  `updated_at` datetime NOT NULL COMMENT 'UTC',
  `name_zh` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '中文队名',
  `confederation` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '所属足联',
  `flag_code` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '旗帜文件代码',
  `is_host` smallint unsigned NOT NULL DEFAULT '0' COMMENT '是否东道主',
  `titles_count` smallint unsigned NOT NULL DEFAULT '0' COMMENT '世界杯夺冠次数',
  `is_debut` smallint unsigned NOT NULL DEFAULT '0' COMMENT '是否2026队史首秀',
  `summary` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '球队简介',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_national_team_code` (`code`),
  KEY `idx_national_team_confederation` (`confederation`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_member` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_team_id` int unsigned NOT NULL,
  `display_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `contribution_key` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '成员头像本地路径',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_member_team_contribution` (`project_team_id`,`contribution_key`),
  KEY `idx_project_member_team_sort` (`project_team_id`,`sort_order`,`id`),
  CONSTRAINT `fk_project_member_team` FOREIGN KEY (`project_team_id`) REFERENCES `project_team` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_team` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'our-team',
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_project_team_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_team_link` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_team_id` int unsigned NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(2048) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_project_team_link_team_sort` (`project_team_id`,`sort_order`,`id`),
  CONSTRAINT `fk_project_team_link_team` FOREIGN KEY (`project_team_id`) REFERENCES `project_team` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournament` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `edition` smallint unsigned NOT NULL COMMENT '届次年份，本期 2026',
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '届次展示名称',
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '纯文本简介，0-5000 字符',
  `created_at` datetime NOT NULL COMMENT 'UTC',
  `updated_at` datetime NOT NULL COMMENT 'UTC',
  `start_date` date DEFAULT NULL COMMENT '开赛日期',
  `end_date` date DEFAULT NULL COMMENT '决赛日期',
  `hosts` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '主办国展示文本',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tournament_edition` (`edition`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venue` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '场馆名称',
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '所在城市',
  `timezone` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'IANA 时区名，如 America/Mexico_City',
  `created_at` datetime NOT NULL COMMENT 'UTC',
  `updated_at` datetime NOT NULL COMMENT 'UTC',
  `name_zh` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '中文球场名',
  `city_zh` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '中文城市名',
  `country` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '所属国家代码：USA/MEX/CAN',
  `capacity` int unsigned DEFAULT NULL COMMENT '观众容量',
  `summary` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '球场简介',
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '本地球场实景路径',
  `image_credit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '图片来源署名',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_venue_name_city` (`name`,`city`),
  KEY `idx_venue_country` (`country`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;



/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `fixture` WRITE;
/*!40000 ALTER TABLE `fixture` DISABLE KEYS */;
INSERT INTO `fixture` VALUES (1,'official-2026-001',1,1,1,2,'group','A','2026-06-11 19:00:00','finished','published',2,0,0,'https://www.fifa.com/en/tournaments/mens/worldcup/canadamexicousa2026/articles/match-schedule-fixtures-results-teams-stadiums','2026-11-13 12:48:01','2026-11-13 12:48:01','2026-06-11 21:00:00','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,NULL,NULL),(2,'official-2026-002',1,2,3,4,'group','A','2026-06-12 02:00:00','finished','published',2,1,0,'https://www.fifa.com/en/tournaments/mens/worldcup/canadamexicousa2026/articles/match-schedule-fixtures-results-teams-stadiums','2026-11-13 12:48:01','2026-11-13 12:48:01','2026-06-12 04:00:00','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,NULL,NULL),(3,'official-2026-003',1,3,5,6,'group','B','2026-06-12 19:00:00','finished','published',1,1,0,'https://www.fifa.com/en/tournaments/mens/worldcup/canadamexicousa2026/articles/match-schedule-fixtures-results-teams-stadiums','2026-11-13 12:48:01','2026-11-13 12:48:01','2026-06-12 21:00:00','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,NULL,NULL),(4,'official-2026-004',1,4,7,8,'group','D','2026-06-13 01:00:00','finished','published',4,1,0,'https://www.fifa.com/en/tournaments/mens/worldcup/canadamexicousa2026/articles/match-schedule-fixtures-results-teams-stadiums','2026-11-13 12:48:01','2026-11-13 12:48:01','2026-06-13 03:00:00','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,NULL,NULL),(5,'demo-classroom',1,5,9,10,'group',NULL,'2026-06-13 12:00:00','scheduled','draft',NULL,NULL,1,NULL,NULL,NULL,NULL,'2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,NULL,NULL),(7,'official-2026-005',1,6,11,12,'group','C','2026-06-14 01:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021453','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-14 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(8,'official-2026-006',1,7,13,14,'group','D','2026-06-14 04:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021463','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-14 06:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(9,'official-2026-007',1,8,15,16,'group','C','2026-06-13 22:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021456','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-14 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(10,'official-2026-008',1,9,17,18,'group','B','2026-06-13 19:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021447','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-13 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(11,'official-2026-009',1,10,19,20,'group','E','2026-06-14 23:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021467','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-15 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(12,'official-2026-010',1,11,21,22,'group','E','2026-06-14 17:00:00','finished','published',7,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021464','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-14 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(13,'official-2026-011',1,12,23,24,'group','F','2026-06-14 20:00:00','finished','published',2,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021470','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-14 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(14,'official-2026-012',1,13,25,26,'group','F','2026-06-15 02:00:00','finished','published',5,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021474','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-15 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(15,'official-2026-013',1,14,27,28,'group','H','2026-06-15 22:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021486','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-16 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(16,'official-2026-014',1,15,29,30,'group','H','2026-06-15 16:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021482','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-15 18:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(17,'official-2026-015',1,4,31,32,'group','G','2026-06-16 01:00:00','finished','published',2,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021476','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-16 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(18,'official-2026-016',1,16,33,34,'group','G','2026-06-15 19:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021478','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-15 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(19,'official-2026-017',1,8,35,36,'group','I','2026-06-16 19:00:00','finished','published',3,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021490','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-16 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(20,'official-2026-018',1,6,37,38,'group','I','2026-06-16 22:00:00','finished','published',1,4,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021488','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-17 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(21,'official-2026-019',1,17,39,40,'group','J','2026-06-17 01:00:00','finished','published',3,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021496','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-17 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(22,'official-2026-020',1,9,41,42,'group','J','2026-06-17 04:00:00','finished','published',3,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021498','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-17 06:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(23,'official-2026-021',1,3,43,44,'group','L','2026-06-17 23:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021510','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-18 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(24,'official-2026-022',1,12,45,46,'group','L','2026-06-17 20:00:00','finished','published',4,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021507','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-17 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(25,'official-2026-023',1,11,47,48,'group','K','2026-06-17 17:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021502','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-17 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(26,'official-2026-024',1,1,49,50,'group','K','2026-06-18 02:00:00','finished','published',1,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021504','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-18 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(27,'official-2026-025',1,15,4,2,'group','A','2026-06-18 16:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021440','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-18 18:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(28,'official-2026-026',1,4,18,6,'group','B','2026-06-18 19:00:00','finished','published',4,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021446','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-18 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(29,'official-2026-027',1,7,5,17,'group','B','2026-06-18 22:00:00','finished','published',6,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021450','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-19 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(30,'official-2026-028',1,2,1,3,'group','A','2026-06-19 01:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021442','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-19 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(31,'official-2026-029',1,10,15,11,'group','C','2026-06-20 00:30:00','finished','published',3,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021457','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-20 02:30:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(32,'official-2026-030',1,6,12,16,'group','C','2026-06-19 22:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021454','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-20 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(33,'official-2026-031',1,9,14,8,'group','D','2026-06-20 03:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021460','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-20 05:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(34,'official-2026-032',1,16,7,13,'group','D','2026-06-19 19:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021462','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-19 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(35,'official-2026-033',1,3,21,19,'group','E','2026-06-20 20:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021469','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-20 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(36,'official-2026-034',1,17,20,22,'group','E','2026-06-21 00:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021465','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-21 02:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(37,'official-2026-035',1,11,23,25,'group','F','2026-06-20 17:00:00','finished','published',5,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021472','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-20 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(38,'official-2026-036',1,13,26,24,'group','F','2026-06-21 04:00:00','finished','published',0,4,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021475','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-21 06:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(39,'official-2026-037',1,14,28,30,'group','H','2026-06-21 22:00:00','finished','published',2,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021487','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-22 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(40,'official-2026-038',1,15,29,27,'group','H','2026-06-21 16:00:00','finished','published',4,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021483','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-21 18:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(41,'official-2026-039',1,4,33,31,'group','G','2026-06-21 19:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021477','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-21 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(42,'official-2026-040',1,7,32,34,'group','G','2026-06-22 01:00:00','finished','published',1,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021480','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-22 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(43,'official-2026-041',1,8,38,36,'group','I','2026-06-23 00:00:00','finished','published',3,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021491','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-23 02:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(44,'official-2026-042',1,10,35,37,'group','I','2026-06-22 21:00:00','finished','published',3,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021492','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-22 23:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(45,'official-2026-043',1,12,39,41,'group','J','2026-06-22 17:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021494','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-22 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(46,'official-2026-044',1,9,42,40,'group','J','2026-06-23 03:00:00','finished','published',1,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021499','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-23 05:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(47,'official-2026-045',1,6,45,43,'group','L','2026-06-23 20:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021506','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-23 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(48,'official-2026-046',1,3,44,46,'group','L','2026-06-23 23:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021511','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-24 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(49,'official-2026-047',1,11,47,49,'group','K','2026-06-23 17:00:00','finished','published',5,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021503','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-23 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(50,'official-2026-048',1,2,50,48,'group','K','2026-06-24 02:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021501','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-24 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(51,'official-2026-049',1,14,12,15,'group','C','2026-06-24 22:00:00','finished','published',0,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021455','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(52,'official-2026-050',1,15,16,11,'group','C','2026-06-24 22:00:00','finished','published',4,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021452','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(53,'official-2026-051',1,7,18,5,'group','B','2026-06-24 19:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021451','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-24 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(54,'official-2026-052',1,16,6,17,'group','B','2026-06-24 19:00:00','finished','published',3,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021448','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-24 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(55,'official-2026-053',1,1,4,1,'group','A','2026-06-25 01:00:00','finished','published',0,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021444','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(56,'official-2026-054',1,13,2,3,'group','A','2026-06-25 01:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021445','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(57,'official-2026-055',1,10,22,19,'group','E','2026-06-25 20:00:00','finished','published',0,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021468','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(58,'official-2026-056',1,8,20,21,'group','E','2026-06-25 20:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021466','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-25 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(59,'official-2026-057',1,12,24,25,'group','F','2026-06-25 23:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021471','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(60,'official-2026-058',1,17,26,23,'group','F','2026-06-25 23:00:00','finished','published',1,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021473','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(61,'official-2026-059',1,4,14,7,'group','D','2026-06-26 02:00:00','finished','published',3,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021459','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(62,'official-2026-060',1,9,8,13,'group','D','2026-06-26 02:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021461','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(63,'official-2026-061',1,6,38,35,'group','I','2026-06-26 19:00:00','finished','published',1,4,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021489','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(64,'official-2026-062',1,3,36,37,'group','I','2026-06-26 19:00:00','finished','published',5,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021493','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-26 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(65,'official-2026-063',1,16,34,31,'group','G','2026-06-27 03:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021479','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 05:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(66,'official-2026-064',1,7,32,33,'group','G','2026-06-27 03:00:00','finished','published',1,5,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021481','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 05:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(67,'official-2026-065',1,11,30,27,'group','H','2026-06-27 00:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021485','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 02:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(68,'official-2026-066',1,2,28,29,'group','H','2026-06-27 00:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021484','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 02:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(69,'official-2026-067',1,8,44,45,'group','L','2026-06-27 21:00:00','finished','published',0,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021508','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 23:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(70,'official-2026-068',1,10,46,43,'group','L','2026-06-27 21:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021509','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-27 23:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(71,'official-2026-069',1,17,40,41,'group','J','2026-06-28 02:00:00','finished','published',3,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021497','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-28 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(72,'official-2026-070',1,12,42,39,'group','J','2026-06-28 02:00:00','finished','published',1,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021495','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-28 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(73,'official-2026-071',1,14,50,47,'group','K','2026-06-27 23:30:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021505','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-28 01:30:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(74,'official-2026-072',1,15,48,49,'group','K','2026-06-27 23:30:00','finished','published',3,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289273/400021500','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-28 01:30:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,NULL,NULL,NULL,NULL),(75,'official-2026-073',1,4,2,5,'round-of-32',NULL,'2026-06-28 19:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021518','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-28 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'away','regular',NULL,NULL),(76,'official-2026-074',1,6,21,8,'round-of-32',NULL,'2026-06-29 20:30:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021513','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-29 22:30:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'away','penalties',3,4),(77,'official-2026-075',1,13,23,16,'round-of-32',NULL,'2026-06-30 01:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021522','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-30 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'away','penalties',2,3),(78,'official-2026-076',1,11,15,24,'round-of-32',NULL,'2026-06-29 17:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021516','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-29 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(79,'official-2026-077',1,8,35,25,'round-of-32',NULL,'2026-06-30 21:00:00','finished','published',3,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021523','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-30 23:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(80,'official-2026-078',1,12,19,38,'round-of-32',NULL,'2026-06-30 17:00:00','finished','published',1,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021514','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-06-30 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'away','regular',NULL,NULL),(81,'official-2026-079',1,1,1,20,'round-of-32',NULL,'2026-07-01 02:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021520','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-01 04:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(82,'official-2026-080',1,15,45,48,'round-of-32',NULL,'2026-07-01 16:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021512','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-01 18:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(83,'official-2026-081',1,9,7,6,'round-of-32',NULL,'2026-07-02 00:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021524','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-02 02:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(84,'official-2026-082',1,16,33,36,'round-of-32',NULL,'2026-07-01 20:00:00','finished','published',3,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021525','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-01 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','extra-time',NULL,NULL),(85,'official-2026-083',1,3,47,46,'round-of-32',NULL,'2026-07-02 23:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021526','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-03 01:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(86,'official-2026-084',1,4,29,41,'round-of-32',NULL,'2026-07-02 19:00:00','finished','published',3,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021519','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-02 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(87,'official-2026-085',1,7,18,40,'round-of-32',NULL,'2026-07-03 03:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021527','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-03 05:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(88,'official-2026-086',1,14,39,30,'round-of-32',NULL,'2026-07-03 22:00:00','finished','published',3,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021521','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-04 00:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','extra-time',NULL,NULL),(89,'official-2026-087',1,17,50,43,'round-of-32',NULL,'2026-07-04 01:30:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021517','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-04 03:30:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'home','regular',NULL,NULL),(90,'official-2026-088',1,12,13,34,'round-of-32',NULL,'2026-07-03 18:00:00','finished','published',1,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289287/400021515','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-03 20:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29',NULL,NULL,'away','penalties',2,4),(91,'official-2026-089',1,10,8,35,'round-of-16',NULL,'2026-07-04 21:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021533','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-04 23:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29','winner:official-2026-074','winner:official-2026-077','away','regular',NULL,NULL),(92,'official-2026-090',1,11,5,16,'round-of-16',NULL,'2026-07-04 17:00:00','finished','published',0,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021530','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-04 19:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29','winner:official-2026-073','winner:official-2026-075','away','regular',NULL,NULL),(93,'official-2026-091',1,8,15,38,'round-of-16',NULL,'2026-07-05 20:00:00','finished','published',1,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021532','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-05 22:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29','winner:official-2026-076','winner:official-2026-078','away','regular',NULL,NULL),(94,'official-2026-092',1,1,1,45,'round-of-16',NULL,'2026-07-06 01:00:00','finished','published',2,3,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021531','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-06 03:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29','winner:official-2026-079','winner:official-2026-080','away','regular',NULL,NULL),(95,'official-2026-093',1,12,47,29,'round-of-16',NULL,'2026-07-06 19:00:00','finished','published',0,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021529','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-06 21:00:00','2026-11-18 13:54:29','2026-11-18 13:54:29','winner:official-2026-083','winner:official-2026-084','away','regular',NULL,NULL),(96,'official-2026-094',1,16,7,33,'round-of-16',NULL,'2026-07-07 00:00:00','finished','published',1,4,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021534','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-07 02:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-081','winner:official-2026-082','away','regular',NULL,NULL),(97,'official-2026-095',1,15,39,34,'round-of-16',NULL,'2026-07-07 16:00:00','finished','published',3,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021528','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-07 18:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-086','winner:official-2026-088','home','regular',NULL,NULL),(98,'official-2026-096',1,7,18,50,'round-of-16',NULL,'2026-07-07 20:00:00','finished','published',0,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289288/400021535','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-07 22:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-085','winner:official-2026-087','home','penalties',4,3),(99,'official-2026-097',1,6,35,16,'quarter-final',NULL,'2026-07-09 20:00:00','finished','published',2,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289289/400021536','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-09 22:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-089','winner:official-2026-090','home','regular',NULL,NULL),(100,'official-2026-098',1,4,29,33,'quarter-final',NULL,'2026-07-10 19:00:00','finished','published',2,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289289/400021538','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-10 21:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-093','winner:official-2026-094','home','regular',NULL,NULL),(101,'official-2026-099',1,14,38,45,'quarter-final',NULL,'2026-07-11 21:00:00','finished','published',1,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289289/400021539','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-11 23:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-091','winner:official-2026-092','away','extra-time',NULL,NULL),(102,'official-2026-100',1,17,39,18,'quarter-final',NULL,'2026-07-12 01:00:00','finished','published',3,1,0,'https://www.fifa.com/en/match-centre/match/17/285023/289289/400021537','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-12 03:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-095','winner:official-2026-096','home','extra-time',NULL,NULL),(103,'official-2026-101',1,12,35,29,'semi-final',NULL,'2026-07-14 19:00:00','finished','published',0,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289290/400021541','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-14 21:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-097','winner:official-2026-098','away','regular',NULL,NULL),(104,'official-2026-102',1,15,45,39,'semi-final',NULL,'2026-07-15 19:00:00','finished','published',1,2,0,'https://www.fifa.com/en/match-centre/match/17/285023/289290/400021540','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-15 21:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-099','winner:official-2026-100','away','regular',NULL,NULL),(105,'official-2026-103',1,14,35,45,'third-place',NULL,'2026-07-18 21:00:00','finished','published',4,6,0,'https://www.fifa.com/en/match-centre/match/17/285023/289291/400021542','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-18 23:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','loser:official-2026-101','loser:official-2026-102','away','regular',NULL,NULL),(106,'official-2026-104',1,8,29,39,'final',NULL,'2026-07-19 19:00:00','finished','published',1,0,0,'https://www.fifa.com/en/match-centre/match/17/285023/289292/400021543','2026-11-18 13:49:30','2026-11-18 13:49:30','2026-07-19 21:00:00','2026-11-18 13:54:30','2026-11-18 13:54:30','winner:official-2026-101','winner:official-2026-102','home','extra-time',NULL,NULL);
/*!40000 ALTER TABLE `fixture` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `highlight` WRITE;
/*!40000 ALTER TABLE `highlight` DISABLE KEYS */;
INSERT INTO `highlight` VALUES (1,'hl-2026-final',106,'决赛加时绝杀：西班牙 1:0 力克阿根廷加冕','决赛荣耀','纽约/新泽西大都会人寿球场见证巅峰对决，西班牙历经加时 1:0 击败卫冕冠军阿根廷，队史第二度捧起大力神杯。','https://www.fifa.com/en/match-centre/match/17/285023/289292/400021543','/images/venues/new-york-new-jersey.jpg',1,10,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(2,'hl-2026-third-place',105,'迈阿密十球盛宴：英格兰 6:4 逆转法国摘铜','进球盛宴','硬石球场上演本届最疯狂进攻大战，英格兰与法国联手轰入 10 球，三狮军团 6:4 胜出收获 2026 世界杯季军。','https://www.fifa.com/en/match-centre/match/17/285023/289291/400021542','/images/venues/miami.jpg',1,20,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(3,'hl-2026-semi-esp',103,'达拉斯完胜：西班牙 2:0 零封法国晋级决赛','半决赛','达拉斯 AT&T 球场座无虚席，西班牙凭借流畅传导与高效终结 2:0 完胜法国，强势锁定决赛席位。','https://www.fifa.com/en/match-centre/match/17/285023/289290/400021541','/images/venues/dallas.jpg',1,30,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(4,'hl-2026-semi-arg',104,'亚特兰大硬仗：阿根廷 2:1 淘汰英格兰再进决赛','半决赛','梅赛德斯-奔驰球场迎来经典英阿对决，卫冕冠军阿根廷沉着应对以 2:1 险胜英格兰，连续两届跻身决赛。','https://www.fifa.com/en/match-centre/match/17/285023/289290/400021540','/images/venues/atlanta.jpg',1,40,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(5,'hl-2026-opener',1,'阿兹特克再启幕：墨西哥 2:0 南非打响第一枪','揭幕战','传奇的墨西哥城阿兹特克球场第三度迎来世界杯揭幕战，东道主墨西哥 2:0 完胜南非点燃美加墨夏日狂欢。','https://www.fifa.com/en/tournaments/mens/worldcup/canadamexicousa2026/articles/match-schedule-fixtures-results-teams-stadiums','/images/venues/mexico-city.jpg',1,50,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(6,'hl-2026-usa-opener',4,'洛杉矶首秀大捷：美国 4:1 巴拉圭强势开局','东道主时刻','SoFi 球场迎来东道主美国首战，主场作战的美国队多点开花 4:1 大胜巴拉圭，打出本届最佳东道主开局。','https://www.fifa.com/en/watch/6jzgitUqP6YyXpwwuY6VRc','/images/venues/los-angeles.jpg',1,60,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(7,'hl-2026-kor-cze',2,'瓜达拉哈拉激战：韩国 2:1 逆转捷克迎开门红','官方集锦','阿克伦球场上演欧亚对话，太极虎韩国队凭借顽强跑动与犀利反击 2:1 击败捷克，全取小组关键三分。','https://www.fifa.com/en/watch/1iidGe97khg8lmdSRopdh4','/images/venues/guadalajara.jpg',0,70,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(8,'hl-2026-ger-cuw',12,'休斯敦进球狂潮：德国 7:1 库拉索创单场大捷','大比分名局','NRG 球场见证日耳曼战车全线爆发，德国队 7:1 大胜首次亮相世界杯的库拉索，刷新小组赛单场进球纪录。','https://www.fifa.com/en/match-centre/match/17/285023/289273/400021464','/images/venues/houston.jpg',0,80,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(9,'hl-2026-r32-upset',76,'波士顿点球冷门：巴拉圭点球 4:3 淘汰德国','淘汰赛冷门','32 强淘汰赛惊现头号冷门，巴拉圭常规与加时赛 1:1 逼平四星德国，并在吉列球场点球大战 4:3 爆冷晋级。','https://www.fifa.com/en/match-centre/match/17/285023/289287/400021513','/images/venues/boston.jpg',0,90,'published','2026-11-28 06:55:29','2026-11-28 06:55:29'),(10,'hl-2026-r16-pen',98,'温哥华窒息点球：瑞士 0:0 点球 4:3 险胜哥伦比亚','点球大战','BC Place 球场上演 120 分钟零封拉锯战，瑞士在点球大战 4:3 顶住压力淘汰哥伦比亚，昂首挺进八强。','https://www.fifa.com/en/match-centre/match/17/285023/289288/400021535','/images/venues/vancouver.jpg',0,100,'published','2026-11-28 06:55:29','2026-11-28 06:55:29');
/*!40000 ALTER TABLE `highlight` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `member_link` WRITE;
/*!40000 ALTER TABLE `member_link` DISABLE KEYS */;
INSERT INTO `member_link` VALUES (1,2,'项目仓库','https://github.com/kleedaisuki/webdev-homework-2.0',0,'2026-11-16 13:57:19','2026-11-16 13:57:19');
/*!40000 ALTER TABLE `member_link` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migration` WRITE;
/*!40000 ALTER TABLE `migration` DISABLE KEYS */;
INSERT INTO `migration` VALUES ('m000000_000000_base',1794720372),('m261115_000001_create_account_table',1794720372),('m261115_100001_create_tournament_table',1794837436),('m261115_100002_create_national_team_table',1794837436),('m261115_100003_create_venue_table',1794837436),('m261115_100004_create_fixture_table',1794837438),('m261116_100001_create_project_team_table',1794837438),('m261116_100002_create_project_member_table',1794837438),('m261116_100003_create_member_link_table',1794837438),('m261116_200001_add_member_contribution_key',1794837438),('m261116_300001_create_project_team_link_table',1794837438),('m261117_000001_create_guest_message_table',1794924533),('m261118_000001_create_guest_review_table',1795008676),('m261118_000002_add_fixture_bracket_fields',1795010068),('m261128_000001_enrich_world_cup_entities',1795848929),('m261128_000002_create_highlight_table',1795848929);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `national_team` WRITE;
/*!40000 ALTER TABLE `national_team` DISABLE KEYS */;
INSERT INTO `national_team` VALUES (1,'MEX','Mexico','2026-11-16 13:57:18','2026-11-28 06:55:29','墨西哥','CONCACAF','mex',1,0,0,'历史上首个三度承办世界杯的东道主，阿兹特克球场揭幕战点燃全场热情。'),(2,'RSA','South Africa','2026-11-16 13:57:18','2026-11-28 06:55:29','南非','CAF','rsa',0,0,0,'“巴法纳巴法纳”时隔十六年重返世界杯，并再度站上开幕战舞台。'),(3,'KOR','Korea Republic','2026-11-16 13:57:18','2026-11-28 06:55:29','韩国','AFC','kor',0,0,0,'“太极虎”连续十一届闯入世界杯决赛圈，体能充沛且边路冲击力出众。'),(4,'CZE','Czechia','2026-11-16 13:57:18','2026-11-28 06:55:29','捷克','UEFA','cze',0,0,0,'东欧传统劲旅，讲究整体纪律与高空对抗，时隔二十年重返世界杯决赛圈。'),(5,'CAN','Canada','2026-11-16 13:57:18','2026-11-28 06:55:29','加拿大','CONCACAF','can',1,0,0,'本届联合东道主之一，依靠速度型锋线与主场声势创造队史最佳世界杯征程。'),(6,'BIH','Bosnia and Herzegovina','2026-11-16 13:57:18','2026-11-28 06:55:29','波黑','UEFA','bih',0,0,0,'巴尔干技术型球队，中场组织细腻，凭借预选赛顽强表现再度登上世界杯赛场。'),(7,'USA','USA','2026-11-16 13:57:18','2026-11-28 06:55:29','美国','CONCACAF','usa',1,0,0,'本届主东道主之一，坐拥多座现代超级球场与黄金一代阵容，杀入 16 强。'),(8,'PAR','Paraguay','2026-11-16 13:57:18','2026-11-28 06:55:29','巴拉圭','CONMEBOL','par',0,0,0,'“红白军团”以铁血防守与定位球著称，时隔十六年重返世界杯并闯入 16 强。'),(9,'DMA','演示甲队','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,0,0,0,''),(10,'DMB','演示乙队','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,0,0,0,''),(11,'HAI','Haiti','2026-11-18 13:54:29','2026-11-28 06:55:29','海地','CONCACAF','hai',0,0,0,'时隔五十二年重返世界杯决赛圈，以不屈斗志在北美赛场赢得掌声。'),(12,'SCO','Scotland','2026-11-18 13:54:29','2026-11-28 06:55:29','苏格兰','UEFA','sco',0,0,0,'“格子裙军团”时隔二十八年回归世界杯，拼抢热血且球迷文化极富感染力。'),(13,'AUS','Australia','2026-11-18 13:54:29','2026-11-28 06:55:29','澳大利亚','AFC','aus',0,0,0,'“袋鼠军团”连续第六次入围决赛圈，对抗硬朗且定位球威胁突出。'),(14,'TUR','Türkiye','2026-11-18 13:54:29','2026-11-28 06:55:29','土耳其','UEFA','tur',0,0,0,'“星月军团”青春风暴来袭，进攻富有想象力，时隔二十四年重返世界杯。'),(15,'BRA','Brazil','2026-11-18 13:54:29','2026-11-28 06:55:29','巴西','CONMEBOL','bra',0,5,0,'五星“桑巴军团”，世界杯历史夺冠最多且从未缺席决赛圈的南美豪门。'),(16,'MAR','Morocco','2026-11-18 13:54:29','2026-11-28 06:55:29','摩洛哥','CAF','mar',0,0,0,'“亚特拉斯雄狮”防反体系成熟稳健，继上届四强后再创佳绩挺进本届八强。'),(17,'QAT','Qatar','2026-11-18 13:54:29','2026-11-28 06:55:29','卡塔尔','AFC','qat',0,0,0,'两届亚洲杯冠军连续两届亮相世界杯，凭借预选赛实打实的突围证明进步。'),(18,'SUI','Switzerland','2026-11-18 13:54:29','2026-11-28 06:55:29','瑞士','UEFA','sui',0,0,0,'“十字军团”以稳定、精密的团队足球闻名，本届点球过关跻身八强。'),(19,'CIV','Côte d\'Ivoire','2026-11-18 13:54:29','2026-11-28 06:55:29','科特迪瓦','CAF','civ',0,0,0,'西非“大象军团”，身体素质出众且攻防转换迅速，非洲杯冠军底蕴深厚。'),(20,'ECU','Ecuador','2026-11-18 13:54:29','2026-11-28 06:55:29','厄瓜多尔','CONMEBOL','ecu',0,0,0,'南美新生代力量代表，体能充沛、压迫凶狠，防线稳健极具冲击力。'),(21,'GER','Germany','2026-11-18 13:54:29','2026-11-28 06:55:29','德国','UEFA','ger',0,4,0,'四星“日耳曼战车”焕发新锐活力，高位进攻效率惊人，小组赛奉献大比分名局。'),(22,'CUW','Curaçao','2026-11-18 13:54:29','2026-11-28 06:55:29','库拉索','CONCACAF','cuw',0,0,1,'加勒比岛国首次跻身世界杯正赛，承载中北美扩军后的历史性突破。'),(23,'NED','Netherlands','2026-11-18 13:54:29','2026-11-28 06:55:29','荷兰','UEFA','ned',0,0,0,'“橙衣军团”全攻全守基因犹在，进攻手段丰富，小组赛火力位居前列。'),(24,'JPN','Japan','2026-11-18 13:54:29','2026-11-28 06:55:29','日本','AFC','jpn',0,0,0,'“蓝武士”技术细腻、战术执行力极强，传控与前场压迫均达世界一流水准。'),(25,'SWE','Sweden','2026-11-18 13:54:29','2026-11-28 06:55:29','瑞典','UEFA','swe',0,0,0,'“北欧海盗”重返世界杯正赛，兼具身材优势与锋线终结效率。'),(26,'TUN','Tunisia','2026-11-18 13:54:29','2026-11-28 06:55:29','突尼斯','CAF','tun',0,0,0,'“迦太基之鹰”防守稳固、中场拦截强硬，第七次站上世界杯决赛圈舞台。'),(27,'KSA','Saudi Arabia','2026-11-18 13:54:29','2026-11-28 06:55:29','沙特阿拉伯','AFC','ksa',0,0,0,'“绿色猎鹰”控球自信、脚下灵活，在北美赛场延续亚洲劲旅的强硬表现。'),(28,'URU','Uruguay','2026-11-18 13:54:29','2026-11-28 06:55:29','乌拉圭','CONMEBOL','uru',0,2,0,'首届及两届世界杯冠军得主，“天蓝军团”兼具血性拼抢与顶级球星天赋。'),(29,'ESP','Spain','2026-11-18 13:54:29','2026-11-28 06:55:29','西班牙','UEFA','esp',0,2,0,'“斗牛士军团”以传控与青春边锋席卷北美，决赛加时 1:0 力克阿根廷第二度捧杯。'),(30,'CPV','Cabo Verde','2026-11-18 13:54:29','2026-11-28 06:55:29','佛得角','CAF','cpv',0,0,1,'大西洋岛国迎来队史首次世界杯决赛圈亮相，以极高凝聚力书写非洲黑马篇章。'),(31,'IRN','IR Iran','2026-11-18 13:54:29','2026-11-28 06:55:29','伊朗','AFC','irn',0,0,0,'“波斯铁骑”防线组织严密、对抗强悍，长期稳居亚洲足坛第一梯队。'),(32,'NZL','New Zealand','2026-11-18 13:54:29','2026-11-28 06:55:29','新西兰','OFC','nzl',0,0,0,'“全白军团”代表大洋洲直通 48 队新赛制，高空球与防守纪律尤为突出。'),(33,'BEL','Belgium','2026-11-18 13:54:29','2026-11-28 06:55:29','比利时','UEFA','bel',0,0,0,'“欧洲红魔”完成新老交替，中前场推进犀利，本届淘汰赛闯入八强。'),(34,'EGY','Egypt','2026-11-18 13:54:29','2026-11-28 06:55:29','埃及','CAF','egy',0,0,0,'“法老军团”坐拥顶级锋线领军人物，防守反击高效，本届挺进 16 强。'),(35,'FRA','France','2026-11-18 13:54:29','2026-11-28 06:55:29','法国','UEFA','fra',0,2,0,'两届冠军“高卢雄鸡”，天赋厚度冠绝世界足坛，本届连续三届闯入世界杯四强。'),(36,'SEN','Senegal','2026-11-18 13:54:29','2026-11-28 06:55:29','塞内加尔','CAF','sen',0,0,0,'“特兰加雄狮”攻守均衡、对抗出色，是非洲足坛最具稳定性的强队之一。'),(37,'IRQ','Iraq','2026-11-18 13:54:29','2026-11-28 06:55:29','伊拉克','AFC','irq',0,0,0,'西亚劲旅时隔四十年重返世界杯舞台，拼抢积极且韧性十足。'),(38,'NOR','Norway','2026-11-18 13:54:29','2026-11-28 06:55:29','挪威','UEFA','nor',0,0,0,'北欧锋线双星领衔时隔二十八年重返世界杯，势如破竹一路杀入八强。'),(39,'ARG','Argentina','2026-11-18 13:54:29','2026-11-28 06:55:29','阿根廷','CONMEBOL','arg',0,3,0,'三届世界杯冠军得主，卫冕冠军身份出征北美，一路杀入 2026 决赛斩获亚军。'),(40,'ALG','Algeria','2026-11-18 13:54:29','2026-11-28 06:55:29','阿尔及利亚','CAF','alg',0,0,0,'北非“沙漠之狐”，以快速反击与边路技术著称，重返世界杯舞台展现非洲劲旅韧性。'),(41,'AUT','Austria','2026-11-18 13:54:29','2026-11-28 06:55:29','奥地利','UEFA','aut',0,0,0,'中欧高位逼抢代表，节奏明快、团队压迫严密，时隔多年重返世界杯舞台。'),(42,'JOR','Jordan','2026-11-18 13:54:29','2026-11-28 06:55:29','约旦','AFC','jor',0,0,1,'亚洲杯亚军历史性首登世界杯正赛，快速反击犀利，成为西亚足坛新焦点。'),(43,'GHA','Ghana','2026-11-18 13:54:29','2026-11-28 06:55:29','加纳','CAF','gha',0,0,0,'“黑星军团”脚法灵活、比赛节奏极具观赏性，是非洲足坛最具传统底蕴的球队之一。'),(44,'PAN','Panama','2026-11-18 13:54:29','2026-11-28 06:55:29','巴拿马','CONCACAF','pan',0,0,0,'中美洲硬朗之师二度征战世界杯，球队作风顽强、反击坚决。'),(45,'ENG','England','2026-11-18 13:54:29','2026-11-28 06:55:29','英格兰','UEFA','eng',0,1,0,'“三狮军团”阵容星光熠熠，攻击火力充沛，本届季军战力克法国夺得季军。'),(46,'CRO','Croatia','2026-11-18 13:54:29','2026-11-28 06:55:29','克罗地亚','UEFA','cro',0,0,0,'“格子军团”中场掌控与大赛意志享誉足坛，连续多届保持欧洲顶级竞争力。'),(47,'POR','Portugal','2026-11-18 13:54:29','2026-11-28 06:55:29','葡萄牙','UEFA','por',0,0,0,'“五盾军团”技术与创造力兼备，星光阵容在北美赛场打入淘汰赛 16 强。'),(48,'COD','Congo DR','2026-11-18 13:54:29','2026-11-28 06:55:29','民主刚果','CAF','cod',0,0,0,'时隔半个世纪重返世界杯决赛圈，防守强硬且反击果断，屡次制造惊喜。'),(49,'UZB','Uzbekistan','2026-11-18 13:54:29','2026-11-28 06:55:29','乌兹别克斯坦','AFC','uzb',0,0,1,'“中亚白狼”圆梦队史首次世界杯决赛圈，青训硕果在世界舞台正式绽放。'),(50,'COL','Colombia','2026-11-18 13:54:29','2026-11-28 06:55:29','哥伦比亚','CONMEBOL','col',0,0,0,'“咖啡军团”球风奔放华丽，攻防衔接流畅，在美洲主场氛围中状态火热。');
/*!40000 ALTER TABLE `national_team` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `project_member` WRITE;
/*!40000 ALTER TABLE `project_member` DISABLE KEYS */;
INSERT INTO `project_member` VALUES (1,1,'王子楸','组长 · 工程基线、权限与整站整合','担任组长统筹一周 7 天迭代与整站整合；负责工程初始化、管理员认证入口、首页总览与精选集锦展示、课程作业下载中心、个人作业归档、整站视觉样本及团队项目展示。',10,'2026-11-16 13:57:19','2026-11-28 10:19:26','member-1','/images/members/wangziqiu.jpg'),(2,1,'王艺霖','数据契约、团队展示与空库验收','负责全站数据库表与路由契约冻结、团队与成员公开页开发、后台团队资料维护、系统设计文档编写、install.sql 导出及 D7 候选版独立验收。',20,'2026-11-16 13:57:19','2026-11-28 09:21:44','member-2','/images/members/wangyilin.jpg'),(3,1,'孙锘梵','需求分析、赛程赛果与演示交付','负责项目需求文档编写、届次/国家队/球场/赛程核心四表建模、前后台 104 场赛程检索与演示赛果发布链路、用户手册、助教演示脚本及 D7 课程提交打包清单。',30,'2026-11-16 13:57:19','2026-11-28 09:21:44','member-3','/images/members/sunnuofan.jpg'),(4,1,'郭嘉睿','仓库治理、球迷互动与实现部署','负责全仓库 GitHub 治理、PR 评审与双旅程验收；同时负责球迷留言提交及后台审核留痕闭环，以及实现文档与原生本地部署文档编写。',40,'2026-11-16 13:57:19','2026-11-28 10:19:26','member-4','/images/members/guojiarui.jpg');
/*!40000 ALTER TABLE `project_member` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `project_team` WRITE;
/*!40000 ALTER TABLE `project_team` DISABLE KEYS */;
INSERT INTO `project_team` VALUES (1,'our-team','星河工坊','南开大学《互联网数据库开发》课程设计团队。四位成员协作构建 2026 美加墨世界杯专题站，打通数据建模、赛事可视化、前台展示与后台审核发布全链路。','2026-11-16 13:57:19','2026-11-28 06:55:29');
/*!40000 ALTER TABLE `project_team` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `project_team_link` WRITE;
/*!40000 ALTER TABLE `project_team_link` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_team_link` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `tournament` WRITE;
/*!40000 ALTER TABLE `tournament` DISABLE KEYS */;
INSERT INTO `tournament` VALUES (1,2026,'2026 美加墨国际足联世界杯','第 23 届国际足联世界杯首次由加拿大、墨西哥与美国三国联合主办，历史性扩军至 48 支球队、12 个小组，在 16 座北美地标球场激战 104 场，最终西班牙加时 1:0 力克阿根廷夺得队史第二座大力神杯。','2026-11-16 13:57:18','2026-11-28 06:55:29','2026-06-11','2026-07-19','加拿大 · 墨西哥 · 美国');
/*!40000 ALTER TABLE `tournament` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `venue` WRITE;
/*!40000 ALTER TABLE `venue` DISABLE KEYS */;
INSERT INTO `venue` VALUES (1,'Mexico City Stadium','Mexico City','America/Mexico_City','2026-11-16 13:57:18','2026-11-28 06:55:29','墨西哥城体育场（阿兹特克球场）','墨西哥城','MEX',87523,'历史上首座三度承办世界杯揭幕战的传奇圣殿，曾见证贝利与马拉多纳加冕，本届再次打响第一枪。','/images/venues/mexico-city.jpg','Wikimedia Commons'),(2,'Guadalajara Stadium','Guadalajara','America/Mexico_City','2026-11-16 13:57:18','2026-11-28 06:55:29','瓜达拉哈拉体育场（阿克伦球场）','瓜达拉哈拉','MEX',49850,'火山坡地造型与洁白云环屋顶交相辉映的墨西哥现代球场，是墨西哥足球文化重要圣地。','/images/venues/guadalajara.jpg','Wikimedia Commons'),(3,'Toronto Stadium','Toronto','America/Toronto','2026-11-16 13:57:18','2026-11-28 06:55:29','多伦多体育场（BMO 球场）','多伦多','CAN',45736,'安大略湖畔的专业足球场，为 2026 世界杯完成扩建升级，承办加拿大历史性主场首战。','/images/venues/toronto.jpg','Wikimedia Commons'),(4,'Los Angeles Stadium','Los Angeles','America/Los_Angeles','2026-11-16 13:57:18','2026-11-28 06:55:29','洛杉矶体育场（SoFi 球场）','洛杉矶','USA',70240,'斥巨资打造的南加州半透明穹顶建筑奇迹，承办美国队揭幕战及四分之一决赛。','/images/venues/los-angeles.jpg','Wikimedia Commons'),(5,'演示球场','演示城市','Etc/UTC','2026-11-16 13:57:18','2026-11-16 13:57:18',NULL,NULL,NULL,NULL,'',NULL,NULL),(6,'Boston Stadium','Boston','America/New_York','2026-11-18 13:54:29','2026-11-28 06:55:29','波士顿体育场（吉列球场）','波士顿','USA',65878,'新英格兰地区足球与橄榄球重镇，配备灯塔地标看台，承办本届四分之一决赛等焦点战役。','/images/venues/boston.jpg','Wikimedia Commons'),(7,'BC Place Vancouver','Vancouver','America/Vancouver','2026-11-18 13:54:29','2026-11-28 06:55:29','温哥华不列颠哥伦比亚体育场','温哥华','CAN',54500,'加拿大西海岸标志性穹顶球场，坐落于福溪海湾畔，承担加拿大主场小组赛与多场淘汰赛。','/images/venues/vancouver.jpg','Wikimedia Commons'),(8,'New York/New Jersey Stadium','New Jersey','America/New_York','2026-11-18 13:54:29','2026-11-28 06:55:29','纽约/新泽西体育场（大都会人寿球场）','纽约/新泽西','USA',82500,'紧邻曼哈顿天际线的超大型露天球场，作为 2026 世界杯决赛圣地见证西班牙加时捧起大力神杯。','/images/venues/new-york-new-jersey.jpg','Wikimedia Commons'),(9,'San Francisco Bay Area Stadium','San Francisco Bay Area','America/Los_Angeles','2026-11-18 13:54:29','2026-11-28 06:55:29','旧金山湾区体育场（李维斯球场）','旧金山湾区','USA',68500,'硅谷腹地的开放式高科技体育场，阳光通透、视野开阔，承办小组赛与 32 强淘汰赛。','/images/venues/san-francisco.jpg','Wikimedia Commons'),(10,'Philadelphia Stadium','Philadelphia','America/New_York','2026-11-18 13:54:29','2026-11-28 06:55:29','费城体育场（林肯金融球场）','费城','USA',69796,'坐落于美国历史名城的绿色节能球场，在美国独立 250 周年纪念日迎来 16 强淘汰赛对决。','/images/venues/philadelphia.jpg','Wikimedia Commons'),(11,'Houston Stadium','Houston','America/Chicago','2026-11-18 13:54:29','2026-11-28 06:55:29','休斯敦体育场（NRG 球场）','休斯敦','USA',72220,'得州休斯敦可开合顶棚超级球场，冷气系统应对盛夏酷暑，承办多场小组赛与 16 强赛。','/images/venues/houston.jpg','Wikimedia Commons'),(12,'Dallas Stadium','Dallas','America/Chicago','2026-11-18 13:54:29','2026-11-28 06:55:29','达拉斯体育场（AT&T 球场）','达拉斯','USA',80000,'本届承办场次最多的巨型室内穹顶球场，以超宽悬浮巨屏闻名，迎来法国对西班牙的半决赛对决。','/images/venues/dallas.jpg','Wikimedia Commons'),(13,'Monterrey Stadium','Monterrey','America/Monterrey','2026-11-18 13:54:29','2026-11-28 06:55:29','蒙特雷体育场（BBVA 球场）','蒙特雷','MEX',53500,'背靠雄伟马鞍山脉的“钢铁巨人”球场，被誉为美洲视野最壮丽的专业足球场之一。','/images/venues/monterrey.jpg','Wikimedia Commons'),(14,'Miami Stadium','Miami','America/New_York','2026-11-18 13:54:29','2026-11-28 06:55:29','迈阿密体育场（硬石球场）','迈阿密','USA',64767,'融合拉美与北美热情的阳光海滨球场，承办四分之一决赛以及英法 10 球大战的季军争夺战。','/images/venues/miami.jpg','Wikimedia Commons'),(15,'Atlanta Stadium','Atlanta','America/New_York','2026-11-18 13:54:29','2026-11-28 06:55:29','亚特兰大体育场（梅赛德斯-奔驰球场）','亚特兰大','USA',71000,'拥有标志性八瓣开合屋顶与 360 度环形巨幕的现代地标球场，承办本届多场小组赛及半决赛。','/images/venues/atlanta.jpg','Wikimedia Commons'),(16,'Seattle Stadium','Seattle','America/Los_Angeles','2026-11-18 13:54:29','2026-11-28 06:55:29','西雅图体育场（流明球场）','西雅图','USA',69000,'声学设计极佳的太平洋西北足球热土，以狂热球迷氛围著称，承办多场小组赛及 16 强赛。','/images/venues/seattle.jpg','Wikimedia Commons'),(17,'Kansas City Stadium','Kansas City','America/Chicago','2026-11-18 13:54:29','2026-11-28 06:55:29','堪萨斯城体育场（箭头球场）','堪萨斯城','USA',76416,'以震耳欲聋的主场声浪载入纪录的露天体育场，见证阿根廷等劲旅的淘汰赛激战。','/images/venues/kansas-city.jpg','Wikimedia Commons');
/*!40000 ALTER TABLE `venue` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

