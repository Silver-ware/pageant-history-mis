<?php

include('db_connection.php');

$error_message = [];
$success_message = ''; 
if (isset($_POST['register_user'])) {
    $usn = $_POST['usn'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $usertype = 'user'; 

    if (!is_numeric($usn)) {
        $error_message['usn'] = "USN must contain only numbers!";
    }
    if ($password !== $confirm_password) {
        $error_message['password'] = "Passwords do not match!";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message['email'] = "Invalid email format!";
    }
    if (strlen($username) < 6) {
        $error_message['username'] = "Username must be at least 6 characters long!";
    }
    if (strlen($full_name) < 6) {
        $error_message['full_name'] = "Full name must be at least 6 characters long!";
    }
    if (empty($error_message)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (usn, username, password, full_name, email, usertype) 
                VALUES ('$usn', '$username', '$password', '$full_name', '$email', '$usertype')";

        if (mysqli_query($conn, $sql)) {
            $success_message = "Registration successful!";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-user-plus"></i> Account Registration</h2>
        </div>
        <form method="POST" action="register.php">
            <div class="input-group">
                <div class="half">
                    <input type="text" name="usn" required id="usn" value="<?php echo isset($usn) ? $usn : ''; ?>">
                    <label for="usn"><i class="fas fa-id-card"></i> USN:</label>
                    <?php if (isset($error_message['usn'])): ?>
                        <div class="error"><?php echo $error_message['usn']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="half">
                    <input type="text" name="username" required id="username" value="<?php echo (isset($username) && $username !== 'root') ? $username : ''; ?>">
                    <label for="username"><i class="fas fa-user"></i>Username:</label>
                    <?php if (isset($error_message['username'])): ?>
                        <div class="error"><?php echo $error_message['username']; ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="input-group">
                <div class="half">
                    <input type="password" name="password" required id="password">
                    <label for="password"><i class="fas fa-lock"></i>Password:</label>
                    <?php if (isset($error_message['password'])): ?>
                        <div class="error"><?php echo $error_message['password']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="half">
                    <input type="password" name="confirm_password" required id="confirm_password">
                    <label for="confirm_password"><i class="fas fa-lock"></i>Confirm Password:</label>
                    <?php if (isset($error_message['confirm_password'])): ?>
                        <div class="error"><?php echo $error_message['confirm_password']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="input-group">
                <div class="half">
                    <input type="text" name="full_name" required id="full_name" value="<?php echo isset($full_name) ? $full_name : ''; ?>">
                    <label for="full_name"><i class="fas fa-user-tag"></i>Full Name:</label>
                    <?php if (isset($error_message['full_name'])): ?>
                        <div class="error"><?php echo $error_message['full_name']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="half">
                    <input type="email" name="email" required id="email" value="<?php echo isset($email) ? $email : ''; ?>">
                    <label for="email"><i class="fas fa-envelope"></i>Email:</label>
                    <?php if (isset($error_message['email'])): ?>
                        <div class="error"><?php echo $error_message['email']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="input-group">
                <button type="submit" class="btn" name="register_user">
                    <i class="fas fa-paper-plane"></i> Register
                </button>
            </div>
            <p>
                Already have an account? 
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login here</a>
            </p>
        </form>
    </div>

    <!-- Success Modal -->
    <?php if ($success_message): ?>
        <div class="modal-overlay">
            <div class="modal-content">
                <h3 class="modal-title"><i class="fas fa-check-circle"></i> <?php echo $success_message; ?></h3>
                <p class="modal-description">You will be redirected to the login page shortly.</p>
                <button onclick="closeAndRedirect()" class="btn modal-btn"><i class="fas fa-arrow-right"></i> Close and Redirect</button>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function closeAndRedirect() {
            window.location.href = "login.php";
        }
    </script>
</body>
</html>

<style>

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(107, 114, 128, 0.75); 
    display: flex;
    justify-content: center;
    align-items: center;
    visibility: visible; 
}


.modal-content {
    background-color: white;
    border-radius: 10px;
    padding: 1.5rem; 
    max-width: 20rem; 
    width: 100%;
    text-align: center;
}


.modal-title {
    font-size: 1.125rem; 
    font-weight: 600; 
    color: #16a34a; 
}


.modal-description {
    margin-top: 0.5rem; 
}


.modal-btn {
    cursor: pointer;
    padding: 0.75rem; 
    font-size: 1rem; 
    color: white;
    background-color: #23585a;
    border: none;
    border-radius: 10px;
    transition: background-color 0.2s ease;
}

.modal-btn:hover {
    background-color: #1d4e47;
}


.modal-overlay.hidden {
    visibility: hidden;
}
</style>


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
    width: 60%;
    height: max-content;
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


.input-group {
    margin: 10px 10px;
    width: 100%;
    display: flex;
    gap: 8px;
}

.half {
    display: flex;
    flex-basis: 50%;
    position: relative;
    flex-direction: column;
    gap: 2px;
    margin-top: 20px;
}
.half > *{
    flex-basis: 100%;
    flex-grow: 1;
}

.input-group label {
    display: block;
    position: absolute;
    top: 50%;
    left: 10px;
    transform: translateY(-50%);
    font-size: 14px;
    transition: 0.3s;
    pointer-events: none;
}

label > i{
    margin-right: 2px;
}

.half:has(.error) label{
    top: 25%;
}

.input-group input {
    height: 40px;
    padding: 10px 20px;
    font-size: 15px;
    border-radius: 5px;
    border: 1px solid gray;
    position: relative;
}

.input-group input:focus {
    outline: none;
    border-color: #5F9EA0;
}

.input-group input:focus + label,
.input-group input:not(:focus):valid + label {
    top: -15px;
    left: 0px;
    font-size: 18px;
    font-weight: bold;
    color: #0f7a9b;
}

.btn {
    width: 100%;
    cursor: pointer;
    padding: 12px;
    font-size: 16px;
    color: white;
    background: #23585a;
    border: none;
    border-radius: 10px;
    transition: 0.2s;
}

.btn:active {
    background: #1d4e47;
    transform: translateY(2px);
}

.success {
    color: #3c763d;
    background: #dff0d8;
    border: 1px solid #3c763d;
    margin-bottom: 20px;
}

</style>
