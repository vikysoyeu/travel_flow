<?php

namespace Uet\Smtp\Controller\Adminhtml\Smtp;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * Class Log
 * @package Uet\Smtp\Controller\Adminhtml\Smtp
 */
class Log extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Uet_Smtp::log';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;


    /**
     * Constructor
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
    ) {
        $this->resultPageFactory = $resultPageFactory;
        return parent::__construct($context);
    }

    /**
     * @return Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Uet_Smtp::log');
        $resultPage->getConfig()->getTitle()->prepend(__('Email Log'));

        //Add bread crumb
        $resultPage->addBreadcrumb(__('Uet'), __('Uet'));
        $resultPage->addBreadcrumb(__('Smtp'), __('Email Log'));
        
        return $resultPage;
    }
}
