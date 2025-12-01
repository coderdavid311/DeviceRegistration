<?php
namespace Appseconnect\DeviceRegistration\Block\Customer;

class DeviceTab extends \Magento\Framework\View\Element\Html\Link\Current
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\DefaultPathInterface $defaultPath,
        array $data = []
    ) {
        parent::__construct($context, $defaultPath, $data);
    }

    public function getHref()
    {
        return $this->getUrl('deviceregistration/index/index');
    }

    public function getLabel()
    {
        return __('Device Registration');
    }

    public function isCurrent()
    {
        return $this->getRequest()->getFullActionName() == 'deviceregistration_index_index';
    }
}
