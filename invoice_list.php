<div class="container-fluid">
  <div class="col-12 mb-3">
    <h3 class="fw-semibold">Invoice List</h3>
    <p class="text-muted">View, search, and print invoices with payment and balance details.</p>
  </div>

  <!-- 🔍 Filters -->
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-md-2">
          <label>From Date</label>
          <input type="date" id="inv_from" class="form-control">
        </div>
        <div class="col-md-2">
          <label>To Date</label>
          <input type="date" id="inv_to" class="form-control">
        </div>
        <div class="col-md-2">
          <label>Sales Rep</label>
          <select id="inv_rep" class="form-select">
            <option value="">All Reps</option>
            <?php
            $r = Database::search("SELECT * FROM sales_rep WHERE status='1' ORDER BY rep_fname ASC");
            while ($d = $r->fetch_assoc()) {
              echo "<option value='{$d['rep_id']}'>{$d['rep_fname']} {$d['rep_lname']}</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Route</label>
          <select id="inv_route" class="form-select">
            <option value="">All Routes</option>
            <?php
            $r2 = Database::search("SELECT * FROM route WHERE status='1' ORDER BY route_name ASC");
            while ($d2 = $r2->fetch_assoc()) {
              echo "<option value='{$d2['route_id']}'>{$d2['route_name']}</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Customer / Invoice No</label>
          <input type="text" id="inv_search" class="form-control" placeholder="Search...">
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" onclick="loadInvoiceList();">Search</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 📋 Invoice Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>Invoice No</th>
          <th>Date</th>
          <th>Customer</th>
          <th>Rep</th>
          <th>Route</th>
          <th>Total (Rs.)</th>
          <th>Paid (Rs.)</th>
          <th>Balance (Rs.)</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="invoice_tbody">
        <tr>
          <td colspan="10" class="text-center text-muted py-3">No invoices found</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted small" id="invoice_count_info">Showing 0 of 0 invoices</div>
    <nav>
      <ul class="pagination pagination-sm mb-0" id="invoice_pagination"></ul>
    </nav>
  </div>

  <!-- 🖨️ Print Modal -->
  <div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title">Invoice Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="invoiceDetails" class="p-2 text-center text-muted">
            Loading invoice details...
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-success" onclick="printSelectedInvoice();">
            <i class="bi bi-printer"></i> Print Invoice
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
