<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Rules\CnpjRule;
use PHPUnit\Framework\TestCase;

class CnpjRuleTest extends TestCase
{
    public function test_sanitize_removes_mask_and_uppercases(): void
    {
        $this->assertSame('19131243000197', CnpjRule::sanitize('19.131.243/0001-97'));
        $this->assertSame('12ABC345000199', CnpjRule::sanitize('12.abc.345/0001-99'));
    }

    public function test_validates_numeric_and_alphanumeric_cnpjs(): void
    {
        $this->assertTrue(CnpjRule::isValid('19.131.243/0001-97'));
        $this->assertTrue(CnpjRule::isValid('19131243000197'));
        $this->assertTrue(CnpjRule::isValid('12.ABC.345/0001-99'));

        $this->assertFalse(CnpjRule::isValid('123'));
        $this->assertFalse(CnpjRule::isValid('12.ABC.345/0001-AA'));
    }

    public function test_formats_valid_cnpj_and_keeps_invalid_input_unchanged(): void
    {
        $this->assertSame('19.131.243/0001-97', CnpjRule::format('19131243000197'));
        $this->assertSame('12.ABC.345/0001-99', CnpjRule::format('12abc345000199'));
        $this->assertSame('invalid', CnpjRule::format('invalid'));
    }
}
