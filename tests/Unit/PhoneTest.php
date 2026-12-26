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
    }

    public function testAcceptsForeignAndShortNumbers()
    {
        $this->assertSame('16505551234', Phone::normalize('+1 (650) 555-1234'));
        $this->assertSame('442079460958', Phone::normalize('0044 20 7946 0958'));
        $this->assertSame('16505551234', Phone::normalize('16505551234'));
        $this->assertSame('101', Phone::normalize('101'));
        $this->assertSame('1234', Phone::normalize('12-34'));

        $this->assertNull(Phone::normalize(''));
        $this->assertNull(Phone::normalize('abc'));
        $this->assertNull(Phone::normalize('+123'));
        $this->assertNull(Phone::normalize('1234567890123456'));
    }

    public function testFormatsStoredPhone()
    {
        $this->assertSame('+380 50 123 45 67', Phone::format('380501234567'));
        $this->assertSame('+16505551234', Phone::format('16505551234'));
        $this->assertSame('101', Phone::format('101'));
    }

    public function testNormalizesCoordinates()
    {
        $this->assertSame('48.291111,25.940278', Coordinates::normalize('48.291111, 25.940278'));
        $this->assertSame('48.29,25.94', Coordinates::normalize(['latitude' => 48.29, 'longitude' => 25.94]));
        $this->assertNull(Coordinates::normalize('100,25'));
        $this->assertNull(Coordinates::normalize('not-a-point'));
    }
}
