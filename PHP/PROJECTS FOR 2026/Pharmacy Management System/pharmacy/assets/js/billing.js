document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('medicineSearch');
    const searchResults = document.getElementById('searchResults');
    const cartBody = document.getElementById('cartBody');
    const emptyCartMsg = document.getElementById('emptyCartMsg');
    const subTotalEl = document.getElementById('subTotal');
    const grandTotalEl = document.getElementById('grandTotal');
    const discountInput = document.getElementById('discountInput');
    const cartDataInput = document.getElementById('cartData');

    let cart = [];

    // --- Search Logic ---
    let debounceTimer;
    searchInput.addEventListener('input', function (e) {
        clearTimeout(debounceTimer);
        const term = e.target.value.trim();

        if (term.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`../ajax/search_medicine.php?term=${term}`)
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'search-item';
                            div.innerHTML = `
                                <div>
                                    <strong>${item.name}</strong>
                                    <br><small class="text-muted">${item.manufacturer} | Exp: ${item.expiry_date}</small>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 600;">₹${item.price}</div>
                                    <small class="${item.quantity < 10 ? 'text-danger' : 'text-muted'}">Stock: ${item.quantity}</small>
                                </div>
                            `;
                            div.addEventListener('click', () => isStockAvailable(item) ? addToCart(item) : alert('Out of stock!'));
                            searchResults.appendChild(div);
                        });
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.innerHTML = '<div style="padding:0.75rem;">No matches found</div>';
                        searchResults.style.display = 'block';
                    }
                });
        }, 300);
    });

    // Hide search when clicking outside
    document.addEventListener('click', function (e) {
        if (e.target !== searchInput && e.target !== searchResults) {
            searchResults.style.display = 'none';
        }
    });

    function isStockAvailable(item) {
        // Simple check against initial fetch (refinement: check current cart qty vs stock)
        const inCart = cart.find(c => c.id == item.id);
        const currentQty = inCart ? inCart.qty : 0;
        return (currentQty < item.quantity);
    }

    // --- Cart Logic ---
    function addToCart(item) {
        const existingItem = cart.find(c => c.id == item.id);

        if (existingItem) {
            if (existingItem.qty < item.quantity) {
                existingItem.qty++;
            } else {
                alert("Max stock reached for this item");
                return;
            }
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                price: parseFloat(item.price),
                qty: 1,
                max: item.quantity
            });
        }

        updateCartUI();
        searchInput.value = ''; // Clear search
        searchResults.style.display = 'none';
        searchInput.focus();
    }

    function updateCartUI() {
        cartBody.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            emptyCartMsg.style.display = 'block';
        } else {
            emptyCartMsg.style.display = 'none';

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${item.name}</td>
                    <td>₹${item.price.toFixed(2)}</td>
                    <td>
                        <input type="number" min="1" max="${item.max}" value="${item.qty}" data-index="${index}" class="form-control qty-input" style="width: 70px; padding: 0.25rem;">
                        <small class="text-muted" style="font-size: 0.7rem;">Max: ${item.max}</small>
                    </td>
                    <td>₹${itemTotal.toFixed(2)}</td>
                    <td><button class="btn btn-danger remove-btn" data-index="${index}" style="padding: 0.25rem 0.5rem;"><i class="ri-delete-bin-line"></i></button></td>
                `;
                cartBody.appendChild(tr);
            });
        }

        subTotalEl.innerText = `₹${total.toFixed(2)}`;
        calculateGrandTotal(total);

        // Update hidden input for form submission
        cartDataInput.value = JSON.stringify(cart);

        // Re-attach listeners for dynamic elements
        attachCartListeners();
    }

    function attachCartListeners() {
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', function () {
                const index = this.dataset.index;
                let newQty = parseInt(this.value);
                const max = parseInt(this.getAttribute('max'));

                if (newQty < 1) newQty = 1;
                if (newQty > max) {
                    alert(`Only ${max} items available in stock.`);
                    newQty = max;
                }

                cart[index].qty = newQty;
                updateCartUI();
            });
        });

        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const index = this.dataset.index;
                cart.splice(index, 1);
                updateCartUI();
            });
        });
    }

    const gstAmountEl = document.getElementById('gstAmount');

    function calculateGrandTotal(subtotal) {
        const discount = parseFloat(discountInput.value) || 0;
        const taxable = Math.max(0, subtotal - discount);
        const gst = taxable * 0.05;
        const grand = taxable + gst;

        gstAmountEl.innerText = `₹${gst.toFixed(2)}`;
        grandTotalEl.innerText = `₹${grand.toFixed(2)}`;
    }

    discountInput.addEventListener('input', () => {
        // Recalculate based on current table sum
        let sub = 0;
        cart.forEach(c => sub += (c.price * c.qty));
        calculateGrandTotal(sub);
    });

    // Form Validation
    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert("Cart is empty!");
        }
    });
});
