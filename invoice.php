<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="fw-semibold">Manage Invoices</h3>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="invoice_search" class="form-control" placeholder="Search by Order ID or Customer Name...">
        </div>
        <div class="col-md-3">
            <select id="invoice_sort" class="form-select" onchange="loadOrderFormsForInvoice(1);">
                <option value="DESC">Date: Newest First</option>
                <option value="ASC">Date: Oldest First</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" onclick="searchOrderForms();">Search</button>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary w-100" onclick="resetInvoiceSearch();">Reset</button>
        </div>
    </div>

    <!-- Order Forms Grid -->
    <div id="orderforms_grid" class="row g-3">
        <!-- Cards will be loaded here -->
    </div>

    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-12">
            <nav id="invoice_pagination">
                <!-- Pagination will be loaded here -->
            </nav>
        </div>
    </div>
</div>

<!-- Finalize Invoice Modal -->
<div class="modal fade" id="finalizeInvoiceModal" tabindex="-1" aria-labelledby="finalizeInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="finalizeInvoiceModalLabel">Finalize Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="finalize_oh_id">
                <div class="mb-3">
                    <label class="form-label">Order Number</label>
                    <input type="number" id="finalize_order_no" class="form-control" placeholder="Enter Order Number (e.g., 123)" min="0" max="999">
                    <small class="text-muted">Enter a number between 0-999</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="proceedFinalizeInvoice();">Proceed</button>
            </div>
        </div>
    </div>
</div>