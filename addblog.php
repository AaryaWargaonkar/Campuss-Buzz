<?php
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location:login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $title = $_POST['title'];
    $image_name = $_FILES['image']['name'];
    $category = $_POST['category'];
    $user_id = $_SESSION['id'];
    $content = $_POST['content'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "uploads/$image_name"
    );

    $sql = $conn->prepare(
        "INSERT INTO campus_posts1
        (title,image,category,user_id,content)
        VALUES (?,?,?,?,?)"
    );

    $sql->bind_param(
        'sssis',
        $title,
        $image_name,
        $category,
        $user_id,
        $content
    );

    if($sql->execute()){
        header("Location:dashboard.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Add Post - Campus Buzz</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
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
                        <a class="nav-link text-light" href="#">
                            Hello <?= $_SESSION['name'] ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="addblog.php">
                            Add Post
                        </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="profile.php">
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

</header>

<main>

    <div class="container mt-5">

        <div class="text-center mb-4">
            <h2>Add New Campus Post</h2>
            <p class="text-muted">
                Share events, placements and campus updates
            </p>
        </div>

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">
                                    Title
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="title"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Upload Image
                                </label>

                                <input
                                    type="file"
                                    class="form-control"
                                    name="image"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Category
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="category"
                                    placeholder="Event, Placement, Announcement..."
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Content
                                </label>

                                <textarea
                                    class="form-control"
                                    name="content"
                                    rows="5"
                                    required
                                ></textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary">
                                Publish Post
                            </button>

                            <a
                                href="dashboard.php"
                                class="btn btn-secondary">
                                Cancel
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>