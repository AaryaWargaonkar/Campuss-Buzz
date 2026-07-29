<?php
include "db.php";

require_once 'tcpdf/tcpdf.php';

$result = $conn->query("
    SELECT c.*, u.name
    FROM campus_posts1 c
    JOIN user u
    ON c.user_id = u.id
");

$pdf = new TCPDF();

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Campus Buzz');
$pdf->SetTitle('Campus Buzz Report');

$pdf->AddPage();

$pdf->SetFont('times', 'B', 16);
$pdf->Cell(0, 10, 'Campus Buzz Posts Report', 0, 1, 'C');

$pdf->Ln(5);

$html = '
<table border="1" cellpadding="4">
    <tr style="font-weight:bold;">
        <th width="30">ID</th>
        <th width="70">Title</th>
        <th width="50">Category</th>
        <th width="170">Content</th>
        <th width="60">Posted By</th>
        <th width="80">Created At</th>
    </tr>';

while ($row = $result->fetch_assoc()) {

    $html .= '
    <tr>
        <td>'.$row['id'].'</td>
        <td>'.$row['title'].'</td>
        <td>'.$row['category'].'</td>
        <td>'.$row['content'].'</td>
        <td>'.$row['name'].'</td>
        <td>'.$row['created_at'].'</td>
    </tr>';
}

$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output('CampusBuzzReport.pdf', 'D');
?>