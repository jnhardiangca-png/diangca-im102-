
<div class="form-container">
    <link rel="stylesheet" href="add_edit.css">
    <h2>Edit Book</h2>

    <?= $message ?>

    <form method="POST">

        <div class="form-group">
            <label>Book Title</label>
            <input
                type="text"
                name="name"
                value="<?= htmlspecialchars($product['name']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Book Description</label>
            <textarea
                name="description"
                required
            ><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Book Cost</label>
            <input
                type="number"
                step="0.01"
                name="price"
                value="<?= $product['price'] ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Available Copies</label>
            <input
                type="number"
                name="stock"
                value="<?= $product['stock'] ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Genre</label>
            <select name="category_id" required>
                <option value="">-- Select Genre --</option>

                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option
                        value="<?= $cat['id'] ?>"
                        <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Publisher</label>
            <select name="supplier_id" required>
                <option value="">-- Select Publisher --</option>

                <?php while ($sup = $suppliers->fetch_assoc()): ?>
                    <option
                        value="<?= $sup['id'] ?>"
                        <?= ($sup['id'] == $product['supplier_id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($sup['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="btn">
                Save Book
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<link rel="stylesheet" href="add_edit.css">