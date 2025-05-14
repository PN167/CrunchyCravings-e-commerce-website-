<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = $this->ContentBlock->text('website-title'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon', '/img/favicon.ico') ?>

    <?= $this->Html->script('scripts'); ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->Html->css('styles') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
<nav class="navbar navbar-expand-lg nav-custom-bg py-1">
    <div class="container">
        <?= $this->Html->link(
            '<span class="fw-bolder text-danger-emphasis fs-2">Crunchy</span><span class="fw-bolder text-black fs-2">Cravings</span>',
            url: ['controller' => 'Pages', 'action' => 'index'],
            options: [
                'escape' => false,
                'class' => 'navbar-brand',
            ],
        ); ?>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-3 mb-lg-0 fw-bolder" style="font-size: medium; padding-top: 10px;">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page"
                       href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'displayProducts']) ?>">
                        <i class="fa-solid fa-cookie-bite"></i> Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" aria-current="page"
                       href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'aboutUs']) ?>">
                        <i class="fa-solid fa-circle-info"></i> About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" aria-current="page"
                       href="<?= $this->Url->build(['controller' => 'Contactus', 'action' => 'add']) ?>">
                        <i class="fa-solid fa-envelope"></i> Contact Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" aria-current="page"
                       href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'faq']) ?>">
                        <i class="fa-solid fa-circle-question"></i> FAQs
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-shopping-cart"></i>
                        <span class="badge bg-danger rounded-pill cart-count">0</span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end p-3 fs-5"
                         style="min-width: 300px; max-height: 400px; overflow-y: auto;">
                        <div class="cart-items">
                            <!-- Cart items will be loaded dynamically -->
                            <div class="empty-cart-message">Your cart is empty</div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Subtotal:</span>
                            <span class="cart-subtotal">$0.00</span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= $this->Url->build(['controller' => 'Orders', 'action' => 'add']) ?>"
                               class="btn btn-sm btn-success fs-5">
                                Checkout
                            </a>
                        </div>
                    </div>
                </li>

                <?php if ($this->Identity->isLoggedIn()) : ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-circle-user"></i> Profile
                    </a>

                    <ul class="dropdown-menu" style="min-width: 150px">

                        <li class="nav-item" style="font-size:small; padding-left: 5px">
                                <?= $this->Html->link(
                                    '<i class="fa-solid fa-table-columns"></i> Dashboard',
                                    ['controller' => 'Dashboard', 'action' => 'index'],
                                    ['class' => 'nav-link', 'escape' => false],
                                );?>
                        </li>
                        <br>
                        <li class="nav-item" style="font-size:small; padding-left: 5px">
                            <?= $this->Html->link(
                                '<i class="fa-solid fa-right-from-bracket"></i> Logout
                                    ', ['controller' => 'Auth', 'action' => 'logout'],
                                    ['class' => 'nav-link','escape' => false]);
                            ?>
                        </li>

                <?php else : ?>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page"
                           href="<?= $this->Url->build(['controller' => 'Auth', 'action' => 'Login']) ?>">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </li>
                <?php endif ?>
                    </ul>
                </li>

            </ul>
        </div>

    </div>
</nav>

<main class="main">
    <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
    </div>
</main>

<footer class="footer">
    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-lg-4">
                <p><i class="fa-solid fa-location-dot me-2"></i> <?= $this->ContentBlock->text('address'); ?></p>
                <p><i class="fa-solid fa-phone me-2"></i> <?= $this->ContentBlock->text('contact-phone'); ?></p>
                <p><i class="fa-solid fa-envelope me-2"></i> <?= $this->ContentBlock->text('contact-email'); ?></p>
                <p>
                    <i class="fa-solid fa-clock me-2"></i>
                    Mon–Fri: 9:00 AM – 5:00 PM
                    Sat: 10:00 AM – 4:00 PM
                </p>
            </div>
            <div class="col-lg-4 text-center">
                <h3>CrunchyCravings</h3>
                <p><?= $this->ContentBlock->text('footer-message'); ?></p>
            </div>
            <div class="col-lg-4 text-md-end">
                <div class="fs-3">
                    <a href="<?= $this->ContentBlock->text('social-instagram'); ?>" class="social-icon me-2" title="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="<?= $this->ContentBlock->text('social-facebook'); ?>" class="social-icon me-2" title="Facebook">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="https://whatsapp.com" class="social-icon me-2" title="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
                <div class="mt-1">
                    <span> <?= $this->ContentBlock->text('footer-copyright'); ?></span>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to load cart contents
        function loadCart() {
            fetch('<?= $this->Url->build(['controller' => 'Carts', 'action' => 'getCartData']) ?>')
                .then(response => response.json())
                .then(data => {
                    // The API returns data inside a cartData object
                    updateCartDropdown(data.cartData);
                })
                .catch(error => console.error('Error loading cart:', error));
        }

        // Function to update cart dropdown
        function updateCartDropdown(cartData) {
            const cartItemsContainer = document.querySelector('.cart-items');
            const cartCountBadge = document.querySelector('.cart-count');
            const cartSubtotal = document.querySelector('.cart-subtotal');
            const emptyCartMessage = document.createElement('div');
            emptyCartMessage.className = 'empty-cart-message';
            emptyCartMessage.textContent = 'Your cart is empty';

            // Update cart count
            cartCountBadge.textContent = cartData.itemCount || 0;

            // Update cart subtotal
            cartSubtotal.textContent = '$' + (cartData.subtotal || 0).toFixed(2);

            // Clear current items
            cartItemsContainer.innerHTML = '';

            // Check if cart is empty
            if (!cartData.items || cartData.items.length === 0) {
                cartItemsContainer.appendChild(emptyCartMessage);
                return;
            }

            // Add items to dropdown
            cartData.items.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.className = 'cart-item d-flex align-items-center py-2';
                itemElement.innerHTML = `
                <div class="me-2" style="width: 40px; height: 40px;">
                    <img src="${item.image_url ? '<?= $this->Url->build('/') ?>' + item.image_url : '<?= $this->Url->build('/img/no-image.jpg') ?>'}" alt="${item.name}" class="img-fluid rounded">
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">${item.name}</span>
                        <span>$${(item.price * item.quantity).toFixed(2)}</span>
                    </div>
                    <div class="d-flex align-items-center mt-1">
                        <button class="btn btn-sm btn-outline-secondary decrease-quantity fs-5" data-id="${item.id}">-</button>
                        <span class="mx-2 item-quantity-${item.id} me-3 ms-3">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary increase-quantity fs-5" data-id="${item.id}">+</button>
                        <button class="btn btn-sm btn-outline-secondary text-danger ms-auto remove-item" data-id="${item.id}">
                            <i class="fa-solid fa-trash-can fs-5"></i>
                        </button>
                    </div>
                </div>
            `;
                cartItemsContainer.appendChild(itemElement);

                // Add divider after each item except the last
                if (cartData.items.indexOf(item) < cartData.items.length - 1) {
                    const divider = document.createElement('div');
                    divider.className = 'dropdown-divider';
                    cartItemsContainer.appendChild(divider);
                }
            });

            // Add event listeners to cart item buttons
            setupCartItemEventListeners();
        }

        // Function to setup event listeners for cart item buttons
        function setupCartItemEventListeners() {
            // Increase quantity
            document.querySelectorAll('.increase-quantity').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const itemId = this.dataset.id;
                    updateCartItemQuantity(itemId, 1, this);
                });
            });

            // Decrease quantity
            document.querySelectorAll('.decrease-quantity').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const itemId = this.dataset.id;
                    updateCartItemQuantity(itemId, -1, this);
                });
            });

            // Remove item
            document.querySelectorAll('.remove-item').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    removeCartItem(this.dataset.id);
                });
            });
        }

        // Function to update cart item quantity
        function updateCartItemQuantity(itemId, change, buttonElement) {
            // Disable button to prevent multiple clicks
            if (buttonElement) {
                buttonElement.disabled = true;
            }

            // Get the current quantity element
            const quantityElement = document.querySelector(`.item-quantity-${itemId}`);
            if (!quantityElement) {
                if (buttonElement) buttonElement.disabled = false;
                return;
            }

            const currentQuantity = parseInt(quantityElement.textContent);
            const newQuantity = currentQuantity + change;

            fetch('<?= $this->Url->build(['controller' => 'Carts', 'action' => 'updateItemQuantity']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                body: JSON.stringify({
                    item_id: itemId,
                    change: change
                })
            })
                .then(response => response.json())
                .then(data => {
                    // Re-enable button
                    if (buttonElement) {
                        buttonElement.disabled = false;
                    }

                    if (data.success) {
                        // Update the quantity display
                        quantityElement.textContent = newQuantity;

                        // Update subtotal
                        if (data.newSubtotal !== undefined) {
                            const subtotalElement = document.querySelector('.cart-subtotal');
                            if (subtotalElement) {
                                subtotalElement.textContent = '$' + data.newSubtotal.toFixed(2);
                            }
                        }

                        // Update cart count
                        if (data.newCount !== undefined) {
                            const countElement = document.querySelector('.cart-count');
                            if (countElement) {
                                countElement.textContent = data.newCount;
                            }
                        }
                    } else if (data.message) {
                        // Display error message in a toast or alert
                        const toast = document.createElement('div');
                        toast.className = 'alert alert-warning alert-dismissible fade show position-fixed';
                        toast.style.top = '20px';
                        toast.style.right = '20px';
                        toast.style.zIndex = '9999';
                        toast.innerHTML = `
                <strong>Stock Warning</strong>: ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
                        document.body.appendChild(toast);

                        // Auto-dismiss after 3 seconds
                        setTimeout(() => {
                            const bsAlert = new bootstrap.Alert(toast);
                            bsAlert.close();
                        }, 3000);

                        // Reload cart to ensure UI is in sync
                        loadCart();
                    }
                })
                .catch(error => {
                    console.error('Error updating cart:', error);
                    // Re-enable button
                    if (buttonElement) {
                        buttonElement.disabled = false;
                    }
                    // Reload cart to ensure UI is in sync
                    loadCart();
                });
        }

// Function to remove cart item
        function removeCartItem(itemId) {
            // Find the cart item using a more reliable method
            const removeButton = document.querySelector(`.remove-item[data-id="${itemId}"]`);
            const cartItem = removeButton ? removeButton.closest('.cart-item') : null;

            if (cartItem) {
                // Pre-emptively remove the item from UI for better responsiveness
                const nextDivider = cartItem.nextElementSibling;
                if (nextDivider && nextDivider.classList.contains('dropdown-divider')) {
                    nextDivider.remove();
                }
                cartItem.remove();
            }

            fetch('<?= $this->Url->build(['controller' => 'Carts', 'action' => 'removeItem']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                body: JSON.stringify({
                    item_id: itemId
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart count
                        if (data.newCount !== undefined) {
                            const countElement = document.querySelector('.cart-count');
                            if (countElement) {
                                countElement.textContent = data.newCount;
                            }
                        }

                        // Update subtotal
                        if (data.newSubtotal !== undefined) {
                            const subtotalElement = document.querySelector('.cart-subtotal');
                            if (subtotalElement) {
                                subtotalElement.textContent = '$' + data.newSubtotal.toFixed(2);
                            }
                        }

                        // Show empty cart message if needed
                        if (data.newCount === 0) {
                            const cartItemsContainer = document.querySelector('.cart-items');
                            if (cartItemsContainer && cartItemsContainer.children.length === 0) {
                                const emptyCartMessage = document.createElement('div');
                                emptyCartMessage.className = 'empty-cart-message';
                                emptyCartMessage.textContent = 'Your cart is empty';
                                cartItemsContainer.appendChild(emptyCartMessage);
                            }
                        }
                    } else {
                        // If there was an error, reload the entire cart
                        loadCart();
                    }
                })
                .catch(error => {
                    console.error('Error removing item:', error);
                    loadCart();
                });
        }

        // Load cart on page load
        loadCart();

        // Prevent dropdown from closing when clicking inside
        document.querySelector('.dropdown-menu').addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
</script>
</html>
