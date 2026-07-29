<?php
class db{
public $connection;

function setconnection(){
    try{
        $host = getenv('PG_HOST') ?: 'localhost';
        $port = getenv('PG_PORT') ?: '5432';
        $dbname = getenv('PG_DATABASE') ?: 'library';
        $user = getenv('PG_USER') ?: 'postgres';
        $pass = getenv('PG_PASSWORD') ?: '';
        $this->connection = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        echo "Error: " . $e->getMessage();
    }
}

}
