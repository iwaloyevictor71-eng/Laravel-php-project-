
<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>
</head>
<body>

    <h1>Edit Project</h1>

    <form action="/projects/update" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string) $project['id']) ?>">

        <label>Project Name:</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($project['name']) ?>" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>

        <br><br>

        <button type="submit">Update Project</button>

    </form>

</body>
</html>

