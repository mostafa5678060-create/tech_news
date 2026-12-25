<?php
// Works from admin/ (zz.php) and from admin/<section>/ pages
$inRoot = basename(dirname($_SERVER["SCRIPT_NAME"])) === "admin";
$b = $inRoot ? "" : "../";                  // path to /admin/
$site = $inRoot ? "../" : "../../";         // path to project root
$script = $_SERVER["SCRIPT_NAME"];
$is = function ($needle) use ($script) { return strpos($script, $needle) !== false ? "active" : ""; };
$dash = basename($script) === "zz.php" ? "active" : "";
?>
<div class="admin-shell">
    <aside class="admin-side">
        <div class="side-label">Overview</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="<?= $b ?>zz.php" class="nav-link <?= $dash ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
        </ul>

        <div class="side-label">Content</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="<?= $b ?>post/index.php" class="nav-link <?= $is("/post/") ?>">
                    <i class="bi bi-file-earmark-text"></i> Post
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $b ?>categore/index.php" class="nav-link <?= $is("/categore/") ?>">
                    <i class="bi bi-grid"></i> Category
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $b ?>comments/index.php" class="nav-link <?= $is("/comments/") ?>">
                    <i class="bi bi-chat-dots"></i> Comment
                </a>
            </li>
        </ul>

        <hr class="side-divider">

        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $site ?>pp.php" class="nav-link">
                    <i class="bi bi-eye"></i> View
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-main">
