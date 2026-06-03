<?php

namespace Uet\Smtp\Api\Brevo;
use SendinBlue\Client\Configuration;
use SendinBlue\Client\Api\TransactionalEmailsApi;
use GuzzleHttp\Client;
const API_KEY = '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';

try {
    require_once(BP . '/vendor/autoload.php');
} catch (Exception $e) {
    echo 'Caught exception: ',  $e->getMessage(), "\n";
}

class DataProvider
{

    private $config = NULL;
    private $apiInstance = NULL;

    public function __construct(){
        $this->config = Configuration::getDefaultConfiguration()->setApiKey('api-key', API_KEY);
        $this->apiInstance = new TransactionalEmailsApi(
            new Client(),
            $this->config
        );
    }

    private function getBody($uuid){
        try {
            $result = $this->apiInstance->getTransacEmailContent($uuid);
            return $result['body'];
        } catch (Exception $e) {
            echo 'Exception when calling TransactionalEmailsApi->getTransacEmailContent: ', $e->getMessage(), PHP_EOL;
        }
    }

    private function get_emails_from_msg_ID($messageId)
    {
        $email_list = [];
        try {
            $result = $this->apiInstance->getTransacEmailsList(NULL, NULL, $messageId, NULL, NULL, "desc", 500, 0);
            $emails = $result['transactionalEmails'];
	    if ($emails === NULL){
	    	return $email_list;
	    }
	    foreach($emails as $email){
                $uuid = $email['uuid'];
                $body = $this->getBody($uuid);
                $email['body'] = $body;
                $email_list[$uuid] = $email;
            }
        } catch (Exception $e) {
            echo 'Exception when calling TransactionalEmailsApi->getTransacEmailsList: ', $e->getMessage(), PHP_EOL;
        }
        return $email_list;        
    }

    public function getLog(
        $limit = 2500, // int | Number limitation for the result returned
        $offset = 0, // int | Beginning point in the list to retrieve from.
        $startDate = NULL, // string | Mandatory if endDate is used. Starting date of the report (YYYY-MM-DD). Must be lower than equal to endDate
        $endDate = NULL, // string | Mandatory if startDate is used. Ending date of the report (YYYY-MM-DD). Must be greater than equal to startDate
        $days = 30, // int | Number of days in the past including today (positive integer). Not compatible with 'startDate' and 'endDate'
        $email = NULL, // string | Filter the report for a specific email addresses
        $event = 'delivered', // string | Filter the report for a specific event type
        $tags = NULL, // string | Filter the report for tags (serialized and urlencoded array)
        $messageId = NULL, // string | Filter on a specific message id
        $templateId = NULL, // int | Filter on a specific template id
        $sort = "desc" // string | Sort the results in the ascending/descending order of record creation. Default order is **descending** if `sort` is not passed    
    )
    {
        $emails = [];
        try {
            $result = $this->apiInstance->getEmailEventReport($limit, $offset, $startDate, $endDate, $days, $email, $event, $tags, $messageId, $templateId, $sort);
            $events = $result['events'];
            foreach ($events as $event){
                $messageId = $event['messageId'];
                $temp_list = $this->get_emails_from_msg_ID($messageId);
                $emails = array_merge($emails, $temp_list);
            }
        } catch (Exception $e) {
            echo 'Exception when calling TransactionalEmailsApi->getEmailEventReport: ', $e->getMessage(), PHP_EOL;
        }
        return $emails;
    }
}
