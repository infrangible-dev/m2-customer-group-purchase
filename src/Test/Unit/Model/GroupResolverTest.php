<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Test\Unit\Model;

use Infrangible\CustomerGroupPurchase\Model\GrantedGroup;
use Infrangible\CustomerGroupPurchase\Model\GroupResolver;
use PHPUnit\Framework\TestCase;

/**
 * Tests deciding on the customer group with several purchases.
 */
class GroupResolverTest extends TestCase
{
    /**
     * The highest priority counts, then the latest purchase.
     *
     * @return void
     */
    public function testEffectiveGroup(): void
    {
        $groupResolver = new GroupResolver();

        $first = new GrantedGroup(1, 4, 10, 1, false, null);
        $second = new GrantedGroup(2, 5, 20, 1, false, null);
        $third = new GrantedGroup(3, 6, 10, 1, false, null);

        $this->assertNull($groupResolver->getEffectiveGroup([]));
        $this->assertSame($second, $groupResolver->getEffectiveGroup([$first, $second, $third]));
        $this->assertSame($third, $groupResolver->getEffectiveGroup([$third, $first]));
    }

    /**
     * A purchase of the same group starts after the running one, others start at once.
     *
     * @return void
     */
    public function testExpiresAt(): void
    {
        $groupResolver = new GroupResolver();

        $now = (int)strtotime('2026-01-01 12:00:00 UTC');

        $running = [new GrantedGroup(1, 4, 10, 1, false, '2026-01-11 12:00:00')];
        $expired = [new GrantedGroup(1, 4, 10, 1, false, '2025-12-01 12:00:00')];

        $this->assertNull($groupResolver->getExpiresAt($running, 4, 0, $now));
        $this->assertSame('2026-01-31 12:00:00', $groupResolver->getExpiresAt([], 4, 30, $now));
        $this->assertSame('2026-02-10 12:00:00', $groupResolver->getExpiresAt($running, 4, 30, $now));
        $this->assertSame('2026-01-31 12:00:00', $groupResolver->getExpiresAt($running, 5, 30, $now));
        $this->assertSame('2026-01-31 12:00:00', $groupResolver->getExpiresAt($expired, 4, 30, $now));
    }
}
