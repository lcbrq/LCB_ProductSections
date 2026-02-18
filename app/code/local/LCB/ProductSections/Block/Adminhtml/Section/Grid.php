<?php

class LCB_ProductSections_Block_Adminhtml_Section_Grid extends Mage_Adminhtml_Block_Widget_Grid
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('lcb_productsections_section_grid');
        $this->setDefaultSort('section_id');
        $this->setDefaultDir('DESC');
        $this->setSaveParametersInSession(true);
    }

    protected function _prepareCollection()
    {
        $collection = Mage::getModel('lcb_productsections/section')->getCollection();
        $this->setCollection($collection);
        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        $this->addColumn('section_id', array(
            'header' => Mage::helper('lcb_productsections')->__('Identyfikator'),
            'index'  => 'section_id',
            'type'   => 'number',
            'width'  => '50px',
        ));

        $this->addColumn('name', array(
            'header' => Mage::helper('lcb_productsections')->__('Nazwa'),
            'index'  => 'name',
        ));

        $this->addColumn('code', array(
            'header' => Mage::helper('lcb_productsections')->__('Kod'),
            'index'  => 'code',
        ));

        $this->addColumn('is_active', array(
            'header'  => Mage::helper('lcb_productsections')->__('Aktywna'),
            'index'   => 'is_active',
            'type'    => 'options',
            'options' => array(0 => Mage::helper('lcb_productsections')->__('Nie'), 1 => Mage::helper('lcb_productsections')->__('Tak')),
            'width'   => '70px',
        ));

        $this->addColumn('sort_order', array(
            'header' => Mage::helper('lcb_productsections')->__('Sort'),
            'index'  => 'sort_order',
            'type'   => 'number',
            'width'  => '70px',
        ));

        $this->addColumn('products', array(
            'header'   => Mage::helper('lcb_productsections')->__('Produkty'),
            'width'    => '180px',
            'type'     => 'action',
            'getter'   => 'getId',
            'filter'   => false,
            'sortable' => false,
            'is_system'=> true,
            'actions'  => array(
                array(
                    'caption' => Mage::helper('lcb_productsections')->__('Aktualne produkty w sekcji'),
                    'url'     => array('base' => '*/*/assignedProducts'),
                    'field'   => 'id',
                ),
                array(
                    'caption' => Mage::helper('lcb_productsections')->__('Dodaj produkty do sekcji'),
                    'url'     => array('base' => '*/*/addProducts'),
                    'field'   => 'id',
                ),

            ),
        ));

        return parent::_prepareColumns();
    }

    public function getRowUrl($row)
    {
        return $this->getUrl('*/*/edit', array('id' => $row->getId()));
    }
}
