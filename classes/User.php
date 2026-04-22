<?php
require_once 'Autenticable.php';
require_once 'Database.php';

abstract class User implements Autenticable {
    protected $id;
    protected $nombre;
    protected $email;
    protected $rol;

    public function __construct($id = null, $nombre = null, $email = null, $rol = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->rol = $rol;
    }

    // Getters y Setters
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail() { return $this->email; }
    public function getRol() { return $this->rol; }

    public function login($email, $password) {
        $db = Database::getInstance()->getConnection();
        $query = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['nombre'];
                $_SESSION['user_rol'] = $row['rol'];
                return true;
            }
        }
        return false;
    }

    public static function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
?>
