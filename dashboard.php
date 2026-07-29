<?php
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location:login.php");
    exit();
}

/* DASHBOARD STATS */

$totalPosts = $conn->query(
    "SELECT COUNT(*) AS total FROM campus_posts1"
)->fetch_assoc()['total'];

$totalUsers = $conn->query(
    "SELECT COUNT(*) AS total FROM user"
)->fetch_assoc()['total'];

$totalComments = $conn->query(
    "SELECT COUNT(*) AS total FROM comments1"
)->fetch_assoc()['total'];

/* ADD COMMENT */

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST['comment'])){

    $comment = $_POST['comment'];
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['id'];

    $sql = $conn->prepare(
        "INSERT INTO comments1(comment,user_id,post_id)
         VALUES(?,?,?)"
    );

    $sql->bind_param(
        "sii",
        $comment,
        $user_id,
        $post_id
    );

    $sql->execute();

    header("Location:dashboard.php");
    exit();
}

/* FETCH POSTS */

$result = $conn->query(
    "SELECT campus_posts1.*, user.name
     FROM campus_posts1
     JOIN user
     ON campus_posts1.user_id = user.id
     ORDER BY campus_posts1.created_at DESC"
);
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Campus Buzz Dashboard</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        .card-img-top{
            height:220px;
            object-fit:cover;
        }

        .stats-card{
            border:none;
            border-radius:15px;
        }
    </style>
</head>

<body>

<header>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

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
                <a class="nav-link active" href="dashboard.php">
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="addblog.php">
                    Add Post
                </a>
            </li>

            <li class="nav-item">
               <a class="nav-link" href="profile.php">
                   My Profile
               </a>
           </li>

        </ul>

        <div class="d-flex gap-2">

            <a
                class="btn btn-light"
                href="pdf.php">
                PDF
            </a>

            <a
                class="btn btn-success"
                href="csv.php">
                CSV
            </a>

            <a
                class="btn btn-danger"
                href="logout.php">
                Logout
            </a>

        </div>

    </div>

</div>

</nav>

</header>

<main>

<div class="container mt-4">

    <div class="text-center mb-4">
        <h2>Campus Buzz</h2>
        <p class="text-muted">
            Events, Placements and Campus Updates
        </p>
    </div>

    <!-- DASHBOARD STATISTICS -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card stats-card shadow text-center">

                <div class="card-body">

                    <h1 class="text-primary">
                        <?= $totalPosts ?>
                    </h1>

                    <h5>Total Posts</h5>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card stats-card shadow text-center">

                <div class="card-body">

                    <h1 class="text-success">
                        <?= $totalUsers ?>
                    </h1>

                    <h5>Total Users</h5>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card stats-card shadow text-center">

                <div class="card-body">

                    <h1 class="text-danger">
                        <?= $totalComments ?>
                    </h1>

                    <h5>Total Comments</h5>

                </div>

            </div>

        </div>

    </div>

    <!-- POSTS -->

    <div class="row g-4">

        <?php while($row = $result->fetch_assoc()){ ?>

        <div class="col-md-4">

            <div class="card shadow h-100">

                <img
                    src="uploads/<?= $row['image'] ?>"
                    class="card-img-top"
                    alt="Post Image">

                <div class="card-body">

                    <h5 class="card-title">
                        <?= $row['title'] ?>
                    </h5>

                    <span class="badge bg-primary mb-2">
                        <?= $row['category'] ?>
                    </span>

                    <p class="card-text">
                        <?= $row['content'] ?>
                    </p>

                    <hr>

                    <h6>Comments</h6>

                    <?php

                    $pid = $row['id'];

                    $comments = $conn->query(
                        "SELECT comments1.*, user.name
                         FROM comments1
                         JOIN user
                         ON comments1.user_id = user.id
                         WHERE post_id = $pid
                         ORDER BY comments1.created_at DESC"
                    );

                    while($c = $comments->fetch_assoc()){
                    ?>

                    <div class="border rounded p-2 mb-2">

                        <strong>
                            <?= $c['name'] ?>
                        </strong>

                        <br>

                        <?= $c['comment'] ?>

                        <br>

                        <small class="text-muted">
                            <?= $c['created_at'] ?>
                        </small>

                    </div>

                    <?php } ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="post_id"
                            value="<?= $row['id'] ?>">

                        <div class="input-group mt-2">

                            <input
                                type="text"
                                name="comment"
                                class="form-control"
                                placeholder="Write a comment..."
                                required>

                            <button
                                type="submit"
                                class="btn btn-success">
                                Comment
                            </button>

                        </div>

                    </form>

                </div>

                <div class="card-footer bg-white">

                    <small class="text-muted">
                        By <strong><?= $row['name'] ?></strong>
                        <br>
                        <?= $row['created_at'] ?>
                    </small>

                    <?php if($_SESSION['id'] == $row['user_id']) { ?>

                    <div class="mt-3">

                        <a
                            class="btn btn-warning btn-sm"
                            href="edit.php?id=<?= $row['id'] ?>">
                            Edit
                        </a>

                        <a
                            class="btn btn-danger btn-sm"
                            href="delete.php?id=<?= $row['id'] ?>"
                            onclick="return confirm('Delete this post?')">
                            Delete
                        </a>

                    </div>

                    <?php } ?>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>