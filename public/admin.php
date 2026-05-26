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

    $message = "";
    $alertType = "info";

    // Handle POST actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
            $itemModel->category_id = (int)$_POST['category_id'];
            $itemModel->title = $_POST['title'];
            $itemModel->description = $_POST['description'];
            $itemModel->image_url = $_POST['image_url'];
            $itemModel->display_order = (int)$_POST['display_order'];

            if ($_POST['action'] === 'create') {
                if ($itemModel->create()) {
                    $message = "Item created successfully.";
                    $alertType = "success";
                } else {
                    $message = "Failed to create item.";
                    $alertType = "danger";
                }
            } elseif ($_POST['action'] === 'update') {
                $itemModel->id = (int)$_POST['id'];
                if ($itemModel->update()) {
                    $message = "Item updated successfully.";
                    $alertType = "success";
                } else {
                    $message = "Failed to update item.";
                    $alertType = "danger";
                }
            } elseif ($_POST['action'] === 'delete') {
                $itemModel->id = (int)$_POST['id'];
                if ($itemModel->delete()) {
                    $message = "Item deleted successfully.";
                    $alertType = "success";
                } else {
                    $message = "Failed to delete item.";
                    $alertType = "danger";
                }
            }
        }
    }

    $categories = $categoryModel->readAll()->fetchAll();

    // Get all items grouped by category for management
    $allItems = [];
    foreach ($categories as $cat) {
        $items = $itemModel->readByCategoryId((int)$cat['id'])->fetchAll();
        $allItems[$cat['name']] = $items;
    }
} catch (Exception $e) {
    die("A technical error occurred: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Service Showcase</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .table { background: white; border-radius: 12px; overflow: hidden; }
        .btn-primary { background-color: #2563eb; border: none; }
        .btn-primary:hover { background-color: #1d4ed8; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1 class="h3 fw-bold mb-0 text-dark">Service Management</h1>
        <a href="index.php" class="btn btn-outline-secondary">View Frontend</a>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?= $alertType ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-5 border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold">Add New Service Item</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" class="row g-4">
                <input type="hidden" name="action" value="create">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Category</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Strategy & Planning">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Display Order</label>
                    <input type="number" name="display_order" class="form-control" value="0">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Brief details about this service..."></textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-medium">Image URL</label>
                    <input type="text" name="image_url" class="form-control" placeholder="https://placehold.co/800x800">
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">Create Item</button>
                </div>
            </form>
        </div>
    </div>

    <?php foreach($allItems as $catName => $items): ?>
        <div class="mb-5">
            <h3 class="h5 fw-bold mb-3 text-secondary text-uppercase letter-spacing-1"><?= htmlspecialchars($catName) ?></h3>
            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Title</th>
                            <th width="100">Order</th>
                            <th width="180" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if(empty($items)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted small">No items in this category.</td></tr>
                        <?php endif; ?>
                        <?php foreach($items as $item): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-dark"><?= htmlspecialchars($item['title']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= (int)$item['display_order'] ?></span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-link text-decoration-none me-2" onclick='editItem(<?= json_encode($item) ?>)'>Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this item?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="POST" class="modal-content border-0 shadow-lg">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold">Edit Service Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Category</label>
                    <select name="category_id" id="edit-category" class="form-select" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Display Order</label>
                    <input type="number" name="display_order" id="edit-order" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Title</label>
                    <input type="text" name="title" id="edit-title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" id="edit-description" class="form-control" rows="4"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Image URL</label>
                    <input type="text" name="image_url" id="edit-image" class="form-control">
                </div>
            </div>
      </div>
      <div class="modal-footer border-top-0 p-4">
        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary px-4 fw-bold">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editItem(item) {
    document.getElementById('edit-id').value = item.id;
    document.getElementById('edit-category').value = item.category_id;
    document.getElementById('edit-title').value = item.title;
    document.getElementById('edit-description').value = item.description;
    document.getElementById('edit-image').value = item.image_url;
    document.getElementById('edit-order').value = item.display_order;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
</body>
</html>
