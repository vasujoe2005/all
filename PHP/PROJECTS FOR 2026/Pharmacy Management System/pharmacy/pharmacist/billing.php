<?php
require_once '../includes/config.php';
require_once '../includes/auth_session.php';
check_role('pharmacist');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing - Pharmacy System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .billing-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            align-items: start; /* Fix for sticky positioning if needed */
        }
        .search-results {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            max-height: 300px;
            overflow-y: auto;
            display: none; /* Hidden by default */
            position: absolute;
            width: 100%;
            z-index: 100;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .search-item {
            padding: 0.75rem;
            border-bottom: 1px solid #f3f4f6;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-item:hover {
            background-color: #f9fafb;
        }
        .bill-summary {
            background: #fff;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 20px;
        }
    </style>
</head>
<body>
    
    <div class="dashboard-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="main-content fade-in">
            <header class="header">
                <div>
                    <h1>New Invoice</h1>
                    <p class="text-muted">Search medicines and create bill</p>
                </div>
            </header>

            <div class="billing-grid">
                
                <!-- Left Side: Search & Cart -->
                <div>
                    <!-- Search Bar -->
                    <div style="position: relative;">
                        <input type="text" id="medicineSearch" class="form-control" placeholder="Search medicine by name, salt, or scan barcode..." autocomplete="off" autofocus>
                        <div id="searchResults" class="search-results"></div>
                    </div>

                    <!-- Cart Table -->
                    <div class="table-container" style="margin-top: 2rem; min-height: 400px;">
                        <table id="cartTable">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                <!-- Cart items via JS -->
                            </tbody>
                        </table>
                        <div id="emptyCartMsg" style="text-align: center; padding: 3rem; color: #9ca3af;">
                            <i class="ri-shopping-cart-2-line" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                            Cart is empty. Search to add items.
                        </div>
                    </div>
                </div>

                <!-- Right Side: Customer & Payment -->
                <div class="bill-summary">
                    <h3 style="border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem; margin-bottom: 1.5rem;">Bill Details</h3>
                    
                    <form id="checkoutForm" action="process_bill.php" method="POST">
                        <h4 class="text-muted" style="font-size: 0.875rem; text-transform: uppercase;">Customer Info</h4>
                        <div class="form-group">
                            <input type="text" name="customer_name" class="form-control" placeholder="Customer Name *" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="customer_phone" class="form-control" placeholder="Phone Number">
                        </div>
                        
                        <div style="border-top: 1px solid #f3f4f6; margin: 1.5rem 0; padding-top: 1.5rem;">
                             <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Subtotal</span>
                                <span id="subTotal">₹0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Discount</span>
                                <input type="number" name="discount" id="discountInput" class="form-control" style="width: 80px; padding: 0.25rem; text-align: right;" value="0" min="0">
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>GST (5%)</span>
                                <span id="gstAmount">₹0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; color: var(--primary-color); margin-top: 1rem;">
                                <span>Total</span>
                                <span id="grandTotal">₹0.00</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="UPI">UPI / Digital</option>
                            </select>
                        </div>

                        <input type="hidden" name="cart_data" id="cartData">
                        <button type="submit" class="btn btn-primary btn-block" style="padding: 1rem;">
                            <i class="ri-printer-line"></i> Generate Invoice
                        </button>
                    </form>
                </div>

            </div>

        </main>
    </div>

    <!-- JavaScript for Billing Logic -->
    <script src="../assets/js/billing.js"></script>
</body>
</html>
