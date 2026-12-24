
<!DOCTYPE html>
<html>
<head>
    <title>My Projects</title>
</head>
<body>

    <h1>My Projects</h1>

    <a href="/projects/create">Create New Project</a>

    <ul>
        <?php if (!empty($projects)): ?>
            <?php foreach ($projects as $project): ?>
                <li>
                    <h3>
                        <?= htmlspecialchars($project['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($project['description'] ?? '') ?>
                    </p>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No projects found.</p>
        <?php endif; ?>
    </ul>

</body>
</html>

