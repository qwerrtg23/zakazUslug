<?php

use src\Feedback;

require 'init.php';

$page = 'feedback.php';

$feedback = new Feedback($db);

if ($request->isPost){
    $feedback->loadFromForm($request->post(), $_FILES['image_file']);
    try{
        $feedback->validate();
        if($feedback->save()){
            $_SESSION['flash'] = 'Отзыв добавлен';
        }
    } catch (src\exceptions\InvalidArgumentException $e){
        $error = $e->getMessage();
    }
}

if(isset($_SESSION['flash'])){
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}








