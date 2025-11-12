<?php
error_reporting(0);
ini_set('display_errors', 0);
?>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="fw-semibold">Receive Payment</h3>
        </div>
    </div>

    <!-- Step 1: Select Customer -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Step 1: Select Customer</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Select Customer</label>
                        <select id="payment_customer" class="form-select" onchange="loadCustomerInvoices();">
                            <option value="">-- Select Customer --</option>
                            <?php
                            $customers = Database::search("SELECT * FROM `customer` WHERE `status`='1' ORDER BY `cus_name` ASC");
                            while ($customer = $customers->fetch_assoc()) {
                                echo '<option value="' . $customer['cus_id'] . '">' . $customer['cus_name'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div id="customer_info" class="d-none">
                        <hr>
                        <p class="mb-1"><strong>Address:</strong> <span id="cus_address"></span></p>
                        <p class="mb-1"><strong>Phone:</strong> <span id="cus_phone"></span></p>
                        <p class="mb-0"><strong>Route:</strong> <span id="cus_route"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outstanding Summary -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Outstanding Summary</h5>
                </div>
                <div class="card-body">
                    <div id="outstanding_summary" class="text-center text-muted py-4">
                        Select a customer to view outstanding invoices
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2: Pending Invoices -->
    <div id="invoices_section" class="d-none">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Step 2: Select Invoices to Pay</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th><input type="checkbox" id="select_all_invoices" onchange="toggleAllInvoices();"></th>
                                        <th>Invoice ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Paid</th>
                                        <th>Returns</th>
                                        <th>Balance</th>
                                        <th>Pay Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="pending_invoices_tbody">
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No pending invoices</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Payment Details -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">Step 3: Payment Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Payment Date</label>
                            <input type="date" id="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select id="payment_method" class="form-select" onchange="handlePaymentMethodChange();">
                                <option value="">-- Select Method --</option>
                                <option value="1">Cash</option>
                                <option value="2">Cheque</option>
                                <option value="3">Mixed (Cash + Cheque)</option>
                            </select>
                        </div>

                        <!-- Cash Amount -->
                        <div id="cash_section" class="mb-3 d-none">
                            <label class="form-label">Cash Amount</label>
                            <input type="number" id="cash_amount" class="form-control" step="0.01" min="0" placeholder="0.00" onchange="calculatePaymentTotal();">
                        </div>

                        <!-- Cheque Section -->
                        <div id="cheque_section" class="d-none">
                            <div id="cheques_container"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addChequeForm();">
                                <i class="bi bi-plus-circle"></i> Add Another Cheque
                            </button>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea id="payment_notes" class="form-control" rows="2" placeholder="Add any notes..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Payment Summary</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr class="table-info">
                                <td><strong>Total Allocated (Step 2):</strong></td>
                                <td class="text-end"><strong><span id="summary_selected">Rs. 0.00</span></strong></td>
                            </tr>
                            <tr>
                                <td>Cash Amount:</td>
                                <td class="text-end"><span id="summary_cash">Rs. 0.00</span></td>
                            </tr>
                            <tr>
                                <td>Cheque Amount:</td>
                                <td class="text-end"><span id="summary_cheque">Rs. 0.00</span></td>
                            </tr>
                            <tr class="table-primary">
                                <td><strong>Total Payment (Step 3):</strong></td>
                                <td class="text-end"><strong><span id="summary_total">Rs. 0.00</span></strong></td>
                            </tr>
                            <tr class="table-warning">
                                <td colspan="2" class="text-center">
                                    <strong>Difference:</strong> <span id="summary_difference">Rs. 0.00</span>
                                </td>
                            </tr>
                        </table>
                        <div class="alert alert-warning">
                            <small>
                                <strong>⚠️ Important:</strong> Total Allocated must equal Total Payment.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-success btn-lg" onclick="submitPayment();">
                    <i class="bi bi-check-circle"></i> Submit Payment
                </button>
                <button class="btn btn-secondary btn-lg ms-2" onclick="clearPaymentForm();">
                    <i class="bi bi-x-circle"></i> Clear
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 🔧 Inline Enhancements for Live Sync -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    // force initial recalculation hooks
    document.querySelectorAll("#cash_amount, #payment_method").forEach(el => {
        el.addEventListener("change", () => {
            calculatePaymentTotal();
            updatePaymentSummary();
        });
    });
});

// Always round numbers to 2 decimals consistently with backend
function round2(num) {
    return Math.round((parseFloat(num) || 0) * 100) / 100;
}

// Override default summary updater (if not already present)
function updatePaymentSummary() {
    let totalSelected = 0;
    document.querySelectorAll(".pay-input").forEach(inp => {
        if (!inp.disabled) totalSelected += parseFloat(inp.value) || 0;
    });
    totalSelected = round2(totalSelected);

    const cash = round2(document.getElementById("cash_amount")?.value || 0);
    const cheque = round2(window.totalChequeAmount || 0);
    const totalPayment = round2(cash + cheque);
    const difference = round2(totalPayment - totalSelected);

    document.getElementById("summary_selected").innerText = "Rs. " + totalSelected.toFixed(2);
    document.getElementById("summary_cash").innerText = "Rs. " + cash.toFixed(2);
    document.getElementById("summary_cheque").innerText = "Rs. " + cheque.toFixed(2);
    document.getElementById("summary_total").innerText = "Rs. " + totalPayment.toFixed(2);
    document.getElementById("summary_difference").innerText = "Rs. " + difference.toFixed(2);
}
</script>
