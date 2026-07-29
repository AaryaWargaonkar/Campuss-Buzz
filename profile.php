<?php
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location:login.php");
    exit();
}

$user_id = $_SESSION['id'];

/* User Details */
$sql = $conn->prepare(
    "SELECT * FROM user WHERE id=?"
);
$sql->bind_param("i",$user_id);
$sql->execute();
$user = $sql->get_result()->fetch_assoc();

/* Total Posts */
$sql = $conn->prepare(
    "SELECT COUNT(*) as total_posts
     FROM campus_posts1
     WHERE user_id=?"
);
$sql->bind_param("i",$user_id);
$sql->execute();
$postCount = $sql->get_result()->fetch_assoc()['total_posts'];

/* User Posts */
$posts = $conn->prepare(
    "SELECT *
     FROM campus_posts1
     WHERE user_id=?
     ORDER BY created_at DESC"
);
$posts->bind_param("i",$user_id);
$posts->execute();
$result = $posts->get_result();
?>

<!doctype html>
<html lang="en">

<head>
    <title>My Profile</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        .post-img{
            height:220px;
            object-fit:cover;
        }

        .profile-header{
            background: linear-gradient(135deg,#0d6efd,#0dcaf0);
            color:white;
        }
    </style>
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            📢 Campus Buzz
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                <a class="nav-link text-light">
                    Hello <?= $_SESSION['name'] ?>
                </a>
            </li>

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="addblog.php">
                        Add Post
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="profile.php">
                        My Profile
                    </a>
                </li>

            </ul>

            <a
                class="btn btn-danger"
                href="logout.php">
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container my-4">

    <!-- Profile Card -->
    <div class="card shadow border-0">

        <div class="card-header profile-header text-center py-4">

            <h2 class="mb-1">
                <?= $user['name'] ?>
            </h2>

            <p class="mb-0">
                <?= $user['email'] ?>
            </p>

        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-4 mb-3">

                    <div class="card border-primary shadow-sm">

                        <div class="card-body">

                            <h6>Total Posts</h6>

                            <h2 class="text-primary">
                                <?= $postCount ?>
                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-3">

                    <div class="card border-success shadow-sm">

                        <div class="card-body">

                            <h6>Member Since</h6>

                            <h5 class="text-success">
                                <?= date("d M Y",strtotime($user['created_at'])) ?>
                            </h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4 mb-3">

                    <div class="card border-info shadow-sm">

                        <div class="card-body">

                            <h6>User ID</h6>

                            <h3 class="text-info">
                                <?= $user['id'] ?>
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Posts Section -->
    <div class="mt-5">

        <h3 class="mb-4">
            📝 My Posts
        </h3>

        <div class="row">

            <?php while($row = $result->fetch_assoc()){ ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <img
                            src="uploads/<?= $row['image'] ?>"
                            class="card-img-top post-img"
                            alt="Post Image">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?= $row['title'] ?>
                            </h5>

                            <span class="badge bg-primary">
                                <?= $row['category'] ?>
                            </span>

                            <p class="card-text mt-3">
                                <?= $row['content'] ?>
                            </p>

                        </div>

                        <div class="card-footer bg-white">

                            <small class="text-muted">
                                Posted on:
                                <?= date("d M Y h:i A",strtotime($row['created_at'])) ?>
                            </small>

                            <div class="mt-2">

                                <a
                                    href="edit.php?id=<?= $row['id'] ?>"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a
                                    href="delete.php?id=<?= $row['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this post?')">
                                    Delete
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>