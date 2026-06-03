<?php

namespace Uet\Smtp\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Class Status
 * @package Uet\Smtp\Model\Source
 */
class Status implements OptionSourceInterface
{
    const STATUS_SUCCESS = 1;
    const STATUS_ERROR   = 0;

    /**
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => self::STATUS_SUCCESS, 'label' => __('Delivered')],
            ['value' => self::STATUS_ERROR, 'label' => __('Error')],
        ];
    }
}
