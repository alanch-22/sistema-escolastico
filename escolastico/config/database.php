<?php

class Database{


//metodos con parametros y sin parametros
public static function connect (){

return new PDO("mysql:host=localhost;dbname=escolastico","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}

}


?>