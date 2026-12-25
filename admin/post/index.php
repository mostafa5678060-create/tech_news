
<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");

// Add new post
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $titel = trim($_POST["titel"]);
    $contant = trim($_POST["contant"]);
    $category_id = trim($_POST["category_id"]);

    // Default image
    $imageName = null;

    // Upload image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        // Only allow real image extensions and avoid overwriting existing files
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo(basename($_FILES["image"]["name"]), PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions)) {
            die("Invalid image format!");
        }

        $imageName = uniqid() . "_" . time() . "." . $extension;
        $uploadPath = "uploads/" . $imageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            die("Image upload failed!");
        }
    }

    // Insert post
    $sql = $pdo->prepare(
        "INSERT INTO posts (title, content, image, category_id )
         VALUES (?, ?, ?, ?)"
    );

    $sql->execute([
        $titel,
        $contant,
        $imageName,
        $category_id
    ]);

    // header("Location: index.php");
    // exit();
}

// Get all categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all posts
$stmt = $pdo->query("
    SELECT posts.*, categories.name AS category_name
    FROM posts
    LEFT JOIN categories ON posts.category_id = categories.id
");

$ruselt = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all comments with post_id
$sql = $pdo->query("
    SELECT comment, post_id
    FROM comments
");

$comments = $sql->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-file-earmark-text"></i></span> Posts Management</h1>
        <p>Create, edit and remove news articles.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Add New Post</div>
    <div class="card-body">
        <form enctype="multipart/form-data" action="index.php" method="post" class="row g-3 align-items-end">

            <div class="col-md-6 col-xl-3">
                <label class="form-label">Title</label>
                <input type="text" name="titel" class="form-control" placeholder="Post title" required>
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">Content</label>
                <input type="text" name="contant" class="form-control" placeholder="Short content" required>
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= htmlspecialchars($category["id"]) ?>"><?= htmlspecialchars($category["name"]) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary px-4" type="submit"><i class="bi bi-plus-lg me-1"></i> Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        All Posts <span class="pill gray"><?= count($ruselt) ?></span>
    </div>
    <div class="card-body">
        <div class="table-wrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Category</th>
                        <th>Comments</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$ruselt) { ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No posts yet.</td></tr>
                    <?php } ?>
                    <?php foreach ($ruselt as $post) {
                        $count = 0;
                        foreach ($comments as $c) { if ($c["post_id"] == $post["id"]) { $count++; } }
                    ?>
                        <tr>
                            <th><?= htmlspecialchars($post["id"]) ?></th>
                            <td>
                                <?php if (!empty($post["image"])) { ?>
                                    <img class="thumb" src="uploads/<?= htmlspecialchars(rawurlencode($post["image"])) ?>" alt="">
                                <?php } else { ?>
                                    <div class="thumb-none"><i class="bi bi-image"></i></div>
                                <?php } ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($post["title"]) ?></td>
                            <td class="td-clip"><?= htmlspecialchars($post["content"]) ?></td>
                            <td><span class="pill"><?= htmlspecialchars($post["category_name"] ?? "No Category") ?></span></td>
                            <td><span class="pill gray"><i class="bi bi-chat-dots me-1"></i><?= $count ?></span></td>
                            <td>
                                <div class="row-actions justify-content-end">
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="edit.php?id=<?= htmlspecialchars($post["id"]) ?>"><i class="bi bi-pencil-square me-1"></i>EDIT</a>
                                    <a class="btn btn-outline-danger btn-sm" data-confirm="Delete this post?"
                                       href="delete.php?id=<?= htmlspecialchars($post["id"]) ?>"><i class="bi bi-trash me-1"></i>Remove</a>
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
