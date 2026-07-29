<?php
include "db.php";

if(isset($_GET['id']) && isset($_SESSION['id'])){

    $id = $_GET['id'];
    $user_id = $_SESSION['id'];

    $sql = $conn->prepare(
        "DELETE FROM campus_posts1
         WHERE id=? AND user_id=?"
    );

    $sql->bind_param("ii", $id, $user_id);

    if($sql->execute()){
        header("Location: dashboard.php");
        
    }
}
?>