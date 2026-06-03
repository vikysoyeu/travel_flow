<?php

namespace Uet\WeatherForecast\Logger;

use Psr\Log\LoggerInterface;
use Monolog\Logger as MonologLogger;
use Monolog\Handler\StreamHandler;

class Logger
{
    const WEATHER_FORECAST_LOG_FILE = '/var/log/weather_forecast.log';

    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $this->logger = new MonologLogger('weather_forecast');
        $this->logger->pushHandler(new StreamHandler(BP . self::WEATHER_FORECAST_LOG_FILE, MonologLogger::DEBUG));
    }

    public function info($message)
    {
        $this->logger->info($message);
    }

    public function logException(\Exception $e)
    {
        $this->logger->error('Exception Message: ' . $e->getMessage());
        $this->logger->error('Stack Trace: ' . $e->getTraceAsString());
    }
}

