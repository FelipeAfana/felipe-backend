<?php

use Illuminate\Support\Facades\Route;

Route::get('/contacto', function () {

    print_r($_GET);
    return view("formulario");
});

Route::get('/contacto/store', function () {
    print_r($_POST);
})->name("contacto.store") ;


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
    
    $mensaje .=" ".($isLogin? "Ya esta logiado<br>": "no esta logeado<br>");
    echo $mensaje;
    
    echo printUser($name,$age);

    printUserWithCallBack(name:$name, age:$age, callable:function(){
        echo "Esta es una funcion callback<br>";
    });


    echo"************LISTAS Y MAPAS**********<br>";

    $listas= ["Felipe","Afanador",30,true];

    echo $listas[0] ;

    $listaProducto =[
        "Camisas"=>[
        "producto"=> "camisa",
        "precio" => 20,
        "stick" => 100,
        "isAvtive" =>TRUE
        ],
        "Pantalones"=>[
        "producto"=> "pantalon",
        "precio" => 34,
        "stick" => 50,
        "isAvtive" =>FALSE
        ]
    ];

    echo $listaProducto["Camisas"]["producto"];

    echo"************BUCLES**********<br>";

    for ($i =0; $i<count ($listas);$i++){
        echo $listas[$i] . "<br>";
    }
    foreach ($listaProducto as $producto){
        echo $producto["producto"] . "-" . $producto["precio"] . "<br>";
    }
});

function printUser($name, $age){
    return "El nombre del usuarios es $name y su edad es $age <br>";
}

function printUserWithCallBack(string $name, int $age, callable $callable){
    echo "soy $name y tengo $age <br>";
    $callable();
}