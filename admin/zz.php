<?php
include("inc/header.php");
include("inc/nav.php");
include("../config/db.php");

$postsCount = (int) $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$catsCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$commentsCount = (int) $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

$recent = $pdo->query("
    SELECT posts.*, categories.name AS category_name
    FROM posts LEFT JOIN categories ON posts.category_id = categories.id
    ORDER BY posts.id DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="page-head">
    <div>
        <h1><span class="ico"><i class="bi bi-speedometer2"></i></span> Dashboard Overview</h1>
        <p>A quick look at everything on Tech News.</p>
    </div>
    <a class="btn btn-primary" href="post/index.php"><i class="bi bi-plus-lg me-1"></i> New post</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat">
        <div class="ic b"><i class="bi bi-file-earmark-text"></i></div>
        <div><div class="num"><?= $postsCount ?></div><div class="lbl">Posts</div></div>
    </div></div>
    <div class="col-md-4"><div class="card stat">
        <div class="ic v"><i class="bi bi-grid"></i></div>
        <div><div class="num"><?= $catsCount ?></div><div class="lbl">Categories</div></div>
    </div></div>
    <div class="col-md-4"><div class="card stat">
        <div class="ic g"><i class="bi bi-chat-dots"></i></div>
        <div><div class="num"><?= $commentsCount ?></div><div class="lbl">Comments</div></div>
    </div></div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Latest posts
                <a href="post/index.php" class="small fw-semibold">View all</a>
            </div>
            <div class="card-body">
                <?php if (!$recent) { ?>
                    <p class="text-muted mb-0">No posts yet.</p>
                <?php } else { ?>
                <div class="table-wrap">
                <table class="table table-hover">
                    <tbody>
                    <?php foreach ($recent as $p) { ?>
                        <tr>
                            <td style="width:70px">
                                <?php if (!empty($p["image"])) { ?>
                                    <img class="thumb" src="post/uploads/<?= htmlspecialchars(rawurlencode($p["image"])) ?>" alt="">
                                <?php } else { ?>
                                    <div class="thumb-none"><i class="bi bi-image"></i></div>
                                <?php } ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($p["title"]) ?></td>
                            <td><span class="pill"><?= htmlspecialchars($p["category_name"] ?? "No Category") ?></span></td>
                            <td class="text-end"><a class="btn btn-outline-primary btn-sm-action btn-sm" href="post/edit.php?id=<?= htmlspecialchars($p["id"]) ?>">Edit</a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">Quick actions</div>
            <div class="card-body d-grid gap-2">
                <a class="btn btn-outline-primary text-start" href="post/index.php"><i class="bi bi-file-earmark-plus me-2"></i>Add a post</a>
                <a class="btn btn-outline-primary text-start" href="categore/index.php"><i class="bi bi-grid me-2"></i>Manage categories</a>
                <a class="btn btn-outline-primary text-start" href="comments/index.php"><i class="bi bi-chat-dots me-2"></i>Moderate comments</a>
                <a class="btn btn-outline-secondary text-start" href="../pp.php"><i class="bi bi-eye me-2"></i>View the website</a>
            </div>
        </div>
    </div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
