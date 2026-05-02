<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_auth();
ensure_social_schema();

$postId = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare(
    'SELECT p.*, u.full_name AS author_name, u.profile_picture AS author_picture
     FROM posts p INNER JOIN users u ON u.id = p.user_id
     WHERE p.id = ?'
);
$stmt->execute([$postId]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    page_header('Post tapilmadi');
    echo '<section class="panel empty-state"><h1>Post tapilmadi</h1><p>Bu paylasim silinib ve ya movcud deyil.</p></section>';
    page_footer();
    exit;
}

$comments = db()->prepare(
    'SELECT c.*, u.full_name, u.profile_picture
     FROM post_comments c INNER JOIN users u ON u.id = c.user_id
     WHERE c.post_id = ?
     ORDER BY c.created_at DESC
     LIMIT 50'
);
$comments->execute([$postId]);

page_header($post['title']);
?>
<a class="back-link" href="feed.php">← Feedə qayıt</a>
<section class="post-detail" id="feed" data-page="1" data-mode="single" data-sort="latest">
    <?= render_post_card($post, 'detail') ?>
    <aside class="panel comments-panel">
        <h2>Serhler</h2>
        <div class="comment-list" id="commentList">
            <?php foreach ($comments->fetchAll() as $comment): ?>
                <article class="comment-item">
                    <?= avatar_html($comment['profile_picture'] ?? null, $comment['full_name'], 'comment-avatar') ?>
                    <div>
                        <strong><?= e($comment['full_name']) ?></strong>
                        <p><?= e($comment['body']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </aside>
</section>
<?php page_footer(); ?>
