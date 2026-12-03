<div class="sidebar">
    <div class="logo_section">
        <img src="../assets/images/icons/admin_icon.png" alt="">
        <span>AdminPanel</span>
    </div>
    <div class="sidebar_nav">
        <a href="../admin/dashboard.php" class="nav-item active">
            <div class="nav-icon">
                <img src="../assets/images/icons/icon1.png" alt="">
            </div>
            <div class="nav-link">
                Dashboard
            </div>
        </a>
        <a href="../admin/leads.php" class="nav-item">
            <div class="nav-icon">
                <img src="../assets/images/icons/icon2.png" alt="">
            </div>
            <div class="nav-link">
                Leads
            </div>
        </a>
        <a href="../admin/rmlist.php" class="nav-item">
            <div class="nav-icon">
                <img src="../assets/images/icons/icon3.png" alt="">
            </div>
            <div class="nav-link">
                RM List
            </div>
        </a>
        <a href="#" class="nav-item">
            <div class="nav-icon">
                <img src="../assets/images/icons/icon4.png" alt="">
            </div>
            <div class="nav-link">
                Analytics
            </div>
        </a>
        <a href="../admin/reports.php" class="nav-item">
            <div class="nav-icon">
                <img src="../assets/images/icons/icon5.png" alt="">
            </div>
            <div class="nav-link">
                Reports
            </div>
        </a>

        <div class="nav-dropdown">
            <div class="nav-item settings-toggle" onclick="toggleSettings()">
                <div class="nav-icon">
                    <img src="../assets/images/icons/icon6.png" alt="">
                </div>

                <div class="nav-link">Settings</div>

                <span class="arrow" id="settingsArrow"><i class="fa-solid fa-angle-down"></i></span>
            </div>

            <div class="nav-submenu" id="settingsSubmenu">
                <a href="../admin/change-password.php" class="sub-item">
                    <img src="../assets/images/icons/pwd.png" alt="">Change Password
                </a>

                <a href="../admin/recycle-bin.php" class="sub-item">
                    <img src="../assets/images/icons/trash.png" alt="">Recycle Bin
                </a>
            </div>
        </div>

        <div class="nav_footer">
            <div class="nav_line"></div>
            <a href="#" class="nav-item">
                <div class="nav-icon">
                    <img src="../assets/images/icons/icon7.png" alt="">
                </div>
                <div class="nav-link">
                    Profile
                </div>
            </a>
            <a href="../admin/logout.php" class="nav-item">
                <div class="nav-icon">
                    <img src="../assets/images/icons/icon8.png" alt="">
                </div>
                <div class="nav-link">
                    Logout
                </div>
            </a>
        </div>
    </div>
</div>
<script>
    function toggleSettings() {
        document.getElementById("settingsSubmenu")
            .classList.toggle("active");

        document.getElementById("settingsArrow")
            .classList.toggle("rotate");
    }
</script>