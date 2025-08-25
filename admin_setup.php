<?php
include('db_connection.php');
session_start();

$sql = "SELECT * FROM users WHERE usertype = 'admin'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    header("Location: login.php");
    exit();
}


if (isset($_POST['create_admin'])) {
    $admin_full_name = trim($_POST['full_name']);
    $admin_username = trim($_POST['username']);
    $admin_password = trim($_POST['password']);
    $admin_email = trim($_POST['email']);

    
    $errors = [];
    if (!preg_match("/^[a-zA-Z ]{2,50}$/", $admin_full_name)) {
        $errors[] = "Full Name should only contain alphabets and spaces, and be 2-50 characters long.";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{3,20}$/", $admin_username)) {
        $errors[] = "Username should be 3-20 characters long and contain only letters, numbers, and underscores.";
    }

    if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($admin_password) < 8 || 
        !preg_match("/[A-Z]/", $admin_password) || 
        !preg_match("/[a-z]/", $admin_password) || 
        !preg_match("/[0-9]/", $admin_password) || 
        !preg_match("/[\W]/", $admin_password)) {
        $errors[] = "Password must be at least 8 characters long and include uppercase, lowercase, a number, and a symbol.";
    }

    if (empty($errors)) {
        
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

        
        $sql = "INSERT INTO users (username, password, email, full_name, usertype) 
                VALUES ('$admin_username', '$hashed_password', '$admin_email', '$admin_full_name', 'admin')";
        if (mysqli_query($conn, $sql)) {
            
            header("Location: login.php");
            exit();
        } else {
            $error_message = "Error creating admin: " . mysqli_error($conn);
        }
    }
}


if (isset($_POST['default_admin'])) {
    $default_username = "admin";
    $default_password = password_hash("admin123", PASSWORD_DEFAULT);
    $default_email = "admin@default.com";
    $default_full_name = "Default Admin";

    $sql = "INSERT INTO users (username, password, email, full_name, usertype) 
            VALUES ('$default_username', '$default_password', '$default_email', '$default_full_name', 'admin')";

    if (mysqli_query($conn, $sql)) {
        
        header("Location: login.php");
        exit();
    } else {
        $error_message = "Error creating default admin: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Modal CSS (Bootstrap or any other library) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);
            color: #333;
        }

        .main-container {
            display: flex;
            width: 67%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            width: 38%; 
            background: #5F9EA0;
            color: #fff;
            text-align: center;
            padding: 20px 15px; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 12px 0 0 12px;
        }

        .header h2 {
            font-weight: bold;
            font-size: 1.9rem; 
            margin-bottom: 15px; 
        }

        form {
            flex: 1;
            padding: 20px; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: rgba(255,255,255, 0.5);
            box-shadow: 0px 4px 6px -6px #000000ad;
            transition: all 200ms ease-in-out;
        }
        .form-contents:hover{
            transform: translateY(-5px);
            box-shadow: 0px 9px 6px -6px #000000ad;
        }

        .form-contents{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
        }

        .input-group {
            margin-bottom: 10px; 
        }

        .input-group label {
            display: flex;
            align-items: center;
            font-size: 1rem; 
            margin-bottom: 3px; 
        }

        .input-group label i {
            margin-right: 8px; 
            color: #5F9EA0;
        }

        .input-group input {
            width: 100%;
            padding: 10px; 
            font-size: 0.9rem; 
            border: 1px solid #ccc;
            border-radius: 8px !important;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-group input:focus {
            border-color: #5F9EA0;
            box-shadow: 0 0 5px rgba(95, 158, 160, 0.5);
            outline: none;
        }

        .btn {
            width: 100%;
            padding: 8px; 
            font-size: 0.9rem; 
            color: #fff;
            background: #5F9EA0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn:hover {
            color: white;
            background: #3C9B9F;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #565e64;
        }

        .error {
            color: #a94442;
            background: #f2dede;
            padding: 8px; 
            margin-bottom: 10px; 
            border-radius: 8px;
        }

        .modal-content {
            border-radius: 12px;
        }

        .modal-header {
            background: #5F9EA0;
            color: #fff;
            border-radius: 12px 12px 0 0;
        }

        .modal-footer .btn-success {
            background: #5F9EA0;
        }

        .modal-footer .btn-success:hover {
            background:rgb(0, 117, 29);
        }
        .modal-footer .btn-danger:hover{
            background: rgb(148, 0, 0);
        }
    </style>

</head>
<body>
    <div class="main-container">
        <div class="header">
            <h2><i class="fas fa-cogs"></i> Admin Setup</h2>
        </div>
        <form method="POST" name="adminForm" onsubmit="return validateForm()" action="admin_setup.php">
            <div class="form-contents">
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Full Name: </label>
                    <input type="text" name="full_name" placeholder="Enter Surname, Firstname M.I." required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Username: </label>
                    <input type="text" name="username" placeholder="Enter atleast 6 characters." required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Password: </label>
                    <input type="password" name="password" placeholder="Enter atleast 8 alphanumeric character password." required>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email: </label>
                    <input type="email" name="email" placeholder="Enter a valid email." required>
                </div>
                <?php
                if (!empty($errors)) {
                    foreach ($errors as $error) {
                        echo "<div class='error'>$error</div>";
                    }
                } elseif (isset($error_message)) {
                    echo "<div class='error'>$error_message</div>";
                }
                ?>
                <div class="input-group">
                    <button type="submit" name="create_admin" class="btn">
                        <i class="fas fa-user-plus"></i> Create Admin
                    </button>
                </div>
                <div class="input-group">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#defaultAdminModal">
                        <i class="fas fa-user-shield"></i> Go with a Default Admin Account
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Default Admin Modal -->
    <div class="modal fade" id="defaultAdminModal" tabindex="-1" aria-labelledby="defaultAdminLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultAdminLabel"><i class="fas fa-exclamation-circle"></i> Default Admin Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>The default admin account will be created with the following credentials:</p>
                    <ul>
                        <li><strong>Username:</strong> admin</li>
                        <li><strong>Password:</strong> admin123</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <form method="POST" action="admin_setup.php">
                        <button type="submit" name="default_admin" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Continue
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

