<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Orders Controller
 *
 * @property \App\Model\Table\OrdersTable $Orders
 */
class OrdersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Orders->find();
        $orders = $this->paginate($query);

        $this->set(compact('orders'));
    }

    /**
     * View method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $order = $this->Orders->get($id, contain: ['OrderItems']);
        $this->set(compact('order'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        // Initialize Authentication if needed
        if (!$this->request->getSession()->started()) {
            $this->request->getSession()->start();
        }

        $sessionId = $this->request->getSession()->id();

        // Use TableRegistry to get Carts table
        $CartsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Carts');
        $cart = $CartsTable->find()
            ->where(['session_id' => $sessionId])
            ->first();

        $cartItems = [];
        $subtotal = 0;

        if ($cart) {
            // Get cart items with product details
            $CartItemsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('CartItems');
            $cartItems = $CartItemsTable->find()
                ->where(['cart_id' => $cart->id])
                ->contain(['Products'])
                ->all();

            // Calculate subtotal
            foreach ($cartItems as $item) {
                $subtotal += $item->quantity * $item->product->price;
            }
        }

        $order = $this->Orders->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Set total amount from cart
            $data['total_amount'] = $subtotal;

            $order = $this->Orders->patchEntity($order, $data);

            if ($this->Orders->save($order)) {
                // Save order items from cart items
                if ($cart && count($cartItems) > 0) {
                    $OrderItemsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('OrderItems');
                    $ProductsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Products');

                    foreach ($cartItems as $item) {
                        $orderItem = $OrderItemsTable->newEmptyEntity();
                        $orderItem->order_id = $order->id;
                        $orderItem->product_id = $item->product_id;
                        $orderItem->product_name = $item->product->name;
                        $orderItem->price = $item->product->price;
                        $orderItem->quantity = $item->quantity;
                        $orderItem->subtotal = $item->product->price * $item->quantity;

                        $OrderItemsTable->save($orderItem);

                        // Update product stock quantity if available
                        if ($item->product->stock_quantity >= $item->quantity) {
                            $product = $ProductsTable->get($item->product_id);
                            $product->stock_quantity -= $item->quantity;
                            $ProductsTable->save($product);
                        }
                    }

                    // Clear the cart after successful order
                    $CartsTable->delete($cart);
                }

                $this->Flash->success(__('Your order has been placed successfully.'));
                return $this->redirect(['controller' => 'Pages', 'action' => 'index']);
            }
            $this->Flash->error(__('The order could not be processed. Please, try again.'));
        }

        $this->set(compact('order', 'cartItems', 'subtotal'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $order = $this->Orders->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $order = $this->Orders->patchEntity($order, $this->request->getData());
            if ($this->Orders->save($order)) {
                $this->Flash->success(__('The order has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
        }
        $this->set(compact('order'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $order = $this->Orders->get($id);
        if ($this->Orders->delete($order)) {
            $this->Flash->success(__('The order has been deleted.'));
        } else {
            $this->Flash->error(__('The order could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
