<?php

require 'autoload.php.';
require 'config.php';
session_start();
try{
    $request = new src\services\Request();
    $db = new src\services\Db($dbObption);
    $user = new src\User ($db);
} catch (src\exceptions\DbException $e){
    echo $e -> getMessage();
    exit();
}





