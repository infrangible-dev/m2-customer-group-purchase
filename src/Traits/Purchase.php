<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Traits;

/**
 * Settings of the grid of purchases for their controllers.
 */
trait Purchase
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_CustomerGroupPurchase';
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Purchase';
    }

    /**
     * Returns the field with the ID.
     *
     * @return string|null
     */
    protected function getObjectField(): ?string
    {
        return 'purchase_id';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'infrangible_customergrouppurchase';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'infrangible_customergrouppurchase_purchases';
    }

    /**
     * Returns the title of the pages.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return (string)__('Purchases');
    }

    /**
     * Purchases cannot be added by hand.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return false;
    }

    /**
     * Purchases cannot be edited.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return false;
    }

    /**
     * There is no page that only shows a purchase.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Purchases cannot be deleted, because they contain the former group of the customer.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return false;
    }

    /**
     * Several purchases cannot be deleted either.
     *
     * @return bool
     */
    protected function allowMassDelete(): bool
    {
        return false;
    }

    /**
     * Returns the message for unknown IDs.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return (string)__('Unable to find the purchase with id: %d!');
    }
}
