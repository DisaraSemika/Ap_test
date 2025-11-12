<div class="container-fluid">
    <div class="col-12 mb-3">
        <h3 class="fw-semibold">Create Order</h3>
    </div>

    <div class="row g-3">
        <!-- Left: Customer Info -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Customer Information</div>
                <div class="card-body p-3">

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label mb-1">Order Form ID</label>
                            <input id="of_id" class="form-control form-control-sm" type="text" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1">Select Route</label>
                            <select id="order_route" class="form-select form-select-sm" onchange="loadCustomersByRoute();">
                                <option value="">Select Route</option>
                                <?php
                                $r5 = Database::search("SELECT * FROM `route` WHERE `status`='1'");
                                while ($d5 = $r5->fetch_assoc()) {
                                    echo '<option value="' . $d5['route_id'] . '">' . $d5['route_name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">Select Customer</label>
                            <select id="order_customer" class="form-select form-select-sm" onchange="loadCustomerDetails();">
                                <option value="">Select Customer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1"> </label>
                            <input id="customer_address1" class="form-control form-control-sm" placeholder="Address Line 1" type="text" readonly>
                        </div>
                        <div class="col-md-6 offset-md-6">
                            <input id="customer_address2" class="form-control form-control-sm" placeholder="Address Line 2" type="text" readonly>
                        </div>
                        <div class="col-md-6 offset-md-6">
                            <input id="customer_phone" class="form-control form-control-sm" placeholder="Phone Number" type="text" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Order Info -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Order Details</div>
                <div class="card-body p-3">

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label mb-1">Order Date</label>
                            <input id="order_date" class="form-control form-control-sm" type="date" value="<?php echo date('Y-m-d'); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1">Delivery Order Number</label>
                            <input id="delivery_onum" class="form-control form-control-sm" type="text" placeholder="Enter Delivery Order Number">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">Select Terms</label>
                            <select id="order_terms" class="form-select form-select-sm" onchange="updateItemPrices();">
                                <option value="">Select Terms</option>
                                <option value="credit">Credit</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">VAT Type</label>
                            <select id="order_vat_type" class="form-select form-select-sm" onchange="updateItemPrices();">
                                <option value="">Select VAT Type</option>
                                <option value="vat">VAT</option>
                                <option value="non_vat">Non-VAT</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">Vehicle Number</label>
                            <input id="vehicle_no" class="form-control form-control-sm" type="text" placeholder="Enter Vehicle Number">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">Sales Representative</label>
                            <select id="order_rep" class="form-select form-select-sm">
                                <option value="">Select Sales Rep</option>
                                <?php
                                $r6 = Database::search("SELECT * FROM `sales_rep` WHERE `status`='1'");
                                while ($d6 = $r6->fetch_assoc()) {
                                    echo '<option value="' . $d6['rep_id'] . '">' . $d6['rep_fname'] . ' ' . $d6['rep_lname'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label mb-1">Item Type</label>
                            <select id="order_item_type" class="form-select form-select-sm" onchange="handleItemTypeChange();">
                                <option value="">Select Item Type</option>
                                <option value="0">Publisher Item</option>
                                <option value="1">Import Item</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Items Summary by Subcategory -->
<div class="col-12 mt-3">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Items Summary</h5>
            <div id="items_summary">
                <p class="text-muted">No items added yet</p>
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
                    <input id="search_item_code" class="form-control" type="text" placeholder="Enter Item Code" onblur="loadItemByCode();">
                </div>
                <div class="col-4 mb-3">
                    <label>Item Name</label>
                    <input id="item_name_display" class="form-control" type="text" readonly>
                </div>
                <div class="col-2 mb-3">
                    <label>Unit Price</label>
                    <input id="item_unit_price" class="form-control" type="number" readonly>
                </div>
                <div class="col-2 mb-3">
                    <label>Quantity</label>
                    <input id="item_qty" class="form-control" type="number" min="1" value="1" onchange="calculateItemAmount();">
                </div>
                <div class="col-1 mb-3">
                    <label>&nbsp;</label>
                    <button class="btn btn-success w-100" onclick="addItemToOrder();">Add</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Items Table -->
<div class="col-12 mt-3">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Order Items</h5>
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
                <tbody id="order_items_tbody">
                    <tr>
                        <td colspan="6" class="text-center text-muted">No items added</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Discount and Total -->
<div class="col-12 mt-3">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-4">
                    <label>Discount</label>
                    <div class="row">
                        <div class="col-5">
                            <input id="discount_percent" class="form-control" type="number" step="0.01" min="0" placeholder="%" onchange="calculateDiscountAmount();">
                        </div>
                        <div class="col-2 d-flex align-items-center justify-content-center">
                            <span>%</span>
                        </div>
                        <div class="col-5">
                            <input id="discount_amount" class="form-control" type="number" step="0.01" min="0" placeholder="Amount" onchange="calculateDiscountPercent();">
                        </div>
                    </div>
                </div>
                <div class="col-4 offset-4 text-end">
                    <h4>Subtotal: Rs. <span id="order_subtotal">0.00</span></h4>
                    <h4>Discount: Rs. <span id="order_discount">0.00</span></h4>
                    <h3>Total: Rs. <span id="order_total">0.00</span></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Save Order Button -->
<div class="col-12 mt-3 mb-5">
    <button class="btn btn-primary btn-lg" onclick="saveOrder();">Save Order</button>
    <button class="btn btn-warning btn-lg ms-2" onclick="openEditOrderModal();">Edit Order</button>
    <button class="btn btn-info btn-lg ms-2" onclick="openPrintOrderModal();">Print Order</button>
    <button class="btn btn-secondary btn-lg ms-2" onclick="clearOrderForm();">Clear Form</button>
</div>

<!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editOrderModalLabel">Edit Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Search Order Section -->
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Search Order</h5>
                                <div class="row">
                                    <div class="col-4">
                                        <label>Order Form ID</label>
                                        <input id="edit_search_of_id" class="form-control" type="number" placeholder="Enter Order Form ID">
                                    </div>
                                    <div class="col-2">
                                        <label>&nbsp;</label>
                                        <button class="btn btn-primary w-100" onclick="searchOrderForEdit();">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details Section (Hidden until order is loaded) -->
                    <div class="col-12" id="edit_order_details_section" style="display: none;">
                        <div class="row">
                            <!-- Customer Information (Read-only) -->
                            <div class="col-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Customer Information</h5>

                                        <div class="mb-3">
                                            <label>Order Form ID</label>
                                            <input id="edit_of_id" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Route</label>
                                            <input id="edit_route_name" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Customer</label>
                                            <input id="edit_customer_name" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Address Line 1</label>
                                            <input id="edit_customer_address1" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Address Line 2</label>
                                            <input id="edit_customer_address2" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Phone Number</label>
                                            <input id="edit_customer_phone" class="form-control" type="text" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Details (Partially editable) -->
                            <div class="col-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Order Details</h5>

                                        <div class="mb-3">
                                            <label>Order Date</label>
                                            <input id="edit_order_date" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Delivery Order Number</label>
                                            <input id="edit_delivery_onum" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Select Terms</label>
                                            <select id="edit_order_terms" class="form-control" onchange="updateEditTermsPrices();">
                                                <option value="">Select Terms</option>
                                                <option value="credit">Credit</option>
                                                <option value="cash">Cash</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label>VAT Type</label>
                                            <select id="edit_order_vat_type" class="form-control" onchange="updateEditTermsPrices();">
                                                <option value="">Select VAT Type</option>
                                                <option value="vat">VAT</option>
                                                <option value="non_vat">Non-VAT</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label>Vehicle Number</label>
                                            <input id="edit_vehicle_no" class="form-control" type="text" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label>Sales Representative</label>
                                            <input id="edit_rep_name" class="form-control" type="text" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Items Summary -->
                            <div class="col-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Items Summary</h5>
                                        <div id="edit_items_summary">
                                            <p class="text-muted">No items in order</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Items Section -->
                            <div class="col-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Add Items</h5>

                                        <div class="row">
                                            <div class="col-3 mb-3">
                                                <label>Item Code</label>
                                                <input id="edit_search_item_code" class="form-control" type="text" placeholder="Enter Item Code" onblur="loadEditItemByCode();">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label>Item Name</label>
                                                <input id="edit_item_name_display" class="form-control" type="text" readonly>
                                            </div>
                                            <div class="col-2 mb-3">
                                                <label>Unit Price</label>
                                                <input id="edit_item_unit_price" class="form-control" type="number" readonly>
                                            </div>
                                            <div class="col-2 mb-3">
                                                <label>Quantity</label>
                                                <input id="edit_item_qty" class="form-control" type="number" min="1" value="1">
                                            </div>
                                            <div class="col-1 mb-3">
                                                <label>&nbsp;</label>
                                                <button class="btn btn-success w-100" onclick="addEditItemToOrder();">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items Table -->
                            <div class="col-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Order Items</h5>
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
                                            <tbody id="edit_order_items_tbody">
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No items in order</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Discount and Total -->
                            <div class="col-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-4">
                                                <label>Discount</label>
                                                <div class="row">
                                                    <div class="col-5">
                                                        <input id="edit_discount_percent" class="form-control" type="number" step="0.01" min="0" placeholder="%" onchange="calculateEditDiscountAmount();">
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center">
                                                        <span>%</span>
                                                    </div>
                                                    <div class="col-5">
                                                        <input id="edit_discount_amount" class="form-control" type="number" step="0.01" min="0" placeholder="Amount" onchange="calculateEditDiscountPercent();">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-4 offset-4 text-end">
                                                <h4>Subtotal: Rs. <span id="edit_order_subtotal">0.00</span></h4>
                                                <h4>Discount: Rs. <span id="edit_order_discount">0.00</span></h4>
                                                <h3>Total: Rs. <span id="edit_order_total">0.00</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="updateOrder();" id="edit_update_btn" style="display: none;">Update Order</button>
            </div>
        </div>
    </div>
</div>

<!-- Print Order Modal -->
<div class="modal fade" id="printOrderModal" tabindex="-1" aria-labelledby="printOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="printOrderModalLabel">Print Order Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label>Order Form ID</label>
                        <input id="print_search_of_id" class="form-control" type="number" placeholder="Enter Order Form ID">
                    </div>
                    <div class="col-12 mb-3">
                        <button class="btn btn-primary w-100" onclick="searchOrderForPrint();">Search</button>
                    </div>
                </div>
                
                <!-- Order Preview Section (Hidden until order is found) -->
                <div id="print_order_preview_section" style="display: none;">
                    <hr>
                    <div class="alert alert-success">
                        <h6 class="mb-2"><strong>Order Found!</strong></h6>
                        <p class="mb-1"><strong>Order Form ID:</strong> <span id="print_preview_of_id"></span></p>
                        <p class="mb-0"><strong>Customer Name:</strong> <span id="print_preview_customer_name"></span></p>
                    </div>
                    <button class="btn btn-success w-100" onclick="printOrderForm();">
                        <i class="bi bi-printer"></i> Print Order Form
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Print Template -->
<div id="printTemplate" style="display: none;">
    <!-- Print content will be generated here -->
</div>