<?php
$rateResult = Database::search("SELECT commission_rate FROM commission_settings LIMIT 1");
$currentRate = ($rateResult->num_rows > 0) ? $rateResult->fetch_assoc()['commission_rate'] : 0.5;
?>

<div class="container-fluid p-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Commission Settings</h5>
          <i class="bx bx-cog fs-4"></i>
        </div>

        <div class="card-body">
          <form id="commissionForm">
            <div class="mb-3">
              <label for="commission_rate" class="form-label fw-semibold">Commission Rate (%)</label>
              <input type="number" class="form-control" id="commission_rate" step="0.01" min="0" max="100"
                     value="<?php echo htmlspecialchars($currentRate, ENT_QUOTES); ?>">
              <small class="text-muted">This rate is applied to cleared payments only.</small>
            </div>
            <button type="button" class="btn btn-primary w-100" onclick="updateCommissionRate();">
              <i class="bx bx-save"></i> Save Settings
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
