<?php
session_name("admin_session");
session_start();
require('../config/db_connect.php');

if (!isset($_SESSION['user'])) {
    header("Location: ../login/Admin_Login.php");
    exit();
}

$adminEmail = $_SESSION['user']['email'];
$adminFName = $_SESSION['user']['f_name'];
$adminLName = $_SESSION['user']['l_name'];
$adminName = $adminFName . ' ' . $adminLName;


$task_id = $_GET['task_id'];
$stmt = $conn->prepare("SELECT * FROM tasks WHERE task_id = ?");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
    <link rel="shortcut icon" href="../favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
    <link rel="manifest" href="../favicon/site.webmanifest" />

    <script src="https://cdn.tiny.cloud/1/ysd2gwuj1pcrbrelablb74a7rrqzsk6e58570fkw1dfppkr5/tinymce/7/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#description'
        });
    </script>

    <style>
        body {
            overflow-x: hidden;
        }

        .box-area {
            min-height: 100%;
        }
    </style>
</head>

<body>
    <form id="editTaskForm" action="../config/update_task_server.php" enctype="multipart/form-data" method="POST"
        class="p-4">
        <div class="d-flex justify-content-center">
            <div class="col-8 shadow box-area rounded-4 p-3">
                <div class="mb-3 fs-4 fw-bold text-primary text-decoration-none">
                    <a href="All_Task.php">
                        <i class="bi bi-arrow-left-circle-fill text-primary"></i> Back
                    </a>
                </div>

                <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">

                <div class="row mb-3">
                    <div class="col-12 col-md-6 col-xl-6" style="position: relative; z-index: 999;">
                        <label for="employee_id" class="form-label m-1">Employee</label>
                        <select id="employeeDropdown" name="employee_id" class="form-select" required>
                            <option value="" disabled>Select Employee</option>
                            <?php
                            $result = $conn->query("SELECT id, CONCAT(f_name, ' ', l_name) AS full_name FROM employee ORDER BY id");
                            while ($row = $result->fetch_assoc()) {
                                $selected = $row['id'] == $task['employee_id'] ? 'selected' : '';
                                echo "<option value='{$row['id']}' $selected>{$row['id']} : " . htmlspecialchars($row['full_name']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-6">
                        <label for="title" class="form-label m-1">Task Title</label>
                        <input type="text" name="title" class="form-control bg-light"
                            value="<?= htmlspecialchars($task['task_title']) ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="assigned_by" class="form-label m-1">Assigned By</label>
                        <input type="text" name="assigned_by" class="form-control bg-light" value="<?= $adminName ?>"
                            readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label m-1">Description</label>
                    <textarea name="description" class="form-control bg-light" id="description"
                        required><?= htmlspecialchars($task['description']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="file" class="form-label m-1">Attachments</label>
                    <input name="file" class="form-control bg-light" type="file" id="formFile">
                    <?php if (!empty($task['attachment_name'])): ?>
                        <div class="mb-3">
                            <a href="../config/download_task.php?task_id=<?= urlencode($task['task_id']) ?>"
                                target="_blank">Current Attachment</a>
                        </div>
                    <?php else: ?>
                        <div class="mb-3 text-muted">No Attachment</div>
                    <?php endif; ?>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="datetime" class="form-label m-1">Deadline</label>
                        <input name="deadline" type="datetime-local" class="form-control bg-light"
                            value="<?= date('Y-m-d\TH:i', strtotime($task['deadline'])) ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label for="priority" class="form-label m-1">Priority</label>
                        <select name="priority" class="form-select bg-light" required>
                            <option disabled>Priority</option>
                            <option <?= $task['priority'] == 'High' ? 'selected' : '' ?>>High</option>
                            <option <?= $task['priority'] == 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option <?= $task['priority'] == 'Low' ? 'selected' : '' ?>>Low</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label m-1">Status</label>
                        <select name="status" class="form-select bg-light" required>
                            <option disabled>Status</option>
                            <option <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option <?= $task['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option <?= $task['status'] == 'Review' ? 'selected' : '' ?>>Review</option>
                            <option <?= $task['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="update_btn" class="btn btn-primary">Update Task</button>
            </div>

    </form>





    <form action="../config/admin_comment_server.php" method="POST" enctype="multipart/form-data"
        class="col-4 shadow box-area rounded-4 p-3 ms-3 d-flex flex-column" style="height: 100%;">

        <h3 class="text-primary mb-3">Comments</h3>


        <div class="scroll-box mb-3 flex-grow-1 overflow-auto border rounded p-2"
            style="max-height: 450px; background-color: #f8f9fa;">

     
               
                    <?php include('../config/display_admin_comment_server.php'); ?>
            
       

        </div>

        <div class="d-flex gap-2 align-items-center">

            <div class="flex-shrink-0" style="min-width: 150px;">
                <select id="employeeDropdown1" name="comment_employee_id" class="form-select emp"
                    data-placeholder="Select User" required>
                    <option value=""></option>
                    <?php
                    $empResult = $conn->query("SELECT id, CONCAT(f_name, ' ', l_name) AS full_name FROM employee ORDER BY id");
                    while ($row = $empResult->fetch_assoc()) {
                        $value = 'emp_' . $row['id'];
                        $selected = $isEdit && $value == $task['employee_id'] ? 'selected' : '';
                        echo "<option value='$value' $selected>@Emp {$row['id']} : " . htmlspecialchars($row['full_name']) . "</option>";
                    }

                    $adminResult = $conn->query("SELECT id, CONCAT(f_name, ' ', l_name) AS full_name FROM admin_table ORDER BY id");
                    while ($row = $adminResult->fetch_assoc()) {
                        $value = 'admin_' . $row['id'];
                        $selected = $isEdit && $value == $task['employee_id'] ? 'selected' : '';
                        echo "<option value='$value' $selected>@Admin {$row['id']} : " . htmlspecialchars($row['full_name']) . "</option>";
                    }
                    ?>
                </select>

            </div>

            <div class="flex-grow-1">
                <textarea name="comment" class="form-control bg-light" placeholder="Write comment..."></textarea>
            </div>

            <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">

            <div class="flex-shrink-0">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </form>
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
        document.addEventListener('DOMContentLoaded', function () {
            const choices = new Choices('#employeeDropdown1', {
                searchEnabled: true,
                itemSelectText: '',
                shouldSort: true
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>