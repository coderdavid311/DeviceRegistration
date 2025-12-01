<?php
namespace Appseconnect\DeviceRegistration\Block\Adminhtml\Device\Renderer;

use Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer;
use Magento\Framework\DataObject;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

class Download extends AbstractRenderer
{
    protected $_storeManager;
    protected $_filesystem;

    public function __construct(
        \Magento\Backend\Block\Context $context,
        StoreManagerInterface $storeManager,
        \Magento\Framework\Filesystem $filesystem,
        array $data = []
    ) {
        $this->_storeManager = $storeManager;
        $this->_filesystem = $filesystem;
        parent::__construct($context, $data);
    }

    public function render(DataObject $row)
    {
        $invoicePath = $row->getInvoicePath();

        if (!$invoicePath) {
            return __('No Invoice');
        }

        // Get the file name from the path
        $fileName = basename($invoicePath);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Check if it's an image file
        $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);

        // Create view URL
        $viewUrl = $this->getUrl('deviceregistration/device/view', ['id' => $row->getId()]);

        // Create download URL
        $downloadUrl = $this->getUrl('deviceregistration/device/download', ['id' => $row->getId()]);

        if ($isImage) {
            // For images, show thumbnail and open in popup
            $mediaUrl = $this->_storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
            $imageUrl = $mediaUrl . $invoicePath;

            return '
                <div class="invoice-preview">
                    <a href="javascript:void(0)" 
                       onclick="openInvoicePopup(\'' . $imageUrl . '\', \'' . $fileName . '\')"
                       class="action-preview" 
                       title="' . __('Preview Invoice') . '">
                        <img src="' . $imageUrl . '" 
                             alt="' . $fileName . '" 
                             style="max-width: 50px; max-height: 50px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;" />
                    </a>
                    <div class="invoice-actions" style="margin-top: 5px;">
                        <a href="' . $downloadUrl . '" 
                           class="action-download" 
                           style="font-size: 11px; color: #007bff;">
                            ' . __('Download') . '
                        </a>
                    </div>
                </div>
            ';
        } else {
            // For non-image files, show download link
            return '
                <div class="invoice-download">
                    <a href="' . $downloadUrl . '" 
                       class="action-download" 
                       target="_blank">
                        ' . __('Download') . ' (' . $fileName . ')
                    </a>
                </div>
            ';
        }
    }
}
