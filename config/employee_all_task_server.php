<?php
include('db_connect.php');

if (!isset($_SESSION['employee_logged_in'])) {
    header("Location: ../login/Employee_Login.php");
    exit();
}
$employeeName = $_SESSION['employee']['name'];
$employeeEmail = $_SESSION['employee']['email'];

$employee_id = $_SESSION['employee']['employee_id'];


if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM tasks WHERE task_id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {

        echo "<script>location.href=location.pathname;</script>";
        exit;
    } else {
        echo "<tr><td colspan='8'>Error deleting task.</td></tr>";
    }

    $stmt->close();
}



$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;


$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM Tasks WHERE employee_id = ?");
$countStmt->bind_param("i", $employee_id);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalTasks = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalTasks / $limit);


$sql = "SELECT 
            t.task_id,
            t.task_title,
            CONCAT(e.f_name, ' ', e.l_name) AS assigned_to,
            t.priority,
            t.status,
            t.attachment_name,
            t.employee_id,
            t.description,
            t.deadline,
            t.assigned_by
        FROM Tasks t
        JOIN employee e ON t.employee_id = e.id
        WHERE t.employee_id = ?
        ORDER BY t.task_id DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $employee_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
function getStatusBadge($status) {
    $badgeClass = '';

    switch (strtolower($status)) {
        case 'pending':
            $badgeClass = 'bg-danger'; 
            break;
        case 'review':
            $badgeClass = 'bg-primary'; 
            break;
        case 'completed':
            $badgeClass = 'bg-success'; 
            break;
        case 'in progress':
            $badgeClass = 'bg-warning text-dark'; 
            break;
        default:
            $badgeClass = 'bg-secondary'; 
    }

    return "<span class='badge $badgeClass'>" . htmlspecialchars($status) . "</span>";
}


$sr_no = $offset+1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['employee_id'] != $employee_id) {
            continue; 
            
        }

        echo "<tr>
                <td>{$sr_no}</td>
                <td>" . htmlspecialchars($row['task_title']) . "</td>
                <td>" . htmlspecialchars($row['assigned_by']) . "</td>
                <td>" . htmlspecialchars($row['priority']) . "</td>
                <td>" . htmlspecialchars($row['deadline']) . "</td>
                <td>" . getStatusBadge($row['status']) . "</td>
                <td>";
        if (!empty($row['attachment_name'])) {
            echo "<a href='../config/download_task.php?task_id={$row['task_id']}' target='_blank'><i class='bi bi-file-pdf'></i></a>";
        } else {
            echo "No Attachment";
        }
        echo "</td>
                <td>
                    <a href='Employee_task_edit.php?task_id=" . urlencode($row['task_id']) . "' class='text-success'>
                   <i class='bi bi-pencil-square'></i></a>
                </td>
              </tr>";
        $sr_no++;
    }
} else {
    echo "<tr><td colspan='8'>No tasks found.</td></tr>";
}

?>
