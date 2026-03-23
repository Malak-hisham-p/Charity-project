<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        echo "<script>alert('This email is already registered');</script>";
    } else {

        $hash_pass = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (name,email,password,role)
                      VALUES ('$name','$email','$hash_pass','$role')");

        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['role']    = $role;

        if ($role == "receiver") {
            $req = $conn->query("SELECT id FROM requests 
                                 WHERE user_id='{$_SESSION['user_id']}' 
                                 AND status='pending' LIMIT 1");
            if($req->num_rows > 0){
                echo "<script>
                      alert('You already have a pending request');
                      window.location.href='itsreq.php';
                      </script>";
                exit;
            } else {
                header("Location: requestfortbr3.php");
                exit;
            }
        } else {
            header("Location: donor_dash.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Etbara3ly | Register</title>

<style>
:root{
  --primary:#324ea1;
  --primary-dark:#283f85;
  --primary-light:#e6e9f7;
}

*{
  box-sizing:border-box;
  font-family:'Segoe UI', Tahoma, Arial, sans-serif;
}

body{
  margin:0;
  background:#f4f6fb;
}

/* container */
.back{
  width:950px;
  height:550px;
  margin:70px auto;
  background:linear-gradient(135deg,var(--primary),var(--primary-light));
  border-radius:20px;
  box-shadow:0 20px 40px rgba(0,0,0,0.15);
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 70px;
}

.logo img{
  width:300px;
}

.form-box{
  width:340px;
  background:#fff;
  padding:30px 25px;
  border-radius:18px;
  box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

h1{
  text-align:center;
  color:var(--primary);
  margin-bottom:25px;
  font-size:22px;
}

input, select{
  width:100%;
  padding:10px;
  margin-bottom:15px;
  border-radius:10px;
  border:1px solid #ddd;
  font-size:14px;
}

input:focus, select:focus{
  border-color:var(--primary);
  outline:none;
}

.btn{
  width:100%;
  height:42px;
  border-radius:12px;
  border:none;
  background:var(--primary);
  color:#fff;
  font-size:15px;
  cursor:pointer;
}

.btn:hover{
  background:var(--primary-dark);
}

/* login link */
.login-link{
  margin-top:15px;
  text-align:center;
  font-size:14px;
}

.login-link a{
  color:var(--primary);
  text-decoration:none;
  font-weight:600;
}

.login-link a:hover{
  text-decoration:underline;
}

/* footer */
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
}

.designer{
  font-size:16px;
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
  font-size:16px;
  margin:10px 0;
}

/* responsive */
@media(max-width:1050px){
  .back{
    width:90%;
    height:auto;
    flex-direction:column;
    padding:45px 25px;
  }
  .logo{margin-bottom:35px;}
}
</style>
</head>

<body>

<div class="back">
  <div class="logo">
    <img src="Untitled_design-removebg-preview.png" alt="logo">
  </div>

  <div class="form-box">
    <h1>Welcome to Etbara3ly</h1>

    <form method="POST">
      <input type="text" name="name" placeholder="الاسم" required>
      <input type="email" name="email" placeholder="البريد الإلكتروني" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>

      <select name="role" required>
        <option value="">من أنت؟</option>
        <option value="donor">متبرع</option>
        <option value="receiver">محتاج للتبرع</option>
      </select>

      <button class="btn">التالي</button>
    </form>

    <div class="login-link">
      لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
    </div>
  </div>
</div>

<footer class="site-footer">
  <div class="footer-box">
    <h4 class="footer-title">Etbara3ly Platform</h4>
    <p class="designer">Designed by Eng / <span>Malak Hesham</span></p>

    <div class="footer-divider"></div>

    <div class="contact-info">
      <p>01095908517</p>
      <p>malakhisham153@gmail.com</p>
    </div>
  </div>
</footer>

</body>
</html>
