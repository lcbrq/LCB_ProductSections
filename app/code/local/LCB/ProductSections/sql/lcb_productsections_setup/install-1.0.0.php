<?php

$this->startSetup();

$conn = $this->getConnection();

$tblSection = $this->getTable('lcb_product_sections');
$tblLink    = $this->getTable('lcb_product_sections_product');

if (!$conn->isTableExists($tblSection)) {
    $table = $conn->newTable($tblSection)
        ->addColumn('section_id', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'identity' => true,
            'unsigned' => true,
            'nullable' => false,
            'primary'  => true,
        ), 'Section ID')
        ->addColumn('code', Varien_Db_Ddl_Table::TYPE_VARCHAR, 64, array(
            'nullable' => false,
        ), 'Section Code')
        ->addColumn('name', Varien_Db_Ddl_Table::TYPE_VARCHAR, 255, array(
            'nullable' => false,
        ), 'Section Name')
        ->addColumn('is_active', Varien_Db_Ddl_Table::TYPE_SMALLINT, null, array(
            'nullable' => false,
            'default'  => 1,
        ), 'Is Active')
        ->addColumn('sort_order', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'nullable' => false,
            'default'  => 0,
        ), 'Sort Order')
        ->addColumn('created_at', Varien_Db_Ddl_Table::TYPE_TIMESTAMP, null, array(
            'nullable' => false,
            'default'  => Varien_Db_Ddl_Table::TIMESTAMP_INIT,
        ), 'Created At')
        ->addColumn('updated_at', Varien_Db_Ddl_Table::TYPE_TIMESTAMP, null, array(
            'nullable' => false,
            'default'  => Varien_Db_Ddl_Table::TIMESTAMP_INIT_UPDATE,
        ), 'Updated At')
        ->addIndex(
            $this->getIdxName('lcb_product_sections', array('code'), Varien_Db_Adapter_Interface::INDEX_TYPE_UNIQUE),
            array('code'),
            array('type' => Varien_Db_Adapter_Interface::INDEX_TYPE_UNIQUE)
        );

    $conn->createTable($table);
}

if (!$conn->isTableExists($tblLink)) {
    $table = $conn->newTable($tblLink)
        ->addColumn('entity_id', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'identity' => true,
            'unsigned' => true,
            'nullable' => false,
            'primary'  => true,
        ), 'Entity ID')
        ->addColumn('section_id', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'unsigned' => true,
            'nullable' => false,
        ), 'Section ID')
        ->addColumn('product_id', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'unsigned' => true,
            'nullable' => false,
        ), 'Product ID')
        ->addColumn('position', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'nullable' => false,
            'default'  => 0,
        ), 'Position')
        ->addIndex(
            $this->getIdxName('lcb_product_sections_product', array('section_id', 'product_id'), Varien_Db_Adapter_Interface::INDEX_TYPE_UNIQUE),
            array('section_id', 'product_id'),
            array('type' => Varien_Db_Adapter_Interface::INDEX_TYPE_UNIQUE)
        )
        ->addIndex(
            $this->getIdxName('lcb_product_sections_product', array('product_id')),
            array('product_id')
        )
        ->addForeignKey(
            $this->getFkName('lcb_product_sections_product', 'section_id', 'lcb_product_sections', 'section_id'),
            'section_id',
            $tblSection,
            'section_id',
            Varien_Db_Ddl_Table::ACTION_CASCADE,
            Varien_Db_Ddl_Table::ACTION_CASCADE
        )
        ->addForeignKey(
            $this->getFkName('lcb_product_sections_product', 'product_id', 'catalog_product_entity', 'entity_id'),
            'product_id',
            $this->getTable('catalog/product'),
            'entity_id',
            Varien_Db_Ddl_Table::ACTION_CASCADE,
            Varien_Db_Ddl_Table::ACTION_CASCADE
        );

    $conn->createTable($table);
}

$this->endSetup();
