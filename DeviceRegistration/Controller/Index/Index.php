<?php
namespace Appseconnect\DeviceRegistration\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Customer\Model\Session;
use Appseconnect\DeviceRegistration\Model\DeviceRegistrationFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\Stdlib\DateTime\Filter\Date;

class Index extends Action
{
    protected $resultPageFactory;
    protected $customerSession;
    protected $deviceRegistrationFactory;
    protected $uploaderFactory;
    protected $filesystem;
    protected $dateFilter;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Session $customerSession,
        DeviceRegistrationFactory $deviceRegistrationFactory,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem,
        Date $dateFilter
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->customerSession = $customerSession;
        $this->deviceRegistrationFactory = $deviceRegistrationFactory;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
        $this->dateFilter = $dateFilter;
    }

    public function execute()
    {
        if (!$this->customerSession->isLoggedIn()) {
            return $this->_redirect('customer/account/login');
        }

        if ($this->getRequest()->isPost()) {
            $postData = $this->getRequest()->getPostValue();

            try {
                // Determine the start date based on registration type
                $startDate = null;
                if ($postData['registration_type'] == 'end_patient' || $postData['registration_type'] == 'dealer') {
                    $startDate = $postData['purchase_date'] ?? null;
                } else {
                    $startDate = $postData['installation_date'] ?? null;
                }

                // Calculate warranty end date
                $warrantyEndDate = $this->calculateWarrantyEndDate(
                    $startDate,
                    $postData['warranty_years']
                );

                $deviceRegistration = $this->deviceRegistrationFactory->create();
                $deviceRegistration->setCustomerId($this->customerSession->getCustomerId());
                $deviceRegistration->setRegistrationType($postData['registration_type']);
                $deviceRegistration->setDeviceSerialNumber($postData['device_serial_number']);
                $deviceRegistration->setModelNumber($postData['model_number']);
                $deviceRegistration->setProductDescription($postData['product_description']);
                $deviceRegistration->setWarrantyYears($postData['warranty_years']);
                $deviceRegistration->setWarrantyEndDate($warrantyEndDate);
                $deviceRegistration->setCreatedAt(date('Y-m-d H:i:s'));
                $deviceRegistration->setUpdatedAt(date('Y-m-d H:i:s'));

                // Set dates based on registration type
                if ($postData['registration_type'] == 'end_patient' || $postData['registration_type'] == 'dealer') {
                    $deviceRegistration->setPurchaseDate($postData['purchase_date']);
                    $deviceRegistration->setInstallationDate(null);
                } else {
                    $deviceRegistration->setInstallationDate($postData['installation_date']);
                    $deviceRegistration->setPurchaseDate(null);
                }

                // Handle file upload
                if (isset($_FILES['product_invoice']) && $_FILES['product_invoice']['name']) {
                    $uploader = $this->uploaderFactory->create(['fileId' => 'product_invoice']);
                    $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
                    $uploader->setAllowRenameFiles(true);
                    $uploader->setFilesDispersion(true);

                    $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
                    $result = $uploader->save($mediaDirectory->getAbsolutePath('device_invoices'));

                    $deviceRegistration->setInvoicePath('device_invoices' . $result['file']);
                }

                $deviceRegistration->save();

                $this->messageManager->addSuccessMessage(__('Device registration submitted successfully.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error occurred while submitting device registration: %1', $e->getMessage()));
            }

            return $this->_redirect('deviceregistration/index/index');
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->set(__('Device Registration'));

        return $resultPage;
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
}
