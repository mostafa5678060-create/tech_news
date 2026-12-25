<?php
include("config/db.php");
$pageTitle = "Home";
include("inc/header.php");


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

// Comment counts per post + distinct categories (for the filter bar)
$commentCount = [];
foreach ($comments as $c) {
    $commentCount[$c["post_id"]] = ($commentCount[$c["post_id"]] ?? 0) + 1;
}
$categoryNames = [];
foreach ($ruselt as $p) {
    if (!empty($p["category_name"]) && !in_array($p["category_name"], $categoryNames)) {
        $categoryNames[] = $p["category_name"];
    }
}
?>

<header class="hero">
    <div class="container">
        <span class="hero-badge reveal"><span class="dot"></span> Fresh tech stories, every day</span>
        <h1 class="reveal" style="animation-delay:.08s">Welcome to <span class="grad">Tech News</span></h1>
        <p class="lead reveal" style="animation-delay:.16s">
            Discover the blog and posts for Tech News &mdash; technology, software and programming, explained clearly.
        </p>
        <div class="hero-search reveal" style="animation-delay:.24s">
            <i class="bi bi-search"></i>
            <input type="search" id="searchInput" placeholder="Search articles..." aria-label="Search articles" autocomplete="off">
        </div>
    </div>
</header>

<main class="container section-pull" id="posts">

    <?php if (count($categoryNames) > 0) { ?>
    <div class="filter-bar" id="filterBar">
        <button type="button" class="chip active" data-cat="all">All</button>
        <?php foreach ($categoryNames as $cn) { ?>
            <button type="button" class="chip" data-cat="<?= htmlspecialchars($cn) ?>"><?= htmlspecialchars($cn) ?></button>
        <?php } ?>
    </div>
    <?php } ?>

    <div class="row g-4" id="postGrid">

       <?php foreach ($ruselt as $i => $post) { ?>

        <div class="col-lg-4 col-md-6 col-12 post-col"
             data-cat="<?= htmlspecialchars($post["category_name"] ?? "") ?>"
             data-text="<?= htmlspecialchars(strtolower($post["title"] . " " . $post["content"])) ?>">
            <article class="post-card reveal" style="animation-delay: <?= min($i, 8) * 0.05 ?>s">

                <div class="post-thumb">
                    <?php if (!empty($post["image"])) { ?>
                        <img src="admin/post/uploads/<?= htmlspecialchars(rawurlencode($post["image"])) ?>"
                             alt="<?= htmlspecialchars($post["title"]) ?>" loading="lazy">
                    <?php } else { ?>
                        <div class="thumb-empty"><i class="bi bi-image"></i></div>
                    <?php } ?>
                    <?php if (!empty($post["category_name"])) { ?>
                        <span class="cat-badge"><?= htmlspecialchars($post["category_name"]) ?></span>
                    <?php } ?>
                </div>

                <div class="card-body">

                    <h5 class="card-title">
                         <?= htmlspecialchars($post["title"]) ?>
                    </h5>

                    <p class="excerpt">
                        <?= htmlspecialchars($post["content"]) ?>
                    </p>

                    <a href="about.php?id=<?= htmlspecialchars($post["id"]) ?>" class="read-more stretched-link">
                        Read More <i class="bi bi-arrow-right"></i>
                        <?php if (!empty($commentCount[$post["id"]])) { ?>
                            <span class="ms-auto text-muted fw-normal small">
                                <i class="bi bi-chat-dots me-1"></i><?= (int)$commentCount[$post["id"]] ?>
                            </span>
                        <?php } ?>
                    </a>

                </div>
            </article>
        </div>

        <?php } ?>

    </div>

    <div class="empty-state" id="emptyState" style="<?= count($ruselt) ? "display:none" : "" ?>">
        <i class="bi bi-newspaper"></i>
        <h5 class="mt-3 fw-bold text-dark">No articles found</h5>
        <p class="mb-0">Try a different search or category.</p>
    </div>
</main>

<script>
(function () {
    var cols = document.querySelectorAll(".post-col");
    var chips = document.querySelectorAll(".chip");
    var input = document.getElementById("searchInput");
    var empty = document.getElementById("emptyState");
    var cat = "all";

    function apply() {
        var q = input.value.trim().toLowerCase(), shown = 0;
        cols.forEach(function (c) {
            var ok = (cat === "all" || c.dataset.cat === cat) && (!q || c.dataset.text.indexOf(q) !== -1);
            c.style.display = ok ? "" : "none";
            if (ok) shown++;
        });
        empty.style.display = shown ? "none" : "";
    }
    chips.forEach(function (chip) {
        chip.addEventListener("click", function () {
            chips.forEach(function (x) { x.classList.remove("active"); });
            chip.classList.add("active");
            cat = chip.dataset.cat;
            apply();
        });
    });
    input.addEventListener("input", apply);
})();
</script>

<?php
include("inc/footer.php");
?>
