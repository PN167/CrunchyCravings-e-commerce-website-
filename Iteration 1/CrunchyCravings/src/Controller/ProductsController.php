<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Products->find();
        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $product = $this->Products->get($id, contain: ['ProductLabelAssociations']);
        $this->set(compact('product'));

    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $product = $this->Products->newEmptyEntity();
        $productLabels = $this->Products->ProductLabels->find('list')->toArray();
        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $imageFile = $data['image_url'];

            // Temporarily remove the file from $data
            unset($data['image_url']);
            $product = $this->Products->patchEntity($product, $data);

            if ($this->Products->save($product)) {
                $productId = $product->id;

                // Check if file was uploaded
                if (
                    $imageFile &&
                    $imageFile->getError() === UPLOAD_ERR_OK
                ) {
                    $uploadDir = WWW_ROOT . 'img' . DS . 'Products' . DS;

                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $originalFilename = $imageFile->getClientFilename();
                    $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                    $newFileName = $productId . '.' . $extension;
                    $destination = $uploadDir . $newFileName;

                    // Move the uploaded file
                    $imageFile->moveTo($destination);

                    // Save the relative path to DB
                    $product->image_url = 'img/Products/' . $newFileName;
                    $this->Products->save($product);
                }

                $this->Flash->success(__('The product has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }

        $this->set(compact('product', 'productLabels'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $product = $this->Products->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $this->set(compact('product'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    public function initialize(): void
    {
        parent::initialize();
        // Allow unauthenticated users to access the 'display' action
        $this->Authentication->allowUnauthenticated(['displayProducts','view']);
        $this->viewBuilder()->setLayout('admin');
    }

    public function displayProducts() {
        $this->viewBuilder()->setLayout('default');
        $query = $this->Products->find();

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Products.name LIKE' => '%' . $search . '%',
                    'Products.description LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $products = $this->paginate($query);

        $this->set(compact('products'));
    }
}
