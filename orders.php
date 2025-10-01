<?php
include "../includes/header.php";
require_once "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT id, total, status, created_at 
    FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8">
  <title>Вашите поръчки</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container">
  <h2 class="mb-4 display-4 text-center text-white">Вашите поръчки</h2>
  <table class="table table-bordered table-striped">
    <thead class="thead-dark border-solid">
      <tr class="text-center">
        <th>ID</th>
        <th>Потребител</th>
        <th>Обща сума</th>
        <th>Статус</th>
        <th>Дата и час</th>
      </tr>
    </thead>
    <tbody class="text-white">
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="text-center">
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($_SESSION['username']); ?></td>
          <td><?php echo number_format($row['total'], 2); ?> лв.</td>
          <td><?php echo $row['status']; ?>Очаква потвърждение от <span style ="color:lightgreen;">администратор</span></td>
          <td><?php echo $row['created_at']; ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
