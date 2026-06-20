<?php
//include './controllers/class.database.php';
//$db = new Database();

//require_once './models/models.user.php';
//$user = new Users();

//version 2
include __DIR__ . "/class.database.php";
require_once __DIR__ . "/../model/class.tasks.php";
$db = new Database();
$task = new Tasks();
