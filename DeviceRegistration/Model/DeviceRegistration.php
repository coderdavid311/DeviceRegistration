<?php
namespace Appseconnect\DeviceRegistration\Model;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\DataObject\IdentityInterface;

class DeviceRegistration extends AbstractModel implements IdentityInterface
{
    const CACHE_TAG = 'device_registration';

    const REGISTRATION_TYPE_END_PATIENT = 'end_patient';
    const REGISTRATION_TYPE_HOSPITAL = 'hospital';
    const REGISTRATION_TYPE_DEALER = 'dealer';

    protected $_cacheTag = 'device_registration';

    protected $_eventPrefix = 'device_registration';

    protected function _construct()
    {
        $this->_init('Appseconnect\DeviceRegistration\Model\ResourceModel\DeviceRegistration');
    }

    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    public function getDefaultValues()
    {
        $values = [];
        return $values;
    }

    public function getRegistrationTypeOptions()
    {
        return [
            self::REGISTRATION_TYPE_END_PATIENT => __('End Patient'),
            self::REGISTRATION_TYPE_HOSPITAL => __('Hospital'),
            self::REGISTRATION_TYPE_DEALER => __('Dealer')
        ];
    }

    public function getWarrantyYearsOptions()
    {
        return [
            '1' => __('1 Year'),
            '2' => __('2 Years'),
            '3' => __('3 Years'),
            '4' => __('4 Years'),
            '5' => __('5 Years')
        ];
    }
}
