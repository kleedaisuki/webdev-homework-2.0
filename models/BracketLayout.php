<?php
/**
 * 用途：淘汰赛晋级树布局引擎，支持完整 32 强左右双翼对称海报布局及演示模式单向回退布局。
 * 作者：孙锘梵（2410868，成员3）；星河工坊双翼对称重构
 */

namespace app\models;

final class BracketLayout
{
    /** 单向线性布局（演示模式或非完整 32 强时回退使用） */
    public static function arrange(array $matches): array
    {
        $stages = array_keys(Fixture::KNOCKOUT_ROUNDS);
        $columnIndex = array_flip(array_slice($stages, 0, 5));
        $columns = array_fill_keys(array_keys($columnIndex), []);
        $nodes = [];
        $thirdPlace = [];
        foreach ($matches as $match) {
            $stage = $match['stage'];
            if ($stage === 'third-place') {
                $thirdPlace[] = $match;
                continue;
            }
            $columns[$stage][] = $match;
            $nodes[$match['key']] = $match;
        }

        $positions = $connections = $connectionNodes = [];
        $nextSlot = 54;
        $slotStep = 104;
        $place = function (array $node) use (&$place, &$nextSlot, $slotStep, &$positions, &$connections, &$connectionNodes, $nodes, $columnIndex): int {
            $key = $node['key'];
            if (isset($positions[$key])) {
                return $positions[$key];
            }

            $column = $columnIndex[$node['stage']];
            $parents = [];
            foreach (['homeSource', 'awaySource'] as $slot) {
                $previous = $nodes[$node[$slot]['nodeId'] ?? ''] ?? null;
                if ($previous !== null && $columnIndex[$previous['stage']] === $column - 1) {
                    $parents[] = ['key' => $previous['key'], 'center' => $place($previous)];
                }
            }
            if ($parents === []) {
                $center = $nextSlot;
                $nextSlot += $slotStep;
            } else {
                $center = intdiv(array_sum(array_column($parents, 'center')), count($parents));
            }
            $positions[$key] = $center;
            foreach ($parents as $parent) {
                $previousCenter = $parent['center'];
                $from = 200 * ($column - 1) + 172;
                $to = 200 * $column;
                $middle = $from + 14;
                $connections[] = "M{$from},{$previousCenter} H{$middle} V{$center} H{$to}";
                $connectionNodes[] = [$parent['key'], $key];
            }
            return $center;
        };

        foreach (array_reverse($columns) as $matchesInRound) {
            foreach ($matchesInRound as $match) {
                $place($match);
            }
        }
        foreach ($columns as &$matchesInRound) {
            usort($matchesInRound, static fn (array $first, array $second) => $positions[$first['key']] <=> $positions[$second['key']]);
        }
        unset($matchesInRound);

        return compact('columns', 'positions', 'connections', 'connectionNodes', 'thirdPlace', 'nodes') + [
            'mode' => 'linear',
            'height' => max(108, $nextSlot - 54 + 54),
        ];
    }

    /**
     * 左右双翼镜像对称布局（32强→16强→8强→半决赛 分别从左右汇入中央决赛、大力神杯与季军中轴）。
     * 若当前赛程不构成完整双翼树（如演示模式仅含零星场次），返回 null 由视图自动回退线性布局。
     */
    public static function arrangeSymmetrical(array $matches): ?array
    {
        $nodes = [];
        $final = null;
        $thirdPlace = [];
        foreach ($matches as $match) {
            if ($match['stage'] === 'third-place') {
                $thirdPlace[] = $match;
                continue;
            }
            $nodes[$match['key']] = $match;
            if ($match['stage'] === 'final') {
                $final = $match;
            }
        }

        if ($final === null) {
            return null;
        }
        $leftSfKey = $final['homeSource']['nodeId'] ?? null;
        $rightSfKey = $final['awaySource']['nodeId'] ?? null;
        if (!$leftSfKey || !$rightSfKey || !isset($nodes[$leftSfKey], $nodes[$rightSfKey])) {
            return null;
        }

        $wingStages = ['round-of-32', 'round-of-16', 'quarter-final', 'semi-final'];
        $levelMap = array_flip($wingStages);
        $slotStep = 108;
        $startY = 66;

        $buildWing = static function (string $rootKey, bool $isRight) use ($nodes, $wingStages, $levelMap, $slotStep, $startY): ?array {
            $columns = array_fill_keys($wingStages, []);
            $positions = [];
            $connections = [];
            $connectionNodes = [];
            $nextSlot = $startY;

            $place = function (array $node) use (&$place, &$nextSlot, $slotStep, &$columns, &$positions, &$connections, &$connectionNodes, $nodes, $levelMap, $isRight): int {
                $key = $node['key'];
                if (isset($positions[$key])) {
                    return $positions[$key];
                }
                $level = $levelMap[$node['stage']] ?? -1;
                if ($level < 0) {
                    return $nextSlot;
                }
                $columns[$node['stage']][] = $node;

                $parents = [];
                foreach (['homeSource', 'awaySource'] as $slot) {
                    $prev = $nodes[$node[$slot]['nodeId'] ?? ''] ?? null;
                    if ($prev !== null && ($levelMap[$prev['stage']] ?? -99) === $level - 1) {
                        $parents[] = ['key' => $prev['key'], 'center' => $place($prev)];
                    }
                }
                if ($parents === []) {
                    $center = $nextSlot;
                    $nextSlot += $slotStep;
                } else {
                    $center = intdiv(array_sum(array_column($parents, 'center')), count($parents));
                }
                $positions[$key] = $center;

                // viewBox 宽 960 = 左翼 4×100 + 中轴 160 + 右翼 4×100
                foreach ($parents as $parent) {
                    $prevY = $parent['center'];
                    if (!$isRight) {
                        $fromX = ($level - 1) * 100 + 89;
                        $toX = $level * 100;
                        $midX = $fromX + 5.5;
                    } else {
                        // 右翼外侧向内（左）推进：R32[871..960] -> R16[771..860] -> QF[671..760] -> SF[571..660]
                        $fromX = 960 - ($level - 1) * 100 - 89;
                        $toX = 960 - $level * 100;
                        $midX = $fromX - 5.5;
                    }
                    $connections[] = "M{$fromX},{$prevY} H{$midX} V{$center} H{$toX}";
                    $connectionNodes[] = [$parent['key'], $key];
                }
                return $center;
            };

            $rootCenter = $place($nodes[$rootKey]);
            if (count($columns['round-of-32']) !== 8 || count($columns['semi-final']) !== 1) {
                return null;
            }
            foreach ($columns as &$roundList) {
                usort($roundList, static fn (array $a, array $b) => $positions[$a['key']] <=> $positions[$b['key']]);
            }
            unset($roundList);

            return [
                'columns' => $columns,
                'positions' => $positions,
                'connections' => $connections,
                'connectionNodes' => $connectionNodes,
                'rootCenter' => $rootCenter,
                'height' => $nextSlot - $slotStep + $startY,
            ];
        };

        $left = $buildWing($leftSfKey, false);
        $right = $buildWing($rightSfKey, true);
        if ($left === null || $right === null) {
            return null;
        }

        $height = max($left['height'], $right['height']);
        $finalCenter = intdiv($left['rootCenter'] + $right['rootCenter'], 2);

        $connections = array_merge($left['connections'], $right['connections']);
        $connectionNodes = array_merge($left['connectionNodes'], $right['connectionNodes']);
        // 左半决赛 (x=389) → 中央决赛卡左缘 (x=408)
        $connections[] = "M389,{$left['rootCenter']} H408";
        $connectionNodes[] = [$leftSfKey, $final['key']];
        // 右半决赛 (x=571) → 中央决赛卡右缘 (x=552)
        $connections[] = "M571,{$right['rootCenter']} H552";
        $connectionNodes[] = [$rightSfKey, $final['key']];

        return [
            'mode' => 'symmetrical',
            'left' => $left['columns'],
            'right' => $right['columns'],
            'final' => $final,
            'thirdPlace' => $thirdPlace,
            'positions' => $left['positions'] + $right['positions'] + [$final['key'] => $finalCenter],
            'finalCenter' => $finalCenter,
            'connections' => $connections,
            'connectionNodes' => $connectionNodes,
            'nodes' => $nodes,
            'height' => $height,
            'viewWidth' => 960,
        ];
    }
}
