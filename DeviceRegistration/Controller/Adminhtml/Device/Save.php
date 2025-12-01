<?php
namespace Appseconnect\DeviceRegistration\Controller\Adminhtml\Device;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Appseconnect\DeviceRegistration\Model\DeviceRegistrationFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;

class Save extends Action
{
    protected $deviceRegistrationFactory;
    protected $dataPersistor;
    protected $uploaderFactory;
    protected $filesystem;

    public function __construct(
        Context $context,
        DeviceRegistrationFactory $deviceRegistrationFactory,
        DataPersistorInterface $dataPersistor,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem
    ) {
        $this->deviceRegistrationFactory = $deviceRegistrationFactory;
        $this->dataPersistor = $dataPersistor;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($data) {
            $id = $this->getRequest()->getParam('entity_id');

            // Handle file upload first
            $invoicePath = null;
            if (isset($_FILES['new_invoice']) && $_FILES['new_invoice']['name']) {
                try {
                    $uploader = $this->uploaderFactory->create(['fileId' => 'new_invoice']);
                    $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
                    $uploader->setAllowRenameFiles(true);
                    $uploader->setFilesDispersion(true);

                    $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
                    $result = $uploader->save($mediaDirectory->getAbsolutePath('device_invoices'));

                    if ($result['error'] == 0) {
                        $invoicePath = 'device_invoices' . $result['file'];
                    }
                } catch (\Exception $e) {
                    $this->messageManager->addErrorMessage(__('File upload error: %1', $e->getMessage()));
                }
            }

            try {
                $model = $this->deviceRegistrationFactory->create();

                if ($id) {
                    $model->load($id);
                    if (!$model->getId()) {
                        throw new LocalizedException(__('This device registration no longer exists.'));
                    }

                    // If new file was uploaded, use it; otherwise keep existing invoice
                    if ($invoicePath) {
                        $data['invoice_path'] = $invoicePath;
                    } else {
                        // Keep the existing invoice path if no new file was uploaded
                        $data['invoice_path'] = $model->getInvoicePath();
                    }
                } else {
                    // For new records, use the uploaded invoice path
                    if ($invoicePath) {
                        $data['invoice_path'] = $invoicePath;
                    }
                }

                // Calculate warranty end date
                if ($data['registration_type'] == 'end_patient' || $data['registration_type'] == 'dealer') {
                    $startDate = $data['purchase_date'];
                    $data['installation_date'] = null;
                } else {
                    $startDate = $data['installation_date'];
                    $data['purchase_date'] = null;
                }

                $warrantyEndDate = $this->calculateWarrantyEndDate($startDate, $data['warranty_years']);
                $data['warranty_end_date'] = $warrantyEndDate;

                // Set the data
                $model->setData($data);

                // Set timestamps
                $currentTime = date('Y-m-d H:i:s');
                if (!$id) {
                    $model->setCreatedAt($currentTime);
                }
                $model->setUpdatedAt($currentTime);

                // Save the model
                $model->save();

                $this->messageManager->addSuccessMessage(__('Device registration has been saved.'));
                $this->dataPersistor->clear('device_registration_data');

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');

            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the device registration.'));
                $this->messageManager->addErrorMessage($e->getMessage());
            }

            $this->dataPersistor->set('device_registration_data', $data);

            if ($id) {
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            } else {
                return $resultRedirect->setPath('*/*/new');
            }
        }

        return $resultRedirect->setPath('*/*/');
    }

    protected function calculateWarrantyEndDate($startDate, $warrantyYears)
    {
        if (!$startDate) {
            throw new \Exception(__('Start date is required.'));
        }

        $startDateTime = new \DateTime($startDate);
        $warrantyYears = (int)$warrantyYears;

        // Add years to start date
        $endDateTime = clone $startDateTime;
        $endDateTime->modify("+{$warrantyYears} years");

        // Subtract one day to make it end of warranty
        $endDateTime->modify('-1 day');

        return $endDateTime->format('Y-m-d');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Magento_Customer::customer');
    }
}
