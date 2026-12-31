<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Test\Unit\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Customer as CustomerHelper;
use Infrangible\Core\Helper\Stores;
use Infrangible\CustomerGroupPurchase\Model\CustomerGroupChanger;
use Infrangible\CustomerGroupPurchase\Model\GrantedGroup;
use Infrangible\CustomerGroupPurchase\Model\GroupResolver;
use Infrangible\CustomerGroupPurchase\Model\ResourceModel\Purchases;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Customer\NotificationStorage;
use Magento\Customer\Model\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests moving a customer back when purchases end. The group without any purchase is 1.
 */
class CustomerGroupChangerTest extends TestCase
{
    /**
     * The next purchase or the former group counts. A group that was changed by hand stays.
     *
     * @param int $currentGroupId
     * @param int[] $endedIds
     * @param int|null $expectedGroupId null if the customer is not saved
     *
     * @dataProvider getEndedPurchases
     * @return void
     * @throws Exception
     */
    #[DataProvider('getEndedPurchases')]
    public function testEnd(int $currentGroupId, array $endedIds, ?int $expectedGroupId): void
    {
        $data = ['entity_id' => 7, 'group_id' => $currentGroupId];

        $customer = $this->createStub(Customer::class);
        $customer->method('getId')->willReturn(7);
        $customer->method('getData')->willReturnCallback(
            static function (string $key) use (&$data): ?int {
                return $data[ $key ] ?? null;
            }
        );
        $customer->method('setData')->willReturnCallback(
            static function (string $key, mixed $value) use (&$data, $customer): Customer {
                $data[ $key ] = $value;

                return $customer;
            }
        );

        $group = $this->createStub(Group::class);
        $group->method('getCode')->willReturn('Group');

        $customerHelper = $this->createMock(CustomerHelper::class);
        $customerHelper->method('loadCustomer')->willReturn($customer);
        $customerHelper->method('loadCustomerGroup')->willReturn($group);
        $customerHelper->expects($this->exactly($expectedGroupId === null ? 0 : 1))->method('saveCustomer');

        $purchases = $this->createMock(Purchases::class);
        $purchases->method('getGrantedGroups')->willReturn(
            [new GrantedGroup(1, 4, 10, 1, false, null), new GrantedGroup(2, 5, 20, 1, false, null)]
        );
        $purchases->expects($this->once())->method('end')->with($endedIds);

        $customerGroupChanger = new CustomerGroupChanger(
            $purchases,
            new GroupResolver(),
            $customerHelper,
            $this->createStub(Stores::class),
            $this->createStub(NotificationStorage::class),
            new Variables()
        );

        $customerGroupChanger->end(7, $endedIds);

        $this->assertSame($expectedGroupId ?? $currentGroupId, $data[ 'group_id' ]);
    }

    /**
     * Returns the current group, the ended purchases and the expected group.
     *
     * @return array<string, array{int, int[], int|null}>
     */
    public static function getEndedPurchases(): array
    {
        return [
            'next purchase counts'  => [5, [2], 4],
            'other purchase ends'   => [5, [1], 5],
            'back to the first'     => [5, [1, 2], 1],
            'group changed by hand' => [9, [1, 2], null]
        ];
    }
}
