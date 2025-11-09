<?php

/*
 * Creen una clase REAL de Autenticación.
 *
 * 1. Registrar Usuarios - username, password, email.
 * 2. Hash Password - Blowfish / Bcrypt (password_hash).
 * 3. Iniciar Sesion - email, password.
 */
include __DIR__ . "/../controllers/UserAuth.php";

use \PHPUnit\Framework\TestCase;

class UserAuthTest extends TestCase
{
    /**
     * @test
     */
    public function testRegisterUsuarioNuevoRetornaTrue()
    {
        $userAuth = new UserAuth();
        $result = $userAuth->register('pedro', 'secret123', 'pedro@example.com');
        $this->assertTrue($result);
    }
    /**
     * @test
     */
    public function testLoginUsuarioRegistradoRetornaTrue()
    {
        $userAuth = new UserAuth();
        $userAuth->register('pedro', 'secret123', 'pedro@example.com');
        $result = $userAuth->login('pedro@example.com', 'secret123');
        $this->assertTrue($result);
    }
}
