<?php
namespace Appseconnect\DeviceRegistration\Controller\Adminhtml\Device;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Appseconnect\DeviceRegistration\Model\DeviceRegistrationFactory;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

class Download extends Action
{
    protected $deviceRegistrationFactory;
    protected $fileFactory;
    protected $filesystem;

    public function __construct(
        Context $context,
        DeviceRegistrationFactory $deviceRegistrationFactory,
        FileFactory $fileFactory,
        Filesystem $filesystem
    ) {
        parent::__construct($context);
        $this->deviceRegistrationFactory = $deviceRegistrationFactory;
        $this->fileFactory = $fileFactory;
        $this->filesystem = $filesystem;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');

        if ($id) {
            try {
                $deviceRegistration = $this->deviceRegistrationFactory->create()->load($id);
                $invoicePath = $deviceRegistration->getInvoicePath();

                if ($invoicePath) {
                    $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
                    $filePath = $mediaDirectory->getAbsolutePath($invoicePath);

                    if ($mediaDirectory->isFile($filePath)) {
                        $fileName = basename($invoicePath);

                        return $this->fileFactory->create(
                            $fileName,
                            [
                                'type' => 'filename',
                                'value' => $invoicePath
                            ],
                            DirectoryList::MEDIA
                        );
                    } else {
                        $this->messageManager->addErrorMessage(__('File not found.'));
                    }
                } else {
                    $this->messageManager->addErrorMessage(__('No invoice available for this registration.'));
                }
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error downloading file: %1', $e->getMessage()));
            }
        } else {
            $this->messageManager->addErrorMessage(__('Invalid request ID.'));
        }

        return $this->_redirect('deviceregistration/device/index');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Magento_Customer::customer');
    }
}
