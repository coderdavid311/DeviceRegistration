<?php
namespace Appseconnect\DeviceRegistration\Controller\Adminhtml\Device;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Appseconnect\DeviceRegistration\Model\DeviceRegistrationFactory;

class MassDelete extends Action
{
    protected $deviceRegistrationFactory;

    public function __construct(
        Context $context,
        DeviceRegistrationFactory $deviceRegistrationFactory
    ) {
        $this->deviceRegistrationFactory = $deviceRegistrationFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $ids = $this->getRequest()->getParam('device_ids');
        $resultRedirect = $this->resultRedirectFactory->create();

        if (!is_array($ids)) {
            $this->messageManager->addErrorMessage(__('Please select device registration(s).'));
        } else {
            try {
                foreach ($ids as $id) {
                    $model = $this->deviceRegistrationFactory->create();
                    $model->load($id);
                    $model->delete();
                }

                $this->messageManager->addSuccessMessage(
                    __('A total of %1 record(s) have been deleted.', count($ids))
                );
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }

        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Magento_Customer::customer');
    }
}
