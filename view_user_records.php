<!DOCTYPE html>
<?php 
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        *{
           box-sizing: content-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-height: 80%;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            padding: 20px 30px;
            overflow: hidden;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #007acc;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .header h2 i {
            color: #007acc;
        }

        .table-wrapper {
            max-height: 60vh;
            overflow-y: auto;
            overflow-x: visible;
            border-radius: 12px;
            border: 1px solid #ddd;
            box-shadow: 0px 4px 6px -6px #000000ad;
            transition: all 200ms ease-in-out;
        }

        .table-wrapper:hover{
          transform: translateY(-5px);
          box-shadow: 0px 9px 6px -6px #000000ad;
        }

        table {
            background-color: white;
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #007acc;
            position: sticky;
            top: 0; 
            color: white;
            z-index: 1; 
        }

        table thead th {
            padding: 12px 15px;
            text-align: left;
        }

        table tbody tr {
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tbody tr:hover {
            background: #e6f7ff;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        table tbody td {
            padding: 12px 15px;
        }


        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-edit {
            background: #007acc;
            color: white;
        }

        .btn-edit:hover {
            background: #005fa3;
        }

        .btn-delete {
            background: #d9534f;
            color: white;
        }

        .btn-delete:hover {
            background: #b52b27;
        }

        .pagination {
            text-align: center;
            margin: 20px 0;
        }

        .pagination a {
            color: #007acc;
            margin: 0 5px;
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .pagination a:hover {
            background: #007acc;
            color: white;
        }

        .pagination .active {
            background: #007acc;
            color: white;
            border-color: #007acc;
        }

        .back-to-home{
          position: fixed;
          top: 20px;
          left: 20px;
          border: 2px solid crimson;
          padding: 8px 15px;
          text-decoration: none;
          border-radius: 5px;
          background-color: crimson;
          color: white;
          font-weight: bolder;
          transition: all 250ms ease-in-out;
        }
        .back-to-home i{
          margin-right: 5px;
        }
        .back-to-home:hover{
          background-color: white;
          color: crimson
        }
    </style>
    <title>View User Records</title>
</head>
<body>
    <a href="index.php" class="back-to-home"><i class="fas fa-home"></i>Back to Home</a>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-users"></i> View User Records</h2>
        </div>
        <div class="table-wrapper">
          <table>
              <thead>
                  <tr>
                      <th><i class="fas fa-id-badge"></i> User ID</th>
                      <th><i class="fas fa-user-tag"></i> User Type</th>
                      <th><i class="fas fa-id-card"></i> USN</th>
                      <th><i class="fas fa-user"></i> Username</th>
                      <th><i class="fas fa-lock"></i> Password</th>
                      <th><i class="fas fa-user-tie"></i> Full Name</th>
                      <th><i class="fas fa-envelope"></i> Email</th>
                      <th><i class="fas fa-clock"></i> Time Created</th>
                      <th><i class="fas fa-tools"></i> Actions</th>
                  </tr>
              </thead>
              <tbody>
                  <?php
                  include 'db_connection.php';

                  
                  $results_per_page = 10;
                  $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                  $start_from = ($page - 1) * $results_per_page;

                  
                  $sql = "SELECT * FROM users LIMIT $start_from, $results_per_page";
                  $result = $conn->query($sql);

                  if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td>" . $row['user_id'] . "</td>";
                          echo "<td>" . htmlspecialchars($row['usertype']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['usn']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                          echo "<td>********</td>"; 
                          echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                          echo "<td>" . $row['time_created'] . "</td>";
                          echo "<td>
                                  <button class='btn btn-edit'><i class='fas fa-edit'></i> Edit</button>
                                  <button class='btn btn-delete'><i class='fas fa-trash'></i> Delete</button>
                                </td>";
                          echo "</tr>";
                      }
                  } else {
                      echo "<tr><td colspan='9' style='text-align:center;'>No records found</td></tr>";
                  }

                  
                  $sql_total = "SELECT COUNT(user_id) AS total FROM users";
                  $result_total = $conn->query($sql_total);
                  $total_records = $result_total->fetch_assoc()['total'];
                  $total_pages = ceil($total_records / $results_per_page);

                  $conn->close();
                  ?>
              </tbody>
          </table>
        </div>
        <div class="pagination">
            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                echo "<a href='view_user_records.php?page=$i' class='" . ($i === $page ? "active" : "") . "'>$i</a>";
            }
            ?>
        </div>
    </div>
    <!-- Modal HTML -->
    <div id="confirmation-modal" class="hidden">
        <div class="modal-content">
            <h3 id="modal-title"></h3>
            <p id="modal-message"></p>
            <div class="modal-actions">
                <button id="modal-cancel" class="btn btn-cancel">Cancel</button>
                <button id="modal-confirm" class="btn btn-confirm">Confirm</button>
            </div>
        </div>
    </div>
    <style>
      #confirmation-modal {
          position: fixed;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          background: rgba(0, 0, 0, 0.5);
          display: flex;
          justify-content: center;
          align-items: center;
          z-index: 1000;
      }

      #confirmation-modal.hidden {
          display: none;
      }

      .modal-content {
          background: white;
          border-radius: 10px;
          padding: 20px;
          width: 400px;
          text-align: center;
          box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      }

      .modal-actions {
          margin-top: 20px;
          display: flex;
          justify-content: space-around;
      }

      .modal-actions .btn {
          padding: 10px 20px;
          border-radius: 5px;
          cursor: pointer;
      }

      .modal-actions .btn-cancel {
          background: #d9534f;
          color: white;
      }

      .modal-actions .btn-cancel:hover {
          background: #b52b27;
      }

      .modal-actions .btn-confirm {
          background: #007acc;
          color: white;
      }

      .modal-actions .btn-confirm:hover {
          background: #005fa3;
      }
    </style>
</body>
<script>
$(document).ready(function () {
    
    $('.btn-delete').click(function () {
        const userId = $(this).closest('tr').find('td:first').text(); 
        showModal('Delete User', 'Are you sure you want to delete this user?', function () {
            $.ajax({
                url: 'delete_user.php',
                type: 'POST',
                data: { user_id: userId },
                success: function (response) {
                    if (response === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'User Deleted',
                            text: 'The user has been successfully deleted.',
                        }).then(() => {
                            location.reload(); 
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete the user. Please try again.',
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred.',
                    });
                },
            });
        });
    });

    
    
    
    
    
});


function showModal(title, message, onConfirm) {
    $('#modal-title').text(title);
    $('#modal-message').html(message);
    $('#confirmation-modal').removeClass('hidden');

    
    $('#modal-cancel').off('click').on('click', function () {
        $('#confirmation-modal').addClass('hidden');
    });

    $('#modal-confirm').off('click').on('click', function () {
        $('#confirmation-modal').addClass('hidden');
        onConfirm();
    });
}
</script>
</html>
