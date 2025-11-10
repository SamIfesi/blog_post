<?php

function loader ($class){
    $path = "classes/$class.php";
    include ($path);
};
spl_autoload_register("loader");