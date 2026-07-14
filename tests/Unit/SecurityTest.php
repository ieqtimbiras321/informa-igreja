<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SecurityTest extends TestCase
{
    public function testHashPassword(): void
    {
        $password = 'minha_senha_123';
        $hash = \App\Helpers\Security::hashPassword($password);

        $this->assertNotEmpty($hash);
        $this->assertNotEquals($password, $hash);
        $this->assertTrue(password_verify($password, $hash));
    }

    public function testVerifyPassword(): void
    {
        $password = 'teste123';
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->assertTrue(\App\Helpers\Security::verifyPassword($password, $hash));
        $this->assertFalse(\App\Helpers\Security::verifyPassword('senha_errada', $hash));
    }

    public function testSanitize(): void
    {
        $input = '<script>alert("xss")</script>';
        $sanitized = \App\Helpers\Security::sanitize($input);

        $this->assertStringNotContainsString('<script>', $sanitized);
        $this->assertStringContainsString('&lt;script&gt;', $sanitized);
    }

    public function testSanitizeArray(): void
    {
        $input = [
            'name' => 'Teste <b>bold</b>',
            'email' => 'test@example.com',
        ];

        $sanitized = \App\Helpers\Security::sanitizeArray($input);

        $this->assertStringNotContainsString('<b>', $sanitized['name']);
        $this->assertEquals('test@example.com', $sanitized['email']);
    }

    public function testGenerateToken(): void
    {
        $token1 = \App\Helpers\Security::generateToken();
        $token2 = \App\Helpers\Security::generateToken();

        $this->assertNotEmpty($token1);
        $this->assertNotEquals($token1, $token2);
        $this->assertEquals(64, strlen($token1));
    }
}
