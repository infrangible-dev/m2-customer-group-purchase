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
use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Model\Order\Item;

/**
 * Moves the customer into the customer group of the bought products when the invoice is paid.
 */
class InvoicePaid implements ObserverInterface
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
     * Grants the groups with the first paid invoice that contains the product.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws Exception
     */
    public function execute(Observer $observer): void
    {
        $invoice = $observer->getData('invoice');

        if (! $invoice instanceof Invoice || $this->variables->intValue($invoice->getState()) !== Invoice::STATE_PAID) {
            return;
        }

        $order = $invoice->getOrder();
        $customerId = $this->variables->intValue($order->getCustomerId() ?? 0);

        if ($customerId === 0) {
            return;
        }

        foreach ($invoice->getAllItems() as $invoiceItem) {
            $item = $invoiceItem->getOrderItem();
            $rule = $item instanceof Item ? $item->getProductOptions()[ OrderPlaced::OPTION ] ?? null : null;

            if (is_array($rule) && $invoiceItem->getQty() > 0) {
                $this->customerGroupChanger->grant(
                    $customerId,
                    $this->variables->intValue($order->getId()),
                    $this->variables->intValue($item->getId()),
                    $this->variables->intValue($rule[ 'customer_group_id' ] ?? 0),
                    $this->variables->intValue($rule[ 'days' ] ?? 0),
                    $this->variables->intValue($rule[ 'priority' ] ?? 0)
                );
            }
        }
    }
}
