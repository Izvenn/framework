<?php

require_once("../vendor/autoload.php");

use App\models\Users;
use Routes\Routes;
use Utils\QueryBuilder;


header('Content-Type: text/json');

$test = new Routes;
$test->processRequest();
