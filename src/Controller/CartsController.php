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
    public function initialize(): void
    {
        parent::initialize();
        // Allow unauthenticated users to access the 'display' action
        $this->Authentication->allowUnauthenticated(['getCartData','removeItem','updateItemQuantity']);}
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
    /**
     * Get cart data for AJAX request
     *
     * @return \Cake\Http\Response
     */
    public function getCartData()
    {
        $this->request->allowMethod(['get']);

        // Start session if not already started
        if (!$this->request->getSession()->started()) {
            $this->request->getSession()->start();
        }

        $sessionId = $this->request->getSession()->id();

        // Find cart for this session
        $cart = $this->Carts->find()
            ->where(['session_id' => $sessionId])
            ->first();

        $cartData = [
            'items' => [],
            'itemCount' => 0,
            'subtotal' => 0
        ];

        if ($cart) {
            // Get cart items with associated products
            $cartItems = $this->Carts->CartItems->find()
                ->where(['cart_id' => $cart->id])
                ->contain(['Products'])
                ->all();

            $itemCount = 0;
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $itemCount += $item->quantity;
                $subtotal += $item->quantity * $item->product->price;

                $cartData['items'][] = [
                    'id' => $item->id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'image_url' => $item->product->image_url
                ];
            }

            $cartData['itemCount'] = $itemCount;
            $cartData['subtotal'] = $subtotal;
        }

        // Set response as JSON
        $this->viewBuilder()->setClassName('Json');
        $this->set(compact('cartData'));
        $this->viewBuilder()->setOption('serialize', ['cartData']);
    }

    /**
     * Update item quantity via AJAX
     *
     * @return \Cake\Http\Response
     */
    public function updateItemQuantity()
    {
        $this->request->allowMethod(['post']);

        // Return JSON response
        $this->viewBuilder()->setClassName('Json');

        $data = $this->request->getData();
        $itemId = $data['item_id'] ?? null;
        $change = $data['change'] ?? 0;

        if (!$itemId || !$change) {
            return $this->response->withStringBody(json_encode([
                'success' => false,
                'message' => 'Invalid request'
            ]));
        }

        try {
            $cartItem = $this->Carts->CartItems->get($itemId, ['contain' => ['Products']]);

            // Update quantity
            $newQuantity = $cartItem->quantity + $change;

            // Ensure quantity is at least 1
            if ($newQuantity < 1) {
                return $this->response->withStringBody(json_encode([
                    'success' => false,
                    'message' => 'Quantity cannot be less than 1'
                ]));
            }

            // Check if new quantity exceeds available stock
            if ($newQuantity > $cartItem->product->stock_quantity) {
                return $this->response->withStringBody(json_encode([
                    'success' => false,
                    'message' => 'Sorry, only ' . $cartItem->product->stock_quantity . ' items are available in stock.'
                ]));
            }

            $cartItem->quantity = $newQuantity;
            $this->Carts->CartItems->save($cartItem);

            // Calculate new subtotal and item count for the cart
            $cartId = $cartItem->cart_id;
            $cartItems = $this->Carts->CartItems->find()
                ->where(['cart_id' => $cartId])
                ->contain(['Products'])
                ->all();

            $newSubtotal = 0;
            $newCount = 0;

            foreach ($cartItems as $item) {
                $newSubtotal += $item->quantity * $item->product->price;
                $newCount += $item->quantity;
            }

            return $this->response->withStringBody(json_encode([
                'success' => true,
                'newQuantity' => $newQuantity,
                'newSubtotal' => $newSubtotal,
                'newCount' => $newCount
            ]));
        } catch (\Exception $e) {
            return $this->response->withStringBody(json_encode([
                'success' => false,
                'message' => 'Item not found'
            ]));
        }
    }
    /**
     * Remove item from cart via AJAX
     *
     * @return \Cake\Http\Response
     */
    public function removeItem()
    {
        $this->request->allowMethod(['post']);

        // Return JSON response
        $this->viewBuilder()->setClassName('Json');

        $data = $this->request->getData();
        $itemId = $data['item_id'] ?? null;

        if (!$itemId) {
            return $this->response->withStringBody(json_encode([
                'success' => false,
                'message' => 'Invalid request'
            ]));
        }

        try {
            $cartItem = $this->Carts->CartItems->get($itemId);
            $cartId = $cartItem->cart_id;

            $this->Carts->CartItems->delete($cartItem);

            // Calculate new subtotal and item count for the cart
            $cartItems = $this->Carts->CartItems->find()
                ->where(['cart_id' => $cartId])
                ->contain(['Products'])
                ->all();

            $newSubtotal = 0;
            $newCount = 0;

            foreach ($cartItems as $item) {
                $newSubtotal += $item->quantity * $item->product->price;
                $newCount += $item->quantity;
            }

            return $this->response->withStringBody(json_encode([
                'success' => true,
                'newSubtotal' => $newSubtotal,
                'newCount' => $newCount
            ]));
        } catch (\Exception $e) {
            return $this->response->withStringBody(json_encode([
                'success' => false,
                'message' => 'Item not found'
            ]));
        }
    }
}
