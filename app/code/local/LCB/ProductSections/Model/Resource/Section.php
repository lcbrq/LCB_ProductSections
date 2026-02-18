<?php

class LCB_ProductSections_Model_Resource_Section extends Mage_Core_Model_Resource_Db_Abstract
{
    protected function _construct()
    {
        $this->_init('lcb_productsections/section', 'section_id');
    }
}
