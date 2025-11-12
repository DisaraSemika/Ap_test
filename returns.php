<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="fw-semibold">Process Invoice Return</h3>
        </div>
    </div>

    <!-- Step 1: Search Invoice -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Step 1: Search Invoice</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-8">
                            <label class="form-label">Invoice ID</label>
                            <input type="number" id="search_invoice_id" class="form-control" placeholder="Enter Invoice ID" min="1">
                        </div>
                        <div class="col-4">
                            <label class="form-label">&nbsp;</label>
                            <button class="btn btn-primary w-100" onclick="searchInvoiceForReturn();">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Summary -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Invoice Summary</h5>
                </div>
                <div class="card-body">
                    <div id="invoice_summary" class="text-center text-muted py-4">
                        Search for an invoice to view details
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2: Select Items to Return -->
    <div id="return_items_section" class="d-none">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Step 2: Select Items to Return</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th><input type="checkbox" id="select_all_items" onchange="toggleAllItems();"></th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Price</th>
                                        <th>Original Qty</th>
                                        <th>Returned Qty</th>
                                        <th>Available</th>
                                        <th>Return Qty</th>
                                        <th>Return Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="invoice_items_tbody">
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No items to display</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Return Details -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">Step 3: Return Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Return Date</label>
                            <input type="date" id="return_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Return Reason</label>
                            <textarea id="return_reason" class="form-control" rows="3" placeholder="Enter reason for return..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Return Summary -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Return Summary</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td><strong>Items Selected:</strong></td>
                                <td class="text-end"><span id="summary_items_count">0</span></td>
                            </tr>
                            <tr>
                                <td><strong>Total Return Qty:</strong></td>
                                <td class="text-end"><span id="summary_return_qty">0</span></td>
                            </tr>
                            <tr class="table-danger">
                                <td><strong>Total Return Amount:</strong></td>
                                <td class="text-end"><strong><span id="summary_return_amount">Rs. 0.00</span></strong></td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>Current Balance:</strong></td>
                                <td class="text-end"><span id="summary_current_balance">Rs. 0.00</span></td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>New Balance:</strong></td>
                                <td class="text-end"><strong><span id="summary_new_balance">Rs. 0.00</span></strong></td>
                            </tr>
                        </table>
                        <div class="alert alert-info">
                            <small>
                                <strong>Note:</strong> Return amount will be deducted from invoice balance. If balance becomes negative, it will create credit for the customer.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-danger btn-lg" onclick="submitReturn();">
                    <i class="bi bi-arrow-return-left"></i> Process Return
                </button>
                <button class="btn btn-secondary btn-lg ms-2" onclick="clearReturnForm();">
                    <i class="bi bi-x-circle"></i> Clear
                </button>
            </div>
        </div>
    </div>
</div>