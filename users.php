<div class="container-fluid mt-3">
    <div class="row">
        <!-- Left Card: User Form -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Manage Users</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label>User ID</label>
                        <input id="userid" class="form-control" type="text" placeholder="000001" readonly>
                    </div>

                    <div class="mb-3">
                        <label>User Type</label>
                        <select id="usertype" class="form-control">
                            <option value="">Select User Type</option>
                            <?php
                            $r2 = Database::search("SELECT * FROM `user_type`");
                            $n2 = $r2->num_rows;
                            for ($x = 0; $x < $n2; $x++) {
                                $d2 = $r2->fetch_assoc();
                            ?>
                                <option value="<?php echo $d2['utype_id']; ?>"><?php echo $d2['utype_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>First Name</label>
                        <input id="firstname" class="form-control" type="text" placeholder="Enter First Name">
                    </div>

                    <div class="mb-3">
                        <label>Last Name</label>
                        <input id="lastname" class="form-control" type="text" placeholder="Enter Last Name">
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input id="username" class="form-control" type="text" placeholder="Enter Username">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input id="password" class="form-control" type="password" placeholder="Enter Password">
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input id="confirmpassword" class="form-control" type="password" placeholder="Confirm Password">
                    </div>

                    <div class="mt-4 mb-4 text-end">
                        <button onclick="addUser();" class="btn btn-primary">Add User</button>
                        <button onclick="clearUserFields();" class="btn btn-secondary ms-2">Clear</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Card: User Table -->
        <div class="col-lg-8 mt-3 mt-lg-0">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">User List</h5>
                </div>
                <div class="card-body" style="height: 650px; overflow: auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>User ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Username</th>
                                <th>User Type</th>
                                <th>Status</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody id="usertable">
                            <!-- Dynamic Rows Loaded Here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
