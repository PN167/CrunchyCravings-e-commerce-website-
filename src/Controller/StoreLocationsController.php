<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * StoreLocations Controller
 *
 * @property \App\Model\Table\StoreLocationsTable $StoreLocations
 */
class StoreLocationsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->StoreLocations->find();
        $storeLocations = $this->paginate($query);

        $this->set(compact('storeLocations'));
    }

    /**
     * View method
     *
     * @param string|null $id Store Location id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $storeLocation = $this->StoreLocations->get($id, contain: ['Orders']);
        $this->set(compact('storeLocation'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $storeLocation = $this->StoreLocations->newEmptyEntity();
        if ($this->request->is('post')) {
            $storeLocation = $this->StoreLocations->patchEntity($storeLocation, $this->request->getData());
            if ($this->StoreLocations->save($storeLocation)) {
                $this->Flash->success(__('The store location has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store location could not be saved. Please, try again.'));
        }
        $this->set(compact('storeLocation'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Store Location id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $storeLocation = $this->StoreLocations->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $storeLocation = $this->StoreLocations->patchEntity($storeLocation, $this->request->getData());
            if ($this->StoreLocations->save($storeLocation)) {
                $this->Flash->success(__('The store location has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The store location could not be saved. Please, try again.'));
        }
        $this->set(compact('storeLocation'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Store Location id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $storeLocation = $this->StoreLocations->get($id);
        if ($this->StoreLocations->delete($storeLocation)) {
            $this->Flash->success(__('The store location has been deleted.'));
        } else {
            $this->Flash->error(__('The store location could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
