<div class="container-fluid">
  <div class="col-12 mb-3">
    <h3 class="fw-semibold">Overview Dashboard</h3>
    <p class="text-muted">Business summary for current operations — updated automatically.</p>
  </div>

  <div class="row g-3">
    <!-- Sales Target Progress -->
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light fw-semibold">Sales Target Progress (This Month)</div>
        <div class="card-body">
          <canvas id="target_chart" height="220"></canvas>
          <div class="text-center mt-3" id="target_summary">
            <span class="text-muted">Loading...</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Monthly Sales Trend -->
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light fw-semibold">Monthly Sales Trend (Last 6 Months)</div>
        <div class="card-body">
          <canvas id="sales_trend_chart" height="220"></canvas>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mt-2">
    <!-- Low Stock Items -->
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light fw-semibold">Low Stock Alerts (Below 10)</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>Item Code</th>
                  <th>Item Name</th>
                  <th>Qty</th>
                </tr>
              </thead>
              <tbody id="low_stock_tbody">
                <tr><td colspan="3" class="text-center text-muted py-2">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Pending Cheques -->
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light fw-semibold">Pending Cheques (This Week)</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>Cheque No</th>
                  <th>Bank</th>
                  <th>Amount (Rs.)</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody id="pending_cheques_tbody">
                <tr><td colspan="4" class="text-center text-muted py-2">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
