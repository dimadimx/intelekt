<?php

namespace Tests\Unit;

use App\Support\Coordinates;
use App\Support\Phone;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public function testNormalizesUkrainianNumbersToOneFormat()
    {
        $expected = '380501234567';

        $this->assertSame($expected, Phone::normalize('0501234567'));
        $this->assertSame($expected, Phone::normalize('+380501234567'));
        $this->assertSame($expected, Phone::normalize('380501234567'));
        $this->assertSame($expected, Phone::normalize('80501234567'));
        $this->assertSame($expected, Phone::normalize('501234567'));
        $this->assertSame($expected, Phone::normalize('+38 (050) 123-45-67'));
        $this->assertNull(Phone::normalize('123'));
    }

    public function testFormatsStoredPhone()
    {
        $this->assertSame('+380 50 123 45 67', Phone::format('380501234567'));
    }

    public function testNormalizesCoordinates()
    {
        $this->assertSame('48.291111,25.940278', Coordinates::normalize('48.291111, 25.940278'));
        $this->assertSame('48.29,25.94', Coordinates::normalize(['latitude' => 48.29, 'longitude' => 25.94]));
        $this->assertNull(Coordinates::normalize('100,25'));
        $this->assertNull(Coordinates::normalize('not-a-point'));
    }
}
