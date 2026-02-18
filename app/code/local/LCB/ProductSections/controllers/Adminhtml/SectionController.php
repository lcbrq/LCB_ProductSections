<?php

class LCB_ProductSections_Adminhtml_SectionController extends Mage_Adminhtml_Controller_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('cms/lcb_productsections');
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
        $model = Mage::getModel('lcb_productsections/section');

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }
        }

        $formData = Mage::getSingleton('adminhtml/session')->getFormData(true);
        if (!empty($formData)) {
            $model->addData($formData);
        }

        Mage::register('current_section', $model);

        $this->loadLayout();
        $this->_setActiveMenu('cms/lcb_productsections');
        $this->_title($this->__('CMS'))->_title($this->__('Sekcje produktów'));
        $this->_title($model->getId() ? $model->getName() : $this->__('Nowa sekcja'));

        $this->renderLayout();
    }

    public function saveAction()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->_redirect('*/*/index');
        }

        $id   = (int)$this->getRequest()->getParam('id', $this->getRequest()->getPost('id'));
        $data = (array)$this->getRequest()->getPost();

        $model = Mage::getModel('lcb_productsections/section');

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }
        }

        try {
            $model->addData(array(
                'name'       => trim((string)($data['name'] ?? '')),
                'code'       => trim((string)($data['code'] ?? '')),
                'is_active'  => (int)($data['is_active'] ?? 0),
                'sort_order' => (isset($data['sort_order']) && $data['sort_order'] !== '') ? (int)$data['sort_order'] : null,
            ));

            $model->save();

            Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Zapisano sekcję.'));
            Mage::getSingleton('adminhtml/session')->setFormData(false);

            if ($this->getRequest()->getParam('back')) {
                return $this->_redirect('*/*/edit', array('id' => $model->getId()));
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
            $model = Mage::getModel('lcb_productsections/section')->load($id);
            if (!$model->getId()) {
                Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
                return $this->_redirect('*/*/index');
            }

            $model->delete();
            Mage::getSingleton('adminhtml/session')->addSuccess($this->__('Usunięto sekcję.'));
            return $this->_redirect('*/*/index');
        } catch (Exception $e) {
            Mage::getSingleton('adminhtml/session')->addError($e->getMessage());
            return $this->_redirect('*/*/edit', array('id' => $id));
        }
    }

    public function productsGridAction()
    {
        $id = (int)$this->getRequest()->getParam('id');
        $section = Mage::getModel('lcb_productsections/section')->load($id);
        if ($section->getId()) {
            Mage::register('current_section', $section);
        }

        $this->loadLayout();
        $html = $this->getLayout()
            ->createBlock('lcb_productsections/adminhtml_section_products_grid')
            ->toHtml();
        $this->getResponse()->setBody($html);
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

        $section = Mage::getModel('lcb_productsections/section')->load($sectionId);

        if (!$section->getId()) {
            Mage::getSingleton('adminhtml/session')->addError($this->__('Sekcja nie istnieje.'));
            return $this->_redirect('*/*/index');
        }

        $write = Mage::getSingleton('core/resource')->getConnection('core_write');
        $table = Mage::getSingleton('core/resource')->getTableName('lcb_productsections/section_product');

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
        $table = Mage::getSingleton('core/resource')->getTableName('lcb_productsections/section_product');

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
    public function addProductsAction()
    {
        $sectionId = (int)$this->getRequest()->getParam('id');
        $section   = Mage::getModel('lcb_productsections/section')->load($sectionId);
        Mage::register('current_section', $section);

        $this->loadLayout();
        $this->renderLayout();
    }

    public function assignedProductsAction()
    {
        $sectionId = (int)$this->getRequest()->getParam('id');
        $section   = Mage::getModel('lcb_productsections/section')->load($sectionId);
        Mage::register('current_section', $section);

        $this->loadLayout();
        $this->renderLayout();
    }

    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('cms/lcb_productsections');
    }
}
