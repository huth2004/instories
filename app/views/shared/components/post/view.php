<?php
$token = "'" . $_SESSION['token'] . "'";
$viewed = in_array($post['post_id'], $_SESSION['view_recent'] ?? []) || ($post['user_id'] == $_SESSION['user_id']) ? 'true' : 'false';
$privacy = [
    'public' => 'Công khai',
    'friends' => 'Bạn bè',
    'private' => 'Riêng tư',
];
$data_post = !isset($share) ? "post-id='{$post['post_id']}' viewed='$viewed' type='post'" : '';
?>
<div class="post-card" <?= $data_post ?>>
    <div class="post__header">
        <div class="post__author">
            <a href="/profile/<?= $post['user_id'] ?>">
                <img class="post__avt rounded-circle" src="<?= WEB_ROOT . $post['author_avatar'] ?>" alt="">
            </a>
            <div class="post__detail">
                <a href="/profile/<?= $post['user_id'] ?>" class="post__name"><?= e($post['author_name']) ?></a>
                <div class="post__privacy">
                    <span data-bs-toggle="tooltip" data-bs-placement="bottom"
                        title="<?= formatDate($post['created_at']) ?>">
                        <?= timeAgo($post['created_at']) ?>
                    </span>
                    <span>•</span>
                    <span data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?= $privacy[$post['privacy']] ?>">
                        <?php if ($post['privacy'] == 'public'): ?>
                            <i class="fa-solid fa-earth-americas"></i>
                        <?php elseif ($post['privacy'] == 'friends'): ?>
                            <i class="fa-solid fa-user"></i>
                        <?php else: ?>
                            <i class="fa-solid fa-lock"></i>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <a href="/post/<?= $post['post_id'] ?>" class="post__more rounded-circle icon-box">
                <i class="bi bi-three-dots"></i>
            </a>
        </div>
    </div>

    <?php if (!empty($post['content'])): ?>
        <div class="post__text"><?= nl2br(e($post['content'])) ?></div>
    <?php endif; ?>

    <?php if ($post['media_type'] == 'image'): ?>
        <div class="post__media">
            <img class="post__img" src="<?= WEB_ROOT . $post['media_url'] ?>" alt="">
        </div>
    <?php elseif ($post['media_type'] == 'video'): ?>
        <div class="post__media">
            <video class="post__video" src="<?= WEB_ROOT . $post['media_url'] ?>" controls>
            </video>
        </div>
    <?php endif; ?>

    <?php if (!isset($share)): ?>
        <div class="post__footer">
            <div class="post__btn">
                <div class="post__like" onclick="likePost(<?= $post['post_id'] . ',' . $token ?>)">
                    <?php if (isset($post['like'][$_SESSION['user_id']])): ?>
                        <i class="fa-solid fa-heart fs-4 text-danger"></i>
                    <?php else: ?>
                        <i class="fa-regular fa-heart fs-4"></i>
                    <?php endif; ?>
                    <p class="likes"><?= count($post['like']) ?></p>
                </div>
                <div class="post__cmt" data-bs-toggle="modal" data-bs-target="#modal__comment"
                    onclick="showComment(<?= $post['post_id'] ?>)">
                    <i class="fa-regular fa-comment fa-flip-horizontal fs-4"></i>
                    <p class="comments"><?= count($post['comment']) ?></p>
                </div>
                <div class="post__share" data-bs-toggle="modal" data-bs-target="#modal__share"
                    onclick="sharePost(<?= $post['post_id'] ?>)">
                    <i class="fa-regular fa-paper-plane fs-5"></i>
                    <p class="shares"><?= count($post['share']) ?></p>
                </div>
            </div>

            <div class="post__view">
                <i class="bi bi-eye-fill fs-6"></i>
                <p><span class="views" token="<?= $token ?>"><?= $post['views'] ?></span> views</p>
            </div>
        </div>
    <?php endif; ?>
</div>