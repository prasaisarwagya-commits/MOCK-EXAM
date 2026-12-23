<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$where = [];
$params = [];

if ($search !== '') {
    if ($filter === 'petName') {
        $where[] = 'm.petName LIKE :search';
    } elseif ($filter === 'species') {
        $where[] = 'm.species LIKE :search';
    } else {
        $where[] = '(m.petName LIKE :search OR m.species LIKE :search)';
    }
    $params['search'] = '%' . $search . '%';
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$sql = 'SELECT m.pet_id, m.petName, m.species FROM exam_pets m'
     . $whereSql
     . ' ORDER BY m.pet_id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pet Information</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pets</h1>

    <form method="get" action="index.php" class="filter-bar">
        <input type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
        <select name="filter">
            <option value="">All</option>
            <option value="petName" <?= $filter === 'petName' ? 'selected' : '' ?>>Pet Name</option>
            <option value="species" <?= $filter === 'species' ? 'selected' : '' ?>>Species</option>
        </select>
        <button type="submit">Search</button>
    </form>

    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Pet Name</th>
                <th>Species</th>
            </tr>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['petName']) ?></td>
                    <td><?= htmlspecialchars($row['species']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
