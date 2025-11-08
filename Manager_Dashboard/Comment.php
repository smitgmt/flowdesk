<?php require('../config/db_connect.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
  body {
    overflow-x: hidden;
  }
</style>
</head>

<body>
    <form action="../config/add_task_server.php" method="post" enctype="multipart/form-data" class=" row p-4 d-flex justify-content-center">
        

        <div class="col-8 shadow box-area rounded-4 p-3">
            <div class="mb-3 ">
            <a><i class="bi bi-arrow-left-circle-fill"> Back</i></a>
        </div>
            <div class="row mb-3">
                <div class="col-12 col-md-6 col-xl-6" style="position: relative; z-index: 999;">
                    <label for="employee_id" class="form-label m-1">Employee</label>
                    <select id="employeeDropdown" name="employee_id" class="form-select emp" required>

                        <option value="" disabled selected>Select Employee</option>
                        <?php
                            $result = $conn->query("SELECT id, CONCAT(f_name, ' ', l_name) AS full_name FROM employee ORDER BY id");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['id'] . " : " . htmlspecialchars($row['full_name']) . "</option>";

                            }
                            ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-6">
                    <label for="title" class="form-label m-1">Task Title</label>
                    <input type="text" name="title" class="form-control bg-light" id="input1"
                        placeholder="Enter the title" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title" class="form-label m-1">Assined By</label>
                    <input type="text" name="assigned_by" class="form-control bg-light" id="assigned_by"
                        placeholder="Enter the title" value="" readonly>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label m-1">Description</label>
                <textarea name="description" class="form-control bg-light" id="description"
                    placeholder="Enter description" required> </textarea>
            </div>


            <div class="mb-4">
                <label for="file" class="form-label m-1">Attachments</label>
                <input name="file" class="form-control bg-light" type="file" id="formFile">
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="datetime" class="form-label m-1">Dead Line</label>
                    <input name="deadline" type="datetime-local" class="form-control bg-light" id="datetime" required>
                </div>


                <div class="col-md-4">
                    <label for="datetime" class="form-label m-1">Priority</label>
                    <select name="priority" class="form-select bg-light" id="dropdown2" required>
                        <option selected disabled>Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="datetime" class="form-label m-1">Status</label>
                    <select name="status" class="form-select bg-light" id="dropdown3" required>
                        <option selected disabled>Status</option>
                        <option>Pending</option>
                        <option>In Progress</option>
                        <option>Review</option>
                        <option>Completed</option>
                    </select>
                </div>

            </div>
            <button type="submit" name="add_btn" class="btn btn-primary">Add</button>
        </div>

        <div class="col-4 shadow box-area rounded-4 p-3 ms-3">
            <h3 class="text-primary" >Comment</h3>
        </div>

        
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const choices = new Choices('#employeeDropdown', {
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