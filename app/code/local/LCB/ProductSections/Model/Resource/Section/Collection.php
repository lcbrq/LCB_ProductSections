<?php

class LCB_ProductSections_Model_Resource_Section_Collection extends Mage_Core_Model_Resource_Db_Collection_Abstract
{
    protected function _construct()
    {
        $this->_init('lcb_product_sections/section');
    }
}
