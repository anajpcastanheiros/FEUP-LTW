<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #f2f2f2;
    }
    .add-service-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #007bff;
        color: white;
        font-size: 32px;
        border: none;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        z-index: 999;
    }
    .add-service-form {
        display: none;
        position: fixed;
        bottom: 100px;
        right: 30px;
        background-color: white;
        padding: 20px;
        width: 340px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 998;
        transition: all 0.3s ease-in-out;
    }
    .add-service-form h3 {
        font-size: 1.4rem;
        margin-bottom: 1rem;
        color: #333;
    }
    .add-service-form input,
    .add-service-form textarea,
    .add-service-form select {
        width: 92%;
        margin-bottom: 12px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 1rem;
    }
    .add-service-form input[type="submit"] {
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s;
    }
    .add-service-form input[type="submit"]:hover {
        background-color: #0056b3;
    }
    .close-btn {
        float: right;
        cursor: pointer;
        font-size: 20px;
        color: #888;
        margin-bottom: 10px;
    }
    .message {
        margin: 20px;
        font-weight: bold;
        text-align: center;
    }
    .message.success {
        color: green;
    }
    .message.error {
        color: red;
    }
</style>
<button class="add-service-btn" onclick="toggleForm()">+</button>

<!-- Form Widget -->
<div class="add-service-form" id="serviceForm">
    <div class="close-btn" onclick="toggleForm()">✕</div>
    <h3>Add New Service</h3>
    <form method="POST" enctype="multipart/form-data" action="../includes/process_add_service.php">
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
        <input type="submit" value="Add Service">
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