<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CartItems Controller
 *
 * @property \App\Model\Table\CartItemsTable $CartItems
 */
class CartItemsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // Allow unauthenticated users to access the 'display' action
        $this->Authentication->allowUnauthenticated(['add']);}
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CartItems->find()
            ->contain(['Carts', 'Products']);
        $cartItems = $this->paginate($query);

        $this->set(compact('cartItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $cartItem = $this->CartItems->get($id, contain: ['Carts', 'Products']);
        $this->set(compact('cartItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->request->allowMethod(['post']);

        $productId = $this->request->getData('product_id');
        $quantity = (int)$this->request->getData('quantity');
        $maxQuantity = (int)$this->request->getData('max_quantity');

        // Get the product to check stock
        $product = $this->CartItems->Products->get($productId);

        // Ensure quantity is at least 1
        if ($quantity < 1) {
            $quantity = 1;
        }

        // Check if requested quantity exceeds stock
        if ($quantity > $product->stock_quantity) {
            $this->Flash->error(__('Sorry, only {0} items are available in stock.', $product->stock_quantity));
            return $this->redirect($this->referer());
        }

        // Start session if not already started
        if (!$this->request->getSession()->started()) {
            $this->request->getSession()->start();
        }

        $sessionId = $this->request->getSession()->id();

        // Find or create cart for this session
        $cart = $this->CartItems->Carts->find()
            ->where(['session_id' => $sessionId])
            ->first();

        if (!$cart) {
            // Create a new cart for this session
            $cart = $this->CartItems->Carts->newEntity([
                'session_id' => $sessionId
            ]);

            if (!$this->CartItems->Carts->save($cart)) {
                $this->Flash->error(__('Could not create cart. Please try again.'));
                return $this->redirect($this->referer());
            }

            // Store cart ID in session for future reference
            $this->request->getSession()->write('Cart.id', $cart->id);
        }

        // Check if the product is already in the cart
        $existingItem = $this->CartItems->find()
            ->where([
                'cart_id' => $cart->id,
                'product_id' => $productId
            ])
            ->first();

        if ($existingItem) {
            // Calculate new quantity
            $newQuantity = $existingItem->quantity + $quantity;

            // Check if new quantity exceeds stock
            if ($newQuantity > $product->stock_quantity) {
                $this->Flash->error(__('Sorry, adding {0} more would exceed the available stock. You already have {1} in your cart.', [$quantity, $existingItem->quantity]));
                return $this->redirect($this->referer());
            }

            // Update quantity if product already in cart
            $existingItem->quantity = $newQuantity;
            $result = $this->CartItems->save($existingItem);
        } else {
            // Add new item to cart
            $cartItem = $this->CartItems->newEntity([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
            $result = $this->CartItems->save($cartItem);
        }

        if ($result) {
            $this->Flash->success(__('Product added to cart.'));
        } else {
            $this->Flash->error(__('Could not add product to cart. Please try again.'));
        }

        // Redirect back to product listing
        return $this->redirect($this->referer());
    }

    /**
     * Edit method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $cartItem = $this->CartItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cartItem = $this->CartItems->patchEntity($cartItem, $this->request->getData());
            if ($this->CartItems->save($cartItem)) {
                $this->Flash->success(__('The cart item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cart item could not be saved. Please, try again.'));
        }
        $carts = $this->CartItems->Carts->find('list', limit: 200)->all();
        $products = $this->CartItems->Products->find('list', limit: 200)->all();
        $this->set(compact('cartItem', 'carts', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cartItem = $this->CartItems->get($id);
        if ($this->CartItems->delete($cartItem)) {
            $this->Flash->success(__('The cart item has been deleted.'));
        } else {
            $this->Flash->error(__('The cart item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
