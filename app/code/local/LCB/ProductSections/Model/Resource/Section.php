<?php

class LCB_ProductSections_Model_Resource_Section extends Mage_Core_Model_Resource_Db_Abstract
{
    /**
     * Section products table name
     *
     * @var string
     */
    protected $_sectionProductTable;

    protected function _construct()
    {
        $this->_init('lcb_product_sections/section', 'section_id');
        $this->_sectionProductTable = $this->getTable('section_product');
    }

    /**
     * Get positions of associated to section products
     *
     * @param LCB_ProductSections_Model_Section $section
     * @return array
     */
    public function getProductsPosition($section)
    {
        $select = $this->_getWriteAdapter()->select()
            ->from($this->_sectionProductTable, ['product_id', 'position'])
            ->where('section_id = :section_id');
        $bind = ['section_id' => (int) $section->getId()];

        return $this->_getWriteAdapter()->fetchPairs($select, $bind);
    }

    /**
     * Persist posted section-product relations after section save.
     *
     * @param Mage_Core_Model_Abstract|LCB_ProductSections_Model_Section $object
     * @return LCB_ProductSections_Model_Resource_Section
     */
    protected function _afterSave(Mage_Core_Model_Abstract $object)
    {
        $this->_saveSectionProducts($object);

        return parent::_afterSave($object);
    }

    /**
     * Synchronize product assignments and positions for a section.
     *
     * @param LCB_ProductSections_Model_Section $section
     * @return void
     */
    protected function _saveSectionProducts(LCB_ProductSections_Model_Section $section)
    {
        $postedProducts = $section->getPostedProducts();
        if ($postedProducts === null) {
            return;
        }

        $adapter = $this->_getWriteAdapter();

        $oldProducts = array();
        foreach ((array) $this->getProductsPosition($section) as $productId => $position) {
            $oldProducts[(int) $productId] = (int) $position;
        }

        $newProducts = array();
        foreach ((array) $postedProducts as $productId => $position) {
            $newProducts[(int) $productId] = (int) $position;
        }

        $deleteProductIds = array_diff(array_keys($oldProducts), array_keys($newProducts));
        if (!empty($deleteProductIds)) {
            $adapter->delete(
                $this->_sectionProductTable,
                array(
                    'section_id = ?' => (int) $section->getId(),
                    'product_id IN (?)' => $deleteProductIds,
                )
            );
        }

        $insertProductIds = array_diff(array_keys($newProducts), array_keys($oldProducts));
        if (!empty($insertProductIds)) {
            $insertData = array();
            foreach ($insertProductIds as $productId) {
                $insertData[] = array(
                    'section_id' => (int) $section->getId(),
                    'product_id' => (int) $productId,
                    'position' => (int) $newProducts[$productId],
                );
            }
            $adapter->insertMultiple($this->_sectionProductTable, $insertData);
        }

        $updateProductIds = array_intersect(array_keys($oldProducts), array_keys($newProducts));
        foreach ($updateProductIds as $productId) {
            if ($oldProducts[$productId] !== $newProducts[$productId]) {
                $adapter->update(
                    $this->_sectionProductTable,
                    array('position' => (int) $newProducts[$productId]),
                    array(
                        'section_id = ?' => (int) $section->getId(),
                        'product_id = ?' => (int) $productId,
                    )
                );
            }
        }
    }
}
