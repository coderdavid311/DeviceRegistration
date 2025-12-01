<?php
namespace Appseconnect\DeviceRegistration\Controller\Adminhtml\Device;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Appseconnect\DeviceRegistration\Model\DeviceRegistrationFactory;

class Delete extends Action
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
        $id = $this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($id) {
            try {
                $model = $this->deviceRegistrationFactory->create();
                $model->load($id);
                $model->delete();

                $this->messageManager->addSuccessMessage(__('Device registration has been deleted.'));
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
