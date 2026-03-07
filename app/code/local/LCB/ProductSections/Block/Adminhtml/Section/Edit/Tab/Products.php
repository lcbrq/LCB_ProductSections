<?php

class LCB_ProductSections_Block_Adminhtml_Section_Edit_Tab_Products extends Mage_Adminhtml_Block_Widget_Grid
{
    public function __construct()
    {
        parent::__construct();
        $this->setId('lcb_products_sections_products');
        $this->setDefaultSort('entity_id');
        $this->setUseAjax(true);
    }

    public function getSection()
    {
        return Mage::registry('current_section') ?? new Varien_Object();
    }

    protected function _addColumnFilterToCollection($column)
    {
        if ($column->getId() === 'in_section') {
            $productIds = $this->_getSelectedProducts();

            if (empty($productIds)) {
                $productIds = array(0);
            }

            if ($column->getFilter()->getValue()) {
                $this->getCollection()->addFieldToFilter('entity_id', array('in' => $productIds));
            } else {
                $this->getCollection()->addFieldToFilter('entity_id', array('nin' => $productIds));
            }

            return $this;
        }

        return parent::_addColumnFilterToCollection($column);
    }

    protected function _prepareCollection()
    {
        if ($this->getSection()->getId()) {
            $this->setDefaultFilter(array('in_section' => 1));
        }

        $collection = Mage::getModel('catalog/product')->getCollection()
            ->addAttributeToSelect('name')
            ->addAttributeToSelect('sku')
            ->addAttributeToSelect('price')
            ->addStoreFilter($this->getRequest()->getParam('store'))
            ->joinField(
                'position',
                'lcb_product_sections/section_product',
                'position',
                'product_id=entity_id',
                'section_id=' . (int) $this->getRequest()->getParam('id', 0),
                'left'
            )
            ->joinAttribute('status', 'catalog_product/status', 'entity_id', null, 'inner')
            ->joinAttribute('visibility', 'catalog_product/visibility', 'entity_id', null, 'inner');

        $this->setCollection($collection);

        if ($this->getSection()->getProductsReadonly()) {
            $productIds = $this->_getSelectedProducts();
            if (empty($productIds)) {
                $productIds = array(0);
            }

            $this->getCollection()->addFieldToFilter('entity_id', array('in' => $productIds));
        }

        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        if (!$this->getSection()->getProductsReadonly()) {
            $this->addColumn('in_section', array(
                'header_css_class' => 'a-center',
                'type'             => 'checkbox',
                'name'             => 'in_section',
                'values'           => $this->_getSelectedProducts(),
                'align'            => 'center',
                'index'            => 'entity_id',
            ));
        }

        $this->addColumn('entity_id', array(
            'header' => Mage::helper('catalog')->__('ID'),
            'index'  => 'entity_id',
        ));

        $this->addColumn('product_name', array(
            'header' => Mage::helper('catalog')->__('Name'),
            'index'  => 'name',
        ));

        $this->addColumn('type', array(
            'header'  => Mage::helper('catalog')->__('Type'),
            'width'   => 100,
            'index'   => 'type_id',
            'type'    => 'options',
            'options' => Mage::getSingleton('catalog/product_type')->getOptionArray(),
        ));

        $sets = Mage::getResourceModel('eav/entity_attribute_set_collection')
            ->setEntityTypeFilter(Mage::getModel('catalog/product')->getResource()->getTypeId())
            ->load()
            ->toOptionHash();

        $this->addColumn('set_name', array(
            'header'  => Mage::helper('catalog')->__('Attrib. Set Name'),
            'width'   => 130,
            'index'   => 'attribute_set_id',
            'type'    => 'options',
            'options' => $sets,
        ));

        $this->addColumn('status', array(
            'header'  => Mage::helper('catalog')->__('Status'),
            'width'   => 90,
            'index'   => 'status',
            'type'    => 'options',
            'options' => Mage::getSingleton('catalog/product_status')->getOptionArray(),
        ));

        $this->addColumn('visibility', array(
            'header'  => Mage::helper('catalog')->__('Visibility'),
            'width'   => 90,
            'index'   => 'visibility',
            'type'    => 'options',
            'options' => Mage::getSingleton('catalog/product_visibility')->getOptionArray(),
        ));

        $this->addColumn('sku', array(
            'header' => Mage::helper('catalog')->__('SKU'),
            'width'  => '80',
            'index'  => 'sku',
        ));

        $this->addColumn('price', array(
            'header'        => Mage::helper('catalog')->__('Price'),
            'index'         => 'price',
            'type'          => 'currency',
            'currency_code' => Mage_Directory_Helper_Data::getConfigCurrencyBase(),
        ));

        $this->addColumn('position', array(
            'header'   => Mage::helper('catalog')->__('Position'),
            'width'    => '1',
            'type'     => 'number',
            'index'    => 'position',
            'editable' => !$this->getSection()->getProductsReadonly(),
        ));

        return parent::_prepareColumns();
    }

    public function getGridUrl()
    {
        return $this->getUrl('*/*/productsGrid', array('_current' => true));
    }

    protected function _getSelectedProducts()
    {
        return array_keys($this->getSelectedProducts());
    }

    public function getSelectedProducts()
    {
        $products = $this->getRequest()->getParam('selected_products');

        if (is_array($products)) {
            $result = array();
            foreach ($products as $productId) {
                $result[$productId] = array('position' => 0);
            }
            return $result;
        }

        $products = $this->getSection()->getProductsPosition();
        if (!is_array($products)) {
            return array();
        }

        $result = array();
        foreach ($products as $productId => $position) {
            $result[$productId] = array('position' => $position);
        }

        return $result;
    }
}
