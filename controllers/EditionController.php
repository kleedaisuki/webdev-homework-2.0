<?php

namespace app\controllers;

use app\models\Highlight;
use app\models\Venue;
use app\models\WorldCupEdition;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

final class EditionController extends Controller
{
    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => array_fill_keys(
            ['teams', 'team', 'venues', 'venue', 'stats'], ['GET', 'HEAD']
        )]];
    }

    public function actionTeams(string $confederation = '', string $group = '', string $stage = '', string $host = ''): string
    {
        $edition = new WorldCupEdition();
        $teams = array_filter($edition->teams, static fn (array $row): bool =>
            ($confederation === '' || $row['team']->confederation === $confederation)
            && ($group === '' || $row['group'] === $group)
            && ($stage === '' || $row['stage'] === $stage)
            && ($host !== '1' || (bool) $row['team']->is_host)
        );
        return $this->render('teams', [
            'teams' => $teams, 'total' => count($edition->teams), 'groups' => array_keys($edition->standings),
            'filters' => compact('confederation', 'group', 'stage', 'host'),
        ]);
    }

    public function actionTeam(string $code): string
    {
        $edition = new WorldCupEdition();
        $record = $edition->teams[strtoupper($code)] ?? null;
        if ($record === null) {
            throw new NotFoundHttpException('没有找到这支参赛球队。');
        }
        return $this->render('team', ['entry' => $record]);
    }

    public function actionVenues(?string $country = null): string
    {
        $edition = new WorldCupEdition();
        $groups = [];
        foreach ($edition->venues as $record) {
            $venue = $record['venue'];
            $key = $venue->country ?: '';
            $groups[$key][] = $record;
        }
        $countryOrder = array_flip(array_keys(Venue::COUNTRIES));
        uksort($groups, static fn (string $a, string $b): int => ($countryOrder[$a] ?? 99) <=> ($countryOrder[$b] ?? 99));
        if ($country !== null) {
            $groups = isset($groups[$country]) ? [$country => $groups[$country]] : [];
        }
        return $this->render('venues', ['groups' => $groups, 'country' => $country, 'total' => count($edition->venues)]);
    }

    public function actionVenue(string $id): string
    {
        $edition = new WorldCupEdition();
        $record = $edition->venues[$id] ?? null;
        if ($record === null) {
            throw new NotFoundHttpException('没有找到这座主办球场。');
        }
        return $this->render('venue', ['entry' => $record]);
    }

    public function actionStats(): string
    {
        $edition = new WorldCupEdition();
        $highlights = Highlight::findPublished()->with(['fixture.venue'])->all();
        return $this->render('stats', ['edition' => $edition, 'highlights' => $highlights]);
    }
}
