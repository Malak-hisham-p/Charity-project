<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows == 0){
        echo "<script>alert('Email not registered');</script>";
    } else {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'receiver'){
                // تحقق إذا عنده طلب مفتوح
                $req = $conn->query("SELECT * FROM requests WHERE user_id='".$user['id']."' AND status='pending' LIMIT 1");
                if($req->num_rows > 0){
                    header("Location: itsreq.php");
                } else {
                    header("Location: donor_dash.php");
                }
            } else {
                header("Location: donor_dash.php");
            }
            exit;
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Etbara3ly | Login</title>

<style>
:root{
  --primary:#324ea1;
  --primary-dark:#283f85;
  --primary-light:#e6e9f7;
  --text-dark:#263238;
}

*{
  box-sizing:border-box;
  font-family:'Trebuchet MS', Arial, sans-serif;
}

body{
  margin:0;
  background:#f4f6fb;
}

/* container */
.back{
  width:950px;
  height:450px;
  margin:70px auto;
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);
  border-radius:20px;
  box-shadow:0 20px 40px rgba(0,0,0,0.15);
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 70px;
}

/* logo */
.logo img{
  width:300px;
}

/* form card */
.form-box{
  width:340px;
  background:white;
  padding:30px 25px;
  border-radius:18px;
  box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

h1{
  margin-bottom:25px;
  text-align:center;
  color:var(--primary);
  text-transform:capitalize;
}

/* inputs */
input{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border-radius:10px;
  border:1px solid #ddd;
  outline:none;
  font-size:14px;
}

input:focus{
  border-color:var(--primary);
  box-shadow:0 0 0 2px var(--primary-light);
}

/* button */
.btn{
  width:100%;
  height:45px;
  border-radius:12px;
  border:none;
  background:var(--primary);
  color:white;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.btn:hover{
  background:var(--primary-dark);
}
.site-footer{
  margin-top:90px;
  background:#0b1c51;
  padding:45px 0;
}

.footer-box{
  width:100%;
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

/* responsive */
@media(max-width:1000px){
  .back{
    width:90%;
    height:auto;
    flex-direction:column;
    padding:40px 20px;
  }

  .logo{
    margin-bottom:30px;
  }
}
</style>
</head>

<body>

<div class="back">

  <div class="logo">
    <img src="Untitled_design-removebg-preview.png" alt="logo">
  </div>

  <div class="form-box">
    <h1>Login to Etbara3ly</h1>

    <form method="POST">
      <input type="email" name="email" placeholder="البريد الإلكتروني" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>

      <button type="submit" class="btn">تسجيل الدخول</button>
    </form>
  </div>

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
