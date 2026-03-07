<?php

class LCB_ProductSections_Block_Adminhtml_Section_Edit extends Mage_Adminhtml_Block_Widget_Form_Container
{
    public function __construct()
    {
        $this->_objectId   = 'id';
        $this->_blockGroup = 'lcb_product_sections';
        $this->_controller = 'adminhtml_section';

        parent::__construct();

        $this->_updateButton('save', 'label', Mage::helper('lcb_product_sections')->__('Zapisz'));
        $this->_updateButton('delete', 'label', Mage::helper('lcb_product_sections')->__('Usuń'));
    }

    public function getHeaderText()
    {
        $model = Mage::registry('current_section');
        if ($model && $model->getId()) {
            return Mage::helper('lcb_product_sections')->__("Edycja sekcji: %s", $this->escapeHtml($model->getName()));
        }

        return Mage::helper('lcb_product_sections')->__('Nowa sekcja');
    }
}
