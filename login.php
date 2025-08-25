<?php

include('db_connection.php');
session_start();

$error_message = ''; 

if (isset($_POST['login_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        
        $_SESSION['username'] = $username;
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['usertype'] = $user['usertype'];
        $_SESSION['full_name'] = $user['full_name']; 
        $_SESSION['email'] = $user['email']; 

        
        header("Location: index.php"); 
        exit();
    } else {
        $error_message = "Invalid username or password!";
    }
}


$admin_check_query = "SELECT COUNT(*) as admin_count FROM users WHERE usertype = 'admin'";
$admin_check_result = mysqli_query($conn, $admin_check_query);

if ($admin_check_result) {
    $admin_data = mysqli_fetch_assoc($admin_check_result);
    if ($admin_data['admin_count'] == 0) {
        
        header("Location: admin_setup.php");
        exit();
    }
} else {
    
    die("Database query failed: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-user-circle"></i> LOGIN</h2>
        </div>
        <form method="POST" action="login.php">
            <div class="input-group">
                <label><i class="fas fa-user"></i> Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Password:</label>
                <input type="password" name="password" required>
            </div>

            <!-- Error message below the password input -->
            <?php if (!empty($error_message)): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="input-group">
                <button type="submit" class="btn" name="login_user">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </div>
            <p>
                New here? 
                <a href="register.php"><i class="fas fa-user-plus"></i> Click here to register!</a>
            </p>
            <p>
                <a href="index.php">Continue as guest?</a>
            </p>
        </form>  
    </div>
</body>

<style>
* { 
    margin: 0px; 
    padding: 0px; 
} 
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.container {
    background-color: rgba(255,255,255, 0.5);
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    padding: 30px;
    width: 40%;
    height: 60%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.header {
    background: transparent;
    text-align: center;
    margin-bottom: 20px;
}

.header h2 {
    color: #007acc;
    font-size: 35px;
    font-weight: bolder;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.header h2 i {
    color: #007acc;
}

.container form{
    background-color: white;
    width: 90%;
    padding: 20px 25px;
    border-radius: 10px;
    box-shadow: 0px 4px 6px -6px #000000ad;
    transition: all 200ms ease-in-out;
}
.container form:hover{
    transform: translateY(-5px);
    box-shadow: 0px 9px 6px -6px #000000ad;
}
.input-group {
    margin-bottom: 15px;
}

.input-group label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
    color: #333;
}

.input-group input {
    width: 90%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
}
.input-group input:focus {
    outline: none;
    border-color: darkblue;
}

.btn {
    background: #007acc;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
}

.btn:hover {
    background: #005fa3;
}

p {
    text-align: center;
    margin-top: 15px;
}

p a {
    color: #007acc;
    text-decoration: none;
    font-weight: bold;
}

p a:hover {
    text-decoration: underline;
}

.error {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    text-align: center;
}
</style>
</html>
