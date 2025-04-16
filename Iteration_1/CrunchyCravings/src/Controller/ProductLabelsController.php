<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ProductLabels Controller
 *
 * @property \App\Model\Table\ProductLabelsTable $ProductLabels
 */
class ProductLabelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
//    public function index()
//    {
//        $query = $this->ProductLabels->find();
//        $productLabels = $this->paginate($query);
//
//        $this->set(compact('productLabels'));
//    }
//
//    /**
//     * View method
//     *
//     * @param string|null $id Product Label id.
//     * @return \Cake\Http\Response|null|void Renders view
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $productLabel = $this->ProductLabels->get($id, contain: []);
//        $this->set(compact('productLabel'));
//    }
//
//    /**
//     * Add method
//     *
//     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
//        $productLabel = $this->ProductLabels->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $productLabel = $this->ProductLabels->patchEntity($productLabel, $this->request->getData());
//            if ($this->ProductLabels->save($productLabel)) {
//                $this->Flash->success(__('The product label has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The product label could not be saved. Please, try again.'));
//        }
//        $this->set(compact('productLabel'));
//    }
//
//    /**
//     * Edit method
//     *
//     * @param string|null $id Product Label id.
//     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $productLabel = $this->ProductLabels->get($id, contain: []);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $productLabel = $this->ProductLabels->patchEntity($productLabel, $this->request->getData());
//            if ($this->ProductLabels->save($productLabel)) {
//                $this->Flash->success(__('The product label has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The product label could not be saved. Please, try again.'));
//        }
//        $this->set(compact('productLabel'));
//    }
//
//    /**
//     * Delete method
//     *
//     * @param string|null $id Product Label id.
//     * @return \Cake\Http\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $productLabel = $this->ProductLabels->get($id);
//        if ($this->ProductLabels->delete($productLabel)) {
//            $this->Flash->success(__('The product label has been deleted.'));
//        } else {
//            $this->Flash->error(__('The product label could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }
}
