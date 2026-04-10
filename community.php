<?php include 'includes/config.php'; ?>
<?php requireLogin(); ?>

<?php
$conn = getDBConnection();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get posts
$postsQuery = "SELECT p.*, u.username, u.full_name, 
               (SELECT COUNT(*) FROM post_likes WHERE post_id = p.post_id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.post_id) as comment_count
               FROM community_posts p
               JOIN users u ON p.user_id = u.user_id
               ORDER BY p.is_pinned DESC, p.created_at DESC
               LIMIT ? OFFSET ?";
$postsStmt = $conn->prepare($postsQuery);
$postsStmt->execute([$limit, $offset]);
$posts = $postsStmt->fetchAll();

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM community_posts";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute();
$total = $countStmt->fetch()['total'];
$totalPages = ceil($total / $limit);
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users"></i> Community Forum</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createPostModal">
                <i class="fas fa-plus"></i> Create New Post
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <?php foreach($posts as $post): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                        <?php if($post['is_pinned']): ?>
                                            <span class="badge bg-warning ms-2"><i class="fas fa-thumbtack"></i> Pinned</span>
                                        <?php endif; ?>
                                    </h5>
                                    <p class="text-muted small mb-2">
                                        Posted by <?php echo htmlspecialchars($post['username']); ?> 
                                        on <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                    </p>
                                </div>
                                <span class="badge bg-secondary"><?php echo ucfirst($post['category']); ?></span>
                            </div>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))); ?>...</p>
                            <div class="d-flex gap-3">
                                <button class="btn btn-sm btn-outline-success like-btn" data-post-id="<?php echo $post['post_id']; ?>">
                                    <i class="far fa-heart"></i> <span class="like-count"><?php echo $post['like_count']; ?></span>
                                </button>
                                <button class="btn btn-sm btn-outline-primary comment-btn" data-post-id="<?php echo $post['post_id']; ?>">
                                    <i class="far fa-comment"></i> <span class="comment-count"><?php echo $post['comment_count']; ?></span>
                                </button>
                                <a href="post.php?id=<?php echo $post['post_id']; ?>" class="btn btn-sm btn-outline-info">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <!-- Pagination -->
        <?php if($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Community Guidelines</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-heart text-success"></i> Be respectful and supportive</li>
                    <li class="mb-2"><i class="fas fa-lightbulb text-success"></i> Share your carbon reduction tips</li>
                    <li class="mb-2"><i class="fas fa-trophy text-success"></i> Celebrate achievements together</li>
                    <li class="mb-2"><i class="fas fa-question-circle text-success"></i> Ask questions and help others</li>
                    <li class="mb-2"><i class="fas fa-ban text-danger"></i> No spam or self-promotion</li>
                </ul>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Top Contributors</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Coming soon...</p>
            </div>
        </div>
    </div>
</div>

<!-- Create Post Modal -->
<div class="modal fade" id="createPostModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Create New Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createPostForm">
                    <div class="mb-3">
                        <label for="postTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="postTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="postCategory" class="form-label">Category</label>
                        <select class="form-select" id="postCategory">
                            <option value="general">General Discussion</option>
                            <option value="tip">Carbon Reduction Tip</option>
                            <option value="achievement">Achievement</option>
                            <option value="question">Question</option>
                            <option value="challenge">Challenge</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="postContent" class="form-label">Content</label>
                        <textarea class="form-control" id="postContent" rows="6" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="carbonSaving" class="form-label">Carbon Saved (kg) - Optional</label>
                        <input type="number" step="0.1" class="form-control" id="carbonSaving">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitPost()">Publish Post</button>
            </div>
        </div>
    </div>
</div>

<script>
function submitPost() {
    const title = document.getElementById('postTitle').value;
    const content = document.getElementById('postContent').value;
    const category = document.getElementById('postCategory').value;
    const carbonSaving = document.getElementById('carbonSaving').value;
    
    if(!title || !content) {
        alert('Please fill in title and content');
        return;
    }
    
    fetch('api/create-post.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            title: title,
            content: content,
            category: category,
            carbon_saving_kg: carbonSaving
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

// Like functionality
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.postId;
        fetch('api/like-post.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({post_id: postId})
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                this.querySelector('.like-count').textContent = data.likes;
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>