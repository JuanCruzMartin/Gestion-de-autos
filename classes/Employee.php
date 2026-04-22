<?php
require_once 'User.php';

class Employee extends User {
    public function __construct($id = null, $nombre = null, $email = null) {
        parent::__construct($id, $nombre, $email, 'empleado');
    }
}
?>
