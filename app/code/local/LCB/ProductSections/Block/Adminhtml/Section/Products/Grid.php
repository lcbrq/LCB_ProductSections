<?php

class LCB_ProductSections_Block_Adminhtml_Section_Products_Grid extends Mage_Adminhtml_Block_Widget_Grid
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('lcb_productsections_products_grid');
        $this->setDefaultSort('entity_id');
        $this->setUseAjax(true);
        $this->setSaveParametersInSession(true);
    }

    protected function _prepareCollection()
    {
        $collection = Mage::getResourceModel('catalog/product_collection')
            ->addAttributeToSelect(array('gtx_catalogno','name', 'sku', 'status', 'visibility'));

        // Hide products added to section
        $assignedIds = array_map('intval', $this->_getAssignedProductIds());
        if (!empty($assignedIds)) {
            $collection->addFieldToFilter('entity_id', array('nin' => $assignedIds));
        }

        $this->setCollection($collection);
        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        $this->addColumn('gtx_catalogno', array(
            'header' => Mage::helper('lcb_productsections')->__('SYMKAR'),
            'index'  => 'gtx_catalogno',
        ));

        $this->addColumn('entity_id', array(
            'header' => Mage::helper('lcb_productsections')->__('ID'),
            'index'  => 'entity_id',
            'type'   => 'number',
            'width'  => '60px',
        ));

        $this->addColumn('sku', array(
            'header' => Mage::helper('lcb_productsections')->__('SKU'),
            'index'  => 'sku',
            'width'  => '120px',
        ));

        $this->addColumn('name', array(
            'header' => Mage::helper('lcb_productsections')->__('Nazwa'),
            'index'  => 'name',
        ));

        $this->addColumn('status', array(
            'header'  => Mage::helper('lcb_productsections')->__('Status'),
            'index'   => 'status',
            'type'    => 'options',
            'options' => Mage::getModel('catalog/product_status')->getOptionArray(),
            'width'   => '90px',
        ));

        $this->addColumn('visibility', array(
            'header'  => Mage::helper('lcb_productsections')->__('Widoczność'),
            'index'   => 'visibility',
            'type'    => 'options',
            'options' => Mage::getModel('catalog/product_visibility')->getOptionArray(),
            'width'   => '110px',
        ));

        return parent::_prepareColumns();
    }

    public function getGridUrl()
    {
        $section = Mage::registry('current_section');
        return $this->getUrl('*/*/productsGrid', array('id' => $section ? (int)$section->getId() : 0));
    }

    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('entity_id');
        $this->getMassactionBlock()->setFormFieldName('product');

        $section = Mage::registry('current_section');
        $sectionId = $section ? (int)$section->getId() : 0;

        $this->getMassactionBlock()->addItem('add', array(
            'label' => Mage::helper('lcb_productsections')->__('Dodaj do sekcji'),
            'url'   => $this->getUrl('*/*/productsMass', array('id' => $sectionId, 'massaction' => 'add')),
        ));

        return $this;
    }

    protected function _getAssignedProductIds()
    {
        $section = Mage::registry('current_section');
        $sectionId = $section ? (int)$section->getId() : (int)$this->getRequest()->getParam('id');

        if (!$sectionId) {
            return array();
        }

        $resource = Mage::getSingleton('core/resource');
        $read     = $resource->getConnection('core_read');
        $linkTable = $resource->getTableName('lcb_product_sections_product');

        return $read->fetchCol(
            "SELECT product_id FROM {$linkTable} WHERE section_id = ?",
            array($sectionId)
        );
    }
}
