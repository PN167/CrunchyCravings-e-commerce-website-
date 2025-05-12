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

        // Search functionality
        $search = $this->request->getQuery('search');
        if ($search) {
            $query->where([
                'OR' => [
                    'name LIKE' => '%' . $search . '%',
                    'email LIKE' => '%' . $search . '%',
                    'message LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        // Filter by read status
        $readStatus = $this->request->getQuery('read_status');
        if ($readStatus !== null && $readStatus !== '') {
            $query->where(['is_read' => (bool)$readStatus]);
        }

        // Filter by contact reason
        $contactReason = $this->request->getQuery('contact_reason');
        if ($contactReason) {
            $query->where(['contact_reason' => $contactReason]);
        }

        // Get a list of all unique contact reasons for the filter dropdown
        $contactReasons = $this->Contactus->find()
            ->select(['contact_reason'])
            ->distinct('contact_reason')
            ->all()
            ->extract('contact_reason')
            ->toArray();

        $contactus = $this->paginate($query);

        $this->set(compact('contactus', 'contactReasons'));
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
                    return $this->redirect(['controller'=>'Pages','action' => 'index']);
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

        // Mark as read when opening the edit page
        if (!$contactus->is_read) {
            $contactus->is_read = true;
            $this->Contactus->save($contactus);
        }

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
