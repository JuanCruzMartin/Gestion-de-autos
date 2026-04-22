<?php
interface Autenticable {
    public function login($email, $password);
    public static function logout();
}
?>
