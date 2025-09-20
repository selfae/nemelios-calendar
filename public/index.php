<?php

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

$dotenv = new Dotenv();
$dotenv->load(dirname(__DIR__).'/.env');

$request = Request::createFromGlobals();
$response = (new App\Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']))->handle($request);
$response->send();