<div class="container-fluid">
  <div class="col-12 mb-3">
    <h3 class="fw-semibold">Reports Dashboard</h3>
    <p class="text-muted">Comprehensive reporting for Sales, Payments, Commissions, Stocks, Returns & Rep Performance.</p>
  </div>

  <ul class="nav nav-tabs mb-3" id="reportTabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#sales_report" type="button">Sales Report</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#payment_report" type="button">Payment Report</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#commission_report" type="button">Commission Report</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#stock_report" type="button">Stock Report</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#return_report" type="button">Return Report</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#rep_performance_report" type="button">Rep Performance</button></li>
  </ul>

  <div class="tab-content">
    <!-- 1️⃣ SALES REPORT -->
    <div class="tab-pane fade show active" id="sales_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Sales Report</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('sales_report_table','Sales Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('sales')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>From Date</label><input type="date" id="sales_from" class="form-control"></div>
            <div class="col-md-3"><label>To Date</label><input type="date" id="sales_to" class="form-control"></div>
            <div class="col-md-3">
              <label>Sales Rep</label>
              <select id="sales_rep" class="form-select">
                <option value="">All Reps</option>
                <?php
                $r = Database::search("SELECT * FROM sales_rep WHERE status=1 ORDER BY rep_fname ASC");
                while ($row = $r->fetch_assoc()) {
                  echo "<option value='{$row['rep_id']}'>{$row['rep_fname']} {$row['rep_lname']}</option>";
                }
                ?>
              </select>
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100" onclick="loadSalesReport();">Generate</button></div>
          </div>
        </div>
      </div>

      <div class="table-responsive" id="sales_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Invoice No</th>
              <th>Date</th>
              <th>Customer</th>
              <th>Rep</th>
              <th>Route</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="sales_tbody">
            <tr><td colspan="6" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 2️⃣ PAYMENT REPORT -->
    <div class="tab-pane fade" id="payment_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Payment Report</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('payment_report_table','Payment Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('payment')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>From</label><input type="date" id="pay_from" class="form-control"></div>
            <div class="col-md-3"><label>To</label><input type="date" id="pay_to" class="form-control"></div>
            <div class="col-md-3"><label>Customer</label><input type="text" id="pay_customer" class="form-control" placeholder="Customer name"></div>
            <div class="col-md-3"><button class="btn btn-primary w-100" onclick="loadPaymentReport();">Generate</button></div>
          </div>
        </div>
      </div>

      <div class="table-responsive" id="payment_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Date</th>
              <th>Customer</th>
              <th>Method</th>
              <th>Cash (Rs.)</th>
              <th>Cheque (Rs.)</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="payment_tbody">
            <tr><td colspan="6" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 3️⃣ COMMISSION REPORT -->
    <div class="tab-pane fade" id="commission_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Commission Report</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('commission_report_table','Commission Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('commission')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>Month</label><input type="month" id="commission_month" class="form-control"></div>
            <div class="col-md-3"><label>Sales Rep</label>
              <select id="commission_rep" class="form-select">
                <option value="">All Reps</option>
                <?php
                $r2 = Database::search("SELECT * FROM sales_rep WHERE status=1 ORDER BY rep_fname ASC");
                while ($d = $r2->fetch_assoc()) {
                  echo "<option value='{$d['rep_id']}'>{$d['rep_fname']} {$d['rep_lname']}</option>";
                }
                ?>
              </select>
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100" onclick="loadCommissionReport();">Generate</button></div>
          </div>
        </div>
      </div>

      <div class="table-responsive" id="commission_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Rep</th>
              <th>Month</th>
              <th>Cleared Payment</th>
              <th>Commission Rate (%)</th>
              <th>Commission (Rs.)</th>
              <th>Target Import</th>
              <th>Target Publisher</th>
            </tr>
          </thead>
          <tbody id="commission_tbody">
            <tr><td colspan="7" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 4️⃣ STOCK REPORT -->
    <div class="tab-pane fade" id="stock_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Stock Report</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('stock_report_table','Stock Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('stock')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body text-end">
          <button class="btn btn-success" onclick="loadStockReport();">Refresh</button>
        </div>
      </div>

      <div class="table-responsive" id="stock_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Item Code</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Type</th>
              <th>Qty</th>
            </tr>
          </thead>
          <tbody id="stock_tbody">
            <tr><td colspan="5" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 5️⃣ RETURN REPORT -->
    <div class="tab-pane fade" id="return_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Return Report</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('return_report_table','Return Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('return')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>From</label><input type="date" id="ret_from" class="form-control"></div>
            <div class="col-md-3"><label>To</label><input type="date" id="ret_to" class="form-control"></div>
            <div class="col-md-3"><button class="btn btn-primary w-100" onclick="loadReturnReport();">Generate</button></div>
          </div>
        </div>
      </div>

      <div class="table-responsive" id="return_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Date</th>
              <th>Invoice No</th>
              <th>Item</th>
              <th>Qty</th>
              <th>Return Amt</th>
              <th>Reason</th>
            </tr>
          </thead>
          <tbody id="return_tbody">
            <tr><td colspan="6" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 6️⃣ REP PERFORMANCE -->
    <div class="tab-pane fade" id="rep_performance_report">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
          <span class="fw-semibold">Rep Performance</span>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Tools</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" onclick="printReport('rep_performance_report_table','Rep Performance Report')">Print Report</a></li>
              <li><a class="dropdown-item" href="#" onclick="exportReport('rep')">Export to Excel</a></li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>From</label><input type="date" id="perf_from" class="form-control"></div>
            <div class="col-md-3"><label>To</label><input type="date" id="perf_to" class="form-control"></div>
            <div class="col-md-3"><button class="btn btn-primary w-100" onclick="loadRepPerformanceReport();">Generate</button></div>
          </div>
        </div>
      </div>

      <div class="table-responsive" id="rep_performance_report_table">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>Sales Rep</th>
              <th>Total Invoices</th>
              <th>Total Sales (Rs.)</th>
              <th>Payments Received (Rs.)</th>
              <th>Balance (Rs.)</th>
            </tr>
          </thead>
          <tbody id="rep_performance_tbody">
            <tr><td colspan="5" class="text-center text-muted">No data</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
