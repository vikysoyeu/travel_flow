<?php
namespace Uet\WeatherForecast\Controller\GetWeather;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Uet\WeatherForecast\Api\GetData;

class GetWeather extends Action
{
    protected $resultPageFactory;
    protected $forecaster;

    public function __construct(
        Context $context,
        GetData $forecast,
        PageFactory $resultPageFactory
    ){
        parent::__construct($context);
        $this->forecaster = $forecast;
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        if (!$this->getRequest()->isAjax()) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Invalid request.'));
        }
        $weatherData = $this->getRequest()->getPost();
        $resultPage = $this->resultPageFactory->create();
        $block = $resultPage ->getLayout()->createBlock("Uet\\WeatherForecast\\Block\\Frontend\\Index\\Index")->setWeatherData($weatherData);
        $html = $block->weatherItemHtml();
        $this->getResponse()->setHeader('Content-Type', 'application/json; charset=utf-8');
        return $this->getResponse()->representJson(json_encode(['html' => $html]));
    }
}
