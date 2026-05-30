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
            $sql = "CREATE DATABASE IF NOT EXISTS " . _DB_NAME_ . " DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;";
            $conexion->exec($sql);
            $conexion->exec("USE " . _DB_NAME_);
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
            $sql = "CREATE TABLE IF NOT EXISTS `llibres` (
                `isbn` CHAR(13) NOT NULL,
                `author` VARCHAR(50) DEFAULT NULL,
                `title` VARCHAR(100) DEFAULT NULL,
                `price` DECIMAL(4,2) DEFAULT NULL,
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
        try {
            $conexion = self::getConnection();
            $sql = "INSERT INTO `llibres`(`isbn`, `author`, `title`, `price`) VALUES 
                ('1112','Gambardella, Matthew','XML Developer''s Guide',44.95),
                ('1113','Ralls, Kim','Midnight Rain',5.95),
                ('1114','Corets, Eva','Maeve Ascendant',5.95),
                ('1115','Corets, Eva','Oberon''s Legacy',5.95),
                ('1116','Corets, Eva','The Sundered Grail',5.95),
                ('1117','Randall, Cynthia','Lover Birds',4.95),
                ('1118','Thurman, Paula','Splish Splash',4.95),
                ('1119','Knorr, Stefan','Creepy Crawlies',4.95),
                ('1120','Kress, Peter','Paradox Lost',6.95),
                ('1121','O''Brien, Tim','Microsoft .NET: The Programming Bible',36.95),
                ('1122','O''Brien, Tim','MSXML3: A Comprehensive Guide',36.95),
                ('1123','Galos, Mike','Visual Studio 7: A Comprehensive Guide',49.95);";
                $conexion->exec($sql);
            echo "Data inserted successfully";
        } catch (PDOException $e) {
            echo "Error inserting data: " . $e->getMessage();
        }
    }

    /**
     * Verificar si la base de dades existeix
     */
    public function existDatabase() {
        // TODO: Verificar si dam_llibres existeix
        try {
            $pdo = new PDO('mysql:host=' . _DB_SERVER_, _DB_USER_, _DB_PASSWD_);
            $stmt = $pdo->prepare("SHOW DATABASES LIKE ?");
            $stmt->execute([_DB_NAME_]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo "Error checking database: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Verificar si la taula llibres existeix
     */
    public function existDatatable() {
        // TODO: Verificar si existeix la taula llibres
        try {

            $conexion = self::getConnection();
            $sql = "SHOW TABLES LIKE 'llibres'";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {

            echo "Error checking table: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Verificar si hi ha dades a la taula
     */
    public function existData() {
        // TODO: Verificar si hi ha algun registre a la taula llibres
         try {
            $conexion = self::getConnection();
            $sql = "SELECT COUNT(*) as total FROM llibres";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;

        } catch (PDOException $e) {

            echo "Error checking data: " . $e->getMessage();
            return false;
        }
    }
}

?>
