<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee POS System</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --surface-color: #1e293b;
            --surface-highlight: #334155;
            --primary-color: #eab308;
            --primary-hover: #ca8a04;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent-green: #10b981;
            --accent-red: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* Sidebar / User Info */
        .sidebar {
            width: 90px;
            background-color: var(--surface-color);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
        }
        
        .sidebar-logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 40px;
            text-align: center;
            line-height: 1.2;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-muted);
            cursor: pointer;
            padding: 10px 0;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            color: var(--primary-color);
        }

        .nav-item.active {
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
            background: rgba(234, 179, 8, 0.05);
        }

        .nav-icon {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .nav-text {
            font-size: 12px;
            font-weight: 600;
        }

        /* Views */
        .view-section {
            display: none;
            flex: 1;
            flex-direction: row;
            height: 100%;
        }

        .view-section.active {
            display: flex;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 24px;
            overflow-y: auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
        }

        .user-profile {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.05);
            padding: 8px 16px;
            border-radius: 30px;
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }

        .user-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 12px;
            border: 2px solid var(--primary-color);
        }

        .user-profile span {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Products Grid */
        .categories {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .category-btn {
            background: var(--surface-color);
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .category-btn.active, .category-btn:hover {
            background: var(--primary-color);
            color: var(--bg-color);
            border-color: var(--primary-color);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            background-color: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            border-color: var(--primary-color);
        }

        .product-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 18px;
        }

        /* Cart Area */
        .cart-panel {
            width: 380px;
            background-color: var(--surface-color);
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
        }

        .cart-header h2 {
            font-size: 22px;
            font-weight: 600;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface-highlight);
            padding: 12px;
            border-radius: 12px;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .item-info {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .item-price {
            color: var(--primary-color);
            font-size: 14px;
        }

        .item-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .qty-btn {
            background: var(--border-color);
            color: white;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: background 0.2s;
        }

        .qty-btn:hover {
            background: var(--primary-color);
            color: var(--bg-color);
        }

        .item-qty {
            font-weight: 600;
            width: 20px;
            text-align: center;
        }

        /* Cart Summary */
        .cart-summary {
            padding: 24px;
            border-top: 1px solid var(--border-color);
            background: var(--surface-color);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: var(--text-muted);
        }

        .summary-row.total {
            color: var(--text-main);
            font-size: 24px;
            font-weight: 700;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px dashed var(--border-color);
        }

        .checkout-btn {
            width: 100%;
            background-color: var(--primary-color);
            color: var(--bg-color);
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
            box-shadow: 0 4px 15px rgba(234, 179, 8, 0.3);
        }

        .checkout-btn:hover {
            background-color: var(--primary-hover);
        }

        .checkout-btn:disabled {
            background-color: var(--border-color);
            cursor: not-allowed;
            box-shadow: none;
        }

        .empty-cart {
            text-align: center;
            color: var(--text-muted);
            margin-top: 40px;
        }

        /* Tables for Catalog & History */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface-color);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .data-table th, .data-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background: rgba(255,255,255,0.02);
            color: var(--text-muted);
            font-weight: 600;
        }

        .data-table td {
            vertical-align: middle;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover {
            background: rgba(255,255,255,0.02);
        }

        .status-badge {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-green);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        /* Action Buttons */
        .action-btn {
            background: none; 
            border: none; 
            cursor: pointer; 
            padding: 8px 12px; 
            border-radius: 6px; 
            margin-right: 6px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-edit { background: rgba(234, 179, 8, 0.1); color: var(--primary-color); }
        .btn-delete { background: rgba(239, 68, 68, 0.1); color: var(--accent-red); }
        .btn-edit:hover { background: var(--primary-color); color: var(--bg-color); }
        .btn-delete:hover { background: var(--accent-red); color: white; }

        .btn-add {
            background: var(--primary-color);
            color: var(--bg-color);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-add:hover { background: var(--primary-hover); }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal-content {
            background: var(--surface-color);
            width: 400px;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transform: translateY(20px);
            transition: transform 0.3s;
            border: 1px solid var(--border-color);
        }

        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 { font-size: 20px; }

        .close-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 24px;
            cursor: pointer;
        }
        .close-btn:hover { color: var(--text-main); }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--text-muted); font-size: 14px;}
        .form-control {
            width: 100%;
            padding: 12px;
            background: var(--surface-highlight);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 8px;
            outline: none;
            font-family: 'Outfit', sans-serif;
        }
        .form-control:focus { border-color: var(--primary-color); }

        .btn-save {
            width: 100%;
            background: var(--primary-color);
            color: var(--bg-color);
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-save:hover { background: var(--primary-hover); }

        .btn-save:disabled {
            background: var(--border-color);
            cursor: not-allowed;
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-logo">☕<br>POS</div>
        <div class="nav-menu">
            <div class="nav-item active" onclick="switchTab('kasir', this)">
                <div class="nav-icon">🛒</div>
                <div class="nav-text">Kasir</div>
            </div>
            <div class="nav-item" onclick="switchTab('katalog', this)">
                <div class="nav-icon">📦</div>
                <div class="nav-text">Katalog</div>
            </div>
            <div class="nav-item" onclick="switchTab('riwayat', this)">
                <div class="nav-icon">📜</div>
                <div class="nav-text">Riwayat</div>
            </div>
        </div>
    </div>

    <!-- VIEW: KASIR -->
    <div id="view-kasir" class="view-section active">
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>Kopi POS</h1>
                    <p style="color: var(--text-muted); margin-top: 4px;">Select items to add to order</p>
                </div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($display_name); ?>&background=eab308&color=0f172a&bold=true" alt="Admin">
                    <span><?php echo htmlspecialchars($display_name); ?></span>
                    <a href="/pos-kopi/index.php/auth/logout" style="margin-left: 15px; color: var(--accent-red); text-decoration: none; font-weight: bold; font-size: 14px;">Logout</a>
                </div>
            </div>

            <div class="categories">
                <button class="category-btn active" onclick="filterCategory('All', this)">All</button>
                <button class="category-btn" onclick="filterCategory('Hot Coffee', this)">Hot Coffee</button>
                <button class="category-btn" onclick="filterCategory('Iced Coffee', this)">Iced Coffee</button>
                <button class="category-btn" onclick="filterCategory('Pastries', this)">Pastries</button>
            </div>

            <div class="product-grid" id="productGrid">
                <!-- Products injected by JS -->
                <div style="color: var(--text-muted);">Loading products...</div>
            </div>
        </div>

        <div class="cart-panel">
            <div class="cart-header">
                <h2>Current Order</h2>
            </div>
            
            <div class="cart-items" id="cartItems">
                <div class="empty-cart" id="emptyCartMsg">Cart is empty. Add some items!</div>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Tax (10%)</span>
                    <span id="tax">Rp 0</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="total" style="color: var(--primary-color);">Rp 0</span>
                </div>
                <button class="checkout-btn" id="btnCheckout" onclick="checkout()">Process Payment</button>
            </div>
        </div>
    </div>

    <!-- VIEW: KATALOG -->
    <div id="view-katalog" class="view-section" style="width: 100%;">
        <div class="main-content" style="width: 100%;">
            <div class="header">
                <div>
                    <h1>Katalog Produk</h1>
                    <p style="color: var(--text-muted); margin-top: 4px;">Manage your items</p>
                </div>
                <div>
                    <button class="btn-add" onclick="openProductModal()">+ Add Product</button>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="catalogTableBody">
                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- VIEW: RIWAYAT -->
    <div id="view-riwayat" class="view-section" style="width: 100%;">
        <div class="main-content" style="width: 100%;">
            <div class="header">
                <div>
                    <h1>Riwayat Transaksi</h1>
                    <p style="color: var(--text-muted); margin-top: 4px;">Recent orders</p>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date & Time</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Cashier</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="historyTableBody">
                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL: ADD/EDIT PRODUCT -->
    <div class="modal-overlay" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Product</h2>
                <button class="close-btn" onclick="closeProductModal()">&times;</button>
            </div>
            <input type="hidden" id="prodId">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" id="prodName" class="form-control" placeholder="e.g. Matcha Latte">
            </div>
            <div class="form-group">
                <label>Category</label>
                <select id="prodCategory" class="form-control">
                    <option value="Hot Coffee">Hot Coffee</option>
                    <option value="Iced Coffee">Iced Coffee</option>
                    <option value="Pastries">Pastries</option>
                </select>
            </div>
            <div class="form-group">
                <label>Price (Rp)</label>
                <input type="number" id="prodPrice" class="form-control" placeholder="e.g. 25000">
            </div>
            <div class="form-group">
                <label>Icon (Emoji)</label>
                <input type="text" id="prodIcon" class="form-control" placeholder="e.g. 🍵">
            </div>
            <button class="btn-save" id="btnSaveProduct" onclick="saveProduct()">Save Product</button>
        </div>
    </div>

    <script>
        // API Base URL
        const API_URL = '/pos-kopi/index.php/api/';

        let products = [];
        let cart = [];
        let transactions = [];
        let transactionCounter = 1001; // Base ID for new transactions if counting from frontend

        // Format currency
        const formatMoney = (amount) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
        };

        // Format Date
        const formatDate = (dateStr) => {
            return new Intl.DateTimeFormat('id-ID', { 
                dateStyle: 'medium', 
                timeStyle: 'short' 
            }).format(new Date(dateStr));
        };

        // Tab Switching Logic
        const switchTab = (tabId, element) => {
            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            element.classList.add('active');

            document.querySelectorAll('.view-section').forEach(el => el.classList.remove('active'));
            document.getElementById('view-' + tabId).classList.add('active');
            
            // Reload data appropriately
            if(tabId === 'katalog') loadProducts();
            if(tabId === 'riwayat') loadTransactions();
            if(tabId === 'kasir') loadProducts();
        };

        // --- FETCH DATA ---
        
        const loadProducts = async () => {
            try {
                const res = await fetch(API_URL + 'get_products');
                products = await res.json();
                renderProducts();
                renderCatalog();
            } catch (err) {
                console.error("Failed to load products", err);
            }
        };

        const loadTransactions = async () => {
            try {
                const res = await fetch(API_URL + 'get_transactions');
                transactions = await res.json();
                renderHistory();
            } catch (err) {
                console.error("Failed to load transactions", err);
            }
        };

        // --- POS / CART LOGIC ---

        let currentFilter = 'All';

        const filterCategory = (cat, element) => {
            document.querySelectorAll('.category-btn').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            currentFilter = cat;
            renderProducts();
        };

        const renderProducts = () => {
            const grid = document.getElementById('productGrid');
            const filteredProducts = currentFilter === 'All' 
                ? products 
                : products.filter(p => p.category === currentFilter);

            if(filteredProducts.length === 0) {
                grid.innerHTML = '<div style="color: var(--text-muted);">No products found in this category.</div>';
                return;
            }
            grid.innerHTML = filteredProducts.map(p => `
                <div class="product-card" onclick="addToCart(${p.id})">
                    <div class="product-icon">${p.icon}</div>
                    <div class="product-name">${p.name}</div>
                    <div class="product-price">${formatMoney(p.price)}</div>
                </div>
            `).join('');
        };

        const addToCart = (id) => {
            const product = products.find(p => p.id === id);
            if (!product) return; 
            
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({ ...product, qty: 1 });
            }
            renderCart();
        };

        const updateQty = (id, delta) => {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
            }
            renderCart();
        };

        const renderCart = () => {
            const cartContainer = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartContainer.innerHTML = '<div class="empty-cart" id="emptyCartMsg">Cart is empty. Add some items!</div>';
            } else {
                cartContainer.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <div class="item-info">
                            <span class="item-name">${item.name}</span>
                            <span class="item-price">${formatMoney(item.price * item.qty)}</span>
                        </div>
                        <div class="item-controls">
                            <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                            <span class="item-qty">${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                    </div>
                `).join('');
            }
            updateSummary();
        };

        const updateSummary = () => {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const tax = subtotal * 0.1; // 10% tax
            const total = subtotal + tax;

            document.getElementById('subtotal').innerText = formatMoney(subtotal);
            document.getElementById('tax').innerText = formatMoney(tax);
            document.getElementById('total').innerText = formatMoney(total);
            
            return total;
        };

        const checkout = async () => {
            if(cart.length === 0) {
                alert("Cart is empty!");
                return;
            }
            
            const btn = document.getElementById('btnCheckout');
            btn.disabled = true;
            btn.innerText = 'Processing...';

            const totalAmount = updateSummary();
            const itemsSummary = cart.map(item => `${item.qty}x ${item.name}`).join(', ');
            const newId = 'TRX-' + Math.floor(Math.random() * 90000 + 10000); // Random ID for simplicity

            try {
                const res = await fetch(API_URL + 'add_transaction', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: newId,
                        items: itemsSummary,
                        total: totalAmount
                    })
                });
                const result = await res.json();
                
                if(result.status === 'success') {
                    alert(`Payment processed successfully!\nTotal: ${formatMoney(totalAmount)}`);
                    cart = [];
                    renderCart();
                } else {
                    alert("Failed to save transaction.");
                }
            } catch (err) {
                console.error(err);
                alert("Error processing payment.");
            }

            btn.disabled = false;
            btn.innerText = 'Process Payment';
        };

        // --- CRUD LOGIC FOR CATALOG ---

        const renderCatalog = () => {
            const tbody = document.getElementById('catalogTableBody');
            if(products.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No products found.</td></tr>`;
                return;
            }

            tbody.innerHTML = products.map(p => `
                <tr>
                    <td style="color: var(--text-muted);">#${p.id}</td>
                    <td style="font-size: 24px;">${p.icon}</td>
                    <td style="font-weight: 600;">${p.name}</td>
                    <td>${p.category}</td>
                    <td style="color: var(--primary-color); font-weight: 700;">${formatMoney(p.price)}</td>
                    <td>
                        <button class="action-btn btn-edit" onclick="openProductModal(${p.id})">Edit</button>
                        <button class="action-btn btn-delete" onclick="deleteProduct(${p.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
        };

        const openProductModal = (id = null) => {
            const modal = document.getElementById('productModal');
            document.getElementById('prodId').value = '';
            document.getElementById('prodName').value = '';
            document.getElementById('prodPrice').value = '';
            document.getElementById('prodIcon').value = '☕';
            
            if (id) {
                document.getElementById('modalTitle').innerText = 'Edit Product';
                const p = products.find(x => x.id === id);
                if (p) {
                    document.getElementById('prodId').value = p.id;
                    document.getElementById('prodName').value = p.name;
                    document.getElementById('prodCategory').value = p.category;
                    document.getElementById('prodPrice').value = p.price;
                    document.getElementById('prodIcon').value = p.icon;
                }
            } else {
                document.getElementById('modalTitle').innerText = 'Add New Product';
            }
            modal.classList.add('active');
        };

        const closeProductModal = () => {
            document.getElementById('productModal').classList.remove('active');
        };

        const saveProduct = async () => {
            const id = document.getElementById('prodId').value;
            const name = document.getElementById('prodName').value;
            const category = document.getElementById('prodCategory').value;
            const price = parseInt(document.getElementById('prodPrice').value);
            const icon = document.getElementById('prodIcon').value || '☕';

            if (!name || isNaN(price)) {
                alert('Please fill out Name and Price correctly.');
                return;
            }

            const btn = document.getElementById('btnSaveProduct');
            btn.disabled = true;
            btn.innerText = 'Saving...';

            try {
                if (id) {
                    // Update
                    await fetch(API_URL + 'update_product/' + id, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name, category, price, icon })
                    });
                } else {
                    // Create
                    await fetch(API_URL + 'add_product', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name, category, price, icon })
                    });
                }
                closeProductModal();
                await loadProducts(); // Reload from DB
                
            } catch (err) {
                console.error(err);
                alert('Error saving product.');
            }

            btn.disabled = false;
            btn.innerText = 'Save Product';
        };

        const deleteProduct = async (id) => {
            if (confirm('Are you sure you want to delete this product?')) {
                try {
                    await fetch(API_URL + 'delete_product/' + id, { method: 'POST' });
                    await loadProducts(); // Reload from DB
                    
                    // Remove from cart if exists
                    cart = cart.filter(item => item.id !== id);
                    renderCart();
                } catch (err) {
                    console.error(err);
                    alert("Error deleting product.");
                }
            }
        };

        // --- END CRUD LOGIC ---

        const renderHistory = () => {
            const tbody = document.getElementById('historyTableBody');
            if(transactions.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No transactions yet.</td></tr>`;
                return;
            }

            tbody.innerHTML = transactions.map(trx => `
                <tr>
                    <td style="font-weight: 600;">${trx.id}</td>
                    <td>${formatDate(trx.date)}</td>
                    <td style="color: var(--text-muted);">${trx.items}</td>
                    <td style="color: var(--primary-color); font-weight: 700;">${formatMoney(trx.total)}</td>
                    <td>${trx.cashier_name || 'System'}</td>
                    <td><span class="status-badge">Completed</span></td>
                </tr>
            `).join('');
        };

        // Initialize App
        loadProducts();
    </script>
</body>
</html>
