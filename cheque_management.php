<div class="container-fluid">

  <!-- Header -->
  <div class="col-12 mb-3">
    <h3 class="fw-semibold">Cheque Management</h3>
    <p class="text-muted mb-1">Manage all received cheques — mark cleared, returned, or print reports.</p>
  </div>

  <!-- Filters -->
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <div class="row g-2">
        <div class="col-md-2">
          <label class="form-label mb-1">From Date</label>
          <input type="date" id="cheque_from" class="form-control form-control-sm" />
        </div>
        <div class="col-md-2">
          <label class="form-label mb-1">To Date</label>
          <input type="date" id="cheque_to" class="form-control form-control-sm" />
        </div>
        <div class="col-md-2">
          <label class="form-label mb-1">Status</label>
          <select id="cheque_status" class="form-select form-select-sm">
            <option value="">All</option>
            <option value="1">Pending</option>
            <option value="2">Cleared</option>
            <option value="3">Returned</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label mb-1">Bank</label>
          <input id="cheque_bank" type="text" class="form-control form-control-sm" placeholder="Bank Name" />
        </div>
        <div class="col-md-2">
          <label class="form-label mb-1">Cheque No</label>
          <input id="cheque_no" type="text" class="form-control form-control-sm" placeholder="Cheque No" />
        </div>
        <div class="col-md-2">
          <label class="form-label mb-1">Customer</label>
          <input id="cheque_customer" type="text" class="form-control form-control-sm" placeholder="Customer Name" />
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-md-3">
          <button class="btn btn-primary w-100" onclick="loadCheques();"><i class="bi bi-search"></i> Search</button>
        </div>
        <div class="col-md-3">
          <button class="btn btn-secondary w-100" onclick="resetChequeFilters();"><i class="bi bi-x-circle"></i> Clear</button>
        </div>
        <div class="col-md-3">
          <button class="btn btn-success w-100" onclick="openChequeReportModal();"><i class="bi bi-printer"></i> Print Register</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Cheque List Table -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Received Cheques</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>Cheque No</th>
              <th>Bank</th>
              <th>Cheque Date</th>
              <th>Customer</th>
              <th>Amount (Rs.)</th>
              <th>Status</th>
              <th>Cleared/Returned Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="cheque_tbody">
            <tr><td colspan="8" class="text-center text-muted">No records found</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Update Status Modal -->
  <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Update Cheque Status</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="status_cheque_id">
          <div class="mb-3">
            <label class="form-label">New Status</label>
            <select id="status_new" class="form-select">
              <option value="2">Mark as Cleared</option>
              <option value="3">Mark as Returned</option>
            </select>
          </div>
          <div id="return_reason_block" class="mb-3" style="display:none;">
            <label class="form-label">Return Reason</label>
            <textarea id="return_reason" class="form-control" placeholder="Enter reason for return"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary" onclick="updateChequeStatus();">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Print Report Modal -->
  <div class="modal fade" id="chequeReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cheque Register Report</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-2">
            <div class="col-md-4">
              <label>Sort By</label>
              <select id="report_sort" class="form-select">
                <option value="new">Newest First</option>
                <option value="old">Oldest First</option>
              </select>
            </div>
            <div class="col-md-4">
              <label>Filter by Supplier/Customer</label>
              <input id="report_customer" class="form-control" type="text" placeholder="Enter name...">
            </div>
            <div class="col-md-4">
              <label>Filter by GRN/Cheque No</label>
              <input id="report_cheque_no" class="form-control" type="text" placeholder="Enter Cheque No">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-success" onclick="printChequeRegister();"><i class="bi bi-printer"></i> Print</button>
        </div>
      </div>
    </div>
  </div>
</div>
