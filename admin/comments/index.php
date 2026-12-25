<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");

// Add new post
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $titel = trim($_POST["titel"]);
    $comment = trim($_POST["comment"]);
    $post_id = $_POST["post_id"];


    // Insert post
    $sql = $pdo->prepare(
        "INSERT INTO comments (name, comment, post_id) VALUES (?, ?, ?)"
    );

 $sql->execute([
        $titel,$comment,$post_id
    ]);

    header("Location: index.php");
    exit();
}

// Get all categories for select
$stmt = $pdo->query("SELECT * FROM posts");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all posts
$stmt = $pdo->query("
    SELECT comments.*, posts.title AS posts_name
    FROM comments
    LEFT JOIN posts ON comments.post_id = posts.id
");

$ruselt = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-chat-dots"></i></span> Comments Management</h1>
        <p>Review and moderate reader comments.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Add New comments</div>
    <div class="card-body">
        <form enctype="multipart/form-data" action="index.php" method="post" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">name</label>
                <input type="text" name="titel" class="form-control" placeholder="Reader name" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Comment</label>
                <input type="text" name="comment" class="form-control" placeholder="Write a comment" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">posts</label>
                <select class="form-select" name="post_id" required>
                    <option value="">Select posts</option>
                    <?php foreach ($posts as $category) { ?>
                        <option value="<?= htmlspecialchars($category["id"]) ?>">
                            <?= htmlspecialchars($category["title"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i> Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        All comments <span class="pill gray"><?= count($ruselt) ?></span>
    </div>
    <div class="card-body">
        <div class="table-wrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>name</th>
                        <th>Comment</th>
                        <th>posts</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$ruselt) { ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No comments yet.</td></tr>
                    <?php } ?>
                    <?php foreach ($ruselt as $value) { ?>
                        <tr>
                            <th><?= htmlspecialchars($value["id"]) ?></th>
                            <td class="fw-semibold"><?= htmlspecialchars($value["name"]) ?></td>
                            <td class="td-clip"><?= htmlspecialchars($value["comment"]) ?></td>
                            <td><span class="pill"><?= htmlspecialchars($value["posts_name"] ?? "No Category") ?></span></td>
                            <td>
                                <div class="row-actions justify-content-end">
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="edit.php?id=<?= htmlspecialchars($value["id"]) ?>"><i class="bi bi-pencil-square me-1"></i>EDIT</a>
                                    <a class="btn btn-outline-danger btn-sm" data-confirm="Delete this comment?"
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
