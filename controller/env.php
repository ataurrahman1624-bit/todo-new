<?php


$dbHost = 'localhost';
$dbUserName = 'root';
$dbPsk = '';
$dbName = 'ataurrahman';


try{
    $db = mysqli_connect($dbHost, $dbUserName, $dbPsk, $dbName);
} catch(\Exception $error){
    echo $error->getMessage();
    exit();
}



?>