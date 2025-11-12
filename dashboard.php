<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$u = $_SESSION["u"];

require "connection.php";

if (isset($_SESSION["u"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Ananda Printers - Dashboard</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="bootstrap.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="icon" type="image/png" href="img/icon.png">
        <style>
            html,
            body {
                height: 100%;
            }

            .container-fluid {
                min-height: 100%;
            }
        </style>
    </head>

    <body onload="updateTime();" style="height: 100%;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-2" style="background-color: #d7e8fc;">
                    <?php
                    require "nav.php";
                    ?>
                </div>
                <div class="col-10">
                    <div class="row">
                        <div class="text-start col-4 p-3">
                            <span id="current-time"></span>
                        </div>
                        <div class="col-2 offset-6">
                            <div class="row justify-content-end align-items-center">
                                <div class="col-auto">
                                    <span><?php echo $u["username"]; ?></span>
                                    <br>
                                    <span><?php echo $u["utype_name"]; ?></span>
                                </div>
                                <div class="col-auto">
                                    <div class="row rounded-circle userpfp"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DASHBOARD SECTIONS -->

                    <!-- 📊 OVERVIEW -->
                    <div id="1" class="row p-3 d-flex" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "overview.php"; ?>
                    </div>

                    <!-- 🧱 INVENTORY -->
                    <div id="2" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "items.php"; ?>
                    </div>
                    <div id="3" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "categories.php"; ?>
                    </div>
                    <div id="4" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "suppliers.php"; ?>
                    </div>
                    <div id="5" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "grn.php"; ?>
                    </div>

                    <!-- 🧾 SALES & ORDERS -->
                    <div id="6" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "orderform.php"; ?>
                    </div>

                    <!-- 💳 INVOICE -->
                    <div id="7" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "invoice.php"; ?>
                    </div>
                    <div id="8" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "invoice_list.php"; ?>
                    </div>

                    <!-- 💰 PAYMENTS -->
                    <div id="9" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "payment.php"; ?>
                    </div>
                    <div id="10" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "cheque_management.php"; ?>
                    </div>

                    <!-- 🔄 RETURNS -->
                    <div id="12" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "returns.php"; ?>
                    </div>

                    <!-- 👥 CUSTOMERS & ROUTES -->
                    <div id="13" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "customers.php"; ?>
                    </div>
                    <div id="14" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "salesrep.php"; ?>
                    </div>
                    <div id="15" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "routes.php"; ?>
                    </div>
                    <div id="16" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "sales_targets.php"; ?>
                    </div>

                    <!-- 📊 REPORTS -->
                    <div id="17" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "allreports.php"; ?>
                    </div>

                    <!-- ⚙️ SETTINGS -->
                    <div id="18" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "commission_settings.php"; ?>
                    </div>
                    <div id="19" class="row p-3 d-none" style="background-color:#d7e8fc;min-height:100%;">
                        <?php require "users.php"; ?>
                    </div>

                </div>
            </div>
        </div>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="chart/chart.js"></script>
        <script src="script.js"></script>
        <script src="bootstrap.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", async () => {
                await loadVatPercentage();
                document.getElementById("vat_label").textContent = "Current VAT: " + CURRENT_VAT_PERCENT + "%";
                if (document.getElementById("of_id")) loadNextOrderId();
            });
        </script>
    </body>

    </html>

<?php
} else {
?>
    <script>
        window.location = "index.php";
    </script>
<?php
}
