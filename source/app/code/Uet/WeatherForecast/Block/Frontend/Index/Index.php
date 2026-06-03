<?php
namespace Uet\WeatherForecast\Block\Frontend\Index;

use \Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Uet\WeatherForecast\Api\GetData;


class Index extends Template{
    protected $forecaster;
    protected $weatherData;

    public function __construct(
        Context $context,
        GetData $forecast,
        array $data = [],
    ){
        $this->forecaster = $forecast;
        $this->weatherData = [
            'lat' => 21.03587000,
            'lon' => 105.82163000  #Hanoi
        ];
        $this->setWeatherData($this->weatherData);
        parent::__construct($context, $data);
    }

    public function getForecaster(){
        return $this->forecaster;
    }

    public function setWeatherData($weatherData)
    {
        $this->weatherData = $this->forecaster->getWeatherForecast($weatherData['lat'], $weatherData['lon']);
        return $this;
    }

    protected function _toHtml()
    {
        $html = '';

        if ($this->weatherData && isset($this->weatherData['weather'][0])) {
            $location = $this->weatherData['name'];
            $temperature = $this->weatherData['main']['temp'];
            $humidity = $this->weatherData['main']['humidity'];
            $weatherDescription = $this->weatherData['weather'][0]['description'];
            $iconCode = $this->weatherData['weather'][0]['icon'];
            $iconUrl = "http://openweathermap.org/img/wn/{$iconCode}@2x.png";

            $weatherItemHtml = '<div class="weather-item">';
            $weatherItemHtml .= '<h2>Weather in ' . htmlspecialchars($location) . '</h2>';
            $weatherItemHtml .= '<img src="' . htmlspecialchars($iconUrl) . '" alt="' . htmlspecialchars($weatherDescription) . '" />';
            $weatherItemHtml .= '<p><strong>Temperature:</strong> ' . htmlspecialchars($temperature) . '°C</p>';
            $weatherItemHtml .= '<p><strong>Humidity:</strong> ' . htmlspecialchars($humidity) . '%</p>';
            $weatherItemHtml .= '<p><strong>Description:</strong> ' . htmlspecialchars(ucfirst($weatherDescription)) . '</p>';
            $weatherItemHtml .= '</div>';

            $html .= '<div id="weather-block" class="weather-container">';
            $html .= $weatherItemHtml;
            $html .= '</div>';
        }
        return $html;
    }

    public function weatherItemHtml()
    {
        if ($this->weatherData && isset($this->weatherData['weather'][0])) {
            $location = $this->weatherData['name'];
            $temperature = $this->weatherData['main']['temp'];
            $humidity = $this->weatherData['main']['humidity'];
            $weatherDescription = $this->weatherData['weather'][0]['description'];
            $iconCode = $this->weatherData['weather'][0]['icon'];
            $iconUrl = "http://openweathermap.org/img/wn/{$iconCode}@2x.png";

            $weatherItemHtml = '<div class="weather-item">';
            $weatherItemHtml .= '<h2>Weather in ' . htmlspecialchars($location) . '</h2>';
            $weatherItemHtml .= '<img src="' . htmlspecialchars($iconUrl) . '" alt="' . htmlspecialchars($weatherDescription) . '" />';
            $weatherItemHtml .= '<p><strong>Temperature:</strong> ' . htmlspecialchars($temperature) . '°C</p>';
            $weatherItemHtml .= '<p><strong>Humidity:</strong> ' . htmlspecialchars($humidity) . '%</p>';
            $weatherItemHtml .= '<p><strong>Description:</strong> ' . htmlspecialchars(ucfirst($weatherDescription)) . '</p>';
            $weatherItemHtml .= '</div>';
        }
        return $weatherItemHtml;
    }

}