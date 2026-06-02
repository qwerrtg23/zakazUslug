<?php

use src\User;

require 'init.php';

$page = 'register.php';

$user = new User($db);

if ($request->isPost) {
    $user->load($request->post());
    // var_dump($request->post());
    // die;
    try {
        $user->validate();
        if($user->save()){
            $_SESSION['flash'] = 'Регистрация прошла успешно!';
        }
    } catch (src\exceptions\InvalidArgumentException $e) {
         $error = $e->getMessage();
    } 
}

if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}










