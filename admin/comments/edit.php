<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");


$id = $_GET["id"] ?? null;

$view = $pdo->prepare("SELECT * FROM comments WHERE id = ?");
$view->execute([$id]);
$result = $view->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    die("Post not found!");
}


$stmt = $pdo->query("SELECT * FROM posts");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);




if ($_SERVER['REQUEST_METHOD'] == "POST") {

  $titel = trim($_POST["titel"]);
    $comment = trim($_POST["comment"]);
    $post_id = trim($_POST["post_id"]);
   
    $sql = $pdo->prepare("
        UPDATE comments
        SET name = ?,
            comment = ?,
            post_id = ?
        WHERE id = ?
    ");

    $sql->execute([
        $titel,
       $comment,
         $post_id,
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-chat-dots"></i></span> Comments Management</h1>
        <p>Edit a comment.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card" style="max-width: 880px">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit comment</div>
    <div class="card-body">
        <form enctype="multipart/form-data" method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">name</label>
                <input type="text" name="titel" value="<?= htmlspecialchars($result["name"] ?? '') ?>" class="form-control" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">posts</label>
                <select class="form-select" name="post_id" required>
                    <option value="">Select post</option>
                    <?php foreach ($categories as $category) { ?>
                        <option
                            value="<?= htmlspecialchars($category["id"]) ?>"
                            <?= ($result["post_id"] == $category["id"]) ? "selected" : "" ?>>
                            <?= htmlspecialchars($category["title"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Comment</label>
                <textarea name="comment" rows="3" class="form-control" required><?= htmlspecialchars($result["comment"] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="index.php" class="btn btn-light">Cancel</a>
                <button class="btn btn-primary px-4" type="submit"><i class="bi bi-check-lg me-1"></i> update</button>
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
