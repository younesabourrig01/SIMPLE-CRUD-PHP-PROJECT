<?php
    $hostname="sql201.infinityfree.com";
    $dbname="if0_40178519_crudapp";
    $user="if0_40178519";
    $password="3nV3B2Z0Re6F";
    $DSN="mysql:host=$hostname;dbname=$dbname;password=$password";

    try{
        $pdo = new PDO($DSN,$user,$password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    }catch(PDOException $e){
        echo "error".$e->getMessage();
    }
?>