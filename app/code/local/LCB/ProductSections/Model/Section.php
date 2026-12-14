<?php

class LCB_ProductSections_Model_Section extends Mage_Core_Model_Abstract
{
    protected function _construct()
    {
        $this->_init('lcb_product_sections/section');
    }

    public function load($id, $field = null)
    {
        if ($field === null && !is_numeric($id)) {
            $field = 'code';
        }

        return parent::load($id, $field);
    }

    public function loadActive($id, $field = null)
    {
        if ($field === null && !is_numeric($id)) {
            $field = 'code';
        }

        $section = $this->load($id, $field);

        if (!$section->getIsActive()) {
            return new Varien_Object();
        }

        return $section;
    }

    /**
     * @param string|array $attributes
     * @param int $limit
     * @return Mage_Catalog_Model_Resource_product_Collection
     */
    public function getProductCollection($attributes = array('name','price','thumbnail', 'url_key'), $limit = 0)
    {
        if (!$this->getId()) {
            return Mage::getResourceModel('catalog/product_collection')->addFieldToFilter('entity_id', -1);
        }

        $linkTable = Mage::getSingleton('core/resource')->getTableName('lcb_product_sections_product');

        $collection = Mage::getResourceModel('catalog/product_collection');
        $collection->setFlag('disable_flat', true);
        $collection->addAttributeToSelect($attributes);

        $collection->getSelect()
            ->join(
                array('lcb_psp' => $linkTable),
                'lcb_psp.product_id = e.entity_id AND lcb_psp.section_id = ' . (int)$this->getId(),
                array('position' => 'position')
            )
        ->order('lcb_psp.position ASC');

        if ($limit) {
            $collection->getSelect()->limit($limit);
        }

        return $collection;
    }

    /**
     * Retrieve array of product id's for category
     * array($productId => $position)
     *
     * @return array
     */
    public function getProductsPosition()
    {
        if (!$this->getId()) {
            return [];
        }

        $array = $this->getData('products_position');
        if (is_null($array)) {
            $array = $this->getResource()->getProductsPosition($this);
            $this->setData('products_position', $array);
        }

        return $array;
    }
}
