<?php

// Crear una clase de Autenticación

// Register y Login Retornan True o False

class UserAuth
{
    private $users = [];

    public function register($username, $password, $email)
    {
        if (isset($this->users[$email])) {
            return false; // Usuario ya registrado
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $this->users[$email] = [
            'username' => $username,
            'password' => $hashedPassword,
        ];

        return true;
    }

    public function login($email, $password)
    {
        if (!isset($this->users[$email])) {
            return false; // Usuario no encontrado
        }

        $hashedPassword = $this->users[$email]['password'];
        return password_verify($password, $hashedPassword);
    }
}
