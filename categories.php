<div class="container-fluid">
    <div class="col-12 mb-3">
        <h3 class="fw-semibold">Manage Categories & Sub Categories</h3>
    </div>

    <div class="row g-3">
        <!-- Left Side: Categories -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Categories</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label mb-1">Category ID</label>
                            <input id="categoryid" class="form-control form-control-sm" type="text" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-1">Category Name</label>
                            <input id="categoryname" class="form-control form-control-sm" type="text" placeholder="Enter Category Name">
                        </div>
                        <div class="col-12 mt-3">
                            <button class="btn btn-primary btn-sm" onclick="addCategory();">Add Category</button>
                            <button class="btn btn-secondary btn-sm ms-2" onclick="clearCategoryFields();">Clear</button>
                        </div>
                    </div>

                    <div class="mt-4" style="height: 500px; overflow: auto;">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Category ID</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="categorytable">
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Sub Categories -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Sub Categories</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label mb-1">Sub Category ID</label>
                            <input id="subcategoryid" class="form-control form-control-sm" type="text" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-1">Select Category</label>
                            <select id="subcat_category" class="form-select form-select-sm">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1">Sub Category Name</label>
                            <input id="subcategoryname" class="form-control form-control-sm" type="text" placeholder="Enter Sub Category Name">
                        </div>
                        <div class="col-12 mt-3">
                            <button class="btn btn-success btn-sm" onclick="addSubCategory();">Add Sub Category</button>
                            <button class="btn btn-secondary btn-sm ms-2" onclick="clearSubCategoryFields();">Clear</button>
                        </div>
                    </div>

                    <div class="mt-4" style="height: 500px; overflow: auto;">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Sub Cat ID</th>
                                    <th>Sub Category Name</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="subcategorytable">
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>