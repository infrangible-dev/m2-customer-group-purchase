<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Test\Unit\Model;

use Infrangible\CustomerGroupPurchase\Model\GroupRule;
use PHPUnit\Framework\TestCase;

/**
 * Tests which customers a rule is for.
 */
class GroupRuleTest extends TestCase
{
    /**
     * Without customer groups, the rule is for all. Customers of the group itself can always buy the product again.
     *
     * @return void
     */
    public function testCustomers(): void
    {
        $this->assertTrue((new GroupRule(10, 4, 0, 0, []))->isFor(7));

        $rule = new GroupRule(10, 4, 0, 0, [1, 2]);

        $this->assertTrue($rule->isFor(2));
        $this->assertTrue($rule->isFor(4));
        $this->assertFalse($rule->isFor(7));
    }
}
