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

    $isLogin= FALSE;
    echo "<br>";
    echo "Mi nombre es $name y mido $height <br><br>";

    echo"************ESTRUCTURAS DE CONTROL**********<br><br>";
    $mensaje="hola soy $name";
    if ($age > 18){
        $mensaje= "Eres mayor de edad <br>
        ";
    }
    if ($age >30){
        $mensaje="Eres adulto mayor<br>";
    }
    
    $mensaje .=" ".($isLogin? "Ya esta logiado": "no esta logeado");
    echo $mensaje;
    
});
