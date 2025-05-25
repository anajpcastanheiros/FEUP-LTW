<link rel="stylesheet" href="../../styles/main.css">
<button class="add-service-btn" onclick="toggleForm()">+</button>

<div class="add-service-form" id="serviceForm">
    <div class="close-btn" onclick="toggleForm()">✕</div>
    <h3>Add New Service</h3>
    <form method="POST" enctype="multipart/form-data" action="../includes/process_add_service.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="number" name="price" placeholder="Price (€)" step="0.01" required>
        <input type="number" name="delivery_time_days" placeholder="Delivery Time (Days)" min="1" required>
        <input type="text" name="skills" placeholder="Skills (comma separated)" required>
        <select name="category_id" required>
            <option value="" disabled selected>Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="file" name="media" accept="image/*" required>
        <input type="submit" class="button" value="Add Service">
    </form>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById("serviceForm");
        form.style.display = form.style.display === "block" ? "none" : "block";
    }
</script>

</body>
</html>