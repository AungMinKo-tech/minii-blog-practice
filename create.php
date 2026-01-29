<?php 
require_once 'config/db.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    
    if ($stmt->execute([$title, $content])) {
        echo "<div class='alert alert-success'>Post တင်ပြီးပါပြီ။</div>";
        header("Refresh:2; url=index.php");
    }
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3>Create New Post</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publish</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>