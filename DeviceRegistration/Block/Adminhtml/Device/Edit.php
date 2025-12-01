<?php
namespace Appseconnect\DeviceRegistration\Block\Adminhtml\Device;

class Edit extends \Magento\Backend\Block\Widget\Form\Container
{
    protected $_coreRegistry = null;

    public function __construct(
        \Magento\Backend\Block\Widget\Context $context,
        \Magento\Framework\Registry $registry,
        array $data = []
    ) {
        $this->_coreRegistry = $registry;
        parent::__construct($context, $data);
    }

    protected function _construct()
    {
        $this->_objectId = 'id';
        $this->_blockGroup = 'Appseconnect_DeviceRegistration';
        $this->_controller = 'adminhtml_device';

        parent::_construct();

        $this->buttonList->update('save', 'label', __('Save Device Registration'));
        $this->buttonList->add(
            'saveandcontinue',
            [
                'label' => __('Save and Continue Edit'),
                'class' => 'save',
                'data_attribute' => [
                    'mage-init' => [
                        'button' => ['event' => 'saveAndContinueEdit', 'target' => '#edit_form'],
                    ],
                ]
            ],
            -100
        );

        $this->buttonList->remove('delete');
    }

    public function getHeaderText()
    {
        $deviceRegistration = $this->_coreRegistry->registry('device_registration_data');
        if ($deviceRegistration->getId()) {
            return __("Edit Device Registration #%1", $this->escapeHtml($deviceRegistration->getId()));
        } else {
            return __('New Device Registration');
        }
    }

    protected function _getSaveAndContinueUrl()
    {
        return $this->getUrl('deviceregistration/*/save', ['_current' => true, 'back' => 'edit']);
    }
}
