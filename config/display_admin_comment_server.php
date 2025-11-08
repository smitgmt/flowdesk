<?php
require('db_connect.php');

function getNameById($conn, $emp_id, $admin_id)
{
    if (!empty($emp_id)) {
        $query = "SELECT f_name, l_name FROM employee WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $emp_id);
    } else {
        $query = "SELECT f_name, l_name FROM admin_table WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $admin_id);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $name = "Unknown";
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['f_name'] . ' ' . $row['l_name'];
    }
    mysqli_stmt_close($stmt);
    return $name;
}

$sql = "SELECT * FROM comments ORDER BY comment_time_date DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $commenterName = getNameById($conn, $row['commentor_id_emp'], $row['commentor_id_admin']);
        $mentionName = getNameById($conn, $row['mention_id_emp'], $row['mention_id_admin']);
        $timeDate = $row['comment_time_date'];
        $comment = htmlspecialchars($row['comment']);
        $c_id = $row['c_id'];

        echo '
        <div class="table-responsive shadow box-area rounded-3">
            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <td class="big-cell fw-bold" colspan="2">' . $commenterName . '</td>
                        <td class="big-cell" colspan="2">' . $timeDate . '</td>
                    </tr>
                    <tr>
                        <td class="big-cell">' . '@' . $mentionName . '</td>
                        <td class="big-cell">' . $comment . '</td>
                        <td class="big-cell">
                            <a href="#?c_id=' . $c_id . '" class="text-primary">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                        </td>
                        <td class="big-cell">
                            <a href="../config/delete_admin_comment.php?c_id=' . $c_id . '&task_id=' . $task_id . '" class="text-danger" onclick="return confirm(\'Are you sure?\')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div><br>';
    }
} else {
    echo '<p>No comments found.</p>';
}
?>