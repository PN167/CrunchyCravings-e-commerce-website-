<?php
declare(strict_types=1);

namespace App\Controller;

class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        $this->viewBuilder()->setLayout('admin');
    }

    public function index()
    {
        $contactusTable = $this->fetchTable('Contactus');
        $unreadCount = $contactusTable->find()
            ->where(['is_read' => false])
            ->count();

        $this->set(compact('unreadCount'));
    }
}
