<?php
namespace Appseconnect\DeviceRegistration\Block\Device;

class Form extends \Magento\Framework\View\Element\Template
{
    protected $customerSession;
    protected $deviceRegistration;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Appseconnect\DeviceRegistration\Model\DeviceRegistration $deviceRegistration,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->deviceRegistration = $deviceRegistration;
    }

    public function getFormAction()
    {
        return $this->getUrl('deviceregistration/index/index');
    }

    public function getCustomerId()
    {
        return $this->customerSession->getCustomerId();
    }

    public function getRegistrationTypeOptions()
    {
        return $this->deviceRegistration->getRegistrationTypeOptions();
    }

    public function getWarrantyYearsOptions()
    {
        return $this->deviceRegistration->getWarrantyYearsOptions();
    }
}
