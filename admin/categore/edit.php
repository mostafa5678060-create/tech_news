<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");

$id = $_GET["id"];

// Get category
$view = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$view->execute([$id]);
$result = $view->fetch();

if (!$result) {
    die("Category not found!");
}

// Update category
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);

    $sql = $pdo->prepare(
        "UPDATE categories SET name = ?, description = ? WHERE id = ?"
    );

    $sql->execute([$name, $description, $id]);

    header("Location: index.php");
    exit();
}
?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-grid"></i></span> Categories Management</h1>
        <p>Edit category details.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card" style="max-width: 880px">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Category</div>
    <div class="card-body">
        <form action="" method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($result["name"]) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" name="description" value="<?= htmlspecialchars($result["description"]) ?>" class="form-control">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="index.php" class="btn btn-light">Cancel</a>
                <button class="btn btn-primary px-4" type="submit"><i class="bi bi-check-lg me-1"></i> Update</button>
            </div>
        </form>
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
