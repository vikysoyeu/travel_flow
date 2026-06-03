<?php

namespace Uet\WeatherForecast\Model\ResourceModel;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;


class City extends AbstractDb
{
    protected $_isPkAutoIncrement = false;  
    public function _construct()
    {
        $this->_init('uet_locations', 'id');
    }
}
