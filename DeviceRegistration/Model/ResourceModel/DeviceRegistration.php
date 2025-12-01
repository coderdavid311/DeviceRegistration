<?php
namespace Appseconnect\DeviceRegistration\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class DeviceRegistration extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('device_registration', 'entity_id');
    }
}
