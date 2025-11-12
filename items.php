<div class="container-fluid mt-3">
  <div class="row">
    <!-- Left Card: Add / Manage Items -->
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Manage Items</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="mb-3 col-6">
              <label>Item ID</label>
              <input id="itemid" class="form-control" type="text" readonly>
            </div>
            <div class="mb-3 col-6">
              <label>Item Code</label>
              <input id="itemcode" class="form-control" type="text" placeholder="B00001">
            </div>
          </div>

          <div class="mb-3">
            <label>Product Name</label>
            <input id="productname" class="form-control" type="text" placeholder="Enter Product Name">
          </div>

          <div class="row">
            <div class="mb-3 col-6">
              <label>Category</label>
              <select id="category" class="form-control" onchange="loadSubCategories();">
                <option value="">Select Category</option>
                <?php
                $r1 = Database::search("SELECT * FROM category ORDER BY category_name");
                while ($d1 = $r1->fetch_assoc()) {
                  echo '<option value="' . $d1['category_id'] . '">' . $d1['category_name'] . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="mb-3 col-6">
              <label>Sub Category</label>
              <select id="subcategory" class="form-control">
                <option value="">Select Sub Category</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="mb-3 col-6">
              <label>Cost Price</label>
              <input id="costprice" class="form-control" type="number" step="0.01" min="0" placeholder="100.00">
            </div>
            <div class="mb-3 col-6">
              <label>Item Type</label>
              <select id="itemtype" class="form-control">
                <option value="">Select Type</option>
                <option value="0">Publisher Item</option>
                <option value="1">Import Item</option>
              </select>
            </div>
          </div>

          <!-- Cash -->
          <div class="mb-3">
            <label>Cash Price</label>
            <div class="row g-2">
              <div class="col-4"><input id="cashpercent" class="form-control" type="number" step="0.01" min="0" value="10"></div>
              <div class="col-2 d-flex align-items-center justify-content-center"><span>%</span></div>
              <div class="col-6"><input id="cashprice" class="form-control" type="number" step="0.01" min="0"></div>
            </div>
            <small class="text-muted">VAT-Exclusive Cash Price</small>
            <input id="vat_cashprice" class="form-control bg-light mt-1" readonly>
          </div>

          <!-- Credit -->
          <div class="mb-3">
            <label>Credit Price</label>
            <div class="row g-2">
              <div class="col-4"><input id="creditpercent" class="form-control" type="number" step="0.01" min="0" value="20"></div>
              <div class="col-2 d-flex align-items-center justify-content-center"><span>%</span></div>
              <div class="col-6"><input id="creditprice" class="form-control" type="number" step="0.01" min="0"></div>
            </div>
            <small class="text-muted">VAT-Exclusive Credit Price</small>
            <input id="vat_creditprice" class="form-control bg-light mt-1" readonly>
          </div>

          <div class="mt-4 text-end">
            <button onclick="additem();" class="btn btn-primary">Add Item</button>
            <button onclick="clearFields();" class="btn btn-secondary ms-2">Clear</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Card: Item List -->
    <div class="col-lg-7 mt-3 mt-lg-0">
      <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Item List</h5>
          <div class="d-flex align-items-center">
            <label for="sortType" class="me-2 mb-0 fw-light">Sort:</label>
            <select id="sortType" class="form-select form-select-sm" style="width:130px" onchange="filterItems();">
              <option value="All" selected>All</option>
              <option value="0">Publisher</option>
              <option value="1">Import</option>
            </select>
          </div>
        </div>
        <div class="card-body" style="height:650px;overflow:auto;">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Item Code</th>
                <th>Product</th>
                <th>Category</th>
                <th>Cost</th>
                <th>Cash</th>
                <th>Credit</th>
                <th>Cash(VAT)</th>
                <th>Credit(VAT)</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="itemtable"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Update Item Modal -->
<div class="modal fade" id="updateItemModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Item Prices</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-6 mb-3">
            <label>Item Code</label>
            <input id="update_item_code" class="form-control" readonly>
          </div>
          <div class="col-6 mb-3">
            <label>Product Name</label>
            <input id="update_product_name" class="form-control" readonly>
          </div>
          <div class="col-12 mb-3">
            <label>Cost Price</label>
            <input id="update_costprice" class="form-control" type="number" step="0.01">
          </div>

          <div class="col-12 mb-3">
            <label>Cash Price</label>
            <div class="row">
              <div class="col-4"><input id="update_cashpercent" class="form-control" type="number" step="0.01"></div>
              <div class="col-2 d-flex align-items-center"><span>%</span></div>
              <div class="col-6"><input id="update_cashprice" class="form-control" type="number" step="0.01"></div>
            </div>
            <small class="text-muted">VAT-Exclusive Cash Price</small>
            <input id="update_vat_cashprice" class="form-control bg-light mt-1" readonly>
          </div>

          <div class="col-12 mb-3">
            <label>Credit Price</label>
            <div class="row">
              <div class="col-4"><input id="update_creditpercent" class="form-control" type="number" step="0.01"></div>
              <div class="col-2 d-flex align-items-center"><span>%</span></div>
              <div class="col-6"><input id="update_creditprice" class="form-control" type="number" step="0.01"></div>
            </div>
            <small class="text-muted">VAT-Exclusive Credit Price</small>
            <input id="update_vat_creditprice" class="form-control bg-light mt-1" readonly>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary" onclick="updateItem();">Update</button>
      </div>
    </div>
  </div>
</div>
