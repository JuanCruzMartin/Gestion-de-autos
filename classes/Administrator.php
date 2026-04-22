<?php
require_once 'User.php';

class Administrator extends User {
    public function __construct($id = null, $nombre = null, $email = null) {
        parent::__construct($id, $nombre, $email, 'administrador');
    }

    public function createEmployee($nombre, $email, $password) {
        $db = Database::getInstance()->getConnection();
        $query = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, 'empleado')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bindParam(':password', $hashed_password);
        return $stmt->execute();
    }
}
?>
