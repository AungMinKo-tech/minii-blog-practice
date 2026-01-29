<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Blog Posts</h2>
    <a href="create.php" class="btn btn-primary">Create New</a>
</div>

<?php if (count($posts) > 0): ?>
    <?php foreach ($posts as $post): ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-primary"><?php echo htmlspecialchars($post['title']); ?></h4>
                <p class="text-muted small">Posted on: <?php echo $post['created_at']; ?></p>
                <p class="card-text">
                    <?php 
                        echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; 
                    ?>
                </p>
                <a href="view.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-info">Read More</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-info">Post တစ်ခုမှ မရှိသေးပါ။</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>