<?php
declare(strict_types=1);

namespace App\Test\TestCase\Utility;

use App\Utility\Utils;
use Cake\I18n\DateTime;
use Cake\TestSuite\TestCase;
use Utils as LegacyUtils;

class UtilsTest extends TestCase
{
    public function testLegacyAliasPreservesDurationFormatting(): void
    {
        $this->assertTrue(is_a('Utils', Utils::class, true));
        $this->assertSame('01:01:01', LegacyUtils::getHNSBySec(3661));
        $this->assertSame('00:00:00', LegacyUtils::getHNSBySec(0));
        $this->assertSame('', LegacyUtils::getHNSBySec(null));
        $this->assertSame('', LegacyUtils::getHNSBySec(-1));
    }

    public function testLegacyAliasPreservesDateFormatting(): void
    {
        $date = new DateTime('2026-12-25 10:30:00');
        $this->assertSame('2026/12/25 10:30', LegacyUtils::getYMDHN($date));
        $this->assertSame('2026/12/25', LegacyUtils::getYMD($date));
        $this->assertSame('2026年12月25日', LegacyUtils::getYMDJP('2026-12-25'));
        $this->assertSame('', LegacyUtils::getYMD(null));
    }
}
