<?php
// Task 5: every employee next to their manager's name (self-join)
require_once 'auth.php';
require_once 'config.php';
include 'includes/header.php';

$sql = "SELECT e.name AS employee_name, m.name AS manager_name
        FROM employees e
        LEFT JOIN employees m ON e.manager_id = m.employee_id";
$result = $conn->query($sql);
?>
<div class="content">
<h2>Employees and Their Managers (Self-Join)</h2>
<table border="1" cellpadding="8">
<tr><th>Employee</th><th>Manager</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo htmlspecialchars($row['employee_name']); ?></td>
<td><?php echo $row['manager_name'] ? htmlspecialchars($row['manager_name']) : "No Manager"; ?></td>
</tr>
<?php } ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
