<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class StrTest extends TestCase
{
    public function testSlug(): void
    {
        $this->assertEquals('minha-igreja', \App\Helpers\Str::slug('Minha Igreja'));
        $this->assertEquals('hello-world', \App\Helpers\Str::slug('Hello World!'));
        $this->assertEquals('php-8', \App\Helpers\Str::slug('PHP 8+'));
    }

    public function testLimit(): void
    {
        $text = 'Este é um texto muito longo que precisa ser limitado';

        $this->assertEquals('Este é um texto...', \App\Helpers\Str::limit($text, 15));
        $this->assertEquals($text, \App\Helpers\Str::limit($text, 200));
    }

    public function testRandom(): void
    {
        $random1 = \App\Helpers\Str::random(16);
        $random2 = \App\Helpers\Str::random(16);

        $this->assertEquals(32, strlen($random1));
        $this->assertNotEquals($random1, $random2);
    }

    public function testTitle(): void
    {
        $this->assertEquals('Olá Mundo', \App\Helpers\Str::title('olá mundo'));
    }

    public function testCamel(): void
    {
        $this->assertEquals('minhaIgreja', \App\Helpers\Str::camel('minha_igreja'));
    }

    public function testStudly(): void
    {
        $this->assertEquals('MinhaIgreja', \App\Helpers\Str::studly('minha_igreja'));
    }

    public function testKebab(): void
    {
        $this->assertEquals('minha-igreja', \App\Helpers\Str::kebab('MinhaIgreja'));
    }

    public function testPlural(): void
    {
        $this->assertEquals('aviso', \App\Helpers\Str::singular('avisos'));
        $this->assertEquals('eventos', \App\Helpers\Str::plural('evento'));
        $this->assertEquals('pais', \App\Helpers\Str::plural('pai'));
    }

    public function testUuid(): void
    {
        $uuid = \App\Helpers\Str::uuid();

        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $uuid
        );
    }
}
