<?php
include('../config/db_connect.php');

session_name("user_session");
session_start();
if (!isset($_SESSION['employee_logged_in'])) {
  header("Location: ../login/Employee_Login.php");
  exit();
}
$employeeName = $_SESSION['employee']['name'];
$employeeEmail = $_SESSION['employee']['email'];

$employee_id = $_SESSION['employee']['employee_id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Assigned Task</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../include/Employee_TaskBar_and_Navbar.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="../favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
  <link rel="shortcut icon" href="../favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
  <meta name="apple-mobile-web-app-title" content="Task Manager" />
  <link rel="manifest" href="../favicon/site.webmanifest" />

  <script src="https://cdn.tiny.cloud/1/ysd2gwuj1pcrbrelablb74a7rrqzsk6e58570fkw1dfppkr5/tinymce/7/tinymce.min.js"
    referrerpolicy="origin"></script>
  <script>
    tinymce.init({
      selector: '#description'
    });
  </script>
  <style>
    .slide .nav-link {
      border-radius: 8px;
      padding: 10px;
      transition: all 0.3s ease;
    }

    .slide .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15) !important;
      box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1) !important;
    }

    .slide .nav-link:hover i {
      color: #87CEEB !important;
    }

    .slide .nav-link.active {
      background-color: rgba(255, 255, 255, 0.15) !important;
      box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1) !important;
      border-radius: 8px;
      padding: 10px;
      color: #87CEEB !important;
      transition: all 0.3s ease;
    }

    .slide .nav-link.active i {
      color: #87CEEB !important;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row flex-wrap">
      <?php include('../include/Employee_TaskBar_and_Dashboard.php'); ?>

      <div class="p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="text-primary mb-3">Assigned Task</h3>
          <input type="text" id="searchInput" class="form-control form-control-sm w-auto" placeholder="Search">
        </div>


        <table class="table table-bordered" id="myTable">
          <thead class="table-primary text-center">
            <tr>
              <th scope="col">Sr. No.</th>
              <th scope="col">Task Name</th>
              <th scope="col">Assigned By</th>
              <th scope="col">Priority</th>
              <th scope="col">Deadline</th>
              <th scope="col">Status</th>
              <th scope="col">Attachment</th>
              <th scope="col">Edit</th>
            </tr>
          </thead>
          <tbody class="text-center">

            <?php include('../config/employee_all_task_server.php'); ?>
          </tbody>
        </table>

        <div class="d-flex justify-content-end align-items-center mb-3">
          <nav>
            <ul class="pagination pagination-sm justify-content-center mt-3">
              <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
              </li>

              <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                  <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
              <?php endfor; ?>

              <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>


  </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const choices = new Choices('#employeeDropdown', {
        searchEnabled: true,
        itemSelectText: '',
        shouldSort: true
      });
    });
  </script>



  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll("#myTable tbody tr");

      rows.forEach(row => {
        const cells = row.querySelectorAll("td");
        let matchFound = false;

        cells.forEach(cell => {
          if (cell.textContent.toLowerCase().includes(filter)) {
            matchFound = true;
          }
        });

        row.style.display = matchFound ? "" : "none";
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../include/Employee_TaskBar_and_Navbar.js"></script>
</body>
</html>