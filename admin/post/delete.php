<?php
include("../../config/db.php");

$id = $_GET["id"];
  $sql = $pdo->prepare(
        "DELETE FROM `posts` WHERE  id = ?"
    );

    $sql->execute([ $id]);

    header("Location: index.php");
    exit();
