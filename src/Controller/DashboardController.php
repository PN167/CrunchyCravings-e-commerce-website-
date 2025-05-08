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
        // Get count of unread contact messages
        $contactusTable = $this->fetchTable('Contactus');
        $unreadCount = $contactusTable->find()
            ->where(['is_read' => false])
            ->count();

        // Get count of products with low stock
        $productsTable = $this->fetchTable('Products');
        $lowStockCount = $productsTable->find()
            ->where(['stock_quantity <' => 10, 'stock_quantity IS NOT' => null])
            ->count();

        $this->set(compact('unreadCount', 'lowStockCount'));
    }
}
