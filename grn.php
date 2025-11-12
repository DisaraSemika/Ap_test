<div class="container-fluid">
    <div class="col-12 mb-3">
        <h3 class="fw-semibold">Goods Received Note (GRN)</h3>
    </div>

    <div class="row g-3">
        <!-- Left: Supplier Info -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Supplier Information</div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label mb-1">GRN No</label>
                            <input id="grn_no" class="form-control form-control-sm" type="text" readonly placeholder="Auto generated">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1">GRN Date</label>
                            <input id="grn_date" class="form-control form-control-sm" type="date" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label mb-1">Select Supplier</label>
                            <select id="grn_supplier" class="form-select form-select-sm" onchange="loadSupplierDetails();">
                                <option value="">Select Supplier</option>
                                <?php
                                $r = Database::search("SELECT * FROM supplier WHERE status='1' ORDER BY supplier_name ASC");
                                while ($s = $r->fetch_assoc()) {
                                    echo '<option value="' . $s['supplier_id'] . '">' . $s['supplier_name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <input id="supplier_contact" class="form-control form-control-sm mt-2" type="text" placeholder="Contact Person" readonly>
                        </div>
                        <div class="col-md-12">
                            <input id="supplier_phone" class="form-control form-control-sm" type="text" placeholder="Phone" readonly>
                        </div>
                        <div class="col-md-12">
                            <textarea id="supplier_address" class="form-control form-control-sm" rows="2" placeholder="Address" readonly></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: GRN Settings -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">GRN Settings</div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        <div class="col-md-12">
                            <label class="form-label mb-1">Item Type</label>
                            <select id="grn_item_type" class="form-select form-select-sm">
                                <option value="">Select Item Type</option>
                                <option value="0">Publisher Item</option>
                                <option value="1">Import Item</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end mt-3">
                            <h5>Total Amount: Rs. <span id="grn_total">0.00</span></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Items Section -->
    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Add Items</h5>

                <div class="row">
                    <div class="col-3 mb-3">
                        <label>Item Code</label>
                        <input id="grn_item_code" class="form-control" type="text" placeholder="Enter Item Code" onblur="loadItemByCodeGRN();">
                    </div>
                    <div class="col-4 mb-3">
                        <label>Item Name</label>
                        <input id="grn_item_name" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-2 mb-3">
                        <label>Unit Price</label>
                        <input id="grn_unit_price" class="form-control" type="number" step="0.01" min="0" placeholder="0.00">
                    </div>
                    <div class="col-2 mb-3">
                        <label>Quantity</label>
                        <input id="grn_qty" class="form-control" type="number" min="1" value="1" onchange="calculateGRNAmount();">
                    </div>
                    <div class="col-1 mb-3">
                        <label>&nbsp;</label>
                        <button class="btn btn-success w-100" onclick="addItemToGRN();">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRN Items Table -->
    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">GRN Items</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="grn_items_tbody">
                        <tr>
                            <td colspan="6" class="text-center text-muted">No items added</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Save Buttons -->
    <div class="col-12 mt-3 mb-5">
        <button class="btn btn-primary btn-lg" onclick="saveGRN();">Save GRN</button>
        <button class="btn btn-secondary btn-lg ms-2" onclick="clearGRNForm();">Clear Form</button>
        <button class="btn btn-info btn-lg ms-2" data-bs-toggle="modal" data-bs-target="#viewGrnModal">
            <i class="bi bi-printer"></i> View / Print GRNs
        </button>
    </div>
</div>

<!-- View / Print GRN Modal -->
<div class="modal fade" id="viewGrnModal" tabindex="-1" aria-labelledby="viewGrnModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-semibold" id="viewGrnModalLabel">View / Print Goods Received Notes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Search & Sort -->
        <div class="row mb-3">
          <div class="col-md-4">
            <input id="search_grn_input" class="form-control" placeholder="Search by Supplier Name or GRN No">
          </div>
          <div class="col-md-3">
            <select id="sort_grn_select" class="form-select">
              <option value="desc">Sort: Newest to Oldest</option>
              <option value="asc">Sort: Oldest to Newest</option>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" onclick="loadGRNList(1)">Search</button>
          </div>
        </div>

        <!-- GRN Table -->
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>GRN No</th>
                <th>Supplier</th>
                <th>Date</th>
                <th class="text-end">Total Amount (Rs.)</th>
                <th class="text-center">Operation</th>
              </tr>
            </thead>
            <tbody id="grn_list_tbody">
              <tr><td colspan="5" class="text-center text-muted">No records yet</td></tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <nav><ul id="grn_pagination" class="pagination justify-content-center mb-0"></ul></nav>
      </div>
    </div>
  </div>
</div>
