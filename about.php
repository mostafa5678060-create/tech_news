<?php
include("config/db.php");

$id = $_GET["id"] ?? null;

$view = $pdo->prepare("SELECT posts.*, categories.name AS category_name
                       FROM posts LEFT JOIN categories ON posts.category_id = categories.id
                       WHERE posts.id = ?");
$view->execute([$id]);
$result = $view->fetch();

$pageTitle = $result ? $result["title"] : "Article not found";
include("inc/header.php");

if (!$result) { ?>
    <div class="container py-5">
        <div class="empty-state">
            <i class="bi bi-exclamation-circle"></i>
            <h4 class="mt-3 fw-bold text-dark">Article not found</h4>
            <p>This article may have been removed.</p>
            <a href="pp.php" class="btn btn-primary rounded-pill px-4">Back to home</a>
        </div>
    </div>
<?php
    include("inc/footer.php");
    exit();
}

$id1 = $result["id"];
// Get all comments with post_id
$sql = $pdo->prepare("
    SELECT name, comment, post_id, id
    FROM comments  WHERE  post_id = ?
");
$sql->execute([$id1]);

$comments = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<header class="article-hero">
    <div class="container">
        <a href="pp.php" class="back-link"><i class="bi bi-arrow-left"></i> All articles</a>
        <div class="mb-3">
            <?php if (!empty($result["category_name"])) { ?>
                <span class="hero-badge mb-0"><i class="bi bi-tag-fill"></i> <?= htmlspecialchars($result["category_name"]) ?></span>
            <?php } ?>
        </div>
        <h1><?= htmlspecialchars($result["title"]) ?></h1>
    </div>
</header>

<main class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <article class="article-card">
                <?php if (!empty($result["image"])) { ?>
                    <img class="article-cover"
                         src="admin/post/uploads/<?= htmlspecialchars(rawurlencode($result["image"])) ?>"
                         alt="<?= htmlspecialchars($result["title"]) ?>">
                <?php } ?>
                <div class="article-body"><?= htmlspecialchars($result["content"]) ?></div>
            </article>

            <section class="comments-wrap">
                <h2 class="mb-3">
                    <i class="bi bi-chat-dots me-2 text-primary"></i>Comments
                    <span class="badge rounded-pill text-bg-light border ms-1"><?= count($comments) ?></span>
                </h2>

                <?php if (count($comments) === 0) { ?>
                    <div class="comment-item text-muted">No comments yet.</div>
                <?php } ?>

                <?php foreach ($comments as $comment) {
                    $who = trim($comment["name"] ?? "") !== "" ? $comment["name"] : "Reader"; ?>
                    <div class="comment-item">
                        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($who, 0, 1))) ?></div>
                        <div>
                            <div class="who"><?= htmlspecialchars($who) ?></div>
                            <p><?= htmlspecialchars($comment["comment"]) ?></p>
                        </div>
                    </div>
                <?php } ?>
            </section>

        </div>
    </div>
</main>

<?php
include("inc/footer.php");
?>
