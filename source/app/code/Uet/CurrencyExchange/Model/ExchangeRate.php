<?php

namespace Uet\CurrencyExchange\Model;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ExchangeRate
{
    protected $client;
    protected $logger;

    public function __construct(Client $client, \Psr\Log\LoggerInterface $logger)
    {
        $this->client = $client;
        $this->logger = $logger;
    }

    public function getRates()
    {
        $url = 'https://portal.vietcombank.com.vn/Usercontrols/TVPortal.TyGia/pXML.aspx?b=68';

        try {
            // Send the HTTP request using Guzzle with timeout settings
            $response = $this->client->get($url, [
                'timeout' => 120,  // Timeout in seconds
                'connect_timeout' => 60,  // Connection timeout
            ]);

            // Get the HTTP status code, headers, and body for logging
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $headers = $response->getHeaders();

            // Log status code, headers, and body for debugging purposes
            $this->logger->debug("Status Code: " . $statusCode);
            $this->logger->debug("Headers: " . print_r($headers, true));
            $this->logger->debug("Response Body: " . $body);

            // Parse the XML response
            $xml = simplexml_load_string($body);

            if ($xml === false) {
                // Log and return an error if the XML is invalid
                $this->logger->error("Failed to parse XML.");
                return ['error' => 'Failed to parse the XML response from the server.'];
            }

            // Extract datetime from the XML response
            $datetime = (string) $xml->DateTime;
            $rates = [];

            // Extract currency rates from the XML
            foreach ($xml->Exrate as $rate) {
                $currencyCode = (string) $rate['CurrencyCode'];
                $currencyName = (string) $rate['CurrencyName'];
                $transfer = (string) $rate['Transfer'];
                $buy = (string) $rate['Buy'];
                $sell = (string) $rate['Sell'];

                $rates[$currencyCode] = [
                    'buy' => $buy,
                    'sell' => $sell,
                    'transfer' => $transfer,
                    'name' => $currencyName,
                ];
            }

            return [
                'datetime' => $datetime,
                'rates' => $rates,
            ];

        } catch (RequestException $e) {
            // Log the exception message and return a detailed error message
            $this->logger->error("Request error: " . $e->getMessage());
            return ['error' => 'Unable to fetch rates. ' . $e->getMessage()];
        } catch (\Exception $e) {
            // Log any other general exceptions
            $this->logger->error("General error: " . $e->getMessage());
            return ['error' => 'An error occurred: ' . $e->getMessage()];
        }
    }
}

