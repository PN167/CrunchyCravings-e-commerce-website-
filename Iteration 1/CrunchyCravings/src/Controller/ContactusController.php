<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Contactus Controller
 *
 * @property \App\Model\Table\ContactusTable $Contactus
 */
class ContactusController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Contactus->find();
        $contactus = $this->paginate($query);

        $this->set(compact('contactus'));
    }

    /**
     * View method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $contactus = $this->Contactus->get($id, contain: []);
        $this->set(compact('contactus'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function initialize(): void
    {
        parent::initialize();
        // Allow unauthenticated users to access the 'display' action
        $this->Authentication->allowUnauthenticated(['add']);
        $this->set('hideLogo', true);
        if ($this->request->getParam('action') !== 'add') {
            // Apply the 'admin' layout to all actions except 'add'
            $this->viewBuilder()->setLayout('admin');
        }
    }
    public function add()
    {
        $this->viewBuilder()->setLayout('default');
        $contactus = $this->Contactus->newEmptyEntity();

        if ($this->request->is('post')) {
            if ($this->Recaptcha->verify()) {
                $contactus = $this->Contactus->patchEntity($contactus, $this->request->getData());

                if ($this->Contactus->save($contactus)) {
                    $this->Flash->success(__('Your message has been successfully sent. We will contact you soon.'));
                    return $this->redirect(['action' => 'add']);
                } else {
                    $this->Flash->error(__('Unable to send your message. Please try again.'));
                }
            } else {
                $this->Flash->error(__('Please tick on "I\'m not a robot" box'));

            }
        }

        // Pass the contactus entity to the view
        $this->set(compact('contactus'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $contactus = $this->Contactus->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contactus = $this->Contactus->patchEntity($contactus, $this->request->getData());
            if ($this->Contactus->save($contactus)) {
                $this->Flash->success(__('The status has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The status could not be saved. Please, try again.'));
        }
        $this->set(compact('contactus'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contactus = $this->Contactus->get($id);
        if ($this->Contactus->delete($contactus)) {
            $this->Flash->success(__('The message has been deleted.'));
        } else {
            $this->Flash->error(__('The message could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
