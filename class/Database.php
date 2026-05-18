<?php

class Database {

    private static $pdo;

    public function __construct() {
        require_once './config/pdo_connect.php';
        self::$pdo = $pdo;
    }

    private static function getConnection() {
        if (!self::$pdo) {
            require_once './config/pdo_connect.php';
            self::$pdo = $pdo;
        }
        return self::$pdo;
    }

    /**
     * Crear la base de dades dam_llibres
     */
    public function createDatabase() {
        // TODO: Implementar CREATE DATABASE IF NOT EXISTS dam_llibres
        
        try {
            $conexion = self::getConnection();
            $sql = "CREATE DATABASE IF NOT EXISTS " . _DB_NAME_ . " DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci; USE " . _DB_NAME_ . ";";
            $conexion->exec($sql);
            echo "Database created successfully";
        } catch (PDOException $e) {
            echo "Error creating database: " . $e->getMessage();
        }

    }

    /**
     * Crear la taula llibres amb els camps: isbn, author, title, price
     */
    public function createDatatable() {
        // TODO: Implementar CREATE TABLE IF NOT EXISTS llibres amb estructura adient
        try {
            $conexion = self::getConnection();
            $sql = "DROP TABLE IF EXISTS `llibres`;
                CREATE TABLE IF NOT EXISTS `llibres` (
                `isbn` char(13) NOT NULL,
                `author` char(50) DEFAULT NULL,
                `title` char(100) DEFAULT NULL,
                `price` float(4,2) DEFAULT NULL,
                PRIMARY KEY (`isbn`)
                );";
            $conexion->exec($sql);
            echo "Table created successfully";
        } catch (PDOException $e) {
            echo "Error creating table: " . $e->getMessage();
        }
    }

    /**
     * Omplir la taula amb dades inicials
     */
    public function populateDatatable() {
        // TODO: Implementar INSERT de dades de mostra
    }

    /**
     * Verificar si la base de dades existeix
     */
    public function existDatabase() {
        // TODO: Verificar si dam_llibres existeix
    }

    /**
     * Verificar si la taula llibres existeix
     */
    public function existDatatable() {
        // TODO: Verificar si existeix la taula llibres
    }

    /**
     * Verificar si hi ha dades a la taula
     */
    public function existData() {
        // TODO: Verificar si hi ha algun registre a la taula llibres
    }
}

?>
