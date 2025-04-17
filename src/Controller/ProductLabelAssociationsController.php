<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductLabelAssociations Controller
 *
 * @property \App\Model\Table\ProductLabelAssociationsTable $ProductLabelAssociations
 */
class ProductLabelAssociationsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
//    public function index()
//    {
//        $query = $this->ProductLabelAssociations->find()
//            ->contain(['Products', 'ProductLabels']);
//        $productLabelAssociations = $this->paginate($query);
//
//        $this->set(compact('productLabelAssociations'));
//    }
//
//    /**
//     * View method
//     *
//     * @param string|null $id Product Label Association id.
//     * @return \Cake\Http\Response|null|void Renders view
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $productLabelAssociation = $this->ProductLabelAssociations->get($id, contain: ['Products', 'ProductLabels']);
//        $this->set(compact('productLabelAssociation'));
//    }
//
//    /**
//     * Add method
//     *
//     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
//        $productLabelAssociation = $this->ProductLabelAssociations->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $productLabelAssociation = $this->ProductLabelAssociations->patchEntity($productLabelAssociation, $this->request->getData());
//            if ($this->ProductLabelAssociations->save($productLabelAssociation)) {
//                $this->Flash->success(__('The product label association has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The product label association could not be saved. Please, try again.'));
//        }
//        $products = $this->ProductLabelAssociations->Products->find('list', limit: 200)->all();
//        $productLabels = $this->ProductLabelAssociations->ProductLabels->find('list', limit: 200)->all();
//        $this->set(compact('productLabelAssociation', 'products', 'productLabels'));
//    }
//
//    /**
//     * Edit method
//     *
//     * @param string|null $id Product Label Association id.
//     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $productLabelAssociation = $this->ProductLabelAssociations->get($id, contain: []);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $productLabelAssociation = $this->ProductLabelAssociations->patchEntity($productLabelAssociation, $this->request->getData());
//            if ($this->ProductLabelAssociations->save($productLabelAssociation)) {
//                $this->Flash->success(__('The product label association has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The product label association could not be saved. Please, try again.'));
//        }
//        $products = $this->ProductLabelAssociations->Products->find('list', limit: 200)->all();
//        $productLabels = $this->ProductLabelAssociations->ProductLabels->find('list', limit: 200)->all();
//        $this->set(compact('productLabelAssociation', 'products', 'productLabels'));
//    }
//
//    /**
//     * Delete method
//     *
//     * @param string|null $id Product Label Association id.
//     * @return \Cake\Http\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $productLabelAssociation = $this->ProductLabelAssociations->get($id);
//        if ($this->ProductLabelAssociations->delete($productLabelAssociation)) {
//            $this->Flash->success(__('The product label association has been deleted.'));
//        } else {
//            $this->Flash->error(__('The product label association could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }
}
