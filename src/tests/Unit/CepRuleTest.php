<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Rules\CepRule;
use PHPUnit\Framework\TestCase;

class CepRuleTest extends TestCase
{
    public function test_sanitize_removes_mask_and_spaces(): void
    {
        $this->assertSame('89010025', CepRule::sanitize('89010-025'));
        $this->assertSame('89010025', CepRule::sanitize('89.010-025 '));
    }

    public function test_validates_eight_digit_ceps(): void
    {
        $this->assertTrue(CepRule::isValid('89010025'));
        $this->assertTrue(CepRule::isValid('89010-025'));

        $this->assertFalse(CepRule::isValid('8901002'));
        $this->assertFalse(CepRule::isValid('890100250'));
        $this->assertFalse(CepRule::isValid('89010-ABC'));
    }

    public function test_formats_valid_cep_and_keeps_invalid_input_unchanged(): void
    {
        $this->assertSame('89010-025', CepRule::format('89010025'));
        $this->assertSame('89010-025', CepRule::format('89.010-025'));
        $this->assertSame('123', CepRule::format('123'));
    }
}
