<header class="header">
    <a href="../admin/dashboard.php" class="logo">Admin<span>Panel</span></a>


    <div class="profile">
        <?php
        $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ? ");
        $select_profile->execute([$admin_id]);
        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        ?>
        <p><?php $fetch_profile['name']; ?></p>
        <a href="update_profile.php" class="btn">update profile</a>
    </div>

    <nav class="navbar">
        <a href="../admin/dashboard.php"><i class="fas fa-home">home</i></a>
        <a href="../admin/add_posts.php"><i class="fas fa-pen"><span>add post</span></i></a>
        <a href="../admin/view_posts.php"><i class="fas fa-eye"><span>view posts</span></i></a>
        <a href="../admin/admin_accounts.php"><i class="fas fa-user"><span>accounts</span></i></a>
        <a href="../components/admin_logout.php" onclick="return confirm('logout from the website?');"><i class="fas fa-right-from-backet" style="color:var(--red)"><span>logout</span></i></a>
    </nav>

    <div class="flex-btn">
        <a href="../admin/admin_login.php" class="option-btn">login</a>
        <a href="../admin/register_admin.php">register</a>
    </div>

</header>