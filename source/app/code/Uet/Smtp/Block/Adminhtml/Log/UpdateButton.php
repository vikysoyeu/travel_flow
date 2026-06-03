<?php

namespace Uet\Smtp\Block\Adminhtml\Log;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Uet\Smtp\Model\Source\Status;
use Uet\Smtp\Model\LogFactory;
use Uet\Smtp\Api\Brevo\DataProvider;


/**
 * Class UpdateButton
 * @package Uet\Smtp\Block\Adminhtml\Log
 */
class UpdateButton implements ButtonProviderInterface
{
    /**
     * @var UrlInterface
     */
    protected $_urlBuilder;
    
    protected $_api;
    protected $_logFactory;

    /**
     * UpdateButton constructor.
     *
     * @param UrlInterface $urlBuilder
     */
    public function __construct(
        UrlInterface $urlBuilder,
        LogFactory $logFactory,
        DataProvider $api
    )
    {
        $this->_urlBuilder = $urlBuilder;
        $this->_logFactory = $logFactory;
        $this->_api = $api;
    }

    /**
     * Retrieve button-specified settings
     *
     * @return array
     */
    public function getButtonData()
    {
        return [
            'label'      => __('Update Logs'),
            'class'      => 'primary',
            'on_click'   => 'deleteConfirm(\'' . __(
                'Are you sure you want to update email logs?'
            ) . '\', \'' . $this->updateLogs() . '\')',
            'sort_order' => 10,
        ];
    }

    protected function updateLogs(){
        $collection = $this->_logFactory->create();
        $data = $this->_api->getLog();
        foreach($data as $uuid => $email){
            // echo "<script>console.log('V" . $uuid . "');</script>";
            $collection->setData([
                "id" => $uuid,
                "subject" => $email['subject'],
                "body" => $email['body'],
                "status" => $email['status'],
                "date" => $email['date'],
                "from" => $email['from'],
                "to" => $email['email'],
            ]);
            $collection->save();
        }

    }
}
