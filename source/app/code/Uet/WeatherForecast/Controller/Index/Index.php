<?php

namespace Uet\WeatherForecast\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Uet\WeatherForecast\Model\ResourceModel\City\CollectionFactory;

class Index extends Action
{
    protected $resultJsonFactory;
    protected $cityCollectionFactory;
    protected $resultPageFactory;
    
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        JsonFactory $resultJsonFactory,
        CollectionFactory $cityCollectionFactory
        
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->cityCollectionFactory = $cityCollectionFactory;
        return parent::__construct($context);
    }

    public function execute()
    {
        if ($this->getRequest()->isAjax()) {
            return $this->getcities();
        }
        
        $resultPage = $this->resultPageFactory->create();
        $breadcrumbs = $resultPage->getLayout()->getBlock('breadcrumbs');
        if ($breadcrumbs) {
            $breadcrumbs->addCrumb(
                'home',
                [
                    'label' => __('Home'),
                    'title' => __('Go to Home Page'),
                    'link' => $this->_url->getBaseUrl()
                ]
            );
            $breadcrumbs->addCrumb(
                'weather_forecast',
                [
                    'label' => __('Weather Forecast'),
                    'title' => __('Weather Forecast'),
                    'link' => $this->_url->getUrl('weather-forecast.html')
                ]
            );
        }
        return $resultPage;
    }

    public function getcities()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->resultJsonFactory->create()->setData(['error' => 'Invalid request method']);
        }
        $resultJson = $this->resultJsonFactory->create();
        $countryId = $this->getRequest()->getParam('country_id');
        
        if (!$countryId) {
            return $resultJson->setData(['error' => 'Country ID is missing']);
        }
        $cities = $this->getCitiesByCountry($countryId);
        // file_put_contents('/var/www/me2uet.io.vn/magento/app/code/Uet/WeatherForecast/log.txt', json_encode($cities, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);
        $result = [];
        foreach ($cities as $city) {
            $result[] = $city;
        }

        return $resultJson->setData($result);
    }

    private function getCitiesByCountry($countryId)
    {
        $regionCollection = $this->cityCollectionFactory->create();
        $regionCollection->addFieldToFilter('country_code', $countryId);

        $data = $regionCollection->getData();
        return $data;
    }
}
