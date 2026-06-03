<?php
namespace Uet\WeatherForecast\Block\Frontend\Selection;

use Magento\Framework\View\Element\Template;

class Selection extends Template
{
    public function getCountries()
    {
        $countryModel = $this->getCountryModel();
        return $countryModel->toOptionArray();
    }

    protected function getCountryModel()
    {
        return \Magento\Framework\App\ObjectManager::getInstance()->create('Magento\Directory\Model\Config\Source\Country');
    }
}
