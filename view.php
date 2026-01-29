<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<h3>Post မတွေ့ပါဘူး။</h3>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="bg-white p-5 rounded shadow-sm">
    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
    <p class="text-muted">Published on: <?php echo $post['created_at']; ?></p>
    <hr>
    <div class="content lead" style="white-space: pre-wrap;">
        <?php echo htmlspecialchars($post['content']); ?>
    </div>
    <hr>
    <a href="index.php" class="btn btn-secondary">Back to Home</a>
    <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-warning">Edit</a>
    <a href="delete.php?id=<?php echo $post['id']; ?>" 
       class="btn btn-danger" 
       onclick="return confirm('တကယ်ဖျက်မှာလား?')">Delete</a>
</div>

<?php include 'includes/footer.php'; ?>