<div class="container-fluid">

  <!-- Header -->
  <div class="col-12 mb-3">
    <h3 class="fw-semibold">Sales Targets</h3>
    <p class="text-muted mb-1">Assign monthly Import & Publisher item targets for each Sales Representative.</p>
  </div>

  <!-- Target Entry Card -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-3">
          <label class="form-label mb-1">Select Month</label>
          <input type="month" id="target_month" class="form-control form-control-sm" />
        </div>

        <div class="col-md-4">
          <label class="form-label mb-1">Sales Representative</label>
          <select id="target_rep" class="form-select form-select-sm">
            <option value="">Select Sales Rep</option>
            <?php
            $res = Database::search("SELECT * FROM sales_rep WHERE status='1' ORDER BY rep_fname ASC");
            while ($r = $res->fetch_assoc()) {
              echo "<option value='{$r['rep_id']}'>{$r['rep_fname']} {$r['rep_lname']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label mb-1">Import Target (Rs.)</label>
          <input id="import_target" type="number" step="0.01" class="form-control form-control-sm" />
        </div>

        <div class="col-md-2">
          <label class="form-label mb-1">Publishers Target (Rs.)</label>
          <input id="publishers_target" type="number" step="0.01" class="form-control form-control-sm" />
        </div>

        <div class="col-md-1 d-flex align-items-end">
          <button class="btn btn-primary w-100" onclick="saveSalesTarget();"><i class="bi bi-save"></i></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Targets Table -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="card-title mb-0">Existing Targets</h5>
        <div>
          <input type="month" id="filter_month" class="form-control form-control-sm d-inline-block" style="width: 180px;" onchange="loadSalesTargets();">
          <button class="btn btn-secondary btn-sm ms-2" onclick="resetTargetFilters();">Clear</button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>Month</th>
              <th>Sales Representative</th>
              <th>Import Target (Rs.)</th>
              <th>Publishers Target (Rs.)</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="targets_tbody">
            <tr><td colspan="5" class="text-center text-muted">No targets found</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editTargetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Sales Target</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_target_id">
          <div class="mb-3">
            <label class="form-label">Month</label>
            <input id="edit_target_month" type="month" class="form-control" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Sales Rep</label>
            <input id="edit_target_rep" type="text" class="form-control" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Import Target (Rs.)</label>
            <input id="edit_import_target" type="number" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Publishers Target (Rs.)</label>
            <input id="edit_publishers_target" type="number" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary" onclick="updateSalesTarget();">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

</div>
