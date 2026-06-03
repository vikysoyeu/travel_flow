<?php

namespace Uet\Smtp\Model;

use Exception;
use Magento\Framework\Model\AbstractModel;

/**
 * Class Log
 * @package Uet\Smtp\Model
 */
class Log extends AbstractModel
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(ResourceModel\Log::class);
    }

}
