<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerGroupPurchase\Console\Command;

use Infrangible\Task\Console\Command\Task;

/**
 * The command task:customer_group_expiry, which ends the purchased customer groups that have expired.
 */
class Expiry extends Task
{
    use \Infrangible\CustomerGroupPurchase\Traits\Task;

    /**
     * Returns the class of the script that runs the task.
     *
     * @return string
     */
    protected function getClassName(): string
    {
        return Script\Expiry::class;
    }

    /**
     * Returns the description of the command.
     *
     * @return string
     */
    protected function getCommandDescription(): string
    {
        return 'End the purchased customer groups that have expired';
    }
}
