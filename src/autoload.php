<?php

spl_autoload_register(function($class):  void
{
    require "$class.php";
});







