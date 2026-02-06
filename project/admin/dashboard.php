<?php 

@include './project/components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    //header('location:admin_login.php');
    $admin_id = 1;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- font awsome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!--custom css file link-->
    <link rel="stylesheet" href="/project/css/admin_style.css">
    <title>Dashboard</title>
</head>
<body>
<!-- header section starts-->
<?php @include '../Blogging/project/components/admin_header.php'; ?>


<!--header section end-->     
    


<!--custom script js file link -->
<script src="/project/js/admin_script.js"></script>
</body>
</html>