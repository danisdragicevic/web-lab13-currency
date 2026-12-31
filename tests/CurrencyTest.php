<?php
namespace Tests;

use App\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    public function test_convert_multiplies_euros_by_the_rate(): void
    {
        $raw = ['rates' => ['USD' => 2]];

        $this->assertSame(30.0, Currency::convert(10, 'USD', $raw));
    }

    public function test_convert_rejects_an_unknown_currency(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Currency::convert(10, 'XXX', ['rates' => ['USD' => 2]]);
    }
}
