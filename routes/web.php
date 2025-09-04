<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo"************VARIABLES Y TIPOS DE VARIABLES **********<br><br>";
    $name= "Felipe afanador";
    
    
    echo $name;
    
    $age=rand(18,40);
    $height=1.23;
    echo $age;
    echo"<br>";
    echo $height;

    $isLogin= TRUE;
    echo "<br>";
    echo "Mi nombre es $name";
});
