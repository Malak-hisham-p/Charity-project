<?php
session_start();
include "config.php";

  
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$result = $conn->query("SELECT * FROM requests WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 1");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Donation Request</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #324ea1;
    margin: 0;
    padding: 50px;
    text-align: center;
}
.container {
    max-width: 450px;
    background-color: #ffffffee;
    margin: auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
h1 {
    color: #324ea1;
    margin-bottom: 20px;
}
img {
    width: 80%;       /* بدل 100% */
    max-width: 200px; /* بدل 300px */
    border-radius: 10px;
    margin-bottom: 15px;
}

.info p {
    font-size: 14px;
    color: #333;
    margin: 5px 0;
}
.status {
    font-weight: bold;
    color: #fff;
    padding: 5px 12px;
    border-radius: 6px;
    display: inline-block;
    margin-top: 10px;
}
.pending { background-color: #f39c12; }
.completed { background-color: #27ae60; }

.site-footer{
  margin-top:90px;
  background:#0b1c51;
  padding:45px 0;
}

.footer-box{
  max-width:650px;
  margin:auto;
  text-align:center;
  color:#fff;
}

.footer-title{
  font-size:22px;
  font-weight:700;
  letter-spacing:1px;
}

.designer{
  font-size:17px;
  color:#cfd6ff;
}

.designer span{
  color:#fff;
  font-weight:700;
}

.footer-divider{
  width:90px;
  height:4px;
  background:#324ea1;
  margin:22px auto;
  border-radius:10px;
}

.contact-info p{
  font-size:17px;
  margin:10px 0;
  display:flex;
  justify-content:center;
  align-items:center;
  gap:10px;
}

</style>
</head>
<body>

<div class="container">
<h1>My Donation Request</h1>

<?php
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    echo '<img src="'.$row['patient_image'].'" alt="Patient Image">';
    echo '<div class="info">';
    echo '<p><strong>Description:</strong> '.$row['description'].'</p>';
    echo '<p><strong>Needed Amount:</strong> '.$row['needed_amount'].'</p>';
    echo '<p><strong>Collected Amount:</strong> '.$row['collected_amount'].'</p>';
    echo '<p><strong>Contact Info:</strong> '.$row['contact_info'].'</p>';
    echo'<p><strong>Contact Info:</strong> '. $row['contact_info']. '</p>';
    echo '</div>';

    $status_class = $row['status'] == 'pending' ? 'pending' : 'completed';
    $status_text  = $row['status'] == 'pending' ? 'Pending' : 'Completed';
    echo '<div class="status '.$status_class.'">'.$status_text.'</div>';

} else {
    echo '<p>You have no donation requests yet.</p>';
}
?>

</div>

<footer class="site-footer">
  <div class="footer-box">
    <h4 class="footer-title">Etbara3ly Platform</h4>
    <p class="designer">Designed by Eng / <span>Malak Hesham</span></p>

    <div class="footer-divider"></div>

    <div class="contact-info">
      <p> 01095908517</p>
      <p> malakhisham153@gmail.com</p>
    </div>
  </div>
</footer>
</body>
</html>
