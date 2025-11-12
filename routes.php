<div class="container-fluid">
    <div class="col-12 mb-3">
        <h3 class="fw-semibold">Manage Routes</h3>
    </div>

    <div class="row g-3">
        <!-- Left: Input Form -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Add / Edit Route</div>
                <div class="card-body p-3">

                    <div class="mb-3">
                        <label class="form-label mb-1">Route ID</label>
                        <input id="routeid" class="form-control form-control-sm" type="text" placeholder="000001" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label mb-1">Route Name</label>
                        <input id="routename" class="form-control form-control-sm" type="text" placeholder="Enter Route Name">
                    </div>

                    <div class="d-flex justify-content-start mt-2">
                        <button onclick="addRoute();" class="btn btn-primary btn-sm">Add Route</button>
                        <button onclick="clearRouteFields();" class="btn btn-secondary btn-sm ms-2">Clear</button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Right: Table -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Route List</div>
                <div class="card-body p-0" style="height: 650px; overflow:auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Route ID</th>
                                <th scope="col">Route Name</th>
                                <th scope="col">Status</th>
                                <th scope="col">Operations</th>
                            </tr>
                        </thead>
                        <tbody id="routetable">
                            <!-- Routes will load here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
