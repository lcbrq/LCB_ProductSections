<?php

class LCB_ProductSections_Block_Adminhtml_Section_Edit_Form extends Mage_Adminhtml_Block_Widget_Form
{
    protected function _prepareForm()
    {
        $model = Mage::registry('current_section');

        $form = new Varien_Data_Form(array(
            'id'     => 'edit_form',
            'action' => $this->getUrl('*/*/save', array('id' => $model ? $model->getId() : null)),
            'method' => 'post',
        ));

        $fieldset = $form->addFieldset('base_fieldset', array(
            'legend' => Mage::helper('lcb_productsections')->__('Dane sekcji'),
        ));

        if ($model && $model->getId()) {
            $fieldset->addField('section_id', 'hidden', array(
                'name' => 'id',
            ));
        }

        $fieldset->addField('name', 'text', array(
            'name'     => 'name',
            'label'    => Mage::helper('lcb_productsections')->__('Nazwa'),
            'required' => true,
        ));

        $fieldset->addField('code', 'text', array(
            'name'     => 'code',
            'label'    => Mage::helper('lcb_productsections')->__('Kod'),
            'required' => true,
            'note'     => Mage::helper('lcb_productsections')->__('Unikalny identyfikator'),
        ));

        $fieldset->addField('is_active', 'select', array(
            'name'     => 'is_active',
            'label'    => Mage::helper('lcb_productsections')->__('Aktywna'),
            'required' => true,
            'values'   => array(
                array('value' => 1, 'label' => Mage::helper('lcb_productsections')->__('Tak')),
                array('value' => 0, 'label' => Mage::helper('lcb_productsections')->__('Nie')),
            ),
        ));

        $fieldset->addField('sort_order', 'text', array(
            'name'  => 'sort_order',
            'label' => Mage::helper('lcb_productsections')->__('Sort'),
            'class' => 'validate-number',
        ));

        if ($model) {
            $form->setValues($model->getData());
        }

        $form->setUseContainer(true);
        $this->setForm($form);

        return parent::_prepareForm();
    }
}
