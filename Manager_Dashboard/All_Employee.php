<?php
include('../config/all_employee_server.php');
session_name("admin_session");
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login/Admin_Login.php");
    exit();
}

$adminEmail = $_SESSION['user']['email'];
$adminFName = $_SESSION['user']['f_name'];
$adminLName = $_SESSION['user']['l_name'];
if (isset($_SESSION['message_upd_emp'])) {
    $msg = $_SESSION['message_upd_emp'];
    echo "<script>alert('$msg');</script>";
    unset($_SESSION['message_upd_emp']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>All Employee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="TaskBar_and_Navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
    <link rel="shortcut icon" href="../favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Task Manager" />
    <link rel="manifest" href="../favicon/site.webmanifest" />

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
            <?php include('../include/TaskBar_and_Dashboard.php'); ?>

            <div class="p-4">

                <div class="d-flex justify-content-between align-items-center mt-2 mt-md-0 m-3">
                    <div>
                        <h3 class="text-primary mb-3">All Employee</h3>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="Add_Employee.php"><button type="submit" name="add_btn" class="btn btn-primary btn-sm">Add Employee</button></a>
                        <input type="text" id="searchInput" class="form-control form-control-sm w-auto"
                            placeholder="Search" style="min-width: 200px;">
                    </div>
                </div>

                <table class="table table-bordered" id="myTable">
                    <thead class="table-primary text-center">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Edit</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <tr>
                            <?php

                            while ($row = mysqli_fetch_assoc($result)) {
                                ?>

                                <td>
                                    <?php echo $row['id']; ?>
                                </td>
                                <td><?php echo $row['f_name']; ?>
                                </td>
                                <td>
                                    <?php echo $row['l_name']; ?>
                                </td>
                                <td>
                                    <?php echo $row['email']; ?>
                                </td>


                                <td>
                                    <a href="#" class="text-success edit-btn" data-bs-toggle="modal"
                                        data-bs-target="#editModal" data-id="<?= $row['id'] ?>"
                                        data-fname="<?= $row['f_name'] ?>" data-lname="<?= $row['l_name'] ?>"
                                        data-email="<?= $row['email'] ?>" data-password="<?= $row['password'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </td>


                                <td>
                                    <a class="text-danger" href="?delete_id=<?php echo $row['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>

                            </tr>
                            <?php

                            }

                            ?>
                    </tbody>
                </table>
                <div class="d-flex justify-content-end align-items-center mb-3">
                    <nav>
                        <ul class="pagination pagination-sm justify-content-center">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                            </li>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>



            </div>
        </div>


    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="TaskBar_and_Navbar.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-btn');

            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    document.getElementById('edit-id').value = this.dataset.id;
                    document.getElementById('edit-f_name').value = this.dataset.fname;
                    document.getElementById('edit-l_name').value = this.dataset.lname;
                    document.getElementById('edit-email').value = this.dataset.email;
                    document.getElementById('edit-password').value = '';
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('editForm');
            const passwordField = document.getElementById('edit-password');
            let passwordTouched = false;

            passwordField.addEventListener('focus', () => {
                passwordTouched = true;
            });


            form.addEventListener('submit', function () {
                if (!passwordTouched || !passwordField.value.trim()) {
                    passwordField.disabled = true;
                }
            });


            const editModal = document.getElementById('editModal');
            editModal.addEventListener('hidden.bs.modal', () => {
                passwordField.disabled = false;
                passwordTouched = false;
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



</body>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Employee Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <form id="editForm" action="../config/update_employee.php" method="post">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="mb-3">
                        <label for="edit-f_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="edit-f_name" name="f_name">
                    </div>
                    <div class="mb-3">
                        <label for="edit-l_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="edit-l_name" name="l_name">
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit-email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="edit-password" class="form-label">Password</label>
                        <input type="text" class="form-control" id="edit-password" name="password_"
                            autocomplete="new-password">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>


</html>