<?php 

class Database{

    public static $connection; // project eke oonam thenk use krnn pluwn database object eken

    public static function setUpConnection() {

        if(!isset(Database::$connection)) { // database class eke connection kiyn static var. ekt value ekk set wela ndd kiyl blnw
            Database::$connection = new mysqli("localhost","root","KaviJava23@","eshop3","3306");
        }

    }

    public static function iud($q) {

        Database::setUpConnection();
        Database::$connection->query($q);

    }

    public static function search($q) {

        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;

    }

}

?>