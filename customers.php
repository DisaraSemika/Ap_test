<div class="container-fluid mt-3">
    <div class="row">
        <!-- Left Card: Customer Form -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Manage Customers</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-6">
                            <label>Route</label>
                            <select id="route" class="form-control">
                                <option value="">Select Route</option>
                                <?php
                                $r1 = Database::search("SELECT * FROM `route` WHERE `status`='1'");
                                $n1 = $r1->num_rows;
                                for ($x = 0; $x < $n1; $x++) {
                                    $d1 = $r1->fetch_assoc();
                                ?>
                                    <option value="<?php echo $d1['route_id']; ?>">
                                        <?php echo $d1['route_name']; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3 col-6">
                            <label>Customer ID</label>
                            <input id="cusid" class="form-control" type="text" placeholder="000001" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Customer Name</label>
                        <input id="cusname" class="form-control" type="text" placeholder="Enter Customer Name">
                    </div>

                    <div class="mb-3">
                        <label>Address Line 1</label>
                        <input id="addressline1" class="form-control" type="text" placeholder="Enter Address Line 1">
                    </div>

                    <div class="mb-3">
                        <label>Address Line 2</label>
                        <input id="addressline2" class="form-control" type="text" placeholder="Enter Address Line 2">
                    </div>

                    <div class="mb-3">
                        <label>Customer Phone</label>
                        <input id="cusphone" class="form-control" type="text" placeholder="Enter Phone Number">
                    </div>

                    <div class="mt-4 text-end">
                        <button onclick="addCustomer();" class="btn btn-primary">Add Customer</button>
                        <button onclick="clearCustomerFields();" class="btn btn-secondary ms-2">Clear</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Card: Customer Table -->
        <div class="col-lg-8 mt-3 mt-lg-0">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Customer List</h5>
                </div>
                <div class="card-body" style="height: 650px; overflow: auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Customer ID</th>
                                <th>Customer Name</th>
                                <th>Address Line 1</th>
                                <th>Address Line 2</th>
                                <th>Phone</th>
                                <th>Route</th>
                                <th>Status</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody id="customertable">
                            <!-- Dynamic Rows Load Here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Customer Modal -->
<div class="modal fade" id="updateCustomerModal" tabindex="-1" aria-labelledby="updateCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateCustomerModalLabel">Update Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label>Customer ID</label>
                        <input id="update_cus_id" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-6 mb-3">
                        <label>Customer Name</label>
                        <input id="update_cus_name" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Address Line 1</label>
                        <input id="update_address_line1" class="form-control" type="text" placeholder="Enter Address Line 1">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Address Line 2</label>
                        <input id="update_address_line2" class="form-control" type="text" placeholder="Enter Address Line 2">
                    </div>
                    <div class="col-6 mb-3">
                        <label>Customer Phone</label>
                        <input id="update_cus_phone" class="form-control" type="text" placeholder="Enter Phone Number">
                    </div>
                    <div class="col-6 mb-3">
                        <label>Route</label>
                        <select id="update_route" class="form-control">
                            <option value="">Select Route</option>
                            <?php
                            $r2 = Database::search("SELECT * FROM `route` WHERE `status`='1'");
                            $n2 = $r2->num_rows;
                            for ($y = 0; $y < $n2; $y++) {
                                $d2 = $r2->fetch_assoc();
                            ?>
                                <option value="<?php echo $d2['route_id']; ?>"><?php echo $d2['route_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Status</label>
                        <select id="update_cus_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="updateCustomer();">Update Customer</button>
            </div>
        </div>
    </div>
</div>