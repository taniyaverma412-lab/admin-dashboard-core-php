<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RM Lists | Admin Dashboard</title>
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
            <div class="pwd_header">
                <div class="">
                    <div class="head"><i class="fa-solid fa-user-shield"></i> &nbsp;Account Security</div>
                    <div class="title">
                        Change Password
                    </div>
                    <div class="subtitle">Update your Account Password Securely.</div>
                </div>
                <div class="rm_img">
                    <img src="../assets/images/change_pwd.png" alt="">
                </div>
                <div class="details">
                    <h6>Keep Your Account Safe</h6>
                    Use a Strong unique password to protect your account from unauthorized access.
                </div>
            </div>
            <div class="change_pwd">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="pwd_form">
                            <div class="header">
                                <div class="icon">
                                    <img src="../assets/images/icons/lock.png" alt="">
                                </div>
                                <div class="">
                                    <div class="title">Update Password</div>
                                    <div class="subtitle">Enter Your current password and choose a new, secure password.
                                    </div>
                                </div>
                            </div>
                            <form action="#" method="post">
                                <div class="mb-4 input_box">
                                    <label for="exampleInputPassword1" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" placeholder="Current Password">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div class="mb-4 input_box">
                                    <label for="exampleInputPassword1" class="form-label">New Password</label>
                                    <input type="password" class="form-control" placeholder="New Password">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div class="mb-4 input_box">
                                    <label for="exampleInputPassword1" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" placeholder="Confirm New password">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <button type="submit" class="submit_btn">Update Password&nbsp; <i
                                        class="fa-solid fa-arrow-right-long"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="pwd_requirement">
                            <div class="title">Password Requirements</div>
                            <div class="subtitle">Your new Password must meet the following criteria.</div>

                            <div class="points">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i>&nbsp; At Least 8 Characters long</li>
                                    <li><i class="fa-solid fa-circle-check"></i>&nbsp; One Uppercase Letter (A-Z)</li>
                                    <li><i class="fa-solid fa-circle-check"></i>&nbsp; One Lowercase Letter (A-Z)</li>
                                    <li><i class="fa-solid fa-circle-check"></i>&nbsp; One Number (0-9)</li>
                                    <li><i class="fa-solid fa-circle-check"></i>&nbsp; One Special Character (e.g. !,@,
                                        #, $, %)</li>
                                </ul>
                            </div>
                            <div class="security">
                                <div class="icon">
                                    <i class="fa-solid fa-info"></i>
                                </div>
                                <div class="content">
                                    For Your Security, Choose a Strong, unique password that you don't use on other
                                    websites.
                                </div>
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
            pageLength: 14,
            lengthMenu: [12, 30, 60, 100, 200],
            searching: true,
            paging: true,
            ordering: true,
            info: true
        });
    });
    </script>

</body>

</html>