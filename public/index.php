<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use App\Config\Database;
use App\Models\Category;
use App\Models\Item;

try {
    $database = new Database();
    $db = $database->getConnection();

    $categoryModel = new Category($db);
    $itemModel = new Item($db);

    $categoriesStmt = $categoryModel->readAll();
    $categories = $categoriesStmt->fetchAll();

    // Initial data for the first category
    $initialCategoryId = !empty($categories) ? (int)$categories[0]['id'] : 0;
    $itemsStmt = $itemModel->readByCategoryId($initialCategoryId);
    $initialItems = $itemsStmt->fetchAll();
} catch (Exception $e) {
    // Basic error page for production
    die("A technical error occurred. Please try again later.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Service Showcase | WPoets</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="py-4 bg-white border-bottom mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0 fw-bold text-primary">Service Showcase</h1>
        <a href="admin.php" class="btn btn-outline-primary fw-bold px-4">Admin Dashboard</a>
    </div>
</header>

<main class="container mb-5">
    <div class="row main-content g-4">
        <!-- Column 1: Tabs / Accordion -->
        <div class="col-md-3 col-12">
            <div class="d-none d-md-block">
                <div class="nav flex-column nav-pills custom-nav-pills shadow-sm rounded bg-white" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <?php foreach ($categories as $index => $cat): ?>
                        <button class="nav-link <?= $index === 0 ? 'active' : '' ?> category-tab py-3 px-4 border-bottom" 
                                id="tab-<?= $cat['id'] ?>" 
                                data-bs-toggle="pill" 
                                data-category-id="<?= $cat['id'] ?>"
                                type="button" role="tab">
                            <span class="fw-medium"><?= htmlspecialchars($cat['name']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="accordion d-md-none shadow-sm rounded" id="categoryAccordion">
                <?php foreach ($categories as $index => $cat): ?>
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?> category-accordion-btn py-3 px-4 fw-medium" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-<?= $cat['id'] ?>" 
                                    data-category-id="<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </button>
                        </h2>
                        <div id="collapse-<?= $cat['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" data-bs-parent="#categoryAccordion">
                            <div class="accordion-body p-0">
                                <div class="mobile-slider-container" id="mobile-slider-<?= $cat['id'] ?>">
                                    <!-- Dynamic content via JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Column 2: Slider (Web View) -->
        <div class="col-md-5 d-none d-md-block">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-center">
                    <div class="main-slider" id="desktop-slider">
                        <?php foreach ($initialItems as $item): ?>
                            <div class="slide-item" data-image="<?= htmlspecialchars($item['image_url']) ?>">
                                <h2 class="display-6 fw-bold mb-4"><?= htmlspecialchars($item['title']) ?></h2>
                                <p class="lead text-secondary"><?= htmlspecialchars($item['description']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: 1:1 Image (Web View) -->
        <div class="col-md-4 d-none d-md-block">
            <div class="sync-image-container rounded shadow-sm overflow-hidden h-100">
                <img id="sync-image" src="<?= !empty($initialItems) ? htmlspecialchars($initialItems[0]['image_url']) : 'https://placehold.co/800x800?text=No+Image' ?>" class="img-fluid ratio-1x1 w-100" alt="Service Image">
            </div>
        </div>
    </div>
</main>

<footer class="py-5 bg-dark text-white-50 mt-auto">
    <div class="container text-center">
        <p class="mb-0">&copy; <?= date('Y') ?> Service Showcase. All rights reserved.</p>
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Slick Slider JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>

</body>
</html>
