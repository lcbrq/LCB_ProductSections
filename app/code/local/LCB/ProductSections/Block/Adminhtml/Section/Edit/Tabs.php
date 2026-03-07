<?php

class LCB_ProductSections_Block_Adminhtml_Section_Edit_Tabs extends Mage_Adminhtml_Block_Widget_Tabs
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('lcb_product_sections');
        $this->setDestElementId('edit_form');
    }

    protected function _beforeToHtml()
    {
        $this->addTab('section_details', array(
            'label' => Mage::helper('lcb_product_sections')->__('Szczegóły'),
            'title' => Mage::helper('lcb_product_sections')->__('Szczegóły'),
            'content' => $this->getLayout()->createBlock('lcb_product_sections/adminhtml_section_edit_tab_general')->toHtml(),
        ));

        $this->addTab('section_products', array(
            'label' => Mage::helper('lcb_product_sections')->__('Products'),
            'title' => Mage::helper('lcb_product_sections')->__('Products'),
            'content' => $this->getLayout()->createBlock('lcb_product_sections/adminhtml_section_edit_tab_products')->toHtml(),
            'url' => $this->getUrl('*/*/productsTab', array('_current' => true)),
            'class' => 'ajax'
        ));

        return parent::_beforeToHtml();
    }
}
