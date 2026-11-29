<?php
/**
 * Serves coursework attachments from the two public coursework directories.
 */

namespace app\controllers;

use app\models\CourseworkFiles;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class DownloadController extends Controller
{
    public function behaviors(): array
    {
        return ['verbs' => [
            'class' => VerbFilter::class,
            'actions' => ['index' => ['GET'], 'file' => ['GET']],
        ]];
    }

    public function actionIndex(): string
    {
        return $this->render('index', ['sections' => CourseworkFiles::sections()]);
    }

    public function actionFile(string $category, string $filename): Response
    {
        $path = CourseworkFiles::path($category, $filename);
        if ($path === null) {
            throw new NotFoundHttpException('没有找到这份作业。');
        }

        return Yii::$app->response->sendFile($path, $filename);
    }

}
