<?php

namespace Uet\WeatherForecast\Model;

use Exception;
use Magento\Framework\Model\AbstractModel;

class City extends AbstractModel
{

    protected function _construct()
    {
        $this->_init(ResourceModel\City::class);
    }

}
