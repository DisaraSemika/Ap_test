<div class="container-fluid">
    <div class="row">
        <div class="col-12 mb-4">
            <h3>Manage Sales Representatives</h3>
        </div>

        <!-- Left side card (Input Form) -->
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card shadow-sm p-4">
                <h5 class="mb-3">Add / Edit Representative</h5>

                <div class="mb-3">
                    <label class="form-label">Rep ID</label>
                    <input id="repid" class="form-control" type="text" placeholder="000001" readonly>
                </div>

                <div class="row">
                    <div class="mb-3 col-6">
                        <label class="form-label">First Name</label>
                        <input id="repfname" class="form-control" type="text" placeholder="Enter First Name">
                    </div>

                    <div class="mb-3 col-6">
                        <label class="form-label">Last Name</label>
                        <input id="replname" class="form-control" type="text" placeholder="Enter Last Name">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile</label>
                    <input id="repmobile" class="form-control" type="text" placeholder="Enter Mobile Number">
                </div>

                <div class="mt-4">
                    <button onclick="addRep();" class="btn btn-primary w-100">Add Sales Rep</button>
                    <button onclick="clearRepFields();" class="btn btn-secondary w-100 mt-2">Clear</button>
                </div>
            </div>
        </div>

        <!-- Right side table -->
        <div class="col-lg-8 col-md-7">
            <div class="card shadow-sm p-3">
                <div class="table-responsive" style="max-height: 650px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Rep ID</th>
                                <th scope="col">First Name</th>
                                <th scope="col">Last Name</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Status</th>
                                <th scope="col">Operations</th>
                            </tr>
                        </thead>
                        <tbody id="reptable">
                            <!-- Rows will be added dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Update Sales Rep Modal -->
<div class="modal fade" id="updateRepModal" tabindex="-1" aria-labelledby="updateRepModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateRepModalLabel">Update Sales Representative</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label>Rep ID</label>
                        <input id="update_rep_id" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-6 mb-3">
                        <label>First Name</label>
                        <input id="update_rep_fname" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-6 mb-3">
                        <label>Last Name</label>
                        <input id="update_rep_lname" class="form-control" type="text" readonly>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Mobile</label>
                        <input id="update_rep_mobile" class="form-control" type="text" placeholder="Enter Mobile Number">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Status</label>
                        <select id="update_rep_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="updateRep();">Update</button>
            </div>
        </div>
    </div>
</div>