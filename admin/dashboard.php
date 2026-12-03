<?php

session_start();
include_once('../config/database.php');
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Dashboard Total Leads Section Start

$totalLeadsQuery = "SELECT COUNT(*) AS total_leads FROM leads where is_deleted = 0";
$totalLeadsResult = mysqli_query($conn, $totalLeadsQuery);






// Dashboard Total Leads Section End 

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
        integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
</head>

<body>
    <?php
    include('../includes/topbar.php');
    include('../includes/sidebar.php');
    ?>

    <div class="main_section">
        <div class="dashboard">
            <div class="dashboard_head">
                <div class="title">
                    <div id="greeting"></div> <span><?php echo htmlspecialchars($_SESSION['admin_name']); ?>👋</span>
                </div>
                <div class="subtitle">Here's what's happening today.</div>
            </div>
            <div class="leads_card">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="icon icon1">
                                        <img src="../assets/images/icons/d1.png" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="card-body">
                                        <p class="card-text">Total Leads</p>
                                        <h4 class="card-title">20</h4>
                                        <p class="card-text1"><i class="fa-solid fa-caret-up"></i> +12.5%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="icon">
                                        <img src="../assets/images/icons/d2.png" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="card-body">
                                        <p class="card-text">New Leads</p>
                                        <h4 class="card-title">122</h4>
                                        <p class="card-text1"><i class="fa-solid fa-caret-up"></i> +8.2%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="icon icon1">
                                        <img src="../assets/images/icons/d3.png" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="card-body">
                                        <p class="card-text">Follow Ups</p>
                                        <h4 class="card-title">112</h4>
                                        <p class="card-text1"><i class="fa-solid fa-caret-up"></i> +4.6%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="icon icon2">
                                        <img src="../assets/images/icons/d4.png" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="card-body">
                                        <p class="card-text">Converted</p>
                                        <h4 class="card-title">342</h4>
                                        <p class="card-text1"><i class="fa-solid fa-caret-up"></i> +18.4%</p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="leads_recent">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="all_leads">
                            <div class="lead_header justify-content-between">
                                <div class="lead_head">
                                    <div class="icon">
                                        <img src="../assets/images/icons/lead_head3.png" alt="">
                                    </div>
                                    <span>Recent Leads</span>
                                </div>
                                <a href="#">View All <i class="fa-solid fa-angles-right"></i></a>
                            </div>
                            <div class="table_leads">
                                <table id="myTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>RM Name</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact No.</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Rahul</td>
                                            <td>Rahul</td>
                                            <td>rahul@gmail.com</td>
                                            <td>9876543210</td>
                                            <td>24 Nov 2026</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="rate">
                            <div class="lead_header">
                                <div class="icon">
                                    <img src="../assets/images/icons/lead_head2.png" alt="">
                                </div>
                                <span>Conversion Rate</span>
                            </div>
                            <div class="rate_circle">

                            </div>
                        </div>
                        <div class="actions">
                            <div class="lead_header">
                                <div class="icon">
                                    <img src="../assets/images/icons/lead_head4.png" alt="">
                                </div>
                                <span>Quick Actions</span>
                            </div>
                            <div class="button_actions">
                                <button class="add_btn">
                                    <div class="">
                                        <i class="fa-solid fa-plus"></i>
                                        &nbsp; <span>Add Lead</span>
                                    </div>
                                    <i class="fa-solid fa-angle-right"></i>
                                </button>
                                <button class="excel_btn">
                                    <div class="">
                                        <i class="fa-solid fa-download"></i>
                                        &nbsp; <span>Download Excel</span>
                                    </div>
                                    <i class="fa-solid fa-angle-right"></i>
                                </button>
                                <button class="report_btn">
                                    <div class="">
                                        <i class="fa-regular fa-file-lines"></i>
                                        &nbsp; <span>Generate Report</span>
                                    </div>
                                    <i class="fa-solid fa-angle-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/v/dt/dt-3.1.4/datatables.min.js"></script>

    <script>
        function updateGreeting() {
            const hour = new Date().getHours();
            let greeting;

            if (hour >= 5 && hour < 12) {
                greeting = "Good Morning,";
            } else if (hour >= 12 && hour < 17) {
                greeting = "Good Afternoon,";
            } else if (hour >= 17 && hour < 21) {
                greeting = "Good Evening,";
            } else {
                greeting = "Good Night,";
            }

            const greetingElement = document.getElementById("greeting");

            if (greetingElement) {
                greetingElement.textContent = greeting;
            }
        }

        updateGreeting();
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100, 200],
                searching: true,
                paging: true,
                ordering: true,
                info: true
            });
        });
    </script>

</body>

</html>