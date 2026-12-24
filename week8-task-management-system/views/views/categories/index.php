
<!DOCTYPE html>
<html>
<head>
    <title>Task Categories</title>
</head>
<body>

    <h1>Task Categories</h1>

    <ul>
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <li>
                    <?= htmlspecialchars($category['name']) ?>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No categories found.</p>
        <?php endif; ?>
    </ul>

</body>
</html>

