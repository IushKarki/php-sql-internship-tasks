<?php

$menuItems = ["home", "about", "services", "contact"];
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

?>

<style>
    .nav a {
        text-decoration: none;
        padding: 8px;
        color: black;
    }

    .nav .active {
        font-weight: bold;
        color: blue;
    }
</style>

<div class="nav">
    <?php foreach ($menuItems as $item): ?>
        <a href="<?= $item ?>.php"
           class="<?= ($item === $currentPage) ? 'active' : ''; ?>">
            <?= ucfirst($item); ?>
        </a>
    <?php endforeach; ?>
</div>