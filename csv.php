<?php
include "db.php";

header("Content-type:text/csv");
header("Content-disposition:attachment;filename=campus_posts.csv");

$output = fopen("php://output","w");

fputcsv($output,array("id","title","content","category","image","user_id","created_at"));

$result = $conn->query("SELECT * FROM campus_posts1");

while($row = $result->fetch_assoc()){
    fputcsv($output,$row);
}
?>