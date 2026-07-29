<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = $conn->prepare("SELECT * FROM campus_posts1 WHERE id=?");
    $sql->bind_param("i", $id);
    $sql->execute();

    $campus = $sql->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    // Keep old image if no new image selected
    $image = $campus['image'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "uploads/$image"
        );
    }

    $sql = $conn->prepare(
        "UPDATE campus_posts1
         SET title=?, image=?, content=?, category=?
         WHERE id=?"
    );

    $sql->bind_param(
        "ssssi",
        $title,
        $image,
        $content,
        $category,
        $id
    );

    if ($sql->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Edit Campus Post</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

<div class="container col-6 shadow p-4 mt-5">

    <h3 class="text-center mb-4">Edit Campus Post</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Title</label>

            <input
                type="text"
                class="form-control"
                name="title"
                value="<?= $campus['title'] ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>

            <img
                src="uploads/<?= $campus['image'] ?>"
                width="150"
                class="img-thumbnail mb-2">
        </div>

        <div class="mb-3">
            <label class="form-label">Choose New Image</label>

            <input
                type="file"
                class="form-control"
                name="image">
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>

            <textarea
                class="form-control"
                name="category"
                rows="2"><?= $campus['category'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>

            <textarea
                class="form-control"
                name="content"
                rows="5"><?= $campus['content'] ?></textarea>
        </div>

        <button
            type="submit"
            class="btn btn-primary">
            Update
        </button>

        <a
            href="dashboard.php"
            class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>