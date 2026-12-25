<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");

// Add new category
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);

  
        // Check if category already exists
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
        $check->execute([$name]);

            $sql = $pdo->prepare(
                "INSERT INTO categories (name, description) VALUES (?, ?)"
            );

            $sql->execute([$name, $description]);

            header("Location: index.php");
            exit();
        }
    

// Get all categories
$stmt = $pdo->query("SELECT * FROM categories");
$ruselt = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-grid"></i></span> Categories Management</h1>
        <p>Organise your articles into topics.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Add new category</div>
    <div class="card-body">
        <form action="index.php" method="post" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Programming" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Short description (optional)">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i> Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        All categories <span class="pill gray"><?= count($ruselt) ?></span>
    </div>
    <div class="card-body">
        <div class="table-wrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created at</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$ruselt) { ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No categories yet.</td></tr>
                    <?php } ?>
                    <?php foreach ($ruselt as $value) { ?>
                        <tr>
                            <th><?= htmlspecialchars($value["id"]) ?></th>
                            <td class="fw-semibold"><span class="pill"><?= htmlspecialchars($value["name"]) ?></span></td>
                            <td class="td-clip"><?= htmlspecialchars($value["description"]) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($value["created_at"]) ?></td>
                            <td>
                                <div class="row-actions justify-content-end">
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="edit.php?id=<?= htmlspecialchars($value["id"]) ?>"><i class="bi bi-pencil-square me-1"></i>EDIT</a>
                                    <a class="btn btn-outline-danger btn-sm" data-confirm="Delete this category?"
                                       href="delete.php?id=<?= htmlspecialchars($value["id"]) ?>"><i class="bi bi-trash me-1"></i>Remove</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll("a[data-confirm]").forEach(function (a) {
    a.addEventListener("click", function (e) { if (!confirm(a.dataset.confirm)) e.preventDefault(); });
});
</script>
</body>
</html>
