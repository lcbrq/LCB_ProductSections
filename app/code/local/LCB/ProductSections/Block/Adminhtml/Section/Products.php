<?php

class LCB_ProductSections_Block_Adminhtml_Section_Products extends Mage_Adminhtml_Block_Widget_Grid_Container
{
    public function __construct()
    {
        $this->_blockGroup = 'lcb_productsections';

        $action = (string)Mage::app()->getRequest()->getActionName();

        $this->_controller = ($action === 'assignedProducts')
            ? 'adminhtml_section_assigned'
            : 'adminhtml_section_products';

        $this->_headerText = $this->_getHeaderText();
        parent::__construct();

        $this->_removeButton('add');

        $this->_addButton('back', array(
            'label'   => Mage::helper('lcb_productsections')->__('Powrót'),
            'onclick' => 'setLocation(\'' . $this->getBackUrl() . '\')',
            'class'   => 'back',
        ), -1);

        $section = Mage::registry('current_section');
        $sectionId = $section ? (int)$section->getId() : 0;

        if ($action !== 'addProducts') {
            $this->_addButton('mode_add', array(
                'label'   => Mage::helper('lcb_productsections')->__('Dodaj produkty'),
                'onclick' => 'setLocation(\'' . $this->getUrl('*/*/addProducts', array('id' => $sectionId)) . '\')',
                'class'   => 'add',
            ), 0);
        }

        if ($action !== 'assignedProducts') {
            $this->_addButton('mode_assigned', array(
                'label'   => Mage::helper('lcb_productsections')->__('Aktualne produkty'),
                'onclick' => 'setLocation(\'' . $this->getUrl('*/*/assignedProducts', array('id' => $sectionId)) . '\')',
                'class'   => 'save',
            ), 1);
        }
    }

    protected function _getHeaderText()
    {
        $section = Mage::registry('current_section');
        $name    = $section ? $this->escapeHtml($section->getName()) : '';

        $action = (string)Mage::app()->getRequest()->getActionName();

        return ($action === 'assignedProducts')
            ? Mage::helper('lcb_productsections')->__('Aktualne produkty w sekcji: %s', $name)
            : Mage::helper('lcb_productsections')->__('Dodaj produkty do sekcji: %s', $name);
    }

    public function getBackUrl()
    {
        return $this->getUrl('*/*/index');
    }
}
