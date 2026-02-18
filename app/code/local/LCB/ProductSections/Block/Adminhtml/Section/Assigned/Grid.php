<?php

class LCB_ProductSections_Block_Adminhtml_Section_Assigned_Grid extends Mage_Adminhtml_Block_Widget_Grid
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('lcb_productsections_assigned_grid');
        $this->setDefaultSort('entity_id');
        $this->setUseAjax(false);
        $this->setSaveParametersInSession(true);
    }

    protected function _prepareCollection()
    {
        $sectionId = (int)$this->getRequest()->getParam('id');
        $linkTable = Mage::getSingleton('core/resource')->getTableName('lcb_product_sections_product');

        $collection = Mage::getResourceModel('catalog/product_collection')
            ->addAttributeToSelect(array('gtx_catalogno','name', 'sku', 'status', 'visibility'));


        $collection->getSelect()
            ->join(
                array('lsp' => $linkTable),
                'lsp.product_id = e.entity_id AND lsp.section_id = ' . (int)$sectionId,
                array('position' => 'lsp.position')
            );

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

    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('entity_id');
        $this->getMassactionBlock()->setFormFieldName('product');

        $this->getMassactionBlock()->addItem('remove', array(
            'label' => Mage::helper('lcb_productsections')->__('Usuń z sekcji'),
            'url'   => $this->getUrl('*/*/assignedMassRemove', array('_current' => true)),
        ));

        return $this;
    }
}
