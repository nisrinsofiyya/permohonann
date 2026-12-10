
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan Cuti Sakit</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="text-end mb-3">
        <a href="index.php?sumber=session" class="btn btn-primary">Session</a>
        <a href="index.php?sumber=cookies" class="btn btn-primary">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn btn-primary">MySQL</a>
    </div>

    <h2 class="text-center mb-4">
        Borang Permohonan Cuti Sakit
    </h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="no_kp" class="form-control" maxlength="12" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Matrik</label>
            <input type="text" name="matrik" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Program <span class="text-danger">*</span></label>
            <input type="text" name="program" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh <span class="text-danger">*</span></label>
            <input type="date" name="tarikh" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tujuan <span class="text-danger">*</span></label>
            <textarea name="tujuan" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary mb-4">
            Submit
        </button>

    </form>

</div>

</body>
</html>
