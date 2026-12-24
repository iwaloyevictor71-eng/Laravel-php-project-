
<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
</head>
<body>

    <h1>My Tasks</h1>

    <a href="/tasks/create">Create New Task</a>

    <ul>
        <?php if (!empty($tasks)): ?>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <h3>
                        <?= htmlspecialchars($task['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($task['description'] ?? '') ?>
                    </p>

                    <p>
                        Status:
                        <?= htmlspecialchars($task['status']) ?>
                    </p>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No tasks found.</p>
        <?php endif; ?>
    </ul>

</body>
</html>

