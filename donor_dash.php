<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'donor') {
    header("Location: index.php");
    exit;
}

$donor_id = $_SESSION['user_id'];


if(isset($_GET['delete_account']) && $_GET['delete_account'] == 1){
    $conn->query("DELETE FROM users WHERE id='$donor_id'");
    $conn->query("DELETE FROM donations WHERE donor_id='$donor_id'");
    session_destroy();
    header("Location: index.php");
    exit;
}


$user_result = $conn->query("SELECT name, email FROM users WHERE id='$donor_id'");
$user = $user_result->fetch_assoc();

$donations_result = $conn->query("SELECT COUNT(*) as total_donations, SUM(amount) as total_amount 
                                   FROM donations WHERE donor_id='$donor_id'");
$donation_summary = $donations_result->fetch_assoc();


$requests_result = $conn->query("SELECT * FROM requests WHERE status='pending' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donor Dashboard | Etbara3ly</title>
<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#324ea1;
    color:#fff;
    display:flex;
}

/* Sidebar */
.menu{
    background-color: #123;
    width: 260px;
    height: 100vh;
    padding: 20px;
    box-sizing: border-box;
    display:flex;
    flex-direction: column;
    gap:15px;
}

.menu h2{
    font-size:22px;
    margin-bottom:5px;
    color:#fff;
}

.menu p{
    font-size:14px;
    color:#ddd;
}

.menu a{
    text-decoration:none;
    color:#fff;
    padding:10px;
    border-radius:8px;
    transition:0.3s;
    display:block;
}

.menu a:hover{
    background:#283f85;
}

.menu .log:hover{
    background:red;
}

/* Main content */
.container{
    flex:1;
    padding:30px;
    overflow-y:auto;
}

/* Summary box */
.summary{
    background:#fff;
    color:#324ea1;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
}

.summary h2{
    margin-bottom:15px;
    font-size:20px;
}

.summary table{
    width:100%;
    border-collapse: collapse;
}

.summary th, .summary td{
    padding:10px;
    border-bottom:1px solid #ccc;
    text-align:left;
    font-size:14px;
}

/* Cards */
.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    background:#f8f8f8;
    color:#324ea1;
    padding:15px;
    border-radius:12px;
    width:260px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.card:hover{
    transform: translateY(-5px);
}

.card img{
    width:100%;
    height:150px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:10px;
}

.card h3{
    font-size:16px;
    margin:5px 0;
    min-height:40px;
}

.card p{
    font-size:14px;
    margin:3px 0;
}

button{
    width:100%;
    padding:8px;
    border:none;
    border-radius:8px;
    background:#324ea1;
    color:#fff;
    cursor:pointer;
    font-size:14px;
    margin-top:8px;
    transition:0.3s;
}

button:hover{
    background:#283f85;
}

/* Empty state */
.empty-state{
    width:100%;
    text-align:center;
    margin-top:20px;
}

.empty-state p{
    color:white;
    font-size:16px;
}

</style>
<script>
function confirmDelete(){
    if(confirm("هل أنت متأكد أنك تريد حذف الحساب؟")){
        window.location.href = "?delete_account=1";
    }
}
</script>
</head>
<body>

<!-- Sidebar -->
<div class="menu">
    <h2><?php echo $user['name']; ?></h2>
    <p><?php echo $user['email']; ?></p>
    <a href="#">Dashboard</a>
    <a href="#">My Donations</a>
    <a href="#">Settings</a>
    <a href="javascript:void(0);" class="log" onclick="confirmDelete()">Log Out</a>
</div>

<!-- Main content -->
<div class="container">
    <div class="summary">
        <h2>Your Donation Summary</h2>
        <table>
            <tr>
                <th>Total Donations</th>
                <td><?php echo $donation_summary['total_donations'] ?? 0; ?></td>
            </tr>
            <tr>
                <th>Total Amount Donated</th>
                <td><?php echo $donation_summary['total_amount'] ?? 0; ?> EGP</td>
            </tr>
        </table>
    </div>

    <div class="cards">
        <?php if($requests_result->num_rows == 0): ?>
            <div class="empty-state">
                <p>There are no active donation requests at the moment.</p>
            </div>
        <?php else: ?>
            <?php while($row = $requests_result->fetch_assoc()): ?>
                <div class="card">
                    <img src="<?php echo $row['patient_image']; ?>" alt="Patient Image">
                    <h3><?php echo $row['description']; ?></h3>
                    <p><strong>Needed:</strong> <?php echo $row['needed_amount']; ?></p>
                    <p><strong>Collected:</strong> <?php echo $row['collected_amount']; ?></p>
                    <p><strong>Contact:</strong> <?php echo $row['contact_info']; ?></p>
                    <a href="request_details.php?id=<?php echo $row['id']; ?>"><button>Donate</button></a>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
