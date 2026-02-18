<?php

class LCB_ProductSections_Block_Adminhtml_Section extends Mage_Adminhtml_Block_Widget_Grid_Container
{
    public function __construct()
    {
        $this->_controller = 'adminhtml_section';
        $this->_blockGroup = 'lcb_productsections';
        $this->_headerText = Mage::helper('lcb_productsections')->__('Sekcje produktów');
        parent::__construct();
    }
}
