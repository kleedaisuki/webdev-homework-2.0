<?php

namespace app\models;

/** Public team records, stadium records and statistics for the current edition. */
final class WorldCupEdition
{
    public array $teams = [];
    public array $venues = [];
    public array $stages = [];
    public array $standings = [];
    public array $decisions = ['常规时间' => 0, '加时赛' => 0, '点球大战' => 0];
    public ?Fixture $highestScoring = null;

    public function __construct()
    {
        $fixtures = WorldCupPortal::officialMatches()
            ->orderBy(['f.kickoff_at' => SORT_ASC, 'f.id' => SORT_ASC])->all();
        $stageOrder = array_flip(['group', ...array_keys(Fixture::KNOCKOUT_ROUNDS)]);

        foreach ($fixtures as $fixture) {
            $venue = $fixture->venue;
            $this->venues[$venue->id] ??= ['venue' => $venue, 'fixtures' => [], 'played' => 0, 'goals' => 0];
            $venueRecord = &$this->venues[$venue->id];
            $venueRecord['fixtures'][] = $fixture;
            $stage = $fixture->stage;
            $this->stages[$stage] ??= ['label' => $fixture->stageLabel(), 'played' => 0, 'goals' => 0];

            if ($fixture->isFinished()) {
                $goals = (int) $fixture->home_score + (int) $fixture->away_score;
                $venueRecord['played']++;
                $venueRecord['goals'] += $goals;
                $this->stages[$stage]['played']++;
                $this->stages[$stage]['goals'] += $goals;
                $decision = match ($fixture->decided_by) {
                    'extra-time' => '加时赛',
                    'penalties' => '点球大战',
                    default => '常规时间',
                };
                $this->decisions[$decision]++;
                if ($this->highestScoring === null || $goals > $this->highestScoring->home_score + $this->highestScoring->away_score) {
                    $this->highestScoring = $fixture;
                }
            }
            unset($venueRecord);

            $this->recordTeam($fixture, 'home', $stageOrder);
            $this->recordTeam($fixture, 'away', $stageOrder);
        }

        foreach ($this->teams as $code => $record) {
            if ($record['group'] !== null) {
                $this->standings[$record['group']][$code] = $record;
            }
        }
        ksort($this->standings, SORT_NATURAL);
        $positions = [];
        foreach ($this->standings as &$group) {
            $rank = self::groupRanking($group);
            uksort($group, static fn (string $a, string $b): int => $rank[$b] <=> $rank[$a] ?: strcmp($a, $b));
            foreach (array_keys($group) as $index => $code) {
                // Conduct and pre-tournament rankings are not stored. Equal known criteria share a place.
                $positions[$code] = $index > 0 && $rank[$code] === $rank[$previous]
                    ? $positions[$previous] : $index + 1;
                $previous = $code;
            }
        }
        unset($group);
        foreach ($this->teams as $code => &$record) {
            $record['groupPosition'] = $positions[$code] ?? null;
        }
        unset($record);
        uasort($this->teams, static fn (array $a, array $b): int => strcmp($a['team']->code, $b['team']->code));
        uksort($this->stages, static fn (string $a, string $b): int => ($stageOrder[$a] ?? 99) <=> ($stageOrder[$b] ?? 99));
    }

    private static function groupRanking(array $group): array
    {
        $points = array_map(static fn (array $row): int => $row['groupRecord']['wins'] * 3 + $row['groupRecord']['draws'], $group);
        $rank = [];
        foreach ($group as $code => $entry) {
            $headPoints = $headDifference = $headGoals = 0;
            foreach ($entry['fixtures'] as $fixture) {
                if ($fixture->stage !== 'group' || !$fixture->isFinished()) {
                    continue;
                }
                $home = $fixture->homeTeam->code === $code;
                $opponent = ($home ? $fixture->awayTeam : $fixture->homeTeam)->code;
                if (($points[$opponent] ?? null) !== $points[$code]) {
                    continue;
                }
                $for = (int) ($home ? $fixture->home_score : $fixture->away_score);
                $against = (int) ($home ? $fixture->away_score : $fixture->home_score);
                $headPoints += [0, 1, 3][1 + ($for <=> $against)];
                $headDifference += $for - $against;
                $headGoals += $for;
            }
            $record = $entry['groupRecord'];
            $rank[$code] = [$points[$code], $headPoints, $headDifference, $headGoals,
                $record['goalsFor'] - $record['goalsAgainst'], $record['goalsFor']];
        }
        return $rank;
    }

    private function recordTeam(Fixture $fixture, string $side, array $stageOrder): void
    {
        $home = $side === 'home';
        $team = $home ? $fixture->homeTeam : $fixture->awayTeam;
        $empty = ['played' => 0, 'wins' => 0, 'draws' => 0, 'losses' => 0, 'goalsFor' => 0, 'goalsAgainst' => 0];
        $this->teams[$team->code] ??= [
            'team' => $team, 'group' => null, 'stage' => $fixture->stage,
            'fixtures' => [], 'record' => $empty, 'groupRecord' => $empty, 'qualified' => false,
        ];
        $record = &$this->teams[$team->code];
        $record['fixtures'][] = $fixture;
        if (($stageOrder[$fixture->stage] ?? -1) > ($stageOrder[$record['stage']] ?? -1)) {
            $record['stage'] = $fixture->stage;
        }
        if ($fixture->stage === 'group') {
            $record['group'] = $fixture->group_name ?: null;
        } else {
            $record['qualified'] = true;
        }
        if (!$fixture->isFinished()) {
            return;
        }

        $goalsFor = (int) ($home ? $fixture->home_score : $fixture->away_score);
        $goalsAgainst = (int) ($home ? $fixture->away_score : $fixture->home_score);
        $result = ['losses', 'draws', 'wins'][1 + ($goalsFor <=> $goalsAgainst)];
        foreach ($fixture->stage === 'group' ? ['record', 'groupRecord'] : ['record'] as $key) {
            $record[$key]['played']++;
            $record[$key][$result]++;
            $record[$key]['goalsFor'] += $goalsFor;
            $record[$key]['goalsAgainst'] += $goalsAgainst;
        }
    }
}
