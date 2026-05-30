<?php

class Llibre {
    public $isbn;
    public $title;
    public $author;
    public $price;
    private $pdo;

    public function __construct() {
        require_once './config/pdo_connect.php';
        $this->pdo = $pdo;
    }

    /**
     * Obtenir el llistat de tots els llibres
     */
    public function index() {
        // TODO: Implementar consulta SELECT per obtenir tots els llibres
        try {
            $sql = "SELECT * FROM llibres";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al llistar els llibres: " . $e->getMessage();
            return [];
        }
    }

    /**
     * Obtenir un llibre per ISBN
     */
    public function show($isbn) {
        // TODO: Implementar consulta SELECT WHERE per obtenir un llibre per ISBN
        try {
            $sql = "SELECT * FROM llibres WHERE isbn = :isbn";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':isbn' => $isbn]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtenir el llibre: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Inserir un llibre a la taula
     */
    public function store() {
        // TODO: Implementar INSERT amb els atributs $this->isbn, $this->title, $this->author, $this->price
        try {
            $sql = "INSERT INTO llibres (isbn, title, author, price) VALUES (:isbn, :title, :author, :price)";
            $stmt = $this->pdo->prepare($sql);
        
            return $stmt->execute([
                ':isbn'   => $this->isbn,
                ':title'  => $this->title,
                ':author' => $this->author,
                ':price'  => $this->price
            ]);
        } catch (PDOException $e) {
            echo "Error al inserir el llibre: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Actualitzar un llibre existentç
     */
    public function update() {
        // TODO: Implementar UPDATE per actualitzar title, author, price on isbn = $this->isbn
        try {
            $sql = "UPDATE llibres SET title = :title, author = :author, price = :price WHERE isbn = :isbn";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':title'  => $this->title,
                ':author' => $this->author,
                ':price'  => $this->price,
                ':isbn'   => $this->isbn
            ]);
        } catch (PDOException $e) {
            echo "Error al actualitzar el llibre: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Eliminar un llibre per ISBN
     */
    public function destroy($isbn) {
        // TODO: Implementar DELETE per eliminar el llibre amb aquest ISBN
        try {
            $sql = "DELETE FROM llibres WHERE isbn = :isbn";
            $stmt = $this->pdo->prepare($sql);
            
            // Ejecutamos pasando el parámetro directamente
            return $stmt->execute([':isbn' => $isbn]);
        } catch (PDOException $e) {
            echo "Error al eliminar el llibre: " . $e->getMessage();
            return false;
        }
    }
}
?>
