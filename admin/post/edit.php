
<?php
include("../inc/header.php");
include("../inc/nav.php");
include("../../config/db.php");


$id = $_GET["id"] ?? null;

if (!$id) {
    die("Post ID not found!");
}


$view = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$view->execute([$id]);
$result = $view->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    die("Post not found!");
}


$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


$uploadDir = __DIR__ . "/uploads/";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $titel = trim($_POST["titel"]);
    $contant = trim($_POST["contant"]);
    $category_id = trim($_POST["category_id"]);

   
    $imageName = $result["image"];

    
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        $originalName = basename($_FILES["image"]["name"]);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions)) {
            die("Invalid image format!");
        }

        

        $newImageName = uniqid() . "_" . time() . "." . $extension;

        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uploadPath = $uploadDir . $newImageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            die("Image upload failed!");
        }

       
        if (!empty($result["image"])) {
            $oldImagePath = $uploadDir . basename($result["image"]);

            if (is_file($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $imageName = $newImageName;

    } elseif ($_FILES["image"]["error"] != 4) {
        die("Error uploading image!");
    }

    $sql = $pdo->prepare("
        UPDATE posts
        SET title = ?,
            content = ?,
            image = ?,
            category_id = ?
        WHERE id = ?
    ");

    $sql->execute([
        $titel,
        $contant,
        $imageName,
        $category_id,
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-file-earmark-text"></i></span> Post Management</h1>
        <p>Update the article details and image.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card" style="max-width: 960px">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Post</div>
    <div class="card-body p-4">
        <form enctype="multipart/form-data" action="edit.php?id=<?= htmlspecialchars($id) ?>" method="post" class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="titel" value="<?= htmlspecialchars($result["title"] ?? '') ?>"
                       class="form-control" placeholder="Enter post title" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= htmlspecialchars($category["id"]) ?>"
                            <?= ($result["category_id"] == $category["id"]) ? "selected" : "" ?>>
                            <?= htmlspecialchars($category["name"]) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Content</label>
                <textarea name="contant" rows="6" class="form-control" placeholder="Write post content..." required><?= htmlspecialchars($result["content"] ?? '') ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Image</label>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <?php if (!empty($result["image"])) { ?>
                        <img src="uploads/<?= htmlspecialchars(rawurlencode($result["image"])) ?>" width="100" height="100"
                             class="border" style="object-fit: cover; border-radius: 12px;" alt="Post Image">
                    <?php } else { ?>
                        <div class="thumb-none" style="width:100px;height:100px;border-radius:12px"><small>No Image</small></div>
                    <?php } ?>
                    <div class="flex-grow-1">
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">Leave empty to keep the current image.</div>
                    </div>
                </div>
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
