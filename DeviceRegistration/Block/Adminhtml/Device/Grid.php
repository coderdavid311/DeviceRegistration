<?php
namespace Appseconnect\DeviceRegistration\Block\Adminhtml\Device;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    protected $_collectionFactory;
    protected $_deviceRegistration;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Appseconnect\DeviceRegistration\Model\ResourceModel\DeviceRegistration\CollectionFactory $collectionFactory,
        \Appseconnect\DeviceRegistration\Model\DeviceRegistration $deviceRegistration,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        $this->_deviceRegistration = $deviceRegistration;
        parent::__construct($context, $backendHelper, $data);
    }

    protected function _construct()
    {
        parent::_construct();
        $this->setId('deviceRegistrationGrid');
        $this->setDefaultSort('entity_id');
        $this->setDefaultDir('DESC');
        $this->setSaveParametersInSession(true);
        $this->setUseAjax(false);

        // Enable export
        $this->setExportVisibility(true);
    }

    protected function _prepareCollection()
    {
        $collection = $this->_collectionFactory->create();
        $collection->addCustomerNameToResult();
        $this->setCollection($collection);
        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        $this->addColumn(
            'entity_id',
            [
                'header' => __('ID'),
                'type' => 'number',
                'index' => 'entity_id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id',
            ]
        );

        $this->addColumn(
            'customer_id',
            [
                'header' => __('Customer ID'),
                'index' => 'customer_id',
                'type' => 'number',
            ]
        );

        $this->addColumn(
            'customer_name',
            [
                'header' => __('Customer Name'),
                'index' => 'customer_name',
                'filter_index' => "CONCAT(customer.firstname, ' ', customer.lastname)",
                'type' => 'text',
            ]
        );

        $this->addColumn(
            'customer_email',
            [
                'header' => __('Customer Email'),
                'index' => 'customer_email',
                'type' => 'text',
                'filter_index' => 'customer.email',
            ]
        );

        $this->addColumn(
            'registration_type',
            [
                'header' => __('Registration Type'),
                'index' => 'registration_type',
                'type' => 'options',
                'options' => $this->_deviceRegistration->getRegistrationTypeOptions()
            ]
        );

        $this->addColumn(
            'device_serial_number',
            [
                'header' => __('Device Serial Number'),
                'index' => 'device_serial_number',
            ]
        );

        $this->addColumn(
            'model_number',
            [
                'header' => __('Model Number'),
                'index' => 'model_number',
            ]
        );

        $this->addColumn(
            'warranty_years',
            [
                'header' => __('Warranty Years'),
                'index' => 'warranty_years',
                'type' => 'options',
                'options' => $this->_deviceRegistration->getWarrantyYearsOptions()
            ]
        );

        $this->addColumn(
            'warranty_end_date',
            [
                'header' => __('Warranty End Date'),
                'index' => 'warranty_end_date',
                'type' => 'date',
            ]
        );

        $this->addColumn(
            'created_at',
            [
                'header' => __('Created At'),
                'index' => 'created_at',
                'type' => 'datetime',
            ]
        );

        // Add Document Download Column
        $this->addColumn(
            'invoice_download',
            [
                'header' => __('Product Invoice'),
                'index' => 'invoice_path',
                'renderer' => \Appseconnect\DeviceRegistration\Block\Adminhtml\Device\Renderer\Download::class,
                'filter' => false,
                'sortable' => false,
            ]
        );

        // Add Actions Column
        $this->addColumn(
            'action',
            [
                'header' => __('Action'),
                'type' => 'action',
                'getter' => 'getId',
                'actions' => [
                    [
                        'caption' => __('Edit'),
                        'url' => [
                            'base' => 'deviceregistration/device/edit'
                        ],
                        'field' => 'id'
                    ]
                ],
                'filter' => false,
                'sortable' => false,
                'index' => 'entity_id',
                'header_css_class' => 'col-action',
                'column_css_class' => 'col-action'
            ]
        );

        return parent::_prepareColumns();
    }

    /**
     * Add Export Types
     */
    protected function _prepareLayout()
    {
        // Add Export button
        $this->addExportType('deviceregistration/device/exportCsv', __('CSV'));

        return parent::_prepareLayout();
    }

//    protected function _prepareMassaction()
//    {
//        $this->setMassactionIdField('entity_id');
//        $this->getMassactionBlock()->setFormFieldName('device_ids');
//
//        $this->getMassactionBlock()->addItem(
//            'delete',
//            [
//                'label' => __('Delete'),
//                'url' => $this->getUrl('deviceregistration/device/massDelete'),
//                'confirm' => __('Are you sure you want to delete selected device registrations?')
//            ]
//        );
//
//        return $this;
//    }

    public function getRowUrl($row)
    {
        return $this->getUrl('deviceregistration/device/edit', ['id' => $row->getId()]);
    }
}
