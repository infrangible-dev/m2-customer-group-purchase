<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Observer;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\CustomerGroupPurchase\Model\GroupRule;
use Infrangible\CustomerGroupPurchase\Model\ResourceModel\Rules;
use Infrangible\CustomerGroupPurchase\Model\Rule;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Passes the rules to Infrangible Customer Group Price Preview, which shows the prices of the customer groups.
 */
class PricePreviewOffers implements ObserverInterface
{
    /**
     * @param Rules $rules
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(
        protected Rules $rules,
        protected Stores $storeHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Adds the rules of the website.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer): void
    {
        $result = $observer->getData('result');

        if (! $result instanceof DataObject) {
            return;
        }

        $store = $this->storeHelper->getStore($this->variables->intValue($observer->getData('store_id') ?? 0));

        $offers = array_map(
            static fn (GroupRule $rule): array => [
                'customer_group_id' => $rule->customerGroupId,
                'product_id'        => $rule->productId,
                'visitor_group_ids' => $rule->visitorGroupIds
            ],
            $this->rules->getRules($this->variables->intValue($store->getWebsiteId()))
        );

        $result->setData('offers', array_merge($this->getList($result, 'offers'), $offers));
        $result->setData('cache_tags', array_merge($this->getList($result, 'cache_tags'), [Rule::CACHE_TAG]));
    }

    /**
     * Returns a list of the result, which can contain entries of other modules.
     *
     * @param DataObject $result
     * @param string $key
     *
     * @return array
     * @phpstan-return array<int, mixed>
     */
    private function getList(DataObject $result, string $key): array
    {
        $list = $result->getData($key);

        return is_array($list) ? array_values($list) : [];
    }
}
