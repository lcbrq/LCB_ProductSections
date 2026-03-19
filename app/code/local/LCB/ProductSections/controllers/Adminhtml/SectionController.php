<?php

class LCB_ProductSections_Adminhtml_SectionController extends Mage_Adminhtml_Controller_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('cms/lcb_product_sections');
        $this->_addContent($this->getLayout()->createBlock('lcb_product_sections/adminhtml_section'));
        $this->_title($this->__('CMS'))->_title($this->__('Sekcje produktów'));
        $this->renderLayout();
    }

    public function newAction()
    {
        $this->_forward('edit');
    }

    public function editAction()
    {
        $id    = (int)$this->getRequest()->getParam('id');
        $section = Mage::getModel('lcb_product_sections/section');

        if ($id) {
            $section->load($id);
            if (!$section->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }
        }

        $formData = Mage::getSingleton('adminhtml/session')->getFormData(true);
        if (!empty($formData)) {
            $section->addData($formData);
        }

        Mage::register('current_section', $section);

        $this->loadLayout();

        $this->_addContent(
            $this->getLayout()->createBlock("lcb_product_sections/adminhtml_section_edit")
        )
                ->_addLeft(
                    $this->getLayout()->createBlock("lcb_product_sections/adminhtml_section_edit_tabs")
                );

        $this->_setActiveMenu('cms/lcb_product_sections');
        $this->_title($this->__('CMS'))->_title($this->__('Sekcje produktów'));
        $this->_title($section->getId() ? $section->getName() : $this->__('Nowa sekcja'));

        $this->renderLayout();
    }

    public function saveAction()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->_redirect('*/*/index');
        }

        $id   = (int)$this->getRequest()->getParam('id', $this->getRequest()->getPost('id'));
        $data = (array)$this->getRequest()->getParams();

        $section = Mage::getModel('lcb_product_sections/section');

        if ($id) {
            $section->load($id);
            if (!$section->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }
        }

        try {
            $section->addData($data);

            $hasProductsData = array_key_exists('section_products', $data);

            if (!$section->getProductsReadonly() && $hasProductsData) {
                $products = array();

                if (is_string($data['section_products']) && $data['section_products'] !== '') {
                    $products = Mage::helper('adminhtml/js')->decodeGridSerializedInput($data['section_products']);
                } elseif (is_array($data['section_products'])) {
                    $products = $data['section_products'];
                }

                $positions = [];
                foreach ($products as $id => $data) {
                    $positions[$id] = $data['position'];
                }

                $section->setPostedProducts($positions);
            }

            $section->save();

            Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Zapisano sekcję.'));
            Mage::getSingleton('adminhtml/session')->setFormData(false);

            if ($this->getRequest()->getParam('back')) {
                return $this->_redirect('*/*/edit', array('id' => $section->getId()));
            }
            return $this->_redirect('*/*/index');
        } catch (Exception $e) {
            Mage::getSingleton('adminhtml/session')->addError($e->getMessage());
            Mage::getSingleton('adminhtml/session')->setFormData($data);
            return $this->_redirect('*/*/edit', array('id' => $id));
        }
    }

    public function deleteAction()
    {
        $id = (int)$this->getRequest()->getParam('id');
        if (!$id) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Brak ID sekcji.'));
            return $this->_redirect('*/*/index');
        }

        try {
            $section = Mage::getModel('lcb_product_sections/section')->load($id);
            if (!$section->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }

            $section->delete();
            Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Usunięto sekcję.'));
            return $this->_redirect('*/*/index');
        } catch (Exception $e) {
            Mage::getSingleton('adminhtml/session')->addError($e->getMessage());
            return $this->_redirect('*/*/edit', array('id' => $id));
        }
    }

    public function productsTabAction()
    {
        $id = (int)$this->getRequest()->getParam('id');
        $section = Mage::getModel('lcb_product_sections/section')->load($id);
        if ($section->getId()) {
            Mage::register('current_section', $section);
        }

        $this->loadLayout();
        $this->getLayout()->getBlock('lcb_product_sections.tab.products')->setProductsRelated($this->getRequest()->getPost('products_active', null));
        $this->renderLayout();
    }

    public function productsGridAction()
    {
        $id = (int)$this->getRequest()->getParam('id');
        $section = Mage::getModel('lcb_product_sections/section')->load($id);
        if ($section->getId()) {
            Mage::register('current_section', $section);
        }

        $this->loadLayout();
        $this->getLayout()->getBlock('lcb_product_sections.tab.products')->setProductsRelated($this->getRequest()->getPost('products_active', null));
        $this->renderLayout();
    }

    public function productsMassAction()
    {
        $sectionId  = (int)$this->getRequest()->getParam('id');
        $action     = (string)$this->getRequest()->getParam('massaction');
        $productIds = (array)$this->getRequest()->getParam('product', array());

        if (!$sectionId) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Brak ID sekcji.'));
            return $this->_redirect('*/*/index');
        }

        if (empty($productIds)) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Wybierz produkty.'));
            return $this->_redirect('*/*/addProducts', array('id' => $sectionId));
        }

        $section = Mage::getModel('lcb_product_sections/section')->load($sectionId);

        if (!$section->getId()) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
            return $this->_redirect('*/*/index');
        }

        $write = Mage::getSingleton('core/resource')->getConnection('core_write');
        $table = Mage::getSingleton('core/resource')->getTableName('lcb_product_sections/section_product');

        try {
            if ($action === 'add') {
                foreach ($productIds as $pid) {
                    $pid = (int)$pid;

                    $exists = (int)$write->fetchOne(
                        "SELECT COUNT(*) FROM {$table} WHERE section_id = ? AND product_id = ?",
                        array($sectionId, $pid)
                    );

                    if (!$exists) {
                        $write->insert($table, array(
                            'section_id' => $sectionId,
                            'product_id' => $pid,
                            'position'   => 0,
                        ));
                    }
                }
            } else {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Nieznana operacja.'));
            }
        } catch (Exception $e) {
            Mage::getSingleton('adminhtml/session')->addError($e->getMessage());
        }

        Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Dodano produkty do sekcji.'));
        return $this->_redirect('*/*/assignedProducts', array('id' => $sectionId));
    }


    public function assignedMassRemoveAction()
    {
        $sectionId  = (int)$this->getRequest()->getParam('id');
        $productIds = (array)$this->getRequest()->getParam('product', array());

        if (!$sectionId) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Brak ID sekcji.'));
            return $this->_redirect('*/*/index');
        }

        if (empty($productIds)) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Wybierz produkty do usunięcia.'));
            return $this->_redirect('*/*/assignedProducts', array('id' => $sectionId));
        }

        $write = Mage::getSingleton('core/resource')->getConnection('core_write');
        $table = Mage::getSingleton('core/resource')->getTableName('lcb_product_sections/section_product');

        try {
            $write->delete($table, array(
                'section_id = ?'      => $sectionId,
                'product_id IN (?)'   => array_map('intval', $productIds),
            ));

            Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Usunięto produkty z sekcji.'));
        } catch (Exception $e) {
            Mage::getSingleton('adminhtml/session')->addError($e->getMessage());
        }

        return $this->_redirect('*/*/assignedProducts', array('id' => $sectionId));
    }

    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('cms/lcb_product_sections');
    }
}
