<?php

session_start();

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LOGIN PAGE</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="stylesheet" href="../assets/css/font-family.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
        integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
</head>

<body>
    <div class="login_bg">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="login_img">
                        <div class="login_details">
                            <div class="d1">
                                <div class="line"></div>
                                <span>REAL ESTATE LEAD MANAGEMENT</span>
                            </div>
                            <div class="d2">Manage Your Leads.</div>
                            <div class="d3">Grow Your Business.</div>
                            <div class="d4">Track Registrations, Manage Enquiries, and follow-ups </div>
                            <div class="d5">- All Under One Place</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="login_form">
                        <div class="main_form">
                            <div class="logo">
                                <img src="../assets/images/logo.webp" alt="logo" class="img-fluid">
                                <h5>INVEST ADVISE</h5>
                                <div class="realty">
                                    <div class="line1"></div>
                                    REALTY EXPO
                                    <div class="line2"></div>
                                </div>
                            </div>
                            <div class="title">
                                <h3>Welcome Back</h3>
                                <p>Sign in to continue to Admin Panel.</p>

                            </div>
                            <?php
                            if (isset($_SESSION['error'])) {
                                echo '<div class="alert alert-danger" role="alert">';
                                echo htmlspecialchars($_SESSION['error']);
                                echo '</div>';
                                unset($_SESSION['error']);
                            }
                            ?>
                            <form method="POST" action="login-process.php">
                                <div class="mb-4 input-type">
                                    <input type="email" class="form-control" name="email"
                                        placeholder="Email & Username">
                                    <img src="../assets/images/i1.png">
                                </div>
                                <div class="mb-3 input-type">
                                    <input type="password" class="form-control" name="password" placeholder="Password">
                                    <img src="../assets/images/i2.png">
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">Remember Me</label>
                                    </div>
                                    <a href="#" class="btn btn-link">Forgot Password?</a>
                                </div>

                                <button type="submit" class="login_btn" name="LoginBtn">
                                    <span>Login</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>

                            <div class="copyright">
                                <div class="line"></div>
                                <span>© 2026 Invest Advise Realty</span>
                                <div class="line"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>