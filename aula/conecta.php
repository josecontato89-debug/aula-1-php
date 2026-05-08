<?php  
$host = 'localhost'; 
$db_name = 'aula'; 
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host = $host;dbname=$db_name;charset=$charset";
$option = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try{
    $pdo = new PDO($dsn, $user, $pass, $option);
    //echo "Conectado";
}
catch(\PDOException $e){
    exit("erro:".$e-getmessage);
}

?>