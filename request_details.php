<?php
session_start();
include "config.php";

// تأكد أن المستخدم متبرع
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'donor') {
    header("Location: index.php");
    exit;
}

$donor_id = $_SESSION['user_id'];

// جلب الطلب
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM requests WHERE id='$id' AND status='pending'");
if ($result->num_rows == 0) {
    echo "Request not found or already completed.";
    exit;
}

$row = $result->fetch_assoc();

// معالجة التبرع
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donate_amount'])) {
    $donate_amount = floatval($_POST['donate_amount']);
    
    if($donate_amount <= 0){
        echo "<script>alert('Please enter a valid amount');</script>";
    } else {
        // سجل التبرع في جدول donations
        $stmt = $conn->prepare("INSERT INTO donations (donor_id, request_id, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $donor_id, $id, $donate_amount);
        $stmt->execute();

        // حدث المبلغ المجموع في requests
        $new_amount = $row['collected_amount'] + $donate_amount;
        $conn->query("UPDATE requests SET collected_amount='$new_amount' WHERE id='$id'");

        // تحقق إذا الطلب اكتمل
        if($new_amount >= $row['needed_amount']){
            $conn->query("UPDATE requests SET status='completed' WHERE id='$id'");
            echo "<script>
                alert('Thank you! This request is now completed.');
                window.location.href = 'donor_dash.php';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Thank you for your donation!');
                window.location.href = 'donor_dash.php';
            </script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate | Etbara3ly</title>
<style>
body{font-family:Arial,sans-serif;background:#324ea1;margin:0;padding:50px;text-align:center;}
.container{background:#fff;padding:25px;border-radius:12px;width:400px;margin:auto;box-shadow:0 8px 20px rgba(0,0,0,0.1);}
h1{color:#324ea1;margin-bottom:20px;}
img { width: 80%; max-width: 200px; border-radius: 10px;margin-bottom: 15px;}
button, input[type="number"]{width:100%;padding:12px;margin:10px 0;border-radius:6px;border:1px solid #ccc;font-size:14px;}
button{background:#324ea1;color:#fff;border:none;cursor:pointer;transition:0.3s;}
button:hover{background:#283f85;}
.info p{margin:5px 0;font-size:14px;color:#333;}
.btn{height:30px;width:250px;background-color: white; color:#324ea1;
font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
padding:12px;border-radius:6px;}
.btn:hover{background:#283f85;border:1px solid #fff;color:white}

</style>
</head>
<body>

<div class="container">
<h1>Donate to Request</h1>

<img id="display-img" src="<?php echo $row['patient_image']; ?>" alt="Patient Image">
<button type="button" onclick="toggleImage()">Show Certificate</button>

<div class="info">
<p><strong>Description:</strong> <?php echo $row['description']; ?></p>
<p><strong>Needed Amount:</strong> <?php echo $row['needed_amount']; ?></p>
<p><strong>Collected Amount:</strong> <?php echo $row['collected_amount']; ?></p>
<p><strong>Contact Info:</strong> <?php echo $row['contact_info']; ?></p>
</div>

<form method="post">
<input type="number" name="donate_amount" min="1" required placeholder="Enter amount">
<button type="submit">Donate</button>
</form>
</div>

<script>
let showingPatient = true;
function toggleImage(){
    const img = document.getElementById('display-img');
    const btn = event.target;
    if(showingPatient){
        img.src = "<?php echo $row['certificate_url']; ?>";
        btn.textContent = "Show Patient";
    } else {
        img.src = "<?php echo $row['patient_image']; ?>";
        btn.textContent = "Show Certificate";
    }
    showingPatient = !showingPatient;
}
</script>

<a href="donor_dash.php"><button class="btn">View All Requests</button></a>


</body>
</html>
