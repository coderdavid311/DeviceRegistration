<?php
namespace Appseconnect\DeviceRegistration\Model\ResourceModel\DeviceRegistration;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';
    protected $_eventPrefix = 'device_registration_collection';
    protected $_eventObject = 'device_registration_collection';

    protected function _construct()
    {
        $this->_init(
            'Appseconnect\DeviceRegistration\Model\DeviceRegistration',
            'Appseconnect\DeviceRegistration\Model\ResourceModel\DeviceRegistration'
        );
    }

    /**
     * Add customer information to collection
     */
    protected function _initSelect()
    {
        parent::_initSelect();

        // Join with customer entity table
        $this->getSelect()->joinLeft(
            ['customer' => $this->getTable('customer_entity')],
            'main_table.customer_id = customer.entity_id',
            [
                'customer_firstname' => 'firstname',
                'customer_lastname' => 'lastname',
                'customer_email' => 'email'
            ]
        );

        return $this;
    }

    /**
     * Add customer name field to result
     */
    public function addCustomerNameToResult()
    {
        $this->addExpressionFieldToSelect(
            'customer_name',
            "CONCAT({{firstname}}, ' ', {{lastname}})",
            [
                'firstname' => 'customer.firstname',
                'lastname' => 'customer.lastname'
            ]
        );

        return $this;
    }
}
