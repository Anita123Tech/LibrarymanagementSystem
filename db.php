<?php
ob_start();

class db
{
    public $connection;

    public function setconnection()
    {
        try {
            $this->connection = new PDO(
                "pgsql:host=ep-lucky-river-aze9fcdt-pooler.c-3.ap-southeast-1.aws.neon.tech;port=5432;dbname=neondb;sslmode=require",
                "neondb_owner",
                "npg_ziNFPRq5uI6G",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {
            die("Database Connection Failed: " . $e->getMessage());
        }
    }
}