<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Boxicons CSS -->
    <link flex href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #eef5fe;
        }

        /* Pre css */
        .flex {
            display: flex;
            align-items: center;
        }

        .nav_image {
            display: flex;
            min-width: 55px;
            justify-content: center;
        }

        .nav_image img {
            height: 35px;
            width: 35px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 270px;
            background: #fff;
            padding: 15px 10px;
            box-shadow: 0 0 2px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
        }

        .sidebar.close {
            width: calc(55px + 20px);
        }

        .logo_items {
            gap: 8px;
            margin-left: auto;
            margin-right: auto;
        }

        .logo_name {
            font-size: 22px;
            color: #333;
            font-weight: 500px;
            transition: all 0.3s ease;
        }

        .sidebar.close .logo_name,
        .sidebar.close #lock-icon,
        .sidebar.close #sidebar-close {
            opacity: 0;
            pointer-events: none;
        }

        #lock-icon,
        #sidebar-close {
            padding: 10px;
            color: #4070f4;
            font-size: 25px;
            cursor: pointer;
            margin-left: -4px;
            transition: all 0.3s ease;
        }

        #sidebar-close {
            display: none;
            color: #333;
        }

        .menu_container {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            margin-top: 40px;
            overflow-y: auto;
            height: calc(100% - 82px);
        }

        .menu_container::-webkit-scrollbar {
            display: none;
        }

        .menu_title {
            position: relative;
            height: 50px;
            width: 55px;
        }

        .menu_title .title {
            margin-left: 15px;
            transition: all 0.3s ease;
        }

        .sidebar.close .title {
            opacity: 0;
        }

        .menu_title .line {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            height: 3px;
            width: 20px;
            border-radius: 25px;
            background: #aaa;
            transition: all 0.3s ease;
        }

        .menu_title .line {
            opacity: 0;
        }

        .sidebar.close .line {
            opacity: 1;
        }

        .item {
            list-style: none;
        }

        .link {
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            color: #707070;
        }

        .link:hover {
            color: #fff;
            background-color: #4070f4;
        }

        .link span {
            white-space: nowrap;
        }

        .link i {
            height: 50px;
            min-width: 55px;
            display: flex;
            font-size: 22px;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .sidebar_profile {
            padding-top: 15px;
            margin-top: 15px;
            gap: 15px;
            border-top: 2px solid rgba(0, 0, 0, 0.1);
        }

        .sidebar_profile .name {
            font-size: 18px;
            color: #333;
        }

        .sidebar_profile .email {
            font-size: 15px;
            color: #333;
        }

        /* Navbar */
        .navbar {
            max-width: 500px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 60%;
            transform: translateX(-50%);
            background: #fff;
            padding: 10px 20px;
            border-radius: 0 0 8px 8px;
            justify-content: space-between;
        }

        .actbtn {
            color: #fff;
            background-color: #4070f4;
        }

        #sidebar-open {
            font-size: 30px;
            color: #333;
            cursor: pointer;
            margin-right: 20px;
            display: none;
        }

        .search_box {
            height: 46px;
            max-width: 500px;
            width: 100%;
            border: 1px solid #aaa;
            outline: none;
            border-radius: 8px;
            padding: 0 15px;
            font-size: 18px;
            color: #333;
        }

        .navbar img {
            height: 40px;
            width: 40px;
            margin-left: 20px;
        }

        /* Responsive */
        @media screen and (max-width: 1100px) {
            .navbar {
                left: 65%;
            }
        }

        @media screen and (max-width: 800px) {
            .sidebar {
                left: 0;
                z-index: 1000;
            }

            .sidebar.close {
                left: -100%;
            }

            #sidebar-close {
                display: block;
            }

            #lock-icon {
                display: none;
            }

            .navbar {
                left: 0;
                max-width: 100%;
                transform: translateX(0%);
            }

            #sidebar-open {
                display: block;
            }
        }
    </style>
</head>

<body>
    <nav class="sidebar locked" style="width: 16.66%;">
        <div class="logo_items flex">
            <span>
                <img src="img/logo.png" alt="logo_img" height="80px" width="219px" />
            </span>
            <!-- <span class="nav_image">
                <img src="img/logo.jpg" alt="logo_img" />
            </span>
            <span class="logo_name">PERERA OIL MILLS</span> -->
        </div>

        <div class="menu_container">
            <div class="menu_items">
                <ul class="menu_item">
                    <div class="menu_title flex">
                        <span class="title">Dashboard</span>
                        <span class="line"></span>
                    </div>
                    <li onclick="overview();" class="item">
                        <a href="#" id="11" class="link flex">
                            <i class="bx bx-home-alt"></i>
                            <span>Overview</span>
                        </a>
                    </li>
                    <?php if ($u['navuser'] == 'true') { ?>
                        <li onclick="users();" class="item">
                            <a href="#" id="22" class="link flex">
                                <i class="bx bx-user-circle"></i>
                                <span>Users</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="users();" class="item d-none">
                            <a href="#" id="22" class="link flex">
                                <i class="bx bx-user-circle"></i>
                                <span>Users</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>

                <ul class="menu_item">
                    <div class="menu_title flex">
                        <span class="title">Entities</span>
                        <span class="line"></span>
                    </div>
                    <?php if ($u['navcus'] == 'true') { ?>
                        <li onclick="customers();" class="item">
                            <a href="#" id="33" class="link flex">
                                <i class="bx bxs-shopping-bags"></i>
                                <span>Customer</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="customers();" class="item d-none">
                            <a href="#" id="33" class="link flex">
                                <i class="bx bxs-shopping-bags"></i>
                                <span>Customer</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navsup'] == 'true') { ?>
                        <li onclick="suppliers();" class="item">
                            <a href="#" id="44" class="link flex">
                                <i class="bx bx-bus"></i>
                                <span>Supplier</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="suppliers();" class="item d-none">
                            <a href="#" id="44" class="link flex">
                                <i class="bx bx-bus"></i>
                                <span>Supplier</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navitm'] == 'true') { ?>
                        <li onclick="items();" class="item">
                            <a href="#" id="1111" class="link flex">
                                <i class="bx bx-package"></i>
                                <span>Items</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="items();" class="item d-none">
                            <a href="#" id="1111" class="link flex">
                                <i class="bx bx-package"></i>
                                <span>Items</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navsr'] == 'true') { ?>
                        <li onclick="salesrep();" class="item">
                            <a href="#" id="55" class="link flex">
                                <i class="bx bx-cycling"></i>
                                <span>Sales Rep</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="salesrep();" class="item d-none">
                            <a href="#" id="55" class="link flex">
                                <i class="bx bx-cycling"></i>
                                <span>Sales Rep</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>

                <ul class="menu_item">
                    <div class="menu_title flex">
                        <span class="title">Operations</span>
                        <span class="line"></span>
                    </div>
                    <?php if ($u['navinv'] == 'true') { ?>
                        <li onclick="invoices();" class="item d-none">
                            <a href="#" id="66" class="link flex">
                                <i class="bx bx-file"></i>
                                <span>Invoice</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="invoices();" class="item d-none">
                            <a href="#" id="66" class="link flex">
                                <i class="bx bx-file"></i>
                                <span>Invoice</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navgrn'] == 'true') { ?>
                        <li onclick="grn();" class="item">
                            <a href="#" id="77" class="link flex">
                                <i class="bx bx-store"></i>
                                <span>GRN</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="grn();" class="item d-none">
                            <a href="#" id="77" class="link flex">
                                <i class="bx bx-store"></i>
                                <span>GRN</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navchq'] == 'true') { ?>
                        <li onclick="orderform();" class="item">
                            <a href="#" id="88" class="link flex">
                                <i class="bx bx-money-withdraw"></i>
                                <span>Order Form</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="orderform();" class="item d-none">
                            <a href="#" id="88" class="link flex">
                                <i class="bx bx-money-withdraw"></i>
                                <span>Order Form</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>

                <ul class="menu_item">
                    <div class="menu_title flex">
                        <span class="title">System</span>
                        <span class="line"></span>
                    </div>
                    <?php if ($u['navroute'] == 'true') { ?>
                        <li onclick="routes();" class="item">
                            <a href="#" id="99" class="link flex">
                                <i class="bx bx-trip"></i>
                                <span>Routes</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="routes();" class="item d-none">
                            <a href="#" id="99" class="link flex">
                                <i class="bx bx-trip"></i>
                                <span>Routes</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if ($u['navar'] == 'true') { ?>
                        <li onclick="allreports();" class="item">
                            <a href="#" id="1010" class="link flex">
                                <i class="bx bx-printer"></i>
                                <span>All Reports</span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li onclick="allreports();" class="item d-none">
                            <a href="#" id="1010" class="link flex">
                                <i class="bx bx-printer"></i>
                                <span>All Reports</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>


    <script>
        // Selecting the sidebar and buttons
        const sidebar = document.querySelector(".sidebar");
        const sidebarOpenBtn = document.querySelector("#sidebar-open");
        const sidebarCloseBtn = document.querySelector("#sidebar-close");
        const sidebarLockBtn = document.querySelector("#lock-icon");

        // Function to toggle the lock state of the sidebar
        const toggleLock = () => {
            sidebar.classList.toggle("locked");
            // If the sidebar is not locked
            if (!sidebar.classList.contains("locked")) {
                sidebar.classList.add("hoverable");
                sidebarLockBtn.classList.replace("bx-lock-alt", "bx-lock-open-alt");
            } else {
                sidebar.classList.remove("hoverable");
                sidebarLockBtn.classList.replace("bx-lock-open-alt", "bx-lock-alt");
            }
        };

        // Function to hide the sidebar when the mouse leaves
        const hideSidebar = () => {
            if (sidebar.classList.contains("hoverable")) {
                sidebar.classList.add("close");
            }
        };

        // Function to show the sidebar when the mouse enter
        const showSidebar = () => {
            if (sidebar.classList.contains("hoverable")) {
                sidebar.classList.remove("close");
            }
        };

        // Function to show and hide the sidebar
        const toggleSidebar = () => {
            sidebar.classList.toggle("close");
        };

        // If the window width is less than 800px, close the sidebar and remove hoverability and lock
        if (window.innerWidth < 800) {
            sidebar.classList.add("close");
            sidebar.classList.remove("locked");
            sidebar.classList.remove("hoverable");
        }

        // Adding event listeners to buttons and sidebar for the corresponding actions
        sidebarLockBtn.addEventListener("click", toggleLock);
        sidebar.addEventListener("mouseleave", hideSidebar);
        sidebar.addEventListener("mouseenter", showSidebar);
        sidebarOpenBtn.addEventListener("click", toggleSidebar);
        sidebarCloseBtn.addEventListener("click", toggleSidebar);
    </script>
</body>

</html>