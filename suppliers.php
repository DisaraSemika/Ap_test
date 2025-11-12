<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="fw-semibold">Manage Suppliers</h3>
        </div>
    </div>

    <!-- Side-by-side Layout -->
    <div class="row">
        <!-- Add Supplier Form (Left) -->
        <div class="col-lg-4 col-md-5 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New Supplier</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Supplier ID</label>
                            <input id="supplier_id" class="form-control" type="text" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Supplier Name <span class="text-danger">*</span></label>
                            <input id="supplier_name" class="form-control" type="text" placeholder="Enter Supplier Name">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Contact Person</label>
                            <input id="contact_person" class="form-control" type="text" placeholder="Enter Contact Person">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input id="supplier_phone" class="form-control" type="text" placeholder="Enter Phone Number">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea id="supplier_address" class="form-control" rows="2" placeholder="Enter Address"></textarea>
                        </div>
                        <div class="col-md-12 d-flex justify-content-start">
                            <button class="btn btn-primary" onclick="addSupplier();">
                                <i class="bi bi-plus-circle"></i> Add Supplier
                            </button>
                            <button class="btn btn-secondary ms-2" onclick="clearSupplierForm();">
                                <i class="bi bi-x-circle"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suppliers List (Right) -->
        <div class="col-lg-8 col-md-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Suppliers List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>#</th>
                                    <th>Supplier ID</th>
                                    <th>Supplier Name</th>
                                    <th>Contact Person</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                    <th>Operations</th>
                                </tr>
                            </thead>
                            <tbody id="suppliers_tbody">
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div class="modal fade" id="editSupplierModal" tabindex="-1" aria-labelledby="editSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSupplierModalLabel">Edit Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_supplier_id">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Supplier Name <span class="text-danger">*</span></label>
                        <input id="edit_supplier_name" class="form-control" type="text" placeholder="Enter Supplier Name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Person</label>
                        <input id="edit_contact_person" class="form-control" type="text" placeholder="Enter Contact Person">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                        <input id="edit_supplier_phone" class="form-control" type="text" placeholder="Enter Phone Number">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select id="edit_supplier_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea id="edit_supplier_address" class="form-control" rows="3" placeholder="Enter Address"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="updateSupplier();">
                    <i class="bi bi-save"></i> Update Supplier
                </button>
            </div>
        </div>
    </div>
</div>