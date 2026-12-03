<?php
session_start();

include_once('../config/database.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$sql = "select * from leads where is_deleted = 0 AND status='N' order by id ASC";
$result = $conn->query($sql);


// For Total Leads 

$sql_total = "select COUNT(*) as total FROM leads where is_deleted = 0";
$result_total = $conn->query($sql_total);
$total_leads = $result_total->fetch_assoc()['total'];


// For New Leads (total_new)

$sql_new = "select COUNT(*) AS total FROM leads where is_deleted = 0 AND status='N' AND DATE(created_at) = CURDATE()";
$result_new = $conn->query($sql_new);
$total_new = $result_new->fetch_assoc()['total'];

// Deleted Leads All

$sql_deleted = "select COUNT(*) AS total from leads where is_deleted = 1 AND status='D'";
$result_deleted = $conn->query($sql_deleted);
$total_deleted = $result_deleted->fetch_assoc()['total'];

// RM List Total Count

$sql_rm = "select COUNT(DISTINCT rm_name) AS total_rm from leads where is_deleted = 0 AND rm_name != '' AND rm_name IS NOT NULL";
$result_rm = $conn->query($sql_rm);
$total_rm = $result_rm->fetch_assoc()['total_rm'];

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leads | Admin Dashboard</title>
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
            <div class="dashboard_head d-flex align-items-center justify-content-between">
                <div class="">
                    <div class="title">
                        Lead Management
                    </div>
                    <div class="subtitle">Manage, Search, Reassign and audit all leads</div>
                </div>
                <a href="#" class="add_btn">
                    <i class="fa-solid fa-plus"></i>&nbsp;Add New Lead
                </a>
            </div>
            <div class="leads">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="leads_table">
                            <div class="table_leads">
                                <table id="myTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Lead Id</th>
                                            <th>RM Name</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact No.</th>
                                            <th>Lead Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        if ($result && $result->num_rows > 0) {
                                            $i = 1;
                                            while ($row = $result->fetch_assoc()) {

                                        ?>
                                                <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo $row['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($row['rm_name'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($row['name'] ?? '') ?></td>
                                                    <td><i class="fa-solid fa-envelope"></i>&nbsp;
                                                        <?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                                                    <td><i class="fa-solid fa-phone"></i>&nbsp;
                                                        <?php echo htmlspecialchars($row['contact_no'] ?? ''); ?></td>
                                                    <td><i class="fa-solid fa-calendar"></i>&nbsp;
                                                        <?php echo htmlspecialchars($row['lead_date'] ?? ''); ?></td>
                                                    <td>
                                                        <a href="#" class="delete_btn" data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal"><i
                                                                class="fa-solid fa-trash-can"></i></a>
                                                        &nbsp;
                                                        <a href="#" class="edit_btn" data-bs-toggle="modal" data-bs-target="#editModal"><i
                                                                class="fa-solid fa-pen-to-square"></i></a>
                                                    </td>
                                                </tr>

                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    No Lead Found
                                                </td>
                                            </tr>
                                        <?php

                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="leads_details">
                            <div class="header_section">
                                <div class="title">Progress</div>
                                <div class="subtitle">Tracking Our Growth and Achievements</div>
                            </div>
                            <div class="card card1">
                                <div class="card_details">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="card_item">
                                                <?php echo $total_leads; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="card_text">
                                                <h5 class="card-title">Total Leads</h5>
                                                <p class="card-text">Total leads generated across all campaigns.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card card2">
                                <div class="card_details">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="card_item">
                                                <?php echo $total_new; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="card_text">
                                                <h5 class="card-title">New Leads</h5>
                                                <p class="card-text">Recently received leads awaiting action.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card card3">
                                <div class="card_details">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="card_item">
                                                <?php echo $total_rm; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="card_text">
                                                <h5 class="card-title">Follow-Up Leads</h5>
                                                <p class="card-text">Leads requiring follow-ups or further action.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card card4">
                                <div class="card_details">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="card_item">
                                                <?php echo $total_deleted; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="card_text">
                                                <h5 class="card-title">Deleted Leads</h5>
                                                <p class="card-text">View and manage all deleted leads.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal Section Start -->

    <div class="edit_modal">
        <!-- Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <div class="icon">
                                <img src="../assets/images/edit.png" alt="">
                            </div>
                            <div class="line"></div>
                            <div class="title">
                                <h4>Edit Lead</h4>
                                <p>Update Lead information</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <div class="mb-2">
                                <div class="row">
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-users"></i>&nbsp;RM Name<span>*</span></label>
                                        <input type="text" class="form-control" placeholder="RM Name">
                                        <div class="icon">
                                            <i class="fa-solid fa-users"></i>
                                        </div>
                                    </div>
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-user"></i>&nbsp;Name<span>*</span></label>
                                        <input type="text" class="form-control" placeholder="Name">
                                        <div class="icon">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="row">
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-envelope"></i>&nbsp;Email<span>*</span></label>
                                        <input type="text" class="form-control" placeholder="Email Address">
                                        <div class="icon">
                                            <i class="fa-solid fa-envelope"></i>
                                        </div>
                                    </div>
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-phone-volume"></i>&nbsp;Contact No.<span>*</span></label>
                                        <input type="text" class="form-control" placeholder="Contact No.">
                                        <div class="icon">
                                            <i class="fa-solid fa-phone-volume"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="row">
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-solid fa-calendar"></i> Date</label>
                                        <input type="text" class="form-control" placeholder="Date">
                                        <div class="icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </div>
                                    </div>
                                    <div class="col input-text">
                                        <label for="exampleInputPassword1" class="form-label"><i class="fa-brands fa-microblog"></i> Status</label>
                                        <input type="text" class="form-control" placeholder="Status">
                                        <div class="icon">
                                            <i class="fa-brands fa-microblog"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-4 mb-2">
                                <button type="button" class="cancel_btn" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="submit_btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit Modal Section End -->

    <!-- Deleted Modal Section Start -->

    <div class="delete_modal">
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="#" method="post">
                        <div class="modal-body">
                            <div class="top">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <img src="../assets/images/delete.png" alt="" class="delete_img">
                            <h4>Delete This Lead?</h4>
                            <p>Do you really want to delete this lead? this process cannot be undone.</p>

                            <div class="buttons">
                                <button type="button" class="cancel_btn">Cancel</button>
                                <button type="submit" class="delete_btn">Delete</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Deleted Modal Section End -->


    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous">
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
                pageLength: 15,
                lengthMenu: [15, 30, 60, 100, 200],
                searching: true,
                paging: true,
                ordering: true,
                info: true
            });
        });
    </script>

</body>

</html>