<?php

namespace Tests\Unit;

use App\Support\MoroccanPhone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoroccanPhoneTest extends TestCase
{
    #[DataProvider('validNumbers')]
    public function test_it_normalizes_and_accepts_moroccan_numbers(string $input, string $expected): void
    {
        $this->assertTrue(MoroccanPhone::isValid($input));
        $this->assertSame($expected, MoroccanPhone::normalize($input));
        $this->assertSame(ltrim($expected, '+'), MoroccanPhone::whatsappNumber($input));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function validNumbers(): array
    {
        return [
            'local mobile' => ['06 12 34 56 78', '+212612345678'],
            'international mobile' => ['+212 6 12 34 56 78', '+212612345678'],
            'double zero prefix' => ['00212612345678', '+212612345678'],
            'nine digits' => ['712345678', '+212712345678'],
            'local landline' => ['05 36 33 44 55', '+212536334455'],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_invalid_numbers(string $input): void
    {
        $this->assertFalse(MoroccanPhone::isValid($input));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidNumbers(): array
    {
        return [
            'too short' => ['0612'],
            'foreign number' => ['+33 6 12 34 56 78'],
            'invalid prefix' => ['0412345678'],
            'letters' => ['not-a-phone'],
            'empty' => [''],
        ];
    }
}
