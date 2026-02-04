<?php

class Database{

    public static $connection;

    //DB Connection
    public static function setUpConnection()
    {

        if (!isset(Database::$connection)) {
            Database::$connection = new mysqli("localhost" , "root" , "18Ed17c3@harsha" , "web1" , "3306");
        }
    }

    //INSERT , UPDATE , DELETE
    public static function include($q){
        Database::setUpConnection();
        Database::$connection->query($q);
    }

    //SELECT
    public static function search($q){
        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;
    }

}

?>