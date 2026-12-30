<?php
    declare(strict_types=1);


    class Database {
        public function connector() :PDO {
            return new PDO("mysql:host=127.0.0.1;port=3306;dbname=veillehub;charset=utf8mb4",
            "root","root",[
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }
    }
?>