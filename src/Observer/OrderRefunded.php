<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Observer;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\CustomerGroupPurchase\Model\CustomerGroupChanger;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order\Creditmemo;
use Magento\Sales\Model\Order\Item;

/**
 * Ends the purchase of a customer group when all of the ordered quantity of the product is refunded.
 */
class OrderRefunded implements ObserverInterface
{
    /**
     * @param CustomerGroupChanger $customerGroupChanger
     * @param Variables $variables
     */
    public function __construct(
        protected CustomerGroupChanger $customerGroupChanger,
        protected Variables $variables
    ) {
    }

    /**
     * Ends the purchases of the refunded items.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws Exception
     */
    public function execute(Observer $observer): void
    {
        $creditmemo = $observer->getData('creditmemo');

        if (! $creditmemo instanceof Creditmemo ||
            $this->variables->intValue($creditmemo->getState()) !== Creditmemo::STATE_REFUNDED) {
            return;
        }

        $orderItemIds = [];

        foreach ($creditmemo->getAllItems() as $creditmemoItem) {
            $item = $creditmemoItem->getOrderItem();

            if ($item instanceof Item && $creditmemoItem->getQty() > 0 &&
                $item->getQtyRefunded() >= $item->getQtyOrdered() - $item->getQtyCanceled()) {
                $orderItemIds[] = $this->variables->intValue($item->getId());
            }
        }

        $this->customerGroupChanger->endOrderItems($orderItemIds);
    }
}
