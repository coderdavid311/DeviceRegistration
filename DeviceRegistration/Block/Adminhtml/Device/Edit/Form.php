<?php
namespace Appseconnect\DeviceRegistration\Block\Adminhtml\Device\Edit;

class Form extends \Magento\Backend\Block\Widget\Form\Generic
{
    protected function _prepareForm()
    {
        /** @var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create(
            [
                'data' => [
                    'id' => 'edit_form',
                    'action' => $this->getData('action'),
                    'method' => 'post',
                    'enctype' => 'multipart/form-data'
                ]
            ]
        );

        $form->setHtmlIdPrefix('device_');

        $fieldset = $form->addFieldset(
            'base_fieldset',
            ['legend' => __('Device Registration Information'), 'class' => 'fieldset-wide']
        );

        $model = $this->_coreRegistry->registry('device_registration_data');

        if ($model->getId()) {
            $fieldset->addField('entity_id', 'hidden', ['name' => 'entity_id']);
        }

        $fieldset->addField(
            'customer_id',
            'text',
            [
                'name' => 'customer_id',
                'label' => __('Customer ID'),
                'title' => __('Customer ID'),
                'required' => true,
                'class' => 'validate-number'
            ]
        );

        $fieldset->addField(
            'registration_type',
            'select',
            [
                'name' => 'registration_type',
                'label' => __('Registration Type'),
                'title' => __('Registration Type'),
                'required' => true,
                'values' => [
                    ['value' => 'end_patient', 'label' => __('End Patient')],
                    ['value' => 'hospital', 'label' => __('Hospital')],
                    ['value' => 'dealer', 'label' => __('Dealer')]
                ]
            ]
        );

        $fieldset->addField(
            'device_serial_number',
            'text',
            [
                'name' => 'device_serial_number',
                'label' => __('Device Serial Number'),
                'title' => __('Device Serial Number'),
                'required' => true,
            ]
        );

        $fieldset->addField(
            'model_number',
            'text',
            [
                'name' => 'model_number',
                'label' => __('Model Number'),
                'title' => __('Model Number'),
                'required' => true,
            ]
        );

        $fieldset->addField(
            'product_description',
            'textarea',
            [
                'name' => 'product_description',
                'label' => __('Product Description'),
                'title' => __('Product Description'),
                'required' => false,
                'rows' => 5,
                'cols' => 30,
            ]
        );

        $fieldset->addField(
            'warranty_years',
            'select',
            [
                'name' => 'warranty_years',
                'label' => __('Warranty Years'),
                'title' => __('Warranty Years'),
                'required' => true,
                'values' => [
                    ['value' => '1', 'label' => __('1 Year')],
                    ['value' => '2', 'label' => __('2 Years')],
                    ['value' => '3', 'label' => __('3 Years')],
                    ['value' => '4', 'label' => __('4 Years')],
                    ['value' => '5', 'label' => __('5 Years')]
                ]
            ]
        );

        $fieldset->addField(
            'purchase_date',
            'date',
            [
                'name' => 'purchase_date',
                'label' => __('Purchase Date'),
                'title' => __('Purchase Date'),
                'required' => false,
                'date_format' => 'yyyy-MM-dd',
                'class' => 'validate-date'
            ]
        );

        $fieldset->addField(
            'installation_date',
            'date',
            [
                'name' => 'installation_date',
                'label' => __('Installation Date'),
                'title' => __('Installation Date'),
                'required' => false,
                'date_format' => 'yyyy-MM-dd',
                'class' => 'validate-date'
            ]
        );

        $fieldset->addField(
            'warranty_end_date',
            'date',
            [
                'name' => 'warranty_end_date',
                'label' => __('Warranty End Date'),
                'title' => __('Warranty End Date'),
                'required' => true,
                'date_format' => 'yyyy-MM-dd',
                'class' => 'validate-date'
            ]
        );

        $fieldset->addField(
            'invoice_path',
            'note',
            [
                'name' => 'invoice_path',
                'label' => __('Current Invoice'),
                'title' => __('Current Invoice'),
                'text' => $model->getInvoicePath() ?
                    '<a href="' . $this->getUrl('deviceregistration/device/download', ['id' => $model->getId()]) . '" target="_blank">Download Invoice</a>' :
                    __('No Invoice')
            ]
        );

        $fieldset->addField(
            'new_invoice',
            'file',
            [
                'name' => 'new_invoice',
                'label' => __('Upload New Invoice'),
                'title' => __('Upload New Invoice'),
                'required' => false,
                'note' => __('Allowed file types: jpg, jpeg, png, gif, pdf, doc, docx')
            ]
        );

        $form->setValues($model->getData());
        $form->setUseContainer(true);
        $this->setForm($form);

        return parent::_prepareForm();
    }
}
