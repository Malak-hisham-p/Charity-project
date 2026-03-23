<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id        = $_SESSION['user_id'];
    $description    = $_POST['descriptionof_ill'];
    $needed_amount  = $_POST['needed_amount'];
    $contact_info   = $_POST['contact_info']; 
    $created_at     = $_POST['created_at'];   
                                           
    if (isset($_FILES['patient_image']) && $_FILES['patient_image']['error'] === 0) {
        $patient_name = $_FILES['patient_image']['name'];
        $tmp_patient  = $_FILES['patient_image']['tmp_name'];
        $patient_path = "uploads/" . $patient_name;
        if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
        move_uploaded_file($tmp_patient, $patient_path);
    } else { echo "Please upload a valid patient image."; exit; }

   
    if (isset($_FILES['certificate_url']) && $_FILES['certificate_url']['error'] === 0) {
        $cert_name = $_FILES['certificate_url']['name'];
        $tmp_cert  = $_FILES['certificate_url']['tmp_name'];
        $cert_path = "uploads/" . $cert_name;
        move_uploaded_file($tmp_cert, $cert_path);
    } else { echo "Please upload a valid certificate image."; exit; }

    $sql = "INSERT INTO requests 
            (user_id, description, needed_amount, patient_image, certificate_url, contact_info, created_at)
            VALUES 
            ('$user_id', '$description', '$needed_amount', '$patient_path', '$cert_path', '$contact_info', '$created_at')";
if ($conn->query($sql)) {
    echo "<script>
        alert('Your request has been submitted successfully!');
        window.location.href='itsreq.php';
    </script>";
    exit;
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Request | Etbara3ly</title>
<style>
:root{
  --primary:#324ea1;
  --border:#ccc;
  --text:#333;
}

body{
  margin:0;
  font-family:Arial, sans-serif;
  background:#324ea1;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
}

.container{
  width:450px;
  background:#fff;
  padding:30px 25px;
  border-radius:12px;
  border:1px solid var(--border);
  text-align:center;
  box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

h1{
  color:var(--primary);
  margin-bottom:25px;
}

input[type="text"], input[type="number"], input[type="date"], input[type="file"]{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border-radius:8px;
  border:1px solid var(--border);
  font-size:14px;
}

input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus{
  outline:none;
  border-color:var(--primary);
}

.custom-btn{
  display:inline-block;
  width:100%;
  padding:10px;
  background:white;
  border:1px solid var(--primary);
  color:var(--primary);
  border-radius:8px;
  cursor:pointer;
  margin-bottom:15px;
  font-size:14px;
  position:relative;
  overflow:hidden;
}

.custom-btn:hover{
  background:var(--primary);
  color:white;
}

.custom-btn input{
  display:none;
}

button[type="submit"]{
  width:100%;
  padding:12px;
  background:var(--primary);
  color:white;
  border:none;
  border-radius:8px;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

button[type="submit"]:hover{
  background:#283f85;
}

/* optional: responsive */
@media(max-width:480px){
  .container{
    width:90%;
    padding:20px;
  }
}
</style>
</head>

<body>

<div class="container">
  <h1>Add Donation Request</h1>

  <form method="post" enctype="multipart/form-data">
    <input type="text" name="descriptionof_ill" placeholder="Description of Illness" required>
    <input type="number" name="needed_amount" placeholder="Needed Amount (EGP)" required>
    
    <label class="custom-btn">Select Patient Image
      <input type="file" name="patient_image" required>
    </label>

    <label class="custom-btn">Select Certificate Image
      <input type="file" name="certificate_url" required>
    </label>

    <input type="text" name="contact_info" placeholder="Contact Information" required>
    <input type="date" name="created_at" required>

    <button type="submit">Submit Request</button>
  </form>
</div>

</body>
</html>
