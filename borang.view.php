<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 500px;">

    <div class="d-flex justify-content-end gap-2 mb-4">
        <?php foreach (["session" => "Session", "cookies" => "Cookies", "mysql" => "MySQL"] as $key => $label): ?>
            <a href="?mode=<?= $key ?>"
               class="btn <?= $mode === $key ? "btn-primary" : "btn-outline-primary" ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <h1 class="title">Borang Permohonan</h1>

    <?php if ($submitted): ?>
        <div class="alert alert-success">
            <strong>Terima kasih, permohonan anda telah dihantar!</strong>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form action="?mode=<?= $mode ?>" method="post">
        <input type="hidden" name="mode" value="<?= $mode ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Nama:</label>
            <input type="text" id="name" name="name" class="form-control" maxlength="100"
                   value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Emel:</label>
            <input type="email" id="email" name="email" class="form-control" maxlength="150"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Mesej:</label>
            <textarea id="message" name="message" class="form-control" rows="3" required><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Hantar</button>
    </form>

    <hr class="my-4">

    <p class="text-muted"><?= $notes[$mode] ?></p>

    <?php if ($mode !== "mysql"): ?>
        <?php if ($stored): ?>
            <div class="card card-body">
                <strong>Data tersimpan (<?= $mode === "session" ? "Session" : "Cookies" ?>)</strong>
                <div>Nama: <?= htmlspecialchars($stored["name"], ENT_QUOTES, "UTF-8") ?></div>
                <div>Emel: <?= htmlspecialchars($stored["email"], ENT_QUOTES, "UTF-8") ?></div>
                <div>Mesej: <?= nl2br(htmlspecialchars($stored["message"], ENT_QUOTES, "UTF-8")) ?></div>
            </div>
        <?php else: ?>
            <p>Tiada data tersimpan.</p>
        <?php endif; ?>
    <?php else: ?>
        <?php if ($records): ?>
            <strong>5 rekod terkini (MySQL)</strong>
            <?php foreach ($records as $r): ?>
                <div class="card card-body mt-2">
                    <div><?= htmlspecialchars($r["name"], ENT_QUOTES, "UTF-8") ?>
                        (<?= htmlspecialchars($r["email"], ENT_QUOTES, "UTF-8") ?>)</div>
                    <div><?= nl2br(htmlspecialchars($r["message"], ENT_QUOTES, "UTF-8")) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($r["created_at"], ENT_QUOTES, "UTF-8") ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tiada rekod dalam pangkalan data.</p>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>
