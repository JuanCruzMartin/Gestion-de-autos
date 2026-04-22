<?php
require_once 'Database.php';

class Vehicle {
    private $id;
    private $marca;
    private $modelo;
    private $anio;
    private $precio;
    
    // Propiedad estática para contar vehículos
    private static $contadorVehiculos = 0;

    public function __construct($marca, $modelo, $anio, $precio, $id = null) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->anio = $anio;
        $this->precio = $precio;
        $this->id = $id;
        self::$contadorVehiculos++;
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function getMarca() { return $this->marca; }
    public function setMarca($marca) { $this->marca = $marca; }
    public function getModelo() { return $this->modelo; }
    public function setModelo($modelo) { $this->modelo = $modelo; }
    public function getAnio() { return $this->anio; }
    public function setAnio($anio) { $this->anio = $anio; }
    public function getPrecio() { return $this->precio; }
    public function setPrecio($precio) { $this->precio = $precio; }

    // Método estático
    public static function getContador() {
        return self::$contadorVehiculos;
    }

    // CRUD Methods
    public function save() {
        $db = Database::getInstance()->getConnection();
        $query = "INSERT INTO vehiculos (marca, modelo, anio, precio) VALUES (:marca, :modelo, :anio, :precio)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':marca', $this->marca);
        $stmt->bindParam(':modelo', $this->modelo);
        $stmt->bindParam(':anio', $this->anio);
        $stmt->bindParam(':precio', $this->precio);
        return $stmt->execute();
    }

    public static function getAll() {
        $db = Database::getInstance()->getConnection();
        $query = "SELECT * FROM vehiculos";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $vehiculos = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $vehiculos[] = new Vehicle($row['marca'], $row['modelo'], $row['anio'], $row['precio'], $row['id']);
        }
        return $vehiculos;
    }

    public static function delete($id) {
        $db = Database::getInstance()->getConnection();
        $query = "DELETE FROM vehiculos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public static function update($id, $marca, $modelo, $anio, $precio) {
        $db = Database::getInstance()->getConnection();
        $query = "UPDATE vehiculos SET marca = :marca, modelo = :modelo, anio = :anio, precio = :precio WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':marca', $marca);
        $stmt->bindParam(':modelo', $modelo);
        $stmt->bindParam(':anio', $anio);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
