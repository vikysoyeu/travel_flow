<?php

namespace Uet\Smtp\Model\ResourceModel\Log;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Uet\Smtp\Model\ResourceModel\Log;

/**
 * Class Collection
 * @package Uet\Smtp\Model\ResourceModel\Log
 */
class Collection extends AbstractCollection
{
    /**
     * @type string
     */
    protected $_idFieldName = 'id';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Uet\Smtp\Model\Log::class, Log::class);
    }
}
