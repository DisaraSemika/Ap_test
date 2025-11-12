var creditPayModal;
var creditModal;
var creditModal2;

function userlogin() {
    var username = document.getElementById("un");
    var password = document.getElementById("pw");

    var formData = new FormData();
    formData.append("username", username.value);
    formData.append("password", password.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                window.location = "dashboard.php";
            } else {
                swal("Error", t, "error");
            }
        };
    }
    r.open("POST", "LoginProcess.php", true);
    r.send(formData);
}

////////////////payment////////////////////

// --- Payment Management ---
let pendingInvoices = [];
let selectedInvoices = [];
let chequeCounter = 0;

// --- Helper for consistent rounding ---
function round2(num) {
    return Math.round((parseFloat(num) || 0) * 100) / 100;
}

// --- Load customer invoices ---
function loadCustomerInvoices() {
    const customerId = document.getElementById("payment_customer").value;

    if (!customerId) {
        document.getElementById("customer_info").classList.add("d-none");
        document.getElementById("invoices_section").classList.add("d-none");
        document.getElementById("outstanding_summary").innerHTML =
            '<div class="text-center text-muted py-4">Select a customer to view outstanding invoices</div>';
        return;
    }

    const formData = new FormData();
    formData.append("customer_id", customerId);

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            try {
                const data = JSON.parse(r.responseText);
                if (data.error) {
                    swal("Error", data.error, "error");
                } else {
                    displayCustomerInfo(data.customer);
                    displayPendingInvoices(data.invoices);
                    displayOutstandingSummary(data.invoices);
                }
            } catch (e) {
                console.error("Error:", e, r.responseText);
                swal("Error", "Failed to load customer data", "error");
            }
        }
    };
    r.open("POST", "getCustomerPaymentData.php", true);
    r.send(formData);
}

// --- Display customer info ---
function displayCustomerInfo(customer) {
    document.getElementById("customer_info").classList.remove("d-none");
    document.getElementById("cus_address").textContent =
        customer.address_line1 + ", " + customer.address_line2;
    document.getElementById("cus_phone").textContent = customer.cus_phone;
    document.getElementById("cus_route").textContent = customer.route_name;
}

// --- Display outstanding summary ---
function displayOutstandingSummary(invoices) {
    const totalOutstanding = invoices.reduce((sum, inv) => sum + parseFloat(inv.balance), 0);
    const importOutstanding = invoices
        .filter(inv => inv.item_type == "1")
        .reduce((sum, inv) => sum + parseFloat(inv.balance), 0);
    const publishersOutstanding = invoices
        .filter(inv => inv.item_type == "0")
        .reduce((sum, inv) => sum + parseFloat(inv.balance), 0);

    const html = `
        <div class="row text-center">
            <div class="col-4">
                <h6 class="text-muted">Total Outstanding</h6>
                <h4 class="text-danger">Rs. ${totalOutstanding.toFixed(2)}</h4>
            </div>
            <div class="col-4">
                <h6 class="text-muted">Import Items</h6>
                <h4 class="text-info">Rs. ${importOutstanding.toFixed(2)}</h4>
            </div>
            <div class="col-4">
                <h6 class="text-muted">Publishers Items</h6>
                <h4 class="text-success">Rs. ${publishersOutstanding.toFixed(2)}</h4>
            </div>
        </div>`;
    document.getElementById("outstanding_summary").innerHTML = html;
}

// --- Display pending invoices ---
function displayPendingInvoices(invoices) {
    pendingInvoices = invoices;

    if (invoices.length === 0) {
        document.getElementById("invoices_section").classList.add("d-none");
        document.getElementById("pending_invoices_tbody").innerHTML =
            '<tr><td colspan="8" class="text-center text-success">No pending invoices - All paid!</td></tr>';
        return;
    }

    document.getElementById("invoices_section").classList.remove("d-none");

    let html = "";
    invoices.forEach(invoice => {
        const itemTypeBadge =
            invoice.item_type == "0"
                ? '<span class="badge bg-success">Export</span>'
                : '<span class="badge bg-info">Import</span>';

        html += `
            <tr>
                <td><input type="checkbox" class="invoice-checkbox" data-invoice-id="${invoice.invoice_id}" onchange="toggleInvoiceSelection(${invoice.invoice_id});"></td>
                <td>${String(invoice.invoice_id).padStart(6, "0")} ${itemTypeBadge}</td>
                <td>${invoice.inv_date}</td>
                <td>Rs. ${parseFloat(invoice.total_amount).toFixed(2)}</td>
                <td>Rs. ${parseFloat(invoice.paid_amount).toFixed(2)}</td>
                <td>Rs. ${parseFloat(invoice.return_amount).toFixed(2)}</td>
                <td><strong>Rs. ${parseFloat(invoice.balance).toFixed(2)}</strong></td>
                <td>
                    <input type="number" id="pay_amount_${invoice.invoice_id}" 
                           class="form-control form-control-sm pay-amount-input"
                           step="0.01" min="0" max="${invoice.balance}"
                           placeholder="0.00"
                           onchange="updatePayAmount(${invoice.invoice_id});"
                           disabled>
                </td>
            </tr>`;
    });

    document.getElementById("pending_invoices_tbody").innerHTML = html;
}

// --- Toggle invoices ---
function toggleAllInvoices() {
    const selectAll = document.getElementById("select_all_invoices").checked;
    document.querySelectorAll(".invoice-checkbox").forEach(cb => {
        cb.checked = selectAll;
        toggleInvoiceSelection(parseInt(cb.dataset.invoiceId));
    });
}

function toggleInvoiceSelection(invoiceId) {
    const checkbox = document.querySelector(`.invoice-checkbox[data-invoice-id="${invoiceId}"]`);
    const payInput = document.getElementById(`pay_amount_${invoiceId}`);
    const invoice = pendingInvoices.find(inv => inv.invoice_id == invoiceId);

    if (checkbox.checked) {
        payInput.disabled = false;
        payInput.value = round2(invoice.balance).toFixed(2);
        updatePayAmount(invoiceId);
    } else {
        payInput.disabled = true;
        payInput.value = "";
        removeInvoiceFromSelection(invoiceId);
    }
}

// --- Update pay amount ---
function updatePayAmount(invoiceId) {
    const payInput = document.getElementById(`pay_amount_${invoiceId}`);
    let amount = round2(payInput.value);
    const invoice = pendingInvoices.find(inv => inv.invoice_id == invoiceId);

    if (amount < 0) amount = 0;
    if (amount > round2(invoice.balance)) amount = round2(invoice.balance);
    payInput.value = amount.toFixed(2);

    const index = selectedInvoices.findIndex(sel => sel.invoice_id == invoiceId);
    if (index !== -1) {
        selectedInvoices[index].pay_amount = amount;
    } else {
        selectedInvoices.push({ invoice_id: invoiceId, pay_amount: amount, balance: invoice.balance });
    }

    updatePaymentSummary();
}

function removeInvoiceFromSelection(invoiceId) {
    selectedInvoices = selectedInvoices.filter(sel => sel.invoice_id != invoiceId);
    updatePaymentSummary();
}

// --- Handle payment method ---
function handlePaymentMethodChange() {
    const method = document.getElementById("payment_method").value;
    const cashSection = document.getElementById("cash_section");
    const chequeSection = document.getElementById("cheque_section");

    cashSection.classList.add("d-none");
    chequeSection.classList.add("d-none");
    document.getElementById("cash_amount").value = "";
    document.getElementById("cheques_container").innerHTML = "";
    chequeCounter = 0;

    if (method == "1") cashSection.classList.remove("d-none");
    else if (method == "2") {
        chequeSection.classList.remove("d-none");
        addChequeForm();
    } else if (method == "3") {
        cashSection.classList.remove("d-none");
        chequeSection.classList.remove("d-none");
        addChequeForm();
    }

    calculatePaymentTotal();
}

// --- Cheque handling ---
function addChequeForm() {
    chequeCounter++;
    const html = `
        <div class="card mb-2" id="cheque_card_${chequeCounter}">
            <div class="card-body p-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong>Cheque #${chequeCounter}</strong>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeChequeForm(${chequeCounter});">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-6"><input type="text" class="form-control form-control-sm cheque-no" placeholder="Cheque Number" required></div>
                    <div class="col-md-6"><input type="text" class="form-control form-control-sm cheque-bank" placeholder="Bank Name" required></div>
                    <div class="col-md-6"><input type="date" class="form-control form-control-sm cheque-date" required></div>
                    <div class="col-md-6"><input type="number" class="form-control form-control-sm cheque-amount" placeholder="Amount" step="0.01" min="0" onchange="calculatePaymentTotal();" required></div>
                </div>
            </div>
        </div>`;
    document.getElementById("cheques_container").insertAdjacentHTML("beforeend", html);
}

function removeChequeForm(counter) {
    document.getElementById(`cheque_card_${counter}`).remove();
    calculatePaymentTotal();
}

// --- Calculate totals ---
function calculatePaymentTotal() {
    const cashAmount = round2(document.getElementById("cash_amount").value);
    let chequeAmount = 0;
    document.querySelectorAll(".cheque-amount").forEach(inp => chequeAmount += round2(inp.value));
    const totalPayment = round2(cashAmount + chequeAmount);
    updatePaymentSummary(cashAmount, chequeAmount, totalPayment);
}

// --- Update payment summary ---
function updatePaymentSummary(cashAmount = null, chequeAmount = null, totalPayment = null) {
    const totalSelected = round2(selectedInvoices.reduce((sum, inv) => sum + round2(inv.pay_amount), 0));
    if (cashAmount === null) cashAmount = round2(document.getElementById("cash_amount").value);
    if (chequeAmount === null) {
        chequeAmount = 0;
        document.querySelectorAll(".cheque-amount").forEach(inp => chequeAmount += round2(inp.value));
    }
    if (totalPayment === null) totalPayment = round2(cashAmount + chequeAmount);
    const difference = round2(totalPayment - totalSelected);

    document.getElementById("summary_selected").textContent = `Rs. ${totalSelected.toFixed(2)}`;
    document.getElementById("summary_cash").textContent = `Rs. ${cashAmount.toFixed(2)}`;
    document.getElementById("summary_cheque").textContent = `Rs. ${chequeAmount.toFixed(2)}`;
    document.getElementById("summary_total").textContent = `Rs. ${totalPayment.toFixed(2)}`;

    const diffCell = document.getElementById("summary_difference").parentElement;
    if (Math.abs(difference) < 0.01)
        diffCell.innerHTML = '<strong>Difference:</strong> <span class="text-success">✓ Matched</span>';
    else if (difference > 0)
        diffCell.innerHTML = `<strong>Difference:</strong> <span class="text-warning">Rs. ${difference.toFixed(2)} (Excess)</span>`;
    else
        diffCell.innerHTML = `<strong>Difference:</strong> <span class="text-danger">Rs. ${Math.abs(difference).toFixed(2)} (Short)</span>`;
}

// --- Submit payment ---
function submitPayment() {
    const customerId = document.getElementById("payment_customer").value;
    const paymentDate = document.getElementById("payment_date").value;
    const paymentMethod = document.getElementById("payment_method").value;
    const cashAmount = round2(document.getElementById("cash_amount").value);
    const notes = document.getElementById("payment_notes").value;

    if (!customerId) return swal("Error", "Please select a customer", "error");
    if (!paymentDate) return swal("Error", "Please select payment date", "error");
    if (!paymentMethod) return swal("Error", "Please select payment method", "error");
    if (selectedInvoices.length === 0) return swal("Error", "Please select at least one invoice", "error");

    const totalSelectedAmount = round2(selectedInvoices.reduce((sum, inv) => sum + inv.pay_amount, 0));
    if (totalSelectedAmount <= 0) return swal("Error", "Please enter payment amounts", "error");

    let cheques = [];
    let totalChequeAmount = 0;
    document.querySelectorAll("[id^='cheque_card_']").forEach(card => {
        const chequeNo = card.querySelector(".cheque-no").value;
        const chequeBank = card.querySelector(".cheque-bank").value;
        const chequeDate = card.querySelector(".cheque-date").value;
        const chequeAmount = round2(card.querySelector(".cheque-amount").value);

        if (chequeNo || chequeBank || chequeDate || chequeAmount > 0) {
            if (!chequeNo || !chequeBank || !chequeDate || chequeAmount <= 0)
                return swal("Error", "Please fill all cheque details or remove incomplete cheque", "error");
            cheques.push({ cheque_no: chequeNo, bank_name: chequeBank, cheque_date: chequeDate, amount: chequeAmount });
            totalChequeAmount += chequeAmount;
        }
    });

    if ((paymentMethod == "2" || paymentMethod == "3") && cheques.length === 0)
        return swal("Error", "Please add at least one cheque", "error");

    const totalPaymentAmount = round2(cashAmount + totalChequeAmount);
    if (totalPaymentAmount <= 0)
        return swal("Error", "Payment amount must be greater than zero", "error");

    const difference = Math.abs(round2(totalPaymentAmount - totalSelectedAmount));
    if (difference > 0.01)
        return swal("Payment Mismatch!",
            `Total allocation: Rs. ${totalSelectedAmount.toFixed(2)}\nTotal payment: Rs. ${totalPaymentAmount.toFixed(2)}\n\nThese must be equal.`,
            "error");

    swal({
        title: "Confirm Payment",
        text: `Total: Rs. ${totalPaymentAmount.toFixed(2)}\nCash: Rs. ${cashAmount.toFixed(2)}\nCheque: Rs. ${totalChequeAmount.toFixed(2)}\n\nConfirm submission?`,
        icon: "info",
        buttons: true,
    }).then(willSubmit => {
        if (willSubmit)
            processPayment(customerId, paymentDate, paymentMethod, cashAmount, cheques, selectedInvoices, notes);
    });
}

// --- Process payment ---
function processPayment(customerId, paymentDate, paymentMethod, cashAmount, cheques, invoices, notes) {
    const formData = new FormData();
    formData.append("customer_id", customerId);
    formData.append("payment_date", paymentDate);
    formData.append("payment_method", paymentMethod);
    formData.append("cash_amount", cashAmount);
    formData.append("cheques", JSON.stringify(cheques));
    formData.append("invoices", JSON.stringify(invoices));
    formData.append("notes", notes);

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            try {
                const response = JSON.parse(r.responseText);
                if (response.success) {
                    swal("Success", "Payment received successfully!", "success");
                    clearPaymentForm();
                } else swal("Error", response.error, "error");
            } catch (e) {
                console.error("Error:", e, r.responseText);
                swal("Success", "Payment received successfully!", "success");
            }
        }
    };
    r.open("POST", "processPaymentProcess.php", true);
    r.send(formData);
}

// --- Clear form ---
function clearPaymentForm() {
    document.getElementById("payment_customer").value = "";
    document.getElementById("customer_info").classList.add("d-none");
    document.getElementById("invoices_section").classList.add("d-none");
    document.getElementById("outstanding_summary").innerHTML =
        '<div class="text-center text-muted py-4">Select a customer to view outstanding invoices</div>';
    document.getElementById("payment_method").value = "";
    document.getElementById("cash_amount").value = "";
    document.getElementById("payment_notes").value = "";
    document.getElementById("cheques_container").innerHTML = "";
    document.getElementById("cash_section").classList.add("d-none");
    document.getElementById("cheque_section").classList.add("d-none");
    pendingInvoices = [];
    selectedInvoices = [];
    chequeCounter = 0;
    updatePaymentSummary(0, 0, 0);
}

////////////////payment////////////////////

////////////////item cal////////////////////
let CURRENT_VAT_PERCENT = 0;

// --- Fetch VAT% from vat_settings table ---
async function loadVatPercentage() {
    try {
        const res = await fetch("getVatPercentage.php");
        const text = await res.text();
        CURRENT_VAT_PERCENT = parseFloat(text);
    } catch (err) {
        console.error("Failed to load VAT percentage:", err);
        CURRENT_VAT_PERCENT = 0;
    }
}

document.addEventListener('DOMContentLoaded', async function() {
    await loadVatPercentage();
    loadNextItemId();

    const costPriceInput = document.getElementById('costprice');
    const cashPercentInput = document.getElementById('cashpercent');
    const cashPriceInput = document.getElementById('cashprice');
    const vatCashInput = document.getElementById('vat_cashprice');
    const creditPercentInput = document.getElementById('creditpercent');
    const creditPriceInput = document.getElementById('creditprice');
    const vatCreditInput = document.getElementById('vat_creditprice');

    if (!costPriceInput) return;

    // --- Helpers ---
    function calcPrice(cost, percent) {
        return (parseFloat(cost) * (1 + parseFloat(percent) / 100)).toFixed(2);
    }

    function calcPercent(cost, price) {
        return (((parseFloat(price) - parseFloat(cost)) / parseFloat(cost)) * 100).toFixed(2);
    }

    // ✅ Correct VAT-exclusive formula
    function calcVatExclusive(price) {
        if (!price || !CURRENT_VAT_PERCENT) return parseFloat(price).toFixed(2);
        return ((parseFloat(price) / (100 + CURRENT_VAT_PERCENT)) * 100).toFixed(2);
    }

    function updateVatPrices() {
        if (cashPriceInput.value) vatCashInput.value = calcVatExclusive(cashPriceInput.value);
        if (creditPriceInput.value) vatCreditInput.value = calcVatExclusive(creditPriceInput.value);
    }

    // --- Update from cost ---
    function recalcFromCost() {
        const cost = costPriceInput.value;
        if (!cost) return;
        if (cashPercentInput.value)
            cashPriceInput.value = calcPrice(cost, cashPercentInput.value);
        if (creditPercentInput.value)
            creditPriceInput.value = calcPrice(cost, creditPercentInput.value);
        updateVatPrices();
    }

    // --- Cash events ---
    cashPercentInput.addEventListener('input', function() {
        if (costPriceInput.value && this.value) {
            cashPriceInput.value = calcPrice(costPriceInput.value, this.value);
            updateVatPrices();
        }
    });

    cashPriceInput.addEventListener('input', function() {
        if (costPriceInput.value && this.value) {
            cashPercentInput.value = calcPercent(costPriceInput.value, this.value);
            updateVatPrices();
        }
    });

    // --- Credit events ---
    creditPercentInput.addEventListener('input', function() {
        if (costPriceInput.value && this.value) {
            creditPriceInput.value = calcPrice(costPriceInput.value, this.value);
            updateVatPrices();
        }
    });

    creditPriceInput.addEventListener('input', function() {
        if (costPriceInput.value && this.value) {
            creditPercentInput.value = calcPercent(costPriceInput.value, this.value);
            updateVatPrices();
        }
    });

    // ✅ When typing cost first — trigger recalculation
    costPriceInput.addEventListener('input', recalcFromCost);
});

// === UPDATE MODAL ===
function updateModalVatPrices() {
    const cashPrice = parseFloat(document.getElementById("update_cashprice").value) || 0;
    const creditPrice = parseFloat(document.getElementById("update_creditprice").value) || 0;

    document.getElementById("update_vat_cashprice").value = cashPrice
        ? ((cashPrice / (100 + CURRENT_VAT_PERCENT)) * 100).toFixed(2)
        : "";
    document.getElementById("update_vat_creditprice").value = creditPrice
        ? ((creditPrice / (100 + CURRENT_VAT_PERCENT)) * 100).toFixed(2)
        : "";
}

document.addEventListener("DOMContentLoaded", function() {
    const updateCost = document.getElementById("update_costprice");
    const updateCashP = document.getElementById("update_cashpercent");
    const updateCash = document.getElementById("update_cashprice");
    const updateCredP = document.getElementById("update_creditpercent");
    const updateCred = document.getElementById("update_creditprice");

    if (!updateCost) return;

    function calcPrice(cost, percent) {
        return (parseFloat(cost) * (1 + parseFloat(percent) / 100)).toFixed(2);
    }
    function calcPercent(cost, price) {
        return (((parseFloat(price) - parseFloat(cost)) / parseFloat(cost)) * 100).toFixed(2);
    }

    updateCashP.addEventListener("input", () => {
        if (updateCost.value && updateCashP.value) {
            updateCash.value = calcPrice(updateCost.value, updateCashP.value);
            updateModalVatPrices();
        }
    });
    updateCash.addEventListener("input", () => {
        if (updateCost.value && updateCash.value) {
            updateCashP.value = calcPercent(updateCost.value, updateCash.value);
            updateModalVatPrices();
        }
    });

    updateCredP.addEventListener("input", () => {
        if (updateCost.value && updateCredP.value) {
            updateCred.value = calcPrice(updateCost.value, updateCredP.value);
            updateModalVatPrices();
        }
    });
    updateCred.addEventListener("input", () => {
        if (updateCost.value && updateCred.value) {
            updateCredP.value = calcPercent(updateCost.value, updateCred.value);
            updateModalVatPrices();
        }
    });

    updateCost.addEventListener("input", () => {
        if (updateCashP.value) updateCash.value = calcPrice(updateCost.value, updateCashP.value);
        if (updateCredP.value) updateCred.value = calcPrice(updateCost.value, updateCredP.value);
        updateModalVatPrices();
    });
});

function openUpdateModal(itemCode) {
    const formData = new FormData();
    formData.append("item_code", itemCode);

    fetch("getItemData.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(t => {
            try {
                const item = JSON.parse(t);
                if (item.error) return swal("Error", item.error, "error");

                document.getElementById("update_item_code").value = item.item_code;
                document.getElementById("update_product_name").value = item.product_name;
                document.getElementById("update_costprice").value = item.cost_price;
                document.getElementById("update_cashprice").value = item.cash_price;
                document.getElementById("update_creditprice").value = item.credit_price;

                const cost = parseFloat(item.cost_price) || 0;
                const cash = parseFloat(item.cash_price) || 0;
                const credit = parseFloat(item.credit_price) || 0;

                document.getElementById("update_cashpercent").value =
                    cost > 0 ? (((cash - cost) / cost) * 100).toFixed(2) : "";
                document.getElementById("update_creditpercent").value =
                    cost > 0 ? (((credit - cost) / cost) * 100).toFixed(2) : "";

                updateModalVatPrices();
                new bootstrap.Modal(document.getElementById('updateItemModal')).show();
            } catch (e) {
                console.error("Parse error:", e, t);
                swal("Error", "Failed to load item data: " + e.message, "error");
            }
        })
        .catch(err => swal("Error", "Failed to fetch item data", "error"));
}

// === Load next auto ID ===
function loadNextItemId() {
    fetch("getNextItemId.php")
        .then(r => r.text())
        .then(id => {
            document.getElementById("itemid").value = id.trim();
        })
        .catch(err => {
            console.error("Failed to load next item ID:", err);
        });
}

// === Load all items and populate the table ===
function loadItems() {
    const tbody = document.getElementById("itemtable");
    if (!tbody) return;

    // Show a loading row while fetching
    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center text-muted py-3">
                <div class="spinner-border text-primary" role="status" style="width: 1.5rem; height: 1.5rem;"></div>
                <span class="ms-2">Loading items...</span>
            </td>
        </tr>
    `;

    fetch("loadItemsProcess.php", { method: "POST" })
        .then(r => r.text())
        .then(html => {
            tbody.innerHTML = html.trim() || `<tr><td colspan="10" class="text-center text-muted">No items found.</td></tr>`;
        })
        .catch(err => {
            console.error("Load Items Error:", err);
            tbody.innerHTML = `<tr><td colspan="10" class="text-center text-danger">Failed to load items.</td></tr>`;
        });
}

// === Load & Filter Items (Unified Function) ===
function filterItems() {
    const filterValue = document.getElementById("sortType").value;
    const tbody = document.getElementById("itemtable");
    if (!tbody) return;

    // Show loading spinner
    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center text-muted py-3">
                <div class="spinner-border text-primary" role="status" style="width: 1.5rem; height: 1.5rem;"></div>
                <span class="ms-2">Loading items...</span>
            </td>
        </tr>
    `;

    const formData = new FormData();
    formData.append("filter", filterValue);

    fetch("loadItemsProcess.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(html => {
            tbody.innerHTML = html.trim() || `
                <tr>
                    <td colspan="10" class="text-center text-muted">No items found.</td>
                </tr>`;
        })
        .catch(err => {
            console.error("Filter Items Error:", err);
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center text-danger">Failed to load items.</td>
                </tr>`;
        });
}

let currentPage = 1;
let itemsPerPage = 20;

// Change page
function changePage(page) {
    if (page < 1) return;
    currentPage = page;
    loadPageData();
}

// Core function to load with pagination + filter
function loadPageData() {
    const filterValue = document.getElementById("sortType").value;
    const tbody = document.getElementById("itemtable");
    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center py-3 text-muted">
                <div class="spinner-border text-primary" role="status" style="width:1.5rem;height:1.5rem;"></div>
                <span class="ms-2">Loading items...</span>
            </td>
        </tr>
    `;

    const formData = new FormData();
    formData.append("filter", filterValue);
    formData.append("page", currentPage);
    formData.append("items_per_page", itemsPerPage);

    fetch("loadItemsProcess.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(html => {
            tbody.innerHTML = html.trim();
        })
        .catch(err => {
            console.error("Pagination Error:", err);
            tbody.innerHTML = `<tr><td colspan="10" class="text-danger text-center">Failed to load items.</td></tr>`;
        });
}

// Trigger load on dropdown change
function filterItems() {
    currentPage = 1;
    loadPageData();
}

// Auto-load at startup
document.addEventListener("DOMContentLoaded", function() {
    const sortDropdown = document.getElementById("sortType");
    if (sortDropdown) {
        sortDropdown.value = "All";
    }
    loadPageData();
});

// === Auto-load items when page loads ===
document.addEventListener("DOMContentLoaded", function() {
    const sortDropdown = document.getElementById("sortType");
    if (sortDropdown) {
        sortDropdown.value = "All"; // default selection
        filterItems();              // load immediately
    }
});


// Auto-load items once DOM is ready
document.addEventListener("DOMContentLoaded", function() {
    loadItems();
});

// === Add New Item ===
function additem() {
    const formData = new FormData();
    formData.append("itemid", document.getElementById("itemid").value);
    formData.append("itemcode", document.getElementById("itemcode").value.trim());
    formData.append("productname", document.getElementById("productname").value.trim());
    formData.append("category", document.getElementById("category").value);
    formData.append("subcategory", document.getElementById("subcategory").value);
    formData.append("costprice", document.getElementById("costprice").value);
    formData.append("cashprice", document.getElementById("cashprice").value);
    formData.append("creditprice", document.getElementById("creditprice").value);
    formData.append("itemtype", document.getElementById("itemtype").value);

    swal({
        title: "Adding Item...",
        text: "Please wait",
        buttons: false,
        closeOnClickOutside: false
    });

    fetch("addItemProcess.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(t => {
            if (t.trim() === "success") {
                swal("Success!", "Item added successfully.", "success");
                clearFields();
                loadNextItemId();
                loadItems(); // reload the list if available
            } else {
                swal("Error", t.trim(), "error");
            }
        })
        .catch(err => {
            console.error("Add Item Error:", err);
            swal("Error", "Failed to add item. Try again.", "error");
        });
}

// === Update Item ===
function updateItem() {
    const formData = new FormData();
    formData.append("item_code", document.getElementById("update_item_code").value);
    formData.append("cost_price", document.getElementById("update_costprice").value);
    formData.append("cash_price", document.getElementById("update_cashprice").value);
    formData.append("credit_price", document.getElementById("update_creditprice").value);

    swal({
        title: "Updating Item...",
        text: "Please wait",
        buttons: false,
        closeOnClickOutside: false
    });

    fetch("updateItemProcess.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(t => {
            if (t.trim() === "success") {
                swal("Updated!", "Item details updated successfully.", "success");
                loadItems(); // reload list if exists
            } else {
                swal("Error", t.trim(), "error");
            }
        })
        .catch(err => {
            console.error("Update Item Error:", err);
            swal("Error", "Failed to update item.", "error");
        });
}

// === Clear form fields ===
function clearFields() {
    document.getElementById("itemcode").value = "";
    document.getElementById("productname").value = "";
    document.getElementById("category").value = "";
    document.getElementById("subcategory").innerHTML = "<option value=''>Select Sub Category</option>";
    document.getElementById("costprice").value = "";
    document.getElementById("cashpercent").value = "10";
    document.getElementById("cashprice").value = "";
    document.getElementById("creditpercent").value = "20";
    document.getElementById("creditprice").value = "";
    document.getElementById("vat_cashprice").value = "";
    document.getElementById("vat_creditprice").value = "";
    document.getElementById("itemtype").value = "";
}

////////////////item cal////////////////////

////////////////user////////////////////

// Load users with pagination
let currentUserPage = 1;
let usersPerPage = 20;

// Load next user ID on page load
function loadNextUserId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("userid").value = t;
        }
    };
    r.open("GET", "getNextUserId.php", true);
    r.send();
}

// Load users
function loadUsers(page = 1) {
    currentUserPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("users_per_page", usersPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("usertable").innerHTML = t;
        }
    };
    r.open("POST", "loadUsersProcess.php", true);
    r.send(formData);
}

// Clear user fields
function clearUserFields() {
    document.getElementById("firstname").value = "";
    document.getElementById("lastname").value = "";
    document.getElementById("username").value = "";
    document.getElementById("password").value = "";
    document.getElementById("confirmpassword").value = "";
    document.getElementById("usertype").value = "";
    
    loadNextUserId();
}

// Add user function
function addUser() {
    var userid = document.getElementById("userid");
    var firstname = document.getElementById("firstname");
    var lastname = document.getElementById("lastname");
    var username = document.getElementById("username");
    var password = document.getElementById("password");
    var confirmpassword = document.getElementById("confirmpassword");
    var usertype = document.getElementById("usertype");

    var formData = new FormData();
    formData.append("userid", userid.value);
    formData.append("firstname", firstname.value);
    formData.append("lastname", lastname.value);
    formData.append("username", username.value);
    formData.append("password", password.value);
    formData.append("confirmpassword", confirmpassword.value);
    formData.append("usertype", usertype.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearUserFields();
                loadUsers(currentUserPage);
                swal("Success", "User added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addUserProcess.php", true);
    r.send(formData);
}

// Toggle user status
function toggleUserStatus(userId, currentStatus) {
    var newStatus = currentStatus == 1 ? 2 : 1;
    var statusText = newStatus == 1 ? "activate" : "deactivate";
    
    swal({
        title: "Are you sure?",
        text: "Do you want to " + statusText + " this user?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willChange) => {
        if (willChange) {
            var formData = new FormData();
            formData.append("user_id", userId);
            formData.append("status", newStatus);
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        loadUsers(currentUserPage);
                        swal("Success", "User status updated successfully", "success");
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "toggleUserStatusProcess.php", true);
            r.send(formData);
        }
    });
}

// Initialize user management on page load if elements exist
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("userid")) {
        loadNextUserId();
        loadUsers(1);
    }
});

////////////////user////////////////////

////////////////sales rep////////////////////

// Load sales reps with pagination
let currentRepPage = 1;
let repsPerPage = 20;

// Load next rep ID on page load
function loadNextRepId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("repid").value = t;
        }
    };
    r.open("GET", "getNextRepId.php", true);
    r.send();
}

// Load sales reps
function loadReps(page = 1) {
    currentRepPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("reps_per_page", repsPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("reptable").innerHTML = t;
        }
    };
    r.open("POST", "loadRepsProcess.php", true);
    r.send(formData);
}

// Clear rep fields
function clearRepFields() {
    document.getElementById("repfname").value = "";
    document.getElementById("replname").value = "";
    document.getElementById("repmobile").value = "";
    
    loadNextRepId();
}

// Add sales rep function
function addRep() {
    var repid = document.getElementById("repid");
    var repfname = document.getElementById("repfname");
    var replname = document.getElementById("replname");
    var repmobile = document.getElementById("repmobile");

    var formData = new FormData();
    formData.append("repid", repid.value);
    formData.append("repfname", repfname.value);
    formData.append("replname", replname.value);
    formData.append("repmobile", repmobile.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearRepFields();
                loadReps(currentRepPage);
                swal("Success", "Sales representative added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addRepProcess.php", true);
    r.send(formData);
}

// Open update rep modal
function openUpdateRepModal(repId) {
    var formData = new FormData();
    formData.append("rep_id", repId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            console.log("Response:", t);
            
            try {
                var rep = JSON.parse(t);
                
                if (rep.error) {
                    swal("Error", rep.error, "error");
                    return;
                }
                
                document.getElementById("update_rep_id").value = rep.rep_id;
                document.getElementById("update_rep_fname").value = rep.rep_fname;
                document.getElementById("update_rep_lname").value = rep.rep_lname;
                document.getElementById("update_rep_mobile").value = rep.rep_mobile;
                document.getElementById("update_rep_status").value = rep.status;
                
                // Show modal
                var updateRepModal = new bootstrap.Modal(document.getElementById('updateRepModal'));
                updateRepModal.show();
            } catch (e) {
                console.error("Parse error:", e);
                console.error("Response text:", t);
                swal("Error", "Failed to load rep data: " + e.message, "error");
            }
        }
    };
    r.open("POST", "getRepData.php", true);
    r.send(formData);
}

// Update sales rep
function updateRep() {
    var repId = document.getElementById("update_rep_id").value;
    var repMobile = document.getElementById("update_rep_mobile").value;
    var repStatus = document.getElementById("update_rep_status").value;

    var formData = new FormData();
    formData.append("rep_id", repId);
    formData.append("rep_mobile", repMobile);
    formData.append("rep_status", repStatus);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                var updateRepModal = bootstrap.Modal.getInstance(document.getElementById('updateRepModal'));
                updateRepModal.hide();
                loadReps(currentRepPage);
                swal("Success", "Sales representative updated successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "updateRepProcess.php", true);
    r.send(formData);
}

// Initialize rep management on page load if elements exist
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("repid")) {
        loadNextRepId();
        loadReps(1);
    }
});

////////////////sales rep////////////////////

////////////////customer////////////////////

// Load customers with pagination
let currentCustomerPage = 1;
let customersPerPage = 20;

// Load next customer ID on page load
function loadNextCustomerId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("cusid").value = t;
        }
    };
    r.open("GET", "getNextCustomerId.php", true);
    r.send();
}

// Load customers
function loadCustomers(page = 1) {
    currentCustomerPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("customers_per_page", customersPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("customertable").innerHTML = t;
        }
    };
    r.open("POST", "loadCustomersProcess.php", true);
    r.send(formData);
}

// Clear customer fields
function clearCustomerFields() {
    document.getElementById("cusname").value = "";
    document.getElementById("addressline1").value = "";
    document.getElementById("addressline2").value = "";
    document.getElementById("cusphone").value = "";
    document.getElementById("route").value = "";
    
    loadNextCustomerId();
}

// Add customer function
function addCustomer() {
    var cusid = document.getElementById("cusid");
    var cusname = document.getElementById("cusname");
    var addressline1 = document.getElementById("addressline1");
    var addressline2 = document.getElementById("addressline2");
    var cusphone = document.getElementById("cusphone");
    var route = document.getElementById("route");

    var formData = new FormData();
    formData.append("cusid", cusid.value);
    formData.append("cusname", cusname.value);
    formData.append("addressline1", addressline1.value);
    formData.append("addressline2", addressline2.value);
    formData.append("cusphone", cusphone.value);
    formData.append("route", route.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearCustomerFields();
                loadCustomers(currentCustomerPage);
                swal("Success", "Customer added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addCustomerProcess.php", true);
    r.send(formData);
}

// Open update customer modal
function openUpdateCustomerModal(cusId) {
    var formData = new FormData();
    formData.append("cus_id", cusId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            console.log("Response:", t);
            
            try {
                var customer = JSON.parse(t);
                
                if (customer.error) {
                    swal("Error", customer.error, "error");
                    return;
                }
                
                document.getElementById("update_cus_id").value = customer.cus_id;
                document.getElementById("update_cus_name").value = customer.cus_name;
                document.getElementById("update_address_line1").value = customer.address_line1;
                document.getElementById("update_address_line2").value = customer.address_line2;
                document.getElementById("update_cus_phone").value = customer.cus_phone;
                document.getElementById("update_route").value = customer.route;
                document.getElementById("update_cus_status").value = customer.status;
                
                // Show modal
                var updateCustomerModal = new bootstrap.Modal(document.getElementById('updateCustomerModal'));
                updateCustomerModal.show();
            } catch (e) {
                console.error("Parse error:", e);
                console.error("Response text:", t);
                swal("Error", "Failed to load customer data: " + e.message, "error");
            }
        }
    };
    r.open("POST", "getCustomerData.php", true);
    r.send(formData);
}

// Update customer
function updateCustomer() {
    var cusId = document.getElementById("update_cus_id").value;
    var addressLine1 = document.getElementById("update_address_line1").value;
    var addressLine2 = document.getElementById("update_address_line2").value;
    var cusPhone = document.getElementById("update_cus_phone").value;
    var route = document.getElementById("update_route").value;
    var cusStatus = document.getElementById("update_cus_status").value;

    var formData = new FormData();
    formData.append("cus_id", cusId);
    formData.append("address_line1", addressLine1);
    formData.append("address_line2", addressLine2);
    formData.append("cus_phone", cusPhone);
    formData.append("route", route);
    formData.append("cus_status", cusStatus);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                var updateCustomerModal = bootstrap.Modal.getInstance(document.getElementById('updateCustomerModal'));
                updateCustomerModal.hide();
                loadCustomers(currentCustomerPage);
                swal("Success", "Customer updated successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "updateCustomerProcess.php", true);
    r.send(formData);
}

// Initialize customer management on page load if elements exist
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("cusid")) {
        loadNextCustomerId();
        loadCustomers(1);
    }
});

////////////////customer////////////////////

////////////////route////////////////////

// Load routes with pagination
let currentRoutePage = 1;
let routesPerPage = 20;

// Load next route ID on page load
function loadNextRouteId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("routeid").value = t;
        }
    };
    r.open("GET", "getNextRouteId.php", true);
    r.send();
}

// Load routes
function loadRoutes(page = 1) {
    currentRoutePage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("routes_per_page", routesPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("routetable").innerHTML = t;
        }
    };
    r.open("POST", "loadRoutesProcess.php", true);
    r.send(formData);
}

// Clear route fields
function clearRouteFields() {
    document.getElementById("routename").value = "";
    loadNextRouteId();
}

// Add route function
function addRoute() {
    var routeid = document.getElementById("routeid");
    var routename = document.getElementById("routename");

    var formData = new FormData();
    formData.append("routeid", routeid.value);
    formData.append("routename", routename.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearRouteFields();
                loadRoutes(currentRoutePage);
                swal("Success", "Route added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addRouteProcess.php", true);
    r.send(formData);
}

// Toggle route status
function toggleRouteStatus(routeId, currentStatus) {
    var newStatus = currentStatus == 1 ? 2 : 1;
    var statusText = newStatus == 1 ? "activate" : "deactivate";
    
    swal({
        title: "Are you sure?",
        text: "Do you want to " + statusText + " this route?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willChange) => {
        if (willChange) {
            var formData = new FormData();
            formData.append("route_id", routeId);
            formData.append("status", newStatus);
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        loadRoutes(currentRoutePage);
                        swal("Success", "Route status updated successfully", "success");
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "toggleRouteStatusProcess.php", true);
            r.send(formData);
        }
    });
}

// Initialize route management on page load if elements exist
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("routeid")) {
        loadNextRouteId();
        loadRoutes(1);
    }
});

////////////////route////////////////////

////////////////orderform////////////////////
// Store order items in memory
let orderItems = [];
let currentItemData = null;
let selectedItemType = null;

// Load customers by selected route
function loadCustomersByRoute() {
    var route = document.getElementById("order_route").value;
    var customerSelect = document.getElementById("order_customer");
    
    // Clear customer details
    document.getElementById("customer_address1").value = "";
    document.getElementById("customer_address2").value = "";
    document.getElementById("customer_phone").value = "";
    
    if (route === "") {
        customerSelect.innerHTML = '<option value="">Select Customer</option>';
        return;
    }
    
    var formData = new FormData();
    formData.append("route_id", route);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            customerSelect.innerHTML = t;
        }
    };
    r.open("POST", "loadCustomersByRoute.php", true);
    r.send(formData);
}

// Load customer details
function loadCustomerDetails() {
    var customer = document.getElementById("order_customer").value;
    
    if (customer === "") {
        document.getElementById("customer_address1").value = "";
        document.getElementById("customer_address2").value = "";
        document.getElementById("customer_phone").value = "";
        return;
    }
    
    var formData = new FormData();
    formData.append("customer_id", customer);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                } else {
                    document.getElementById("customer_address1").value = data.address_line1;
                    document.getElementById("customer_address2").value = data.address_line2;
                    document.getElementById("customer_phone").value = data.cus_phone;
                }
            } catch (e) {
                console.error("Error loading customer details:", e);
                swal("Error", "Failed to load customer details", "error");
            }
        }
    };
    r.open("POST", "getCustomerDetailsForOrder.php", true);
    r.send(formData);
}

// Get price field based on terms and VAT type
function getPriceField() {
    var terms = document.getElementById("order_terms").value;
    var vatType = document.getElementById("order_vat_type").value;
    
    if (!terms || !vatType) {
        return null;
    }
    
    // Determine price field based on terms and VAT type
    if (vatType === "vat") {
        return terms === "credit" ? "vat_credit_price" : "vat_cash_price";
    } else {
        return terms === "credit" ? "credit_price" : "cash_price";
    }
}

// Load item by code
function loadItemByCode() {
    var itemCode = document.getElementById("search_item_code").value;
    var terms = document.getElementById("order_terms").value;
    var vatType = document.getElementById("order_vat_type").value;
    var itemType = document.getElementById("order_item_type").value;
    
    if (itemCode === "") {
        document.getElementById("item_name_display").value = "";
        document.getElementById("item_unit_price").value = "";
        currentItemData = null;
        return;
    }
    
    if (itemType === "") {
        swal("Error", "Please select item type first", "error");
        document.getElementById("search_item_code").value = "";
        document.getElementById("item_name_display").value = "";
        document.getElementById("item_unit_price").value = "";
        currentItemData = null;
        return;
    }
    
    if (terms === "") {
        swal("Error", "Please select terms first", "error");
        document.getElementById("search_item_code").value = "";
        document.getElementById("item_name_display").value = "";
        document.getElementById("item_unit_price").value = "";
        currentItemData = null;
        return;
    }
    
    if (vatType === "") {
        swal("Error", "Please select VAT type first", "error");
        document.getElementById("search_item_code").value = "";
        document.getElementById("item_name_display").value = "";
        document.getElementById("item_unit_price").value = "";
        currentItemData = null;
        return;
    }
    
    var priceField = getPriceField();
    
    var formData = new FormData();
    formData.append("item_code", itemCode);
    formData.append("terms", terms);
    formData.append("vat_type", vatType);
    formData.append("item_type", itemType);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                    document.getElementById("item_name_display").value = "";
                    document.getElementById("item_unit_price").value = "";
                    currentItemData = null;
                } else {
                    document.getElementById("item_name_display").value = data.product_name;
                    document.getElementById("item_unit_price").value = data.price;
                    currentItemData = data;
                    calculateItemAmount();
                }
            } catch (e) {
                console.error("Error loading item:", e);
                console.error("Response:", t);
                swal("Error", "Failed to load item", "error");
            }
        }
    };
    r.open("POST", "getItemForOrder.php", true);
    r.send(formData);
}

// Calculate item amount
function calculateItemAmount() {
    var price = parseFloat(document.getElementById("item_unit_price").value) || 0;
    var qty = parseInt(document.getElementById("item_qty").value) || 0;
    return price * qty;
}

// Add item to order
function addItemToOrder() {
    if (currentItemData === null) {
        swal("Error", "Please select an item first", "error");
        return;
    }
    
    var qty = parseInt(document.getElementById("item_qty").value) || 0;
    
    if (qty <= 0) {
        swal("Error", "Please enter a valid quantity", "error");
        return;
    }
    
    var price = parseFloat(document.getElementById("item_unit_price").value);
    var amount = price * qty;
    
    // Check if item already exists (using item_id to handle duplicate item_codes)
    var existingIndex = orderItems.findIndex(item => item.item_id === currentItemData.item_id);
    
    if (existingIndex !== -1) {
        // Update quantity
        orderItems[existingIndex].qty += qty;
        orderItems[existingIndex].amount = orderItems[existingIndex].price * orderItems[existingIndex].qty;
    } else {
        // Add new item
        orderItems.push({
            item_id: currentItemData.item_id,
            item_code: currentItemData.item_code,
            product_name: currentItemData.product_name,
            price: price,
            qty: qty,
            amount: amount,
            sub_category_name: currentItemData.sub_category_name
        });
    }
    
    // Clear item fields
    document.getElementById("search_item_code").value = "";
    document.getElementById("item_name_display").value = "";
    document.getElementById("item_unit_price").value = "";
    document.getElementById("item_qty").value = "1";
    currentItemData = null;
    
    // Refresh table and summary
    refreshOrderItemsTable();
    updateItemsSummary();
    calculateOrderTotal();
}

// Remove item from order
function removeItemFromOrder(itemId) {
    orderItems = orderItems.filter(item => item.item_id !== itemId);
    refreshOrderItemsTable();
    updateItemsSummary();
    calculateOrderTotal();
}

// Refresh order items table
function refreshOrderItemsTable() {
    var tbody = document.getElementById("order_items_tbody");
    
    if (orderItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No items added</td></tr>';
        return;
    }
    
    var html = '';
    orderItems.forEach(function(item) {
        html += '<tr>';
        html += '<td>' + item.item_code + '</td>';
        html += '<td>' + item.product_name + '</td>';
        html += '<td>' + item.price.toFixed(2) + '</td>';
        html += '<td>' + item.qty + '</td>';
        html += '<td>' + item.amount.toFixed(2) + '</td>';
        html += '<td><button class="btn btn-sm btn-danger" onclick="removeItemFromOrder(' + item.item_id + ');">Remove</button></td>';
        html += '</tr>';
    });
    
    tbody.innerHTML = html;
}

// Update items summary by subcategory
function updateItemsSummary() {
    var summary = {};
    
    orderItems.forEach(function(item) {
        if (summary[item.sub_category_name]) {
            summary[item.sub_category_name]++;
        } else {
            summary[item.sub_category_name] = 1;
        }
    });
    
    var summaryDiv = document.getElementById("items_summary");
    
    if (Object.keys(summary).length === 0) {
        summaryDiv.innerHTML = '<p class="text-muted">No items added yet</p>';
        return;
    }
    
    var html = '<div class="row">';
    for (var subcat in summary) {
        html += '<div class="col-auto mb-2"><span class="badge bg-primary fs-6 p-2">' + subcat + ': ' + summary[subcat] + ' item(s)</span></div>';
    }
    html += '</div>';
    
    summaryDiv.innerHTML = html;
}

// Calculate order total
function calculateOrderTotal() {
    var subtotal = 0;
    orderItems.forEach(function(item) {
        subtotal += item.amount;
    });
    
    var discountAmount = parseFloat(document.getElementById("discount_amount").value) || 0;
    
    // Ensure discount doesn't exceed subtotal
    if (discountAmount > subtotal) {
        discountAmount = subtotal;
        document.getElementById("discount_amount").value = discountAmount.toFixed(2);
    }
    
    var total = subtotal - discountAmount;
    
    document.getElementById("order_subtotal").textContent = subtotal.toFixed(2);
    document.getElementById("order_discount").textContent = discountAmount.toFixed(2);
    document.getElementById("order_total").textContent = total.toFixed(2);
}

// Calculate discount amount from percentage
function calculateDiscountAmount() {
    var subtotal = parseFloat(document.getElementById("order_subtotal").textContent) || 0;
    var percent = parseFloat(document.getElementById("discount_percent").value) || 0;
    
    // Ensure percentage is between 0 and 100
    if (percent < 0) percent = 0;
    if (percent > 100) percent = 100;
    
    var amount = (subtotal * percent) / 100;
    
    document.getElementById("discount_amount").value = amount.toFixed(2);
    calculateOrderTotal();
}

// Calculate discount percentage from amount
function calculateDiscountPercent() {
    var subtotal = parseFloat(document.getElementById("order_subtotal").textContent) || 0;
    var amount = parseFloat(document.getElementById("discount_amount").value) || 0;
    
    // Ensure amount doesn't exceed subtotal
    if (amount > subtotal) {
        amount = subtotal;
        document.getElementById("discount_amount").value = amount.toFixed(2);
    }
    
    if (amount < 0) {
        amount = 0;
        document.getElementById("discount_amount").value = "0.00";
    }
    
    if (subtotal > 0) {
        var percent = (amount / subtotal) * 100;
        document.getElementById("discount_percent").value = percent.toFixed(2);
    } else {
        document.getElementById("discount_percent").value = "0.00";
    }
    
    calculateOrderTotal();
}

// Update item prices when terms or VAT type changes
function updateItemPrices() {
    if (orderItems.length > 0) {
        swal({
            title: "Warning",
            text: "Changing terms or VAT type will clear all items in the order. Continue?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willClear) => {
            if (willClear) {
                orderItems = [];
                refreshOrderItemsTable();
                updateItemsSummary();
                calculateOrderTotal();
            }
        });
    }
}

// Handle item type change
function handleItemTypeChange() {
    var newItemType = document.getElementById("order_item_type").value;
    
    if (newItemType === "") {
        selectedItemType = null;
        return;
    }
    
    // If items already added and type is changing
    if (orderItems.length > 0 && selectedItemType !== null && selectedItemType !== newItemType) {
        swal({
            title: "Change Item Type?",
            text: "Changing item type will clear all items in the order. Continue?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willClear) => {
            if (willClear) {
                orderItems = [];
                selectedItemType = newItemType;
                refreshOrderItemsTable();
                updateItemsSummary();
                calculateOrderTotal();
                
                // Clear item search fields
                document.getElementById("search_item_code").value = "";
                document.getElementById("item_name_display").value = "";
                document.getElementById("item_unit_price").value = "";
                document.getElementById("item_qty").value = "1";
                currentItemData = null;
            } else {
                // Revert to previous selection
                document.getElementById("order_item_type").value = selectedItemType;
            }
        });
    } else {
        selectedItemType = newItemType;
    }
}

// Save order
function saveOrder() {
    var ofId = document.getElementById("of_id").value;
    var cusId = document.getElementById("order_customer").value;
    var routeId = document.getElementById("order_route").value;
    var repId = document.getElementById("order_rep").value;
    var deliveryOnum = document.getElementById("delivery_onum").value;
    var vehicleNo = document.getElementById("vehicle_no").value;
    var terms = document.getElementById("order_terms").value;
    var vatType = document.getElementById("order_vat_type").value;
    var itemType = document.getElementById("order_item_type").value;
    var orderDate = document.getElementById("order_date").value;
    var discountAmount = parseFloat(document.getElementById("discount_amount").value) || 0;
    
    // Validations
    if (!ofId) {
        swal("Error", "Order Form ID is missing", "error");
        return;
    }
    if (!routeId) {
        swal("Error", "Please select a route", "error");
        return;
    }
    if (!cusId) {
        swal("Error", "Please select a customer", "error");
        return;
    }
    if (!repId) {
        swal("Error", "Please select a sales representative", "error");
        return;
    }
    if (!deliveryOnum) {
        swal("Error", "Please enter delivery order number", "error");
        return;
    }
    if (!vehicleNo) {
        swal("Error", "Please enter vehicle number", "error");
        return;
    }
    if (!terms) {
        swal("Error", "Please select terms", "error");
        return;
    }
    if (!vatType) {
        swal("Error", "Please select VAT type", "error");
        return;
    }
    if (!itemType) {
        swal("Error", "Please select item type", "error");
        return;
    }
    if (orderItems.length === 0) {
        swal("Error", "Please add at least one item", "error");
        return;
    }
    
    // Confirm save
    swal({
        title: "Confirm Order",
        text: "Are you sure you want to save this order?",
        icon: "info",
        buttons: true,
    })
    .then((willSave) => {
        if (willSave) {
            var formData = new FormData();
            formData.append("of_id", ofId);
            formData.append("cus_id", cusId);
            formData.append("route_id", routeId);
            formData.append("rep_id", repId);
            formData.append("delivery_onum", deliveryOnum);
            formData.append("vehicle_no", vehicleNo);
            formData.append("terms", terms);
            formData.append("vat_type", vatType);
            formData.append("order_date", orderDate);
            formData.append("discount", discountAmount);
            formData.append("order_items", JSON.stringify(orderItems));
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        swal("Success", "Order saved successfully", "success");
                        clearOrderForm();
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "saveOrderProcess.php", true);
            r.send(formData);
        }
    });
}

// Load next order form ID
function loadNextOrderId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("of_id").value = t;
        }
    };
    r.open("GET", "getNextOrderId.php", true);
    r.send();
}

// Clear order form
function clearOrderForm() {
    document.getElementById("order_route").value = "";
    document.getElementById("order_customer").innerHTML = '<option value="">Select Customer</option>';
    document.getElementById("customer_address1").value = "";
    document.getElementById("customer_address2").value = "";
    document.getElementById("customer_phone").value = "";
    document.getElementById("delivery_onum").value = "";
    document.getElementById("vehicle_no").value = "";
    document.getElementById("order_terms").value = "";
    document.getElementById("order_vat_type").value = "";
    document.getElementById("order_rep").value = "";
    document.getElementById("order_item_type").value = "";
    document.getElementById("search_item_code").value = "";
    document.getElementById("item_name_display").value = "";
    document.getElementById("item_unit_price").value = "";
    document.getElementById("item_qty").value = "1";
    document.getElementById("discount_percent").value = "";
    document.getElementById("discount_amount").value = "";
    
    orderItems = [];
    currentItemData = null;
    selectedItemType = null;
    
    refreshOrderItemsTable();
    updateItemsSummary();
    calculateOrderTotal();
    loadNextOrderId();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize order form if elements exist
    if (document.getElementById("of_id")) {
        loadNextOrderId();
        refreshOrderItemsTable();
        updateItemsSummary();
        calculateOrderTotal();
    }
});

////////////////orderform - edit////////////////////

// Store edit order items
let editOrderItems = [];
let editCurrentItemData = null;

// Open edit order modal
function openEditOrderModal() {
    var editModal = new bootstrap.Modal(document.getElementById('editOrderModal'));
    editModal.show();
    
    // Reset modal
    document.getElementById("edit_search_of_id").value = "";
    document.getElementById("edit_order_details_section").style.display = "none";
    document.getElementById("edit_update_btn").style.display = "none";
    editOrderItems = [];
    editCurrentItemData = null;
}

// Search order for editing
function searchOrderForEdit() {
    var ofId = document.getElementById("edit_search_of_id").value;
    
    if (!ofId) {
        swal("Error", "Please enter Order Form ID", "error");
        return;
    }
    
    var formData = new FormData();
    formData.append("of_id", ofId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                    document.getElementById("edit_order_details_section").style.display = "none";
                    document.getElementById("edit_update_btn").style.display = "none";
                } else {
                    loadOrderDataForEdit(data);
                }
            } catch (e) {
                console.error("Parse error:", e);
                console.error("Response:", t);
                swal("Error", "Failed to load order data", "error");
            }
        }
    };
    r.open("POST", "getOrderForEdit.php", true);
    r.send(formData);
}

// Load order data into edit form
function loadOrderDataForEdit(data) {
    // Show details section
    document.getElementById("edit_order_details_section").style.display = "block";
    document.getElementById("edit_update_btn").style.display = "block";
    
    // Load header data
    document.getElementById("edit_of_id").value = data.header.of_id;
    document.getElementById("edit_route_name").value = data.header.route_name;
    document.getElementById("edit_customer_name").value = data.header.cus_name;
    document.getElementById("edit_customer_address1").value = data.header.address_line1;
    document.getElementById("edit_customer_address2").value = data.header.address_line2;
    document.getElementById("edit_customer_phone").value = data.header.cus_phone;
    document.getElementById("edit_order_date").value = data.header.date;
    document.getElementById("edit_delivery_onum").value = data.header.delivery_onum;
    document.getElementById("edit_order_terms").value = data.header.term;
    document.getElementById("edit_order_vat_type").value = data.header.vat_type;
    document.getElementById("edit_vehicle_no").value = data.header.vehicle_no;
    document.getElementById("edit_rep_name").value = data.header.rep_name;
    document.getElementById("edit_discount_amount").value = data.header.discount;
    
    // Load items
    editOrderItems = data.items.map(item => ({
        item_id: item.item_id,
        item_code: item.item_code,
        product_name: item.product_name,
        price: parseFloat(item.price),
        qty: parseInt(item.qty),
        amount: parseFloat(item.price) * parseInt(item.qty),
        sub_category_name: item.sub_category_name
    }));
    
    // Calculate discount percentage
    var subtotal = editOrderItems.reduce((sum, item) => sum + item.amount, 0);
    if (subtotal > 0) {
        var discountPercent = (parseFloat(data.header.discount) / subtotal) * 100;
        document.getElementById("edit_discount_percent").value = discountPercent.toFixed(2);
    }
    
    // Refresh displays
    refreshEditOrderItemsTable();
    updateEditItemsSummary();
    calculateEditOrderTotal();
}

// Get price field for edit
function getEditPriceField() {
    var terms = document.getElementById("edit_order_terms").value;
    var vatType = document.getElementById("edit_order_vat_type").value;
    
    if (!terms || !vatType) {
        return null;
    }
    
    if (vatType === "vat") {
        return terms === "credit" ? "vat_credit_price" : "vat_cash_price";
    } else {
        return terms === "credit" ? "credit_price" : "cash_price";
    }
}

// Load item by code for edit
function loadEditItemByCode() {
    var itemCode = document.getElementById("edit_search_item_code").value;
    var terms = document.getElementById("edit_order_terms").value;
    var vatType = document.getElementById("edit_order_vat_type").value;
    
    if (itemCode === "") {
        document.getElementById("edit_item_name_display").value = "";
        document.getElementById("edit_item_unit_price").value = "";
        editCurrentItemData = null;
        return;
    }
    
    if (terms === "") {
        swal("Error", "Terms not selected", "error");
        document.getElementById("edit_search_item_code").value = "";
        document.getElementById("edit_item_name_display").value = "";
        document.getElementById("edit_item_unit_price").value = "";
        editCurrentItemData = null;
        return;
    }
    
    if (vatType === "") {
        swal("Error", "VAT type not selected", "error");
        document.getElementById("edit_search_item_code").value = "";
        document.getElementById("edit_item_name_display").value = "";
        document.getElementById("edit_item_unit_price").value = "";
        editCurrentItemData = null;
        return;
    }
    
    var formData = new FormData();
    formData.append("item_code", itemCode);
    formData.append("terms", terms);
    formData.append("vat_type", vatType);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                    document.getElementById("edit_item_name_display").value = "";
                    document.getElementById("edit_item_unit_price").value = "";
                    editCurrentItemData = null;
                } else {
                    document.getElementById("edit_item_name_display").value = data.product_name;
                    document.getElementById("edit_item_unit_price").value = data.price;
                    editCurrentItemData = data;
                }
            } catch (e) {
                console.error("Error loading item:", e);
                swal("Error", "Failed to load item", "error");
            }
        }
    };
    r.open("POST", "getItemForOrder.php", true);
    r.send(formData);
}

// Add item to edit order
function addEditItemToOrder() {
    if (editCurrentItemData === null) {
        swal("Error", "Please select an item first", "error");
        return;
    }
    
    var qty = parseInt(document.getElementById("edit_item_qty").value) || 0;
    
    if (qty <= 0) {
        swal("Error", "Please enter a valid quantity", "error");
        return;
    }
    
    var price = parseFloat(document.getElementById("edit_item_unit_price").value);
    var amount = price * qty;
    
    // Check if item already exists
    var existingIndex = editOrderItems.findIndex(item => item.item_id === editCurrentItemData.item_id);
    
    if (existingIndex !== -1) {
        // Update quantity
        editOrderItems[existingIndex].qty += qty;
        editOrderItems[existingIndex].amount = editOrderItems[existingIndex].price * editOrderItems[existingIndex].qty;
    } else {
        // Add new item
        editOrderItems.push({
            item_id: editCurrentItemData.item_id,
            item_code: editCurrentItemData.item_code,
            product_name: editCurrentItemData.product_name,
            price: price,
            qty: qty,
            amount: amount,
            sub_category_name: editCurrentItemData.sub_category_name
        });
    }
    
    // Clear item fields
    document.getElementById("edit_search_item_code").value = "";
    document.getElementById("edit_item_name_display").value = "";
    document.getElementById("edit_item_unit_price").value = "";
    document.getElementById("edit_item_qty").value = "1";
    editCurrentItemData = null;
    
    // Refresh displays
    refreshEditOrderItemsTable();
    updateEditItemsSummary();
    calculateEditOrderTotal();
}

// Remove item from edit order
function removeEditItemFromOrder(itemId) {
    editOrderItems = editOrderItems.filter(item => item.item_id !== itemId);
    refreshEditOrderItemsTable();
    updateEditItemsSummary();
    calculateEditOrderTotal();
}

// Refresh edit order items table
function refreshEditOrderItemsTable() {
    var tbody = document.getElementById("edit_order_items_tbody");
    
    if (editOrderItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No items in order</td></tr>';
        return;
    }
    
    var html = '';
    editOrderItems.forEach(function(item) {
        html += '<tr>';
        html += '<td>' + item.item_code + '</td>';
        html += '<td>' + item.product_name + '</td>';
        html += '<td>' + item.price.toFixed(2) + '</td>';
        html += '<td>' + item.qty + '</td>';
        html += '<td>' + item.amount.toFixed(2) + '</td>';
        html += '<td><button class="btn btn-sm btn-danger" onclick="removeEditItemFromOrder(' + item.item_id + ');">Remove</button></td>';
        html += '</tr>';
    });
    
    tbody.innerHTML = html;
}

// Update items summary for edit
function updateEditItemsSummary() {
    var summary = {};
    
    editOrderItems.forEach(function(item) {
        if (summary[item.sub_category_name]) {
            summary[item.sub_category_name]++;
        } else {
            summary[item.sub_category_name] = 1;
        }
    });
    
    var summaryDiv = document.getElementById("edit_items_summary");
    
    if (Object.keys(summary).length === 0) {
        summaryDiv.innerHTML = '<p class="text-muted">No items in order</p>';
        return;
    }
    
    var html = '<div class="row">';
    for (var subcat in summary) {
        html += '<div class="col-auto mb-2"><span class="badge bg-primary fs-6 p-2">' + subcat + ': ' + summary[subcat] + ' item(s)</span></div>';
    }
    html += '</div>';
    
    summaryDiv.innerHTML = html;
}

// Calculate edit order total
function calculateEditOrderTotal() {
    var subtotal = 0;
    editOrderItems.forEach(function(item) {
        subtotal += item.amount;
    });
    
    var discountAmount = parseFloat(document.getElementById("edit_discount_amount").value) || 0;
    
    if (discountAmount > subtotal) {
        discountAmount = subtotal;
        document.getElementById("edit_discount_amount").value = discountAmount.toFixed(2);
    }
    
    var total = subtotal - discountAmount;
    
    document.getElementById("edit_order_subtotal").textContent = subtotal.toFixed(2);
    document.getElementById("edit_order_discount").textContent = discountAmount.toFixed(2);
    document.getElementById("edit_order_total").textContent = total.toFixed(2);
}

// Calculate edit discount amount from percentage
function calculateEditDiscountAmount() {
    var subtotal = parseFloat(document.getElementById("edit_order_subtotal").textContent) || 0;
    var percent = parseFloat(document.getElementById("edit_discount_percent").value) || 0;
    
    if (percent < 0) percent = 0;
    if (percent > 100) percent = 100;
    
    var amount = (subtotal * percent) / 100;
    
    document.getElementById("edit_discount_amount").value = amount.toFixed(2);
    calculateEditOrderTotal();
}

// Calculate edit discount percentage from amount
function calculateEditDiscountPercent() {
    var subtotal = parseFloat(document.getElementById("edit_order_subtotal").textContent) || 0;
    var amount = parseFloat(document.getElementById("edit_discount_amount").value) || 0;
    
    if (amount > subtotal) {
        amount = subtotal;
        document.getElementById("edit_discount_amount").value = amount.toFixed(2);
    }
    
    if (amount < 0) {
        amount = 0;
        document.getElementById("edit_discount_amount").value = "0.00";
    }
    
    if (subtotal > 0) {
        var percent = (amount / subtotal) * 100;
        document.getElementById("edit_discount_percent").value = percent.toFixed(2);
    } else {
        document.getElementById("edit_discount_percent").value = "0.00";
    }
    
    calculateEditOrderTotal();
}

// Update prices when terms or VAT type changes in edit
function updateEditTermsPrices() {
    var newTerms = document.getElementById("edit_order_terms").value;
    var newVatType = document.getElementById("edit_order_vat_type").value;
    
    if (newTerms === "" || newVatType === "") {
        return;
    }
    
    if (editOrderItems.length > 0) {
        swal({
            title: "Update Prices",
            text: "Do you want to update all item prices according to the new terms and VAT type?",
            icon: "warning",
            buttons: ["No", "Yes"],
        })
        .then((willUpdate) => {
            if (willUpdate) {
                updateAllEditItemPrices(newTerms, newVatType);
            }
        });
    }
}

// Update all item prices based on new terms and VAT type
function updateAllEditItemPrices(newTerms, newVatType) {
    var itemIds = editOrderItems.map(item => item.item_id);
    
    var formData = new FormData();
    formData.append("item_ids", JSON.stringify(itemIds));
    formData.append("terms", newTerms);
    formData.append("vat_type", newVatType);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var priceData = JSON.parse(t);
                
                if (priceData.error) {
                    swal("Error", priceData.error, "error");
                } else {
                    // Update prices
                    editOrderItems.forEach(function(item) {
                        if (priceData[item.item_id]) {
                            item.price = parseFloat(priceData[item.item_id]);
                            item.amount = item.price * item.qty;
                        }
                    });
                    
                    refreshEditOrderItemsTable();
                    calculateEditOrderTotal();
                    swal("Success", "Prices updated successfully", "success");
                }
            } catch (e) {
                console.error("Error updating prices:", e);
                swal("Error", "Failed to update prices", "error");
            }
        }
    };
    r.open("POST", "updateItemPricesForEdit.php", true);
    r.send(formData);
}

// Update order
function updateOrder() {
    var ofId = document.getElementById("edit_of_id").value;
    var terms = document.getElementById("edit_order_terms").value;
    var vatType = document.getElementById("edit_order_vat_type").value;
    var discountAmount = parseFloat(document.getElementById("edit_discount_amount").value) || 0;
    
    // Validations
    if (!ofId) {
        swal("Error", "Order Form ID is missing", "error");
        return;
    }
    if (!terms) {
        swal("Error", "Please select terms", "error");
        return;
    }
    if (!vatType) {
        swal("Error", "Please select VAT type", "error");
        return;
    }
    if (editOrderItems.length === 0) {
        swal("Error", "Order must have at least one item", "error");
        return;
    }
    
    swal({
        title: "Confirm Update",
        text: "Are you sure you want to update this order?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willUpdate) => {
        if (willUpdate) {
            var formData = new FormData();
            formData.append("of_id", ofId);
            formData.append("terms", terms);
            formData.append("vat_type", vatType);
            formData.append("discount", discountAmount);
            formData.append("order_items", JSON.stringify(editOrderItems));
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        swal("Success", "Order updated successfully", "success");
                        var editModal = bootstrap.Modal.getInstance(document.getElementById('editOrderModal'));
                        editModal.hide();
                        
                        // Reset edit form
                        document.getElementById("edit_order_details_section").style.display = "none";
                        document.getElementById("edit_update_btn").style.display = "none";
                        editOrderItems = [];
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "updateOrderProcess.php", true);
            r.send(formData);
        }
    });
}

////////////////orderform - edit////////////////////

////////////////orderform - print////////////////////

// Store print order data
let printOrderData = null;

// Open print order modal
function openPrintOrderModal() {
    var printModal = new bootstrap.Modal(document.getElementById('printOrderModal'));
    printModal.show();
    
    // Reset modal
    document.getElementById("print_search_of_id").value = "";
    document.getElementById("print_order_preview_section").style.display = "none";
    printOrderData = null;
}

// Search order for printing
function searchOrderForPrint() {
    var ofId = document.getElementById("print_search_of_id").value;
    
    if (!ofId) {
        swal("Error", "Please enter Order Form ID", "error");
        return;
    }
    
    var formData = new FormData();
    formData.append("of_id", ofId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                    document.getElementById("print_order_preview_section").style.display = "none";
                    printOrderData = null;
                } else {
                    printOrderData = data;
                    document.getElementById("print_preview_of_id").textContent = data.header.of_id;
                    document.getElementById("print_preview_customer_name").textContent = data.header.cus_name;
                    document.getElementById("print_order_preview_section").style.display = "block";
                }
            } catch (e) {
                console.error("Parse error:", e);
                console.error("Response:", t);
                swal("Error", "Failed to load order data", "error");
            }
        }
    };
    r.open("POST", "getOrderForPrint.php", true);
    r.send(formData);
}

// Print order form
function printOrderForm() {
    if (!printOrderData) {
        swal("Error", "No order data to print", "error");
        return;
    }
    
    var header = printOrderData.header;
    var items = printOrderData.items;
    
    // Generate print HTML
    var printHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Order Form - ${header.of_id}</title>
            <style>
                @page {
                    size: 14cm 28.7cm;
                    margin: 20mm;
                }
                
                body {
                    font-family: Arial, sans-serif;
                    font-size: 12pt;
                    line-height: 1.4;
                    color: #000;
                }
                
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #000;
                    padding-bottom: 15px;
                }
                
                .header h1 {
                    margin: 0;
                    font-size: 18pt;
                    font-weight: bold;
                }
                
                .header h2 {
                    margin: 5px 0 0 0;
                    font-size: 14pt;
                    font-weight: normal;
                }
                
                .details-section {
                    display: table;
                    width: 100%;
                    margin-bottom: 30px;
                }
                
                .customer-details {
                    display: table-cell;
                    width: 50%;
                    vertical-align: top;
                }
                
                .order-details {
                    display: table-cell;
                    width: 50%;
                    vertical-align: top;
                    text-align: right;
                }
                
                .details-section p {
                    margin: 5px 0;
                }
                
                .details-section strong {
                    font-weight: bold;
                }
                
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }
                
                table th {
                    background-color: #f0f0f0;
                    border: 1px solid #000;
                    padding: 10px;
                    text-align: left;
                    font-weight: bold;
                }
                
                table td {
                    border: 1px solid #000;
                    padding: 8px;
                }
                
                .text-center {
                    text-align: center;
                }
                
                .text-right {
                    text-align: right;
                }
                
                @media print {
                    body {
                        margin: 0;
                    }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>ORDER FORM</h1>
                <h2>ANANDA PRINTERS, BOOK SHOP AND PUBLISHERS</h2>
            </div>
            
            <div class="details-section">
                <div class="customer-details">
                    <p><strong>Date:</strong> ${new Date().toLocaleDateString()}</p>
                    <p><strong>Customer Name:</strong> ${header.cus_name}</p>
                    <p><strong>Address:</strong> ${header.address_line1}</p>
                    <p>${header.address_line2}</p>
                    <p><strong>Phone:</strong> ${header.cus_phone}</p>
                </div>
                
                <div class="order-details">
                    <p><strong>Order Form ID:</strong> ${header.of_id}</p>
                    <p><strong>Order Date:</strong> ${header.date}</p>
                    <p><strong>Last Updated:</strong> ${header.updated_on || 'N/A'}</p>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 15%;">Item Code</th>
                        <th class="text-center" style="width: 15%;">Quantity</th>
                        <th>Item Name</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    // Add items to table
    items.forEach(function(item) {
        printHTML += `
                    <tr>
                        <td class="text-center">${item.item_code}</td>
                        <td class="text-center">${item.qty}</td>
                        <td>${item.product_name}</td>
                    </tr>
        `;
    });
    
    printHTML += `
                </tbody>
            </table>
        </body>
        </html>
    `;
    
    // Open print window
    var printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(printHTML);
    printWindow.document.close();
    
    // Wait for content to load then print
    printWindow.onload = function() {
        printWindow.focus();
        printWindow.print();
        // Close modal after printing
        var printModal = bootstrap.Modal.getInstance(document.getElementById('printOrderModal'));
        printModal.hide();
    };
}

////////////////orderform - print////////////////////

////////////////categories////////////////////

// Categories Management
let currentCategoryPage = 1;
let categoriesPerPage = 20;

// Load next category ID
function loadNextCategoryId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("categoryid").value = t;
        }
    };
    r.open("GET", "getNextCategoryId.php", true);
    r.send();
}

// Load categories
function loadCategories(page = 1) {
    currentCategoryPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("categories_per_page", categoriesPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("categorytable").innerHTML = t;
        }
    };
    r.open("POST", "loadCategoriesProcess.php", true);
    r.send(formData);
}

// Clear category fields
function clearCategoryFields() {
    document.getElementById("categoryname").value = "";
    loadNextCategoryId();
}

// Add category
function addCategory() {
    var categoryid = document.getElementById("categoryid");
    var categoryname = document.getElementById("categoryname");

    var formData = new FormData();
    formData.append("categoryid", categoryid.value);
    formData.append("categoryname", categoryname.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearCategoryFields();
                loadCategories(currentCategoryPage);
                loadCategoriesForSubCategory(); // Refresh category dropdown
                swal("Success", "Category added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addCategoryProcess.php", true);
    r.send(formData);
}

// Toggle category status
function toggleCategoryStatus(categoryId, currentStatus) {
    var newStatus = currentStatus == 1 ? 2 : 1;
    var statusText = newStatus == 1 ? "activate" : "deactivate";
    
    swal({
        title: "Are you sure?",
        text: "Do you want to " + statusText + " this category?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willChange) => {
        if (willChange) {
            var formData = new FormData();
            formData.append("category_id", categoryId);
            formData.append("status", newStatus);
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        loadCategories(currentCategoryPage);
                        swal("Success", "Category status updated successfully", "success");
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "toggleCategoryStatusProcess.php", true);
            r.send(formData);
        }
    });
}

// Sub Categories Management
let currentSubCategoryPage = 1;
let subCategoriesPerPage = 20;

// Load next sub category ID
function loadNextSubCategoryId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("subcategoryid").value = t;
        }
    };
    r.open("GET", "getNextSubCategoryId.php", true);
    r.send();
}

// Load categories for sub category dropdown
function loadCategoriesForSubCategory() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("subcat_category").innerHTML = t;
        }
    };
    r.open("GET", "loadCategoriesForDropdown.php", true);
    r.send();
}

// Load sub categories
function loadSubCategories(page = 1) {
    currentSubCategoryPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("subcategories_per_page", subCategoriesPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("subcategorytable").innerHTML = t;
        }
    };
    r.open("POST", "loadSubCategoriesProcess.php", true);
    r.send(formData);
}

// Clear sub category fields
function clearSubCategoryFields() {
    document.getElementById("subcategoryname").value = "";
    document.getElementById("subcat_category").value = "";
    loadNextSubCategoryId();
}

// Add sub category
function addSubCategory() {
    var subcategoryid = document.getElementById("subcategoryid");
    var subcategoryname = document.getElementById("subcategoryname");
    var category = document.getElementById("subcat_category");

    var formData = new FormData();
    formData.append("subcategoryid", subcategoryid.value);
    formData.append("subcategoryname", subcategoryname.value);
    formData.append("category", category.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearSubCategoryFields();
                loadSubCategories(currentSubCategoryPage);
                swal("Success", "Sub category added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addSubCategoryProcess.php", true);
    r.send(formData);
}

// Toggle sub category status
function toggleSubCategoryStatus(subCategoryId, currentStatus) {
    var newStatus = currentStatus == 1 ? 2 : 1;
    var statusText = newStatus == 1 ? "activate" : "deactivate";
    
    swal({
        title: "Are you sure?",
        text: "Do you want to " + statusText + " this sub category?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willChange) => {
        if (willChange) {
            var formData = new FormData();
            formData.append("subcategory_id", subCategoryId);
            formData.append("status", newStatus);
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        loadSubCategories(currentSubCategoryPage);
                        swal("Success", "Sub category status updated successfully", "success");
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "toggleSubCategoryStatusProcess.php", true);
            r.send(formData);
        }
    });
}

// Initialize on page load 
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("categoryid")) {
        loadNextCategoryId();
        loadCategories(1);
    }
    if (document.getElementById("subcategoryid")) {
        loadNextSubCategoryId();
        loadCategoriesForSubCategory();
        loadSubCategories(1);
    }
});

////////////////categories////////////////////

////////////////invoice////////////////////
// Invoice Management
let currentInvoicePage = 1;
let invoicePerPage = 20;
let invoiceSearchTerm = '';

// Load order forms for invoice
function loadOrderFormsForInvoice(page = 1) {
    currentInvoicePage = page;
    
    var sortOrder = document.getElementById("invoice_sort").value;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("per_page", invoicePerPage);
    formData.append("sort_order", sortOrder);
    formData.append("search_term", invoiceSearchTerm);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                renderOrderFormsGrid(data.orders);
                renderInvoicePagination(data.total_pages, page);
            } catch (e) {
                console.error("Error loading order forms:", e);
                document.getElementById("orderforms_grid").innerHTML = '<div class="col-12"><div class="alert alert-danger">Failed to load order forms</div></div>';
            }
        }
    };
    r.open("POST", "loadOrderFormsForInvoice.php", true);
    r.send(formData);
}

// Search order forms
function searchOrderForms() {
    invoiceSearchTerm = document.getElementById("invoice_search").value;
    loadOrderFormsForInvoice(1);
}

// Reset search
function resetInvoiceSearch() {
    document.getElementById("invoice_search").value = "";
    document.getElementById("invoice_sort").value = "DESC";
    invoiceSearchTerm = '';
    loadOrderFormsForInvoice(1);
}

// Render order forms grid
function renderOrderFormsGrid(orders) {
    var grid = document.getElementById("orderforms_grid");
    
    if (orders.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-info text-center">No pending order forms found</div></div>';
        return;
    }
    
    var html = '';
    orders.forEach(function(order) {
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Order #${order.of_id}</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Customer:</strong> ${order.cus_name}</p>
                        <p class="mb-2"><strong>Route:</strong> ${order.route_name}</p>
                        <p class="mb-2"><strong>Date:</strong> ${order.date}</p>
                        <p class="mb-2"><strong>Delivery No:</strong> ${order.delivery_onum}</p>
                        <p class="mb-2"><strong>Items:</strong> ${order.item_count}</p>
                        <p class="mb-0"><strong>Total:</strong> Rs. ${parseFloat(order.total_amount).toFixed(2)}</p>
                    </div>
                    <div class="card-footer bg-light">
                        <button class="btn btn-success btn-sm w-100" onclick="openFinalizeModal('${order.of_id}');">
                            <i class="bi bi-check-circle"></i> Finalize Invoice
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}

// Render pagination
function renderInvoicePagination(totalPages, currentPage) {
    var pagination = document.getElementById("invoice_pagination");
    
    if (totalPages <= 1) {
        pagination.innerHTML = '';
        return;
    }
    
    var html = '<ul class="pagination justify-content-center">';
    
    // Previous button
    html += `<li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadOrderFormsForInvoice(${currentPage - 1}); return false;">Previous</a>
             </li>`;
    
    // Page numbers
    var startPage = Math.max(1, currentPage - 2);
    var endPage = Math.min(totalPages, currentPage + 2);
    
    if (startPage > 1) {
        html += '<li class="page-item"><a class="page-link" href="#" onclick="loadOrderFormsForInvoice(1); return false;">1</a></li>';
        if (startPage > 2) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for (var i = startPage; i <= endPage; i++) {
        var active = i === currentPage ? 'active' : '';
        html += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="loadOrderFormsForInvoice(${i}); return false;">${i}</a></li>`;
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        html += `<li class="page-item"><a class="page-link" href="#" onclick="loadOrderFormsForInvoice(${totalPages}); return false;">${totalPages}</a></li>`;
    }
    
    // Next button
    html += `<li class="page-item ${currentPage >= totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadOrderFormsForInvoice(${currentPage + 1}); return false;">Next</a>
             </li>`;
    
    html += '</ul>';
    pagination.innerHTML = html;
}

// Open finalize modal
function openFinalizeModal(ohId) {
    document.getElementById("finalize_oh_id").value = ohId;
    document.getElementById("finalize_order_no").value = "";
    
    var modal = new bootstrap.Modal(document.getElementById('finalizeInvoiceModal'));
    modal.show();
}

// Proceed to finalize invoice
function proceedFinalizeInvoice() {
    var ohId = document.getElementById("finalize_oh_id").value;
    var orderNo = document.getElementById("finalize_order_no").value;
    
    // Validation
    if (!orderNo) {
        swal("Error", "Please enter order number", "error");
        return;
    }
    
    if (!/^\d+$/.test(orderNo)) {
        swal("Error", "Order number must contain only numbers", "error");
        return;
    }
    
    var orderNoInt = parseInt(orderNo);
    if (orderNoInt < 0 || orderNoInt > 999) {
        swal("Error", "Order number must be between 0 and 999", "error");
        return;
    }
    
    // Confirmation
    swal({
        title: "Confirm Invoice",
        text: "Are you sure you want to finalize this invoice? This action cannot be undone.",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willFinalize) => {
        if (willFinalize) {
            finalizeInvoice(ohId, orderNo);
        }
    });
}

// Finalize invoice
function finalizeInvoice(ohId, orderNo) {
    var formData = new FormData();
    formData.append("oh_id", ohId);
    formData.append("order_no", orderNo);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var response = JSON.parse(t);
                if (response.success) {
                    // Close modal
                    var modal = bootstrap.Modal.getInstance(document.getElementById('finalizeInvoiceModal'));
                    modal.hide();
                    
                    // Reload order forms
                    loadOrderFormsForInvoice(currentInvoicePage);
                    
                    // Show success and ask to print
                    swal({
                        title: "Success",
                        text: "Invoice created successfully! Do you want to print it now?",
                        icon: "success",
                        buttons: ["Later", "Print Now"],
                    })
                    .then((willPrint) => {
                        if (willPrint) {
                            printInvoice(response.invoice_id);
                        }
                    });
                } else {
                    swal("Error", response.error, "error");
                }
            } catch (e) {
                console.error("Error:", e);
                console.error("Response:", t);
                swal("Error", "Failed to finalize invoice", "error");
            }
        }
    };
    r.open("POST", "finalizeInvoiceProcess.php", true);
    r.send(formData);
}

// Print invoice
function printInvoice(invoiceId) {
    var formData = new FormData();
    formData.append("invoice_id", invoiceId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                } else {
                    generateInvoicePrint(data);
                }
            } catch (e) {
                console.error("Error:", e);
                swal("Error", "Failed to load invoice data", "error");
            }
        }
    };
    r.open("POST", "getInvoiceForPrint.php", true);
    r.send(formData);
}

// Generate invoice print
function generateInvoicePrint(data) {
    var invoice = data.invoice;
    var items = data.items;
    
    // Count special subcategories
    var pictureCount = 0, chartCount = 0, wrappingCount = 0;
    items.forEach(function(item) {
        if (item.sub_category_name === 'PICTURE PAPER') pictureCount += parseInt(item.qty);
        if (item.sub_category_name === 'CHART') chartCount += parseInt(item.qty);
        if (item.sub_category_name === 'WRAPPING') wrappingCount += parseInt(item.qty);
    });
    
    // Calculate totals
    var subtotal = items.reduce((sum, item) => sum + (parseFloat(item.price) * parseInt(item.qty)), 0);
    var discount = parseFloat(invoice.discount);
    var netTotal = subtotal - discount;
    
    // Sort items by item code ascending
    items.sort((a, b) => a.item_code.localeCompare(b.item_code));
    
    var printHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Invoice - ${String(invoice.invoice_id).padStart(6, '0')}</title>
            <style>
                @page {
                    size: 14cm 28.7cm;
                    margin: 0;
                }
                
                body {
                    margin: 0;
                    padding: 0;
                    font-family: 'Courier New', monospace;
                    font-size: 9pt;
                    width: 14cm;
                    height: 28.7cm;
                    position: relative;
                }
                
                .field {
                    position: absolute;
                }
                
                .invoice-number {
                    left: 10.5cm;
                    top: 2.8cm;
                    width: 2.8cm;
                    text-align: center;
                    font-weight: bold;
                    font-size: 11pt;
                }
                
                .customer-name {
                    left: 3.5cm;
                    top: 3.5cm;
                }
                
                .customer-address {
                    left: 3.5cm;
                    top: 4.3cm;
                    max-width: 7cm;
                }
                
                .phone {
                    left: 3.5cm;
                    top: 5.7cm;
                }
                
                .current-date {
                    left: 11.5cm;
                    top: 3.5cm;
                }
                
                .route {
                    left: 11.5cm;
                    top: 4cm;
                }
                
                .sales-rep {
                    left: 11.5cm;
                    top: 4.6cm;
                }
                
                .term {
                    left: 11.5cm;
                    top: 5.7cm;
                }
                
                .order-number {
                    left: 11.5cm;
                    top: 6.2cm;
                }
                
                .items-table {
                    position: absolute;
                    left: 0.7cm;
                    top: 6.7cm;
                    width: 12.6cm;
                }
                
                .items-table table {
                    width: 100%;
                    border-collapse: collapse;
                }
                
                .items-table td {
                    padding: 2px 0;
                    vertical-align: top;
                }
                
                .col-code { width: 2cm; }
                .col-qty { width: 1cm; text-align: center; }
                .col-name { width: 6cm; }
                .col-price { width: 1.5cm; text-align: right; }
                .col-total { width: 2cm; text-align: right; }
                
                .totals {
                    position: absolute;
                    right: 0.7cm;
                    text-align: right;
                }
                
                .totals-line {
                    margin: 3px 0;
                }
                
                .special-counts {
                    position: absolute;
                    left: 0.7cm;
                }
                
                .footer-text {
                    position: absolute;
                    bottom: 1.8cm;
                    left: 0.7cm;
                    font-size: 7pt;
                    color: #666;
                }
                
                @media print {
                    body { margin: 0; }
                }
            </style>
        </head>
        <body>
            <div class="field invoice-number">${String(invoice.invoice_id).padStart(6, '0')}</div>
            <div class="field customer-name">${invoice.cus_name}</div>
            <div class="field customer-address">${invoice.address_line1}<br>${invoice.address_line2}</div>
            <div class="field phone">${invoice.cus_phone}</div>
            <div class="field current-date">${new Date().toLocaleDateString('en-GB')}</div>
            <div class="field route">${invoice.route_name}</div>
            <div class="field sales-rep">${invoice.rep_name}</div>
            <div class="field term">${invoice.term.replace('_', ' ').toUpperCase()}</div>
            <div class="field order-number">${String(invoice.order_no).padStart(3, '0')}</div>
            
            <div class="items-table">
                <table>
    `;
    
    var currentTop = 6.7;
    var itemsOnPage = 0;
    var maxItemsPerPage = 30; // Adjust based on paper size
    
    items.forEach(function(item, index) {
        var itemTotal = parseFloat(item.price) * parseInt(item.qty);
        
        printHTML += `
                    <tr>
                        <td class="col-code">${item.item_code}</td>
                        <td class="col-qty">${item.qty}</td>
                        <td class="col-name">${item.product_name}</td>
                        <td class="col-price">${parseFloat(item.price).toFixed(2)}</td>
                        <td class="col-total">${itemTotal.toFixed(2)}</td>
                    </tr>
        `;
        
        itemsOnPage++;
        currentTop += 0.5; // Approximate height per item
        
        // Page break if needed
        if (itemsOnPage >= maxItemsPerPage && index < items.length - 1) {
            printHTML += `
                </table>
            </div>
            <div style="page-break-after: always;"></div>
            <div class="items-table" style="top: 1cm;">
                <table>
            `;
            itemsOnPage = 0;
            currentTop = 1;
        }
    });
    
    printHTML += `
                </table>
            </div>
            
            <div class="totals" style="top: ${currentTop + 1}cm;">
                <div class="totals-line"><strong>Sub Total:</strong> Rs. ${subtotal.toFixed(2)}</div>
                <div class="totals-line"><strong>Discount:</strong> Rs. ${discount.toFixed(2)}</div>
                <div class="totals-line"><strong>Net Total:</strong> Rs. ${netTotal.toFixed(2)}</div>
            </div>
            
            <div class="special-counts" style="top: ${currentTop + 3.5}cm;">
                <div>PICTURE PAPER: ${pictureCount}</div>
                <div>CHART: ${chartCount}</div>
                <div>WRAPPING: ${wrappingCount}</div>
            </div>
            
            <div class="footer-text">System by Dixpex It 0776612604</div>
        </body>
        </html>
    `;
    
    // Open print window
    var printWindow = window.open('', '_blank', 'width=600,height=800');
    printWindow.document.write(printHTML);
    printWindow.document.close();
    
    printWindow.onload = function() {
        printWindow.focus();
        printWindow.print();
    };
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("orderforms_grid")) {
        loadOrderFormsForInvoice(1);
    }
});
////////////////invoice////////////////////

////////////////returns////////////////////
// Return Management
let returnInvoiceData = null;
let returnItems = [];
let selectedReturnItems = [];

// Search invoice for return
function searchInvoiceForReturn() {
    var invoiceId = document.getElementById("search_invoice_id").value.trim();

    if (!invoiceId) {
        swal("Error", "Please enter invoice ID", "error");
        return;
    }

    var formData = new FormData();
    formData.append("invoice_id", invoiceId);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState === 4) {
            if (r.status === 200) {
                try {
                    var data = JSON.parse(r.responseText);

                    if (data.error) {
                        swal("Error", data.error, "error");
                        document.getElementById("return_items_section").classList.add("d-none");
                        document.getElementById("invoice_summary").innerHTML = '<div class="text-center text-muted py-4">Invoice not found</div>';
                    } else {
                        returnInvoiceData = data;
                        displayInvoiceSummary(data.invoice);
                        displayReturnableItems(data.items);
                    }
                } catch (e) {
                    console.error("Error parsing response:", e);
                    console.error("Response:", r.responseText);
                    swal("Error", "Failed to load invoice data", "error");
                }
            } else {
                swal("Error", "Server returned status: " + r.status, "error");
            }
        }
    };
    r.open("POST", "getInvoiceForReturn.php", true);
    r.send(formData);
}

// Display invoice summary
function displayInvoiceSummary(invoice) {
    var html = `
        <div class="row text-start">
            <div class="col-6">
                <p class="mb-1"><strong>Invoice ID:</strong> ${String(invoice.invoice_id).padStart(6, '0')}</p>
                <p class="mb-1"><strong>Customer:</strong> ${invoice.cus_name}</p>
                <p class="mb-1"><strong>Invoice Date:</strong> ${invoice.inv_date}</p>
            </div>
            <div class="col-6">
                <p class="mb-1"><strong>Total:</strong> Rs. ${parseFloat(invoice.total_amount).toFixed(2)}</p>
                <p class="mb-1"><strong>Paid:</strong> Rs. ${parseFloat(invoice.paid_amount).toFixed(2)}</p>
                <p class="mb-1"><strong>Already Returned:</strong> Rs. ${parseFloat(invoice.return_amount).toFixed(2)}</p>
                <p class="mb-0"><strong>Balance:</strong> <span class="text-danger">Rs. ${parseFloat(invoice.balance).toFixed(2)}</span></p>
            </div>
        </div>
    `;
    
    document.getElementById("invoice_summary").innerHTML = html;
    document.getElementById("summary_current_balance").textContent = "Rs. " + parseFloat(invoice.balance).toFixed(2);
    document.getElementById("summary_new_balance").textContent = "Rs. " + parseFloat(invoice.balance).toFixed(2);
}

// Display returnable items
function displayReturnableItems(items) {
    returnItems = items;
    
    if (items.length === 0) {
        document.getElementById("return_items_section").classList.add("d-none");
        swal("Info", "No returnable items in this invoice", "info");
        return;
    }
    
    document.getElementById("return_items_section").classList.remove("d-none");
    
    var html = '';
    items.forEach(function(item) {
        var available = parseInt(item.available_to_return);
        if (available > 0) {
            html += `
                <tr>
                    <td><input type="checkbox" class="item-return-checkbox" data-item-id="${item.item_id}" onchange="toggleItemReturn(${item.item_id});"></td>
                    <td>${item.item_code}</td>
                    <td>${item.product_name}</td>
                    <td>Rs. ${parseFloat(item.price).toFixed(2)}</td>
                    <td>${item.original_qty}</td>
                    <td>${item.returned_qty}</td>
                    <td><strong class="text-success">${available}</strong></td>
                    <td>
                        <input type="number" 
                               id="return_qty_${item.item_id}" 
                               class="form-control form-control-sm return-qty-input" 
                               data-item-id="${item.item_id}"
                               min="1" 
                               max="${available}"
                               placeholder="0"
                               onchange="updateReturnQty(${item.item_id});"
                               disabled>
                    </td>
                    <td><strong><span id="return_amount_${item.item_id}">Rs. 0.00</span></strong></td>
                </tr>
            `;
        }
    });
    
    if (html === '') {
        html = '<tr><td colspan="9" class="text-center text-success">All items have been returned</td></tr>';
    }
    
    document.getElementById("invoice_items_tbody").innerHTML = html;
}

// Toggle all items
function toggleAllItems() {
    var selectAll = document.getElementById("select_all_items").checked;
    var checkboxes = document.querySelectorAll(".item-return-checkbox");
    
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = selectAll;
        var itemId = parseInt(checkbox.dataset.itemId);
        toggleItemReturn(itemId);
    });
}

// Toggle item return
function toggleItemReturn(itemId) {
    var checkbox = document.querySelector(`.item-return-checkbox[data-item-id="${itemId}"]`);
    var qtyInput = document.getElementById(`return_qty_${itemId}`);
    var item = returnItems.find(itm => itm.item_id == itemId);
    
    if (checkbox.checked) {
        qtyInput.disabled = false;
        qtyInput.value = item.available_to_return;
        updateReturnQty(itemId);
    } else {
        qtyInput.disabled = true;
        qtyInput.value = '';
        removeItemFromReturn(itemId);
    }
}

// Update return quantity
function updateReturnQty(itemId) {
    var qtyInput = document.getElementById(`return_qty_${itemId}`);
    var qty = parseInt(qtyInput.value) || 0;
    var item = returnItems.find(itm => itm.item_id == itemId);
    
    // Validation
    if (qty < 0) {
        qty = 0;
        qtyInput.value = 0;
    }
    
    if (qty > item.available_to_return) {
        qty = item.available_to_return;
        qtyInput.value = qty;
        swal("Warning", `Maximum returnable quantity is ${item.available_to_return}`, "warning");
    }
    
    var returnAmount = qty * parseFloat(item.price);
    document.getElementById(`return_amount_${itemId}`).textContent = "Rs. " + returnAmount.toFixed(2);
    
    // Update selected items array
    var index = selectedReturnItems.findIndex(sel => sel.item_id == itemId);
    if (index !== -1) {
        selectedReturnItems[index].return_qty = qty;
        selectedReturnItems[index].return_amount = returnAmount;
    } else {
        selectedReturnItems.push({
            item_id: itemId,
            item_code: item.item_code,
            product_name: item.product_name,
            price: item.price,
            return_qty: qty,
            return_amount: returnAmount
        });
    }
    
    updateReturnSummary();
}

// Remove item from return
function removeItemFromReturn(itemId) {
    document.getElementById(`return_amount_${itemId}`).textContent = "Rs. 0.00";
    selectedReturnItems = selectedReturnItems.filter(sel => sel.item_id != itemId);
    updateReturnSummary();
}

// Update return summary
function updateReturnSummary() {
    var itemsCount = selectedReturnItems.filter(item => item.return_qty > 0).length;
    var totalQty = selectedReturnItems.reduce((sum, item) => sum + item.return_qty, 0);
    var totalAmount = selectedReturnItems.reduce((sum, item) => sum + item.return_amount, 0);
    
    var currentBalance = parseFloat(returnInvoiceData.invoice.balance);
    var newBalance = currentBalance - totalAmount;
    
    document.getElementById("summary_items_count").textContent = itemsCount;
    document.getElementById("summary_return_qty").textContent = totalQty;
    document.getElementById("summary_return_amount").textContent = "Rs. " + totalAmount.toFixed(2);
    document.getElementById("summary_new_balance").textContent = "Rs. " + newBalance.toFixed(2);
    
    // Color code new balance
    var newBalanceSpan = document.getElementById("summary_new_balance");
    if (newBalance < 0) {
        newBalanceSpan.parentElement.parentElement.className = "table-success";
        newBalanceSpan.innerHTML = '<strong class="text-success">Rs. ' + newBalance.toFixed(2) + ' (Credit)</strong>';
    } else {
        newBalanceSpan.parentElement.parentElement.className = "table-info";
        newBalanceSpan.innerHTML = '<strong>Rs. ' + newBalance.toFixed(2) + '</strong>';
    }
}

// Submit return
function submitReturn() {
    var invoiceId = returnInvoiceData.invoice.invoice_id;
    var returnDate = document.getElementById("return_date").value;
    var returnReason = document.getElementById("return_reason").value;
    
    // Validations
    if (!invoiceId) {
        swal("Error", "Invoice not loaded", "error");
        return;
    }
    
    if (!returnDate) {
        swal("Error", "Please select return date", "error");
        return;
    }
    
    if (selectedReturnItems.length === 0) {
        swal("Error", "Please select at least one item to return", "error");
        return;
    }
    
    var hasValidQty = selectedReturnItems.some(item => item.return_qty > 0);
    if (!hasValidQty) {
        swal("Error", "Please enter return quantities", "error");
        return;
    }
    
    if (!returnReason || returnReason.trim() === '') {
        swal("Error", "Please enter return reason", "error");
        return;
    }
    
    var totalReturnAmount = selectedReturnItems.reduce((sum, item) => sum + item.return_amount, 0);
    
    // Confirmation
    swal({
        title: "Confirm Return",
        text: "Total Return Amount: Rs. " + totalReturnAmount.toFixed(2) + "\n\nAre you sure you want to process this return?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willReturn) => {
        if (willReturn) {
            processReturn(invoiceId, returnDate, returnReason, selectedReturnItems);
        }
    });
}

// Process return
function processReturn(invoiceId, returnDate, returnReason, items) {
    var formData = new FormData();
    formData.append("invoice_id", invoiceId);
    formData.append("return_date", returnDate);
    formData.append("return_reason", returnReason);
    formData.append("return_items", JSON.stringify(items));
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var response = JSON.parse(t);
                if (response.success) {
                    swal("Success", "Return processed successfully!", "success");
                    clearReturnForm();
                } else {
                    swal("Error", response.error, "error");
                }
            } catch (e) {
                console.error("Error:", e);
                console.error("Response:", t);
                swal("Error", "Failed to process return", "error");
            }
        }
    };
    r.open("POST", "processReturnProcess.php", true);
    r.send(formData);
}

// Clear return form
function clearReturnForm() {
    document.getElementById("search_invoice_id").value = "";
    document.getElementById("return_items_section").classList.add("d-none");
    document.getElementById("invoice_summary").innerHTML = '<div class="text-center text-muted py-4">Search for an invoice to view details</div>';
    document.getElementById("return_reason").value = "";
    document.getElementById("return_date").value = "<?php echo date('Y-m-d'); ?>";
    
    returnInvoiceData = null;
    returnItems = [];
    selectedReturnItems = [];
}
////////////////returns////////////////////

////////////////suppliers////////////////////
// Supplier Management
let currentSupplierPage = 1;
let suppliersPerPage = 20;

// Load next supplier ID
function loadNextSupplierId() {
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("supplier_id").value = t;
        }
    };
    r.open("GET", "getNextSupplierId.php", true);
    r.send();
}

// Load suppliers
function loadSuppliers(page = 1) {
    currentSupplierPage = page;
    
    var formData = new FormData();
    formData.append("page", page);
    formData.append("suppliers_per_page", suppliersPerPage);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("suppliers_tbody").innerHTML = t;
        }
    };
    r.open("POST", "loadSuppliersProcess.php", true);
    r.send(formData);
}

// Clear supplier form
function clearSupplierForm() {
    document.getElementById("supplier_name").value = "";
    document.getElementById("contact_person").value = "";
    document.getElementById("supplier_phone").value = "";
    document.getElementById("supplier_address").value = "";
    loadNextSupplierId();
}

// Add supplier
function addSupplier() {
    var supplierId = document.getElementById("supplier_id").value;
    var supplierName = document.getElementById("supplier_name").value;
    var contactPerson = document.getElementById("contact_person").value;
    var supplierPhone = document.getElementById("supplier_phone").value;
    var supplierAddress = document.getElementById("supplier_address").value;

    // Validations
    if (!supplierName || supplierName.trim() === "") {
        swal("Error", "Please enter supplier name", "error");
        return;
    }

    if (!supplierPhone || supplierPhone.trim() === "") {
        swal("Error", "Please enter phone number", "error");
        return;
    }

    var formData = new FormData();
    formData.append("supplier_id", supplierId);
    formData.append("supplier_name", supplierName);
    formData.append("contact_person", contactPerson);
    formData.append("supplier_phone", supplierPhone);
    formData.append("supplier_address", supplierAddress);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                clearSupplierForm();
                loadSuppliers(currentSupplierPage);
                swal("Success", "Supplier added successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "addSupplierProcess.php", true);
    r.send(formData);
}

// Open edit supplier modal
function openEditSupplierModal(supplierId) {
    var formData = new FormData();
    formData.append("supplier_id", supplierId);
    
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            try {
                var data = JSON.parse(t);
                if (data.error) {
                    swal("Error", data.error, "error");
                } else {
                    document.getElementById("edit_supplier_id").value = data.supplier_id;
                    document.getElementById("edit_supplier_name").value = data.supplier_name;
                    document.getElementById("edit_contact_person").value = data.contact_person || '';
                    document.getElementById("edit_supplier_phone").value = data.phone;
                    document.getElementById("edit_supplier_address").value = data.address || '';
                    document.getElementById("edit_supplier_status").value = data.status;
                    
                    var modal = new bootstrap.Modal(document.getElementById('editSupplierModal'));
                    modal.show();
                }
            } catch (e) {
                console.error("Error:", e);
                console.error("Response:", t);
                swal("Error", "Failed to load supplier data", "error");
            }
        }
    };
    r.open("POST", "getSupplierData.php", true);
    r.send(formData);
}

// Update supplier
function updateSupplier() {
    var supplierId = document.getElementById("edit_supplier_id").value;
    var supplierName = document.getElementById("edit_supplier_name").value;
    var contactPerson = document.getElementById("edit_contact_person").value;
    var supplierPhone = document.getElementById("edit_supplier_phone").value;
    var supplierAddress = document.getElementById("edit_supplier_address").value;
    var supplierStatus = document.getElementById("edit_supplier_status").value;

    // Validations
    if (!supplierName || supplierName.trim() === "") {
        swal("Error", "Please enter supplier name", "error");
        return;
    }

    if (!supplierPhone || supplierPhone.trim() === "") {
        swal("Error", "Please enter phone number", "error");
        return;
    }

    var formData = new FormData();
    formData.append("supplier_id", supplierId);
    formData.append("supplier_name", supplierName);
    formData.append("contact_person", contactPerson);
    formData.append("supplier_phone", supplierPhone);
    formData.append("supplier_address", supplierAddress);
    formData.append("supplier_status", supplierStatus);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t === "success") {
                var modal = bootstrap.Modal.getInstance(document.getElementById('editSupplierModal'));
                modal.hide();
                loadSuppliers(currentSupplierPage);
                swal("Success", "Supplier updated successfully", "success");
            } else {
                swal("Error", t, "error");
            }
        }
    };
    r.open("POST", "updateSupplierProcess.php", true);
    r.send(formData);
}

// Toggle supplier status
function toggleSupplierStatus(supplierId, currentStatus) {
    var newStatus = currentStatus == 1 ? 2 : 1;
    var statusText = newStatus == 1 ? "activate" : "deactivate";
    
    swal({
        title: "Are you sure?",
        text: "Do you want to " + statusText + " this supplier?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willChange) => {
        if (willChange) {
            var formData = new FormData();
            formData.append("supplier_id", supplierId);
            formData.append("status", newStatus);
            
            var r = new XMLHttpRequest();
            r.onreadystatechange = function() {
                if (r.readyState == 4) {
                    var t = r.responseText;
                    if (t === "success") {
                        loadSuppliers(currentSupplierPage);
                        swal("Success", "Supplier status updated successfully", "success");
                    } else {
                        swal("Error", t, "error");
                    }
                }
            };
            r.open("POST", "toggleSupplierStatusProcess.php", true);
            r.send(formData);
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById("supplier_id")) {
        loadNextSupplierId();
        loadSuppliers(1);
    }
});
////////////////suppliers////////////////////

////////////////GRN////////////////////

let grnItems = [];

// Load Supplier Details
function loadSupplierDetails() {
    const supplierId = document.getElementById("grn_supplier").value;
    if (!supplierId) {
        document.getElementById("supplier_contact").value = "";
        document.getElementById("supplier_phone").value = "";
        document.getElementById("supplier_address").value = "";
        return;
    }

    const formData = new FormData();
    formData.append("supplier_id", supplierId);

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState === 4 && r.status === 200) {
            try {
                const data = JSON.parse(r.responseText);
                if (data.error) {
                    swal("Error", data.error, "error");
                } else {
                    document.getElementById("supplier_contact").value = data.contact_person || "";
                    document.getElementById("supplier_phone").value = data.phone || "";
                    document.getElementById("supplier_address").value = data.address || "";
                }
            } catch (e) {
                console.error("Supplier fetch error:", e, r.responseText);
            }
        }
    };
    r.open("POST", "getSupplierDetails.php", true);
    r.send(formData);
}


// Load Item By Code
function loadItemByCodeGRN() {
    const itemCode = document.getElementById("grn_item_code").value.trim();
    const selectedType = document.getElementById("grn_item_type").value;

    if (!selectedType) {
        swal("Select Item Type", "Please select Import or Publisher item type before entering item code.", "warning");
        document.getElementById("grn_item_code").value = "";
        return;
    }
    if (itemCode === "") return;

    const formData = new FormData();
    formData.append("item_code", itemCode);

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState === 4 && r.status === 200) {
            try {
                const data = JSON.parse(r.responseText);
                if (data.error) {
                    swal("Error", data.error, "error");
                    document.getElementById("grn_item_name").value = "";
                    document.getElementById("grn_unit_price").value = "";
                } else {
                    if (String(data.item_type) !== String(selectedType)) {
                        swal("Wrong Item Type", "This item belongs to a different type. Please check your selection.", "warning");
                        document.getElementById("grn_item_code").value = "";
                        document.getElementById("grn_item_name").value = "";
                        document.getElementById("grn_unit_price").value = "";
                        return;
                    }
                    document.getElementById("grn_item_name").value = data.product_name;
                    document.getElementById("grn_unit_price").value = data.cost_price;
                    window.lastLoadedItemType = data.item_type;
                }
            } catch (e) {
                console.error("Item fetch error:", e, r.responseText);
            }
        }
    };
    r.open("POST", "getItemByCodeGRN.php", true);
    r.send(formData);
}


// Add Item To GRN
function addItemToGRN() {
    const code = document.getElementById("grn_item_code").value.trim();
    const name = document.getElementById("grn_item_name").value.trim();
    const unitPrice = parseFloat(document.getElementById("grn_unit_price").value);
    const qty = parseFloat(document.getElementById("grn_qty").value);
    const selectedType = document.getElementById("grn_item_type").value;

    if (!selectedType) {
        swal("Select Item Type", "Please select Import or Publisher type before adding items.", "warning");
        return;
    }

    if (!code || !name || isNaN(unitPrice) || isNaN(qty) || qty <= 0) {
        swal("Missing Data", "Please enter valid item details", "warning");
        return;
    }

    // Check item type consistency
    const currentItemType = document.getElementById("grn_item_type_hidden")?.value;
    const itemType = window.lastLoadedItemType; // Set during item load

    if (itemType !== selectedType) {
        swal("Invalid Item", "This item does not match the selected Item Type!", "warning");
        return;
    }

    const existing = grnItems.find(item => item.code === code);
    if (existing) {
        existing.qty += qty;
    } else {
        grnItems.push({ code, name, unitPrice, qty });
    }

    renderGRNItems();
    clearItemFields();
}



// Render GRN Items Table
function renderGRNItems() {
    const tbody = document.getElementById("grn_items_tbody");
    tbody.innerHTML = "";

    if (grnItems.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">No items added</td></tr>`;
        document.getElementById("grn_total").textContent = "0.00";
        return;
    }

    let total = 0;
    grnItems.forEach((item, index) => {
        const amount = item.qty * item.unitPrice;
        total += amount;
        tbody.innerHTML += `
            <tr>
                <td>${item.code}</td>
                <td>${item.name}</td>
                <td class="text-end">${item.unitPrice.toFixed(2)}</td>
                <td class="text-end">${item.qty}</td>
                <td class="text-end">${amount.toFixed(2)}</td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm" onclick="removeGRNItem(${index});">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    document.getElementById("grn_total").textContent = total.toFixed(2);
}


// Remove Item
function removeGRNItem(index) {
    grnItems.splice(index, 1);
    renderGRNItems();
}


// Clear Single Item Fields
function clearItemFields() {
    document.getElementById("grn_item_code").value = "";
    document.getElementById("grn_item_name").value = "";
    document.getElementById("grn_unit_price").value = "";
    document.getElementById("grn_qty").value = "1";
}


// Calculate Item Amount (Live)
function calculateGRNAmount() {
    const price = parseFloat(document.getElementById("grn_unit_price").value) || 0;
    const qty = parseFloat(document.getElementById("grn_qty").value) || 0;
    return (price * qty).toFixed(2);
}


// Save GRN
function saveGRN() {
    const supplierId = document.getElementById("grn_supplier").value;
    const grnDate = document.getElementById("grn_date").value;
    const remarks = document.getElementById("grn_remarks").value;

    if (!supplierId || grnItems.length === 0) {
        swal("Missing Information", "Select supplier and add items to GRN.", "warning");
        return;
    }

    const formData = new FormData();
    formData.append("supplier_id", supplierId);
    formData.append("grn_date", grnDate);
    formData.append("remarks", remarks);
    formData.append("items", JSON.stringify(grnItems));

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState === 4) {
            try {
                const data = JSON.parse(r.responseText);
                if (data.success) {
                    swal("Success", "GRN saved successfully!", "success");
                    clearGRNForm();
                } else {
                    swal("Error", data.error || "Failed to save GRN", "error");
                }
            } catch (e) {
                console.error("Save error:", e, r.responseText);
                swal("Error", "Unexpected error saving GRN", "error");
            }
        }
    };
    r.open("POST", "processGRNProcess.php", true);
    r.send(formData);
}


// Clear GRN Form
function clearGRNForm() {
    document.getElementById("grn_supplier").value = "";
    document.getElementById("grn_date").value = new Date().toISOString().slice(0, 10);
    document.getElementById("grn_remarks").value = "";
    document.getElementById("supplier_contact").value = "";
    document.getElementById("supplier_phone").value = "";
    document.getElementById("supplier_address").value = "";
    grnItems = [];
    renderGRNItems();
}

// ---- Prevent entering item code until item type is selected ----
document.getElementById("grn_item_code").addEventListener("focus", function() {
    const itemType = document.getElementById("grn_item_type").value;
    if (!itemType) {
        this.blur(); // remove focus
        swal("Select Item Type", "Please select Import or Publisher item type before entering an item code.", "warning");
    }
});

// ---- When Item Type changes ----
document.getElementById("grn_item_type").addEventListener("change", function() {
    const newType = this.value;
    if (grnItems.length > 0) {
        swal({
            title: "Change Item Type?",
            text: "Changing item type will remove all added items. Do you want to continue?",
            icon: "warning",
            buttons: ["Cancel", "Yes, Change"],
            dangerMode: true,
        }).then((willChange) => {
            if (willChange) {
                grnItems = [];
                renderGRNItems();
                document.getElementById("grn_total").textContent = "0.00";
                swal("Item Type Changed", "All previously added items were cleared.", "success");
            } else {
                // revert selection
                this.value = window.lastSelectedItemType || "";
            }
            window.lastSelectedItemType = this.value;
        });
    } else {
        window.lastSelectedItemType = newType;
    }
});

// Load GRN list with pagination
function loadGRNList(page = 1) {
  const query = document.getElementById("search_grn_input").value.trim();
  const sort = document.getElementById("sort_grn_select").value;
  const formData = new FormData();
  formData.append("query", query);
  formData.append("sort", sort);
  formData.append("page", page);

  const r = new XMLHttpRequest();
  r.onreadystatechange = function() {
    if (r.readyState === 4 && r.status === 200) {
      try {
        const data = JSON.parse(r.responseText);
        const tbody = document.getElementById("grn_list_tbody");
        tbody.innerHTML = "";

        if (data.records.length === 0) {
          tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">No GRNs found</td></tr>`;
        } else {
          data.records.forEach(row => {
            tbody.insertAdjacentHTML(
              "beforeend",
              `<tr>
                 <td>${String(row.grn_id).padStart(5, "0")}</td>
                 <td>${row.supplier_name}</td>
                 <td>${row.grn_date}</td>
                 <td class="text-end">${parseFloat(row.total_amount).toFixed(2)}</td>
                 <td class="text-center">
                   <button class="btn btn-sm btn-success" onclick="printGRN(${row.grn_id})">
                     <i class="bi bi-printer"></i> Print
                   </button>
                 </td>
               </tr>`
            );
          });
        }

        // pagination
        const totalPages = data.total_pages;
        const pagination = document.getElementById("grn_pagination");
        pagination.innerHTML = "";
        for (let i = 1; i <= totalPages; i++) {
          pagination.insertAdjacentHTML(
            "beforeend",
            `<li class="page-item ${i === page ? "active" : ""}">
               <a class="page-link" href="#" onclick="loadGRNList(${i})">${i}</a>
             </li>`
          );
        }
      } catch (e) {
        console.error("GRN List Error:", e, r.responseText);
      }
    }
  };
  r.open("POST", "getGRNList.php", true);
  r.send(formData);
}

// Print a GRN
function printGRN(grnId) {
  const formData = new FormData();
  formData.append("grn_id", grnId);

  const r = new XMLHttpRequest();
  r.onreadystatechange = function() {
    if (r.readyState === 4 && r.status === 200) {
      try {
        const data = JSON.parse(r.responseText);
        if (data.error) return swal("Error", data.error, "error");

        let html = `
          <div style="width:210mm; margin:auto; font-family:'Courier New', monospace;">
            <h3 class="text-center">Ananda Printers (Pvt) Ltd</h3>
            <h5 class="text-center">Goods Received Note (GRN)</h5>
            <hr>
            <p><strong>GRN No:</strong> ${data.head.grn_id}<br>
               <strong>Supplier:</strong> ${data.head.supplier_name}<br>
               <strong>Date:</strong> ${data.head.grn_date}</p>
            <table style="width:100%; border-collapse:collapse;" border="1" cellpadding="5">
              <thead>
                <tr style="background:#f8f9fa;">
                  <th>#</th><th>Item Code</th><th>Item Name</th>
                  <th>Qty</th><th>Unit Price</th><th>Amount</th>
                </tr>
              </thead>
              <tbody>`;
        let total = 0;
        data.items.forEach((it, idx) => {
          const amount = it.qty * it.unit_price;
          total += amount;
          html += `<tr>
                     <td>${idx + 1}</td>
                     <td>${it.item_code}</td>
                     <td>${it.product_name}</td>
                     <td>${it.qty}</td>
                     <td>${it.unit_price.toFixed(2)}</td>
                     <td>${amount.toFixed(2)}</td>
                   </tr>`;
        });
        html += `</tbody>
                 <tfoot>
                   <tr>
                     <td colspan="5" class="text-end"><strong>Total</strong></td>
                     <td><strong>${total.toFixed(2)}</strong></td>
                   </tr>
                 </tfoot>
               </table>
               <p class="text-end mt-4"><em>Printed on ${new Date().toLocaleString()}</em></p>
          </div>`;

        printWin.document.write(`
        <html>
            <head>
            <title>GRN Print</title>
            <link rel="stylesheet" href="grn-print.css">
            </head>
            <body>${html}</body>
        </html>
        `);


        const printWin = window.open("", "_blank", "width=900,height=1000");
        printWin.document.write(html);
        printWin.document.close();
        printWin.print();
      } catch (e) {
        console.error("Print Error:", e, r.responseText);
      }
    }
  };
  r.open("POST", "getGRNDetails.php", true);
  r.send(formData);
}


////////////////GRN////////////////////

////////////////Cheque////////////////////
document.addEventListener("DOMContentLoaded", () => {
  loadCheques();
});

function loadCheques() {
  const data = {
    from: document.getElementById("cheque_from").value,
    to: document.getElementById("cheque_to").value,
    status: document.getElementById("cheque_status").value,
    bank: document.getElementById("cheque_bank").value,
    cheque_no: document.getElementById("cheque_no").value,
    customer: document.getElementById("cheque_customer").value
  };

  fetch("getChequeList.php", {
    method: "POST",
    body: new URLSearchParams(data)
  })
    .then(res => res.text())
    .then(html => {
      document.getElementById("cheque_tbody").innerHTML = html;
    })
    .catch(() => {
      alert("Error loading cheques!");
    });
}

function resetChequeFilters() {
  ["cheque_from", "cheque_to", "cheque_status", "cheque_bank", "cheque_no", "cheque_customer"]
    .forEach(id => document.getElementById(id).value = "");
  loadCheques();
}

// Modal handling
function openStatusModal(id) {
  document.getElementById("status_cheque_id").value = id;
  document.getElementById("return_reason").value = "";
  document.getElementById("return_reason_block").style.display = "none";
  const modal = new bootstrap.Modal(document.getElementById("updateStatusModal"));
  modal.show();
}

document.getElementById("status_new").addEventListener("change", function () {
  document.getElementById("return_reason_block").style.display = this.value == "3" ? "block" : "none";
});

function updateChequeStatus() {
  const id = document.getElementById("status_cheque_id").value;
  const status = document.getElementById("status_new").value;
  const reason = document.getElementById("return_reason").value;

  if (!id || !status) return alert("Invalid data!");

  fetch("updateChequeStatus.php", {
    method: "POST",
    body: new URLSearchParams({ id, status, reason })
  })
    .then(res => res.text())
    .then(resp => {
      alert(resp);
      bootstrap.Modal.getInstance(document.getElementById("updateStatusModal")).hide();
      loadCheques();
    })
    .catch(() => alert("Error updating status!"));
}

// Report Modal
function openChequeReportModal() {
  const modal = new bootstrap.Modal(document.getElementById("chequeReportModal"));
  modal.show();
}

function printChequeRegister() {
  const data = {
    sort: document.getElementById("report_sort").value,
    customer: document.getElementById("report_customer").value,
    cheque_no: document.getElementById("report_cheque_no").value
  };

  fetch("getChequeReport.php", {
    method: "POST",
    body: new URLSearchParams(data)
  })
    .then(res => res.text())
    .then(html => {
      const win = window.open("", "_blank");
      win.document.write(html);
      win.document.close();
      win.print();
    })
    .catch(() => alert("Error generating report!"));
}
////////////////Cheque////////////////////

////////////////Sales Targets////////////////////
document.addEventListener("DOMContentLoaded", () => {
  loadSalesTargets();
});

function saveSalesTarget() {
  const month = document.getElementById("target_month").value;
  const rep = document.getElementById("target_rep").value;
  const importT = document.getElementById("import_target").value;
  const pubT = document.getElementById("publishers_target").value;

  if (!month || !rep || !importT || !pubT) {
    swal("Missing Data", "Please fill all fields", "warning");
    return;
  }

  fetch("saveSalesTarget.php", {
    method: "POST",
    body: new URLSearchParams({ month, rep, importT, pubT })
  })
    .then(res => res.text())
    .then(msg => {
      swal("Sales Target", msg, "success");
      loadSalesTargets();
    })
    .catch(() => swal("Error", "Unable to save target", "error"));
}

function loadSalesTargets() {
  const month = document.getElementById("filter_month").value;

  fetch("getSalesTargets.php", {
    method: "POST",
    body: new URLSearchParams({ month })
  })
    .then(res => res.text())
    .then(html => {
      document.getElementById("targets_tbody").innerHTML = html;
    })
    .catch(() => swal("Error", "Unable to load targets", "error"));
}

function resetTargetFilters() {
  document.getElementById("filter_month").value = "";
  loadSalesTargets();
}

function openEditModal(id, month, repName, importT, pubT) {
  document.getElementById("edit_target_id").value = id;
  document.getElementById("edit_target_month").value = month;
  document.getElementById("edit_target_rep").value = repName;
  document.getElementById("edit_import_target").value = importT;
  document.getElementById("edit_publishers_target").value = pubT;

  const modal = new bootstrap.Modal(document.getElementById("editTargetModal"));
  modal.show();
}

function updateSalesTarget() {
  const id = document.getElementById("edit_target_id").value;
  const importT = document.getElementById("edit_import_target").value;
  const pubT = document.getElementById("edit_publishers_target").value;

  fetch("updateSalesTarget.php", {
    method: "POST",
    body: new URLSearchParams({ id, importT, pubT })
  })
    .then(res => res.text())
    .then(msg => {
      swal("Update", msg, "success");
      bootstrap.Modal.getInstance(document.getElementById("editTargetModal")).hide();
      loadSalesTargets();
    })
    .catch(() => swal("Error", "Update failed", "error"));
}

function deleteTarget(id) {
  swal({
    title: "Delete Target?",
    text: "Are you sure you want to delete this target?",
    icon: "warning",
    buttons: true,
    dangerMode: true
  }).then(ok => {
    if (ok) {
      fetch("deleteSalesTarget.php", {
        method: "POST",
        body: new URLSearchParams({ id })
      })
        .then(res => res.text())
        .then(msg => {
          swal("Deleted", msg, "success");
          loadSalesTargets();
        })
        .catch(() => swal("Error", "Delete failed", "error"));
    }
  });
}
////////////////Sales Targets////////////////////

////////////////Reports////////////////////
// --- 1. SALES REPORT ---
function loadSalesReport() {
  const from = document.getElementById("sales_from").value;
  const to = document.getElementById("sales_to").value;
  const rep = document.getElementById("sales_rep").value;
  fetch("reports/getSalesReport.php", { method: "POST", body: new URLSearchParams({ from, to, rep }) })
    .then(r => r.text())
    .then(html => (document.getElementById("sales_tbody").innerHTML = html))
    .catch(() => swal("Error", "Failed to load Sales Report", "error"));
}

// --- 2. PAYMENT REPORT ---
function loadPaymentReport() {
  const from = document.getElementById("pay_from").value;
  const to = document.getElementById("pay_to").value;
  const customer = document.getElementById("pay_customer").value;
  fetch("reports/getPaymentReport.php", { method: "POST", body: new URLSearchParams({ from, to, customer }) })
    .then(r => r.text())
    .then(html => (document.getElementById("payment_tbody").innerHTML = html))
    .catch(() => swal("Error", "Failed to load Payment Report", "error"));
}

// --- 3. COMMISSION REPORT ---
function loadCommissionReport() {
  const month = document.getElementById("commission_month").value;
  const rep = document.getElementById("commission_rep").value;
  const tbody = document.getElementById("commission_tbody");

  // Show loading state
  tbody.innerHTML = `<tr><td colspan="7" class="text-center text-primary py-3">
    <div class="spinner-border spinner-border-sm text-primary me-2"></div>
    Loading Commission Report...
  </td></tr>`;

  fetch("reports/getCommissionReport.php", {
    method: "POST",
    body: new URLSearchParams({ month, rep }),
  })
    .then((r) => r.text())
    .then((html) => {
      tbody.innerHTML = html.trim() || `<tr><td colspan="7" class="text-center text-muted">No data available</td></tr>`;
    })
    .catch(() => {
      swal("Error", "Failed to load Commission Report", "error");
      tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Error loading report</td></tr>`;
    });
}

// --- 4. STOCK REPORT ---
function loadStockReport() {
  fetch("reports/getStockReport.php")
    .then(r => r.text())
    .then(html => (document.getElementById("stock_tbody").innerHTML = html))
    .catch(() => swal("Error", "Failed to load Stock Report", "error"));
}

// --- 5. RETURN REPORT ---
function loadReturnReport() {
  const from = document.getElementById("ret_from").value;
  const to = document.getElementById("ret_to").value;
  fetch("reports/getReturnReport.php", { method: "POST", body: new URLSearchParams({ from, to }) })
    .then(r => r.text())
    .then(html => (document.getElementById("return_tbody").innerHTML = html))
    .catch(() => swal("Error", "Failed to load Return Report", "error"));
}

// --- 6. REP PERFORMANCE REPORT ---
function loadRepPerformanceReport() {
  const from = document.getElementById("perf_from").value;
  const to = document.getElementById("perf_to").value;
  fetch("reports/getRepPerformanceReport.php", { method: "POST", body: new URLSearchParams({ from, to }) })
    .then(r => r.text())
    .then(html => (document.getElementById("rep_performance_tbody").innerHTML = html))
    .catch(() => swal("Error", "Failed to load Performance Report", "error"));
}

// ===== Print & Export Utilities =====

// ===== Enhanced Print Function with GRN-style Header/Footer =====
function printReport(divId, title) {
  const content = document.getElementById(divId).innerHTML;

  const printWindow = window.open('', '', 'height=900,width=1200');
  const today = new Date().toLocaleDateString('en-GB');
  const companyName = "ANANDA PRINTERS, BOOK SHOP AND PUBLISHERS";
  const companyAddress = "NO.54/D, RADAWANA ROAD, YAKKALA.";
  const companyPhone = "Tel: +94 33 222 4653 | Email: info@anandaprinters.com";

  printWindow.document.write(`
  <html>
  <head>
    <title>${title}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body { margin:20mm 15mm; font-family: 'Segoe UI', Arial, sans-serif; font-size:13px; }
      .header { text-align:center; margin-bottom:20px; border-bottom:2px solid #000; padding-bottom:10px; }
      .header img { height:70px; margin-bottom:5px; }
      .header h2 { margin:0; font-size:22px; font-weight:bold; }
      .header p { margin:0; font-size:12px; }
      .report-title { text-align:center; margin:10px 0 20px 0; font-size:18px; font-weight:600; text-transform:uppercase; }
      table { width:100%; border-collapse:collapse; }
      table, th, td { border:1px solid #000; }
      th, td { padding:6px; }
      th { background-color:#f0f0f0; }
      .footer { margin-top:40px; border-top:2px solid #000; padding-top:10px; font-size:12px; text-align:center; color:#555; }
      .signatures { margin-top:40px; display:flex; justify-content:space-between; font-size:13px; }
      .sign-box { width:45%; text-align:center; border-top:1px solid #000; padding-top:5px; }
      @media print {
        body { margin:15mm 10mm; }
        .no-print { display:none; }
        table { page-break-inside:auto; }
        tr { page-break-inside:avoid; page-break-after:auto; }
      }
    </style>
  </head>
  <body>
    <!-- Header -->
    <div class="header">
      <img src="img/icon.png" alt="Company Logo">
      <h2>${companyName}</h2>
      <p>${companyAddress}</p>
      <p>${companyPhone}</p>
    </div>

    <!-- Report Title -->
    <div class="report-title">${title}</div>
    <p class="text-end"><strong>Date Printed:</strong> ${today}</p>

    <!-- Report Content -->
    ${content}

    <!-- Footer Section -->
    <div class="signatures">
      <div class="sign-box">Prepared By</div>
      <div class="sign-box">Approved By</div>
    </div>

    <div class="footer">
      <p>Generated by ${companyName} System | © ${new Date().getFullYear()} Dixpex IT Solutions</p>
    </div>
  </body>
  </html>
  `);

  printWindow.document.close();
  printWindow.focus();
  printWindow.print();
  printWindow.close();
}

// Export current report table to Excel
function exportReport(type) {
  fetch('reports/exportReport.php', {
    method: 'POST',
    body: new URLSearchParams({ type })
  })
  .then(res => res.blob())
  .then(blob => {
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${type}_report_${new Date().toISOString().slice(0,10)}.xls`;
    document.body.appendChild(a);
    a.click();
    a.remove();
  })
  .catch(() => swal('Error', 'Export failed', 'error'));
}
////////////////Reports////////////////////

////////////////Overview////////////////////
document.addEventListener("DOMContentLoaded", () => {
  loadOverviewData();
});

function loadOverviewData() {
  fetch("getOverviewData.php")
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        renderSalesTargets(data.salesTargets);
        renderSalesTrend(data.salesTrend);
        renderLowStock(data.lowStock);
        renderPendingCheques(data.pendingCheques);
      } else {
        console.error(data.error);
      }
    })
    .catch(err => console.error("Overview load error:", err));
}

// --- 1. Sales Target Doughnut Chart ---
function renderSalesTargets(targets) {
  const ctx = document.getElementById("target_chart").getContext("2d");
  const reps = targets.map(t => t.rep_name);
  const covered = targets.map(t => parseFloat(t.covered));
  const remaining = targets.map(t => Math.max(0, t.target - t.covered));

  new Chart(ctx, {
    type: "doughnut",
    data: {
      labels: reps,
      datasets: [{
        label: "Progress",
        data: covered,
        backgroundColor: ["#4e73df", "#1cc88a", "#36b9cc", "#f6c23e", "#e74a3b"]
      }]
    },
    options: { plugins: { legend: { position: "bottom" } } }
  });

// Summary
let html = "";
targets.forEach(t => {
  const covered = parseFloat(t.covered) || 0;
  const target = parseFloat(t.target) || 0;
  html += `<div><strong>${t.rep_name}</strong>: Rs. ${covered.toFixed(2)} / ${target.toFixed(2)}</div>`;
});
document.getElementById("target_summary").innerHTML = html;
}

// --- 2. Monthly Sales Trend Chart ---
function renderSalesTrend(trend) {
  const ctx = document.getElementById("sales_trend_chart").getContext("2d");
  const labels = trend.map(t => t.month);
  const values = trend.map(t => parseFloat(t.total_sales));

  new Chart(ctx, {
    type: "bar",
    data: {
      labels,
      datasets: [{
        label: "Sales (Rs.)",
        data: values,
        backgroundColor: "#4e73df"
      }]
    },
    options: { plugins: { legend: { display: false } } }
  });
}

// --- 3. Low Stock Items ---
function renderLowStock(items) {
  const tbody = document.getElementById("low_stock_tbody");
  if (!items.length) {
    tbody.innerHTML = `<tr><td colspan="3" class="text-center text-success">All stocks are sufficient</td></tr>`;
    return;
  }
  tbody.innerHTML = items.map(i =>
    `<tr><td>${i.item_code}</td><td>${i.product_name}</td><td>${i.qty}</td></tr>`
  ).join("");
}

// --- 4. Pending Cheques ---
function renderPendingCheques(cheques) {
  const tbody = document.getElementById("pending_cheques_tbody");
  if (!cheques.length) {
    tbody.innerHTML = `<tr><td colspan="4" class="text-center text-success">No pending cheques this week</td></tr>`;
    return;
  }
  tbody.innerHTML = cheques.map(c =>
    `<tr><td>${c.cheque_no}</td><td>${c.bank_name}</td><td>${parseFloat(c.amount).toFixed(2)}</td><td>${c.cheque_date}</td></tr>`
  ).join("");
}

////////////////Overview////////////////////

////////////////Logout////////////////////
function logoutUser() {
    Swal.fire({
        title: "Are you sure?",
        text: "You will be logged out from the system.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Logout"
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("logout.php", { method: "POST" })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Logged Out",
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            // Refresh page after logout
                            location.reload();
                        });
                    } else {
                        Swal.fire("Error", "Logout failed.", "error");
                    }
                })
                .catch(() => {
                    Swal.fire("Error", "Server connection failed.", "error");
                });
        }
    });
}
////////////////Logout////////////////////

////////////////Commission////////////////////
function updateCommissionRate() {
    const rate = document.getElementById("commission_rate").value.trim();

    if (rate === "" || isNaN(rate) || rate < 0) {
        swal("Invalid Input", "Please enter a valid positive number.", "warning");
        return;
    }

    const formData = new FormData();
    formData.append("rate", rate);

    const r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState === 4) {
            try {
                const res = JSON.parse(r.responseText);
                if (res.success) {
                    swal("Success", res.message, "success");
                } else {
                    swal("Error", res.error, "error");
                }
            } catch (e) {
                console.error(r.responseText);
                swal("Error", "Failed to update commission rate.", "error");
            }
        }
    };
    r.open("POST", "updateCommissionProcess.php", true);
    r.send(formData);
}

////////////////Commission////////////////////

////////////////Invoice List////////////////////
let currentAllInvoicePage = 1;

// 🔍 Load invoices with filters
function loadInvoiceList(page = 1) {
  const from = document.getElementById("inv_from").value;
  const to = document.getElementById("inv_to").value;
  const rep = document.getElementById("inv_rep").value;
  const route = document.getElementById("inv_route").value;
  const search = document.getElementById("inv_search").value;

  const formData = new FormData();
  formData.append("from", from);
  formData.append("to", to);
  formData.append("rep", rep);
  formData.append("route", route);
  formData.append("search", search);
  formData.append("page", page);

  fetch("getInvoiceList.php", { method: "POST", body: formData })
    .then((r) => r.json())
    .then((data) => {
      document.getElementById("invoice_tbody").innerHTML = data.html;
      document.getElementById("invoice_count_info").innerHTML =
        `Showing page ${data.page} of ${data.pages}, total ${data.total} invoices`;

      // Build pagination
      const pagEl = document.getElementById("invoice_pagination");
      pagEl.innerHTML = "";
      for (let i = 1; i <= data.pages; i++) {
        const li = document.createElement("li");
        li.className = "page-item " + (i === data.page ? "active" : "");
        li.innerHTML = `<a class='page-link' href='#' onclick='loadInvoiceList(${i}); return false;'>${i}</a>`;
        pagEl.appendChild(li);
      }

      currentAllInvoicePage = page;
    })
    .catch((err) => {
      console.error(err);
      swal("Error", "Failed to load invoices", "error");
    });
}

// 👁️ Open invoice modal and show details
function openInvoice(invoice_id) {
  const modal = new bootstrap.Modal(document.getElementById("viewInvoiceModal"));
  modal.show();
  document.getElementById("invoiceDetails").innerHTML = `<div class="text-muted py-4">Loading...</div>`;

  fetch("getInvoiceDetails.php", {
    method: "POST",
    body: new URLSearchParams({ invoice_id }),
  })
    .then((r) => r.text())
    .then((html) => {
      document.getElementById("invoiceDetails").innerHTML = html;
    })
    .catch(() => {
      document.getElementById("invoiceDetails").innerHTML = `<div class="text-danger py-4">Failed to load invoice details</div>`;
    });
}

// 🖨️ Print invoice
function printInvoice(invoice_id) {
  fetch("getInvoicePrintData.php", {
    method: "POST",
    body: new URLSearchParams({ invoice_id }),
  })
    .then((r) => r.json())
    .then((data) => {
      if (data && data.invoice) {
        generateInvoicePrint(data); // use your existing layout
      } else {
        swal("Error", "Invoice data not found", "error");
      }
    })
    .catch(() => swal("Error", "Failed to load invoice for printing", "error"));
}

function printSelectedInvoice() {
  const details = document.getElementById("invoiceDetails").dataset.invoiceId;
  if (details) {
    printInvoice(details);
  } else {
    swal("Error", "Invoice not loaded yet", "error");
  }
}

// 🔁 Auto-load on first open
document.addEventListener("DOMContentLoaded", () => {
  loadInvoiceList();
});

////////////////Invoice List////////////////////

function showSection(sectionNumber) {
    const mapping = {
        11: "1",                         // Overview
        22: "2", 33: "3", 44: "4", 55: "5",   // Inventory
        66: "6",                              // Order Form
        77: "7", 88: "8",                     // Invoice
        99: "9", 1010: "10",                  // Payments
        1212: "12",                           // Returns
        1313: "13", 1414: "14", 1515: "15", 1616: "16",   // Customers & Routes
        1717: "17",                           // Reports
        1818: "18", 1919: "19"                // Settings (Admin Only)
    };

    const selectedSectionId = mapping[sectionNumber];
    if (!selectedSectionId) return;

    // Hide all sections
    Object.values(mapping).forEach(sectionId => {
        const section = document.getElementById(sectionId);
        if (section) {
            section.classList.add("d-none");
            section.classList.remove("d-flex");
        }
    });

    // Remove active class from all buttons
    Object.keys(mapping).forEach(btnId => {
        const btn = document.getElementById(btnId);
        if (btn) btn.classList.remove("actbtn");
    });

    // Show selected section
    const selectedSection = document.getElementById(selectedSectionId);
    const selectedBtn = document.getElementById(sectionNumber);

    if (selectedSection && selectedBtn) {
        selectedSection.classList.remove("d-none");
        selectedSection.classList.add("d-flex");
        selectedBtn.classList.add("actbtn");
    }

    // Save last opened section
    localStorage.setItem("activeSection", sectionNumber);
}

// Restore last opened section (or Overview by default)
document.addEventListener("DOMContentLoaded", () => {
    const lastSection = localStorage.getItem("activeSection") || "11";
    showSection(parseInt(lastSection));
});



function updateTime() {
    const currentTime = new Date();
    const hours = currentTime.getHours();
    const minutes = currentTime.getMinutes();
    const seconds = currentTime.getSeconds();
  
    // Format the time with leading zeros if needed
    const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
  
    document.getElementById('current-time').textContent = `Current Time: ${formattedTime}`;
  
    // Update the time every second (1000 milliseconds)
    setTimeout(updateTime, 1000);
}