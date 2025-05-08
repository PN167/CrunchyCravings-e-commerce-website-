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

//    /**
//     * View method
//     *
//     * @param string|null $id Product id.
//     * @return \Cake\Http\Response|null|void Renders view
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */

    public function view($id = null)
    {
        $product = $this->Products->get(
            $id,
            contain: ['ProductLabels', 'ProductLabelAssociations',
            ],
        );
        $this->set(compact('product'));
    }

//    /**
//     * Add method
//     *
//     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
//     */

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
    public function edit(?string $id = null)
{
    $product = $this->Products->get($id, contain: ['ProductLabels']);

    if ($this->request->is(['patch', 'post', 'put'])) {
        $data = $this->request->getData();

        $imageFile = $data['image_url'] ?? null;
        $recommendedImage = $data['recommended_product_image'] ?? null;

        unset($data['image_url'], $data['recommended_product_image']);

        $product = $this->Products->patchEntity($product, $data);

        if ($this->Products->save($product)) {
            if ($imageFile && $imageFile->getError() === UPLOAD_ERR_OK) {
                $uploadDir = WWW_ROOT . 'img' . DS . 'Products' . DS;
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $originalFilename = $imageFile->getClientFilename();
                $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                $newFileName = $product->id . '.' . $extension;
                $destination = $uploadDir . $newFileName;
                $imageFile->moveTo($destination);
                $product->image_url = 'img/Products/' . $newFileName;
                $this->Products->save($product);
            }

            if ($recommendedImage && $recommendedImage->getError() === UPLOAD_ERR_OK) {
                $uploadDir = WWW_ROOT . 'img' . DS . 'Recommended' . DS;
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $originalFilename = $recommendedImage->getClientFilename();
                $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                $newFileName = 'rec_' . $product->id . '.' . $extension;
                $destination = $uploadDir . $newFileName;
                $recommendedImage->moveTo($destination);
                $product->recommended_product_image = 'img/Recommended/' . $newFileName;
                $this->Products->save($product);
            }

            $this->Flash->success(__('The product has been saved.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->Flash->error(__('The product could not be saved. Please, try again.'));
    }

    $productLabels = $this->Products->ProductLabels->find('list', limit: 200)->toArray();
    $this->set(compact('product', 'productLabels'));
}
    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(?string $id = null)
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

    public function displayProducts()
    {
        $this->viewBuilder()->setLayout('default');

        // Base query with containment
        $query = $this->Products->find()->contain(['ProductLabels'])->distinct(['Products.id']);

        // Search filter
        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Products.name LIKE' => '%' . $search . '%',
                    'Products.description LIKE' => '%' . $search . '%',
                ],
            ]);
        }

        // Label filter - support multiple checkboxes
        $selectedLabels = $this->request->getQuery('labels');
        if (!empty($selectedLabels)) {
            if (!is_array($selectedLabels)) {
                $selectedLabels = [$selectedLabels];
            }

            // Match products with any of the selected labels
            $query->matching('ProductLabels', function ($q) use ($selectedLabels) {
                return $q->where(['ProductLabels.id IN' => $selectedLabels]);
            })->distinct(['Products.id']); // Ensures no duplicates
        }

        // Sort
        $sort = $this->request->getQuery('sort');
        $direction = $this->request->getQuery('direction');
        if ($sort && $direction) {
            $query->order(["Products.$sort" => $direction]);
        }

        // Get labels for checkboxes
        $labels = $this->Products->ProductLabels->find('list', limit: 200)->all();

        $products = $this->paginate($query, [
            'limit' => 8,
        ]);

        $this->set(compact('products', 'labels', 'selectedLabels'));
    }
}
