<?php
namespace Appseconnect\DeviceRegistration\Controller\Adminhtml\Device;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Appseconnect\DeviceRegistration\Model\ResourceModel\DeviceRegistration\CollectionFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\App\Filesystem\DirectoryList;

class ExportCsv extends Action
{
    protected $fileFactory;
    protected $collectionFactory;
    protected $dateTime;
    protected $deviceRegistration;

    public function __construct(
        Context $context,
        FileFactory $fileFactory,
        CollectionFactory $collectionFactory,
        DateTime $dateTime,
        \Appseconnect\DeviceRegistration\Model\DeviceRegistration $deviceRegistration
    ) {
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
        $this->dateTime = $dateTime;
        $this->deviceRegistration = $deviceRegistration;
        parent::__construct($context);
    }

    public function execute()
    {
        try {
            $fileName = 'device_registrations_' . $this->dateTime->date('Y-m-d_H-i-s') . '.csv';
            $content = $this->generateCsvContent();

            return $this->fileFactory->create(
                $fileName,
                $content,
                DirectoryList::VAR_DIR,
                'text/csv'
            );
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error generating export: %1', $e->getMessage()));
            return $this->_redirect('*/*/index');
        }
    }

    protected function generateCsvContent()
    {
        $collection = $this->collectionFactory->create();

        // Add customer name to result (same as grid)
        $collection->addCustomerNameToResult();

        $this->applyFilters($collection);

        $headers = $this->getCsvHeaders();
        $content = $this->convertToCsv($headers);

        foreach ($collection as $item) {
            $row = $this->prepareItemData($item);
            $content .= $this->convertToCsv($row);
        }

        return $content;
    }

    protected function applyFilters($collection)
    {
        $params = $this->getRequest()->getParams();
        if (isset($params['filters'])) {
            $filters = $params['filters'];
            foreach ($filters as $field => $value) {
                if (!empty($value) || $value === '0') {
                    $this->applyFilterToCollection($collection, $field, $value);
                }
            }
        }
    }

    protected function applyFilterToCollection($collection, $field, $value)
    {
        if (in_array($field, ['registration_type', 'warranty_years', 'device_serial_number', 'model_number', 'customer_name','customer_email'])) {
            $collection->addFieldToFilter($field, ['like' => '%' . $value . '%']);
        } elseif (is_array($value) && (isset($value['from']) || isset($value['to']))) {
            $condition = [];
            if (isset($value['from']) && $value['from']) {
                $condition['from'] = $value['from'] . ' 00:00:00';
            }
            if (isset($value['to']) && $value['to']) {
                $condition['to'] = $value['to'] . ' 23:59:59';
            }
            $collection->addFieldToFilter($field, $condition);
        } elseif (is_string($value)) {
            $collection->addFieldToFilter($field, ['like' => '%' . $value . '%']);
        }
    }

    protected function getCsvHeaders()
    {
        return [
            'ID',
            'Customer ID',
            'Customer Name', // ADDED CUSTOMER NAME HEADER
            'Customer Email',
            'Registration Type',
            'Device Serial Number',
            'Model Number',
            'Purchase Date',
            'Installation Date',
            'Warranty Years',
            'Warranty End Date',
            'Created At'
        ];
    }

    protected function prepareItemData($item)
    {
        return [
            $item->getId(),
            $this->escapeCsvValue($item->getCustomerId()),
            $this->escapeCsvValue($item->getCustomerName()), // ADDED CUSTOMER NAME DATA
            $this->escapeCsvValue($item->getCustomerEmail()),
            $this->escapeCsvValue($this->getRegistrationTypeLabel($item->getRegistrationType())),
            $this->escapeCsvValue($item->getDeviceSerialNumber()),
            $this->escapeCsvValue($item->getModelNumber()),
            $item->getPurchaseDate(),
            $item->getInstallationDate(),
            $this->escapeCsvValue($this->getWarrantyYearsLabel($item->getWarrantyYears())),
            $item->getWarrantyEndDate(),
            $item->getCreatedAt()
        ];
    }

    protected function convertToCsv($data)
    {
        $output = fopen('php://temp', 'r+');
        fputcsv($output, $data);
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return $csv;
    }

    protected function escapeCsvValue($value)
    {
        if ($value === null) {
            return '';
        }

        $value = (string)$value;

        // Escape formula injection
        if (in_array(substr($value, 0, 1), ['=', '-', '+', '@'])) {
            $value = "'" . $value;
        }

        return $value;
    }

    protected function getRegistrationTypeLabel($type)
    {
        $options = $this->deviceRegistration->getRegistrationTypeOptions();
        return $options[$type] ?? ucfirst($type);
    }

    protected function getWarrantyYearsLabel($years)
    {
        $options = $this->deviceRegistration->getWarrantyYearsOptions();
        return $options[$years] ?? $years;
    }
}
