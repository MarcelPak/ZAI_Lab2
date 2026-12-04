<?php
use App\Controllers\PageController;

$app->get('/', [PageController::class, 'home']);
$app->get('/galeria', [PageController::class, 'gallery']);$app->post('/galeria', [PageController::class, 'uploadPhoto']);
$app->get('/plan', [PageController::class, 'schedule']);$app->get('/kontakt', [PageController::class, 'contact']);
$app->post('/kontakt', [PageController::class, 'sendMail']);$app->get('/widoki-ui', [PageController::class, 'uiTemplates']);
