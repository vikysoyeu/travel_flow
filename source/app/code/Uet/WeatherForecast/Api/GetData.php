<?php

namespace Uet\WeatherForecast\Api;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Exception;

class GetData
{
    private const API_KEY = 'api/config/key';
    private const API_END_POINT = 'api/config/url';
    private const API_GEOLOC = 'http://api.openweathermap.org/geo/1.0/direct';
    private $scopeConfig;

    public function __construct(
        ScopeConfigInterface $scopeConfig
    )
    {
        $this->scopeConfig = $scopeConfig;
    }
    
    public function getWeatherForecast($lat, $lon){
        #file_put_contents('/var/www/me2uet.io.vn/magento/app/code/Uet/WeatherForecast/log.txt', json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);
        
        $params = [
            'lat' => $lat,
            'lon' => $lon,
            'units' => 'metric',
            'appid' => $this->scopeConfig->getValue(self::API_KEY)
        ];
        
        $baseUrl = $this->scopeConfig->getValue(self::API_END_POINT);
        $forecast_api = $baseUrl . '?' . http_build_query($params);
        try {
            $ch = curl_init();
        
            curl_setopt($ch, CURLOPT_URL, $forecast_api);
        
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
            $response = curl_exec($ch);
        
            if (curl_errno($ch)) {
                throw new Exception('cURL Error: ' . curl_error($ch));
            }
        
            curl_close($ch);
        
            if ($response === false) {
                throw new Exception('Failed to fetch data.');
            }
        
            $data = json_decode($response, true);
            return $data;
        }
        catch (Exception $e) {
            return 'Caught exception: ' . $e->getMessage();
        }
        return $data;
    }

    private function getLL($city, $country, $limit){
        $params = [
            'q' => $city . ',' . $country,
            'limit' => $limit,
            'appid' => $this->scopeConfig->getValue(self::API_KEY)
        ];

        $coor_api = self::API_GEOLOC . '?' . http_build_query($params);
        
        try {
            $ch = curl_init();
        
            curl_setopt($ch, CURLOPT_URL, $coor_api);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
            $response = curl_exec($ch);
        
            if (curl_errno($ch)) {
                throw new Exception('cURL Error: ' . curl_error($ch));
            }
        
            curl_close($ch);
        
            if ($response === false) {
                throw new Exception('Failed to fetch data.');
            }
        
            $data = json_decode($response, true);
            return $data;
        }
        catch (Exception $e) {
            return 'Caught exception: ' . $e->getMessage();
        }
    }
}