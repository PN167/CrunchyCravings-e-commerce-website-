<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Carts Controller
 *
 * @property \App\Model\Table\CartsTable $Carts
 */
class CartsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Carts->find();
        $carts = $this->paginate($query);

        $this->set(compact('carts'));
    }

    /**
     * View method
     *
     * @param string|null $id Cart id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $cart = $this->Carts->get($id, contain: ['CartItems']);
        $this->set(compact('cart'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        // Start session if not already started
        if (!$this->request->getSession()->started()) {
            $this->request->getSession()->start();
        }

        $sessionId = $this->request->getSession()->id();

        // Check if a cart with this session ID already exists
        $existingCart = $this->Carts->find()
            ->where(['session_id' => $sessionId])
            ->first();
        // No existing cart, proceed with creation
        $cart = $this->Carts->newEmptyEntity();

        if ($this->request->is('post')) {
            // Get the data from the form
            $data = $this->request->getData();

            // Add the session ID to the data
            $data['session_id'] = $sessionId;

            // Patch and save with the complete data
            $cart = $this->Carts->patchEntity($cart, $data);

            if ($this->Carts->save($cart)) {
                // Store the cart ID in the session for easy access
                $this->request->getSession()->write('Cart.id', $cart->id);

                $this->Flash->success(__('The cart has been created.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cart could not be created. Please, try again.'));
        } else {
            // For GET requests, pre-fill the session ID
            $cart->session_id = $sessionId;
        }

        $this->set(compact('cart'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Cart id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $cart = $this->Carts->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cart = $this->Carts->patchEntity($cart, $this->request->getData());
            if ($this->Carts->save($cart)) {
                $this->Flash->success(__('The cart has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cart could not be saved. Please, try again.'));
        }
        $this->set(compact('cart'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cart id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cart = $this->Carts->get($id);
        if ($this->Carts->delete($cart)) {
            $this->Flash->success(__('The cart has been deleted.'));
        } else {
            $this->Flash->error(__('The cart could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
