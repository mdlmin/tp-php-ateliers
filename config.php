<?php

define('PROJECT_ROOT', __DIR__);

$dossierScript = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = preg_replace('~/ateliers$~', '', $dossierScript);

define('BASE_URL', $baseUrl === '/' ? '' : $baseUrl);
