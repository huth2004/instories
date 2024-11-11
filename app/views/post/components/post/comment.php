<?php $token = "'" . $_SESSION['token'] . "'"?>
<div class="post-card comment-container" post-id="<?= $post['post_id'] ?>">
    <div class="comment-inner" id="comment-section">

        <div class="comment-card post__header px-0">
            <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
            <a href="/profile">
                <img class="comment__avt post__avt rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
            </a>
            <div class="comment__area post__upload">
                <textarea name="content" rows="1" placeholder="Viết bình luận..." oninput="autoResize(this)"></textarea>
            </div>
            <div class="comment__btn icon-box rounded-circle" onclick="commentPost(<?= $post['post_id'] . ',' . $token ?>)">
                <i class="bi bi-arrow-return-right fs-5"></i>
            </div>
        </div>

        <?php foreach ($post['comment'] as $comment): ?>
            <div class="comment-card post__header px-0" comment-id="<?= $comment['comment_id'] ?>">
                <a href="/profile/<?= $comment['user_id'] ?>">
                    <img class="comment__avt post__avt rounded-circle" src="<?= WEB_ROOT . $comment['avatar'] ?>" alt="">
                </a>

                <div class="comment__area post__upload">
                    <div class="comment__content">
                        <a href="/profile/<?= $comment['user_id'] ?>" class="comment__detail">
                            <span><?= e($comment['name']) ?></span>
                            <span>•</span>
                            <span data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="<?= formatDate($post['created_at']) ?>">
                                <?= timeAgo($comment['created_at']) ?>
                            </span>
                        </a>
                        <div class="comment__text">
                            <?= nl2br(e($comment['content'])) ?>
                        </div>
                    </div>
                    <textarea class="hide" name="content" rows="1" placeholder="Viết bình luận..."
                        oninput="autoResize(this)"><?= e($comment['content']) ?></textarea>
                </div>

                <div class="dropend">
                    <div class="comment__btn icon-box rounded-circle" id="dropdown-comment" data-bs-toggle="dropdown"
                        aria-expanded="false" data-bs-auto-close="true">
                        <i class="bi bi-three-dots fs-5"></i>
                    </div>
                    <ul class="dropdown-menu ms-3 me-1" aria-labelledby="dropdown-comment">
                        <li>
                            <div class="dropdown-item" onclick="hideComment(<?= $comment['comment_id'] ?>)">Ẩn bình luận
                            </div>
                        </li>
                        <?php if ($comment['user_id'] == $my_profile['user_id'] || $post['user_id'] == $my_profile['user_id']): ?>
                            <li>
                                <div class="dropdown-item" onclick="showEditComment(<?= $comment['comment_id'] ?>)">Sửa bình
                                    luận
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-item" onclick="showRemoveComment(<?= $comment['comment_id'] . ',' . $token ?>)"
                                    data-bs-toggle="modal" data-bs-target="#modal__remove--comment">Xóa bình
                                    luận
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="comment__btn icon-box rounded-circle hide" onclick="editComment(<?= $comment['comment_id'] .',' . $token ?>)">
                    <i class="bi bi-arrow-return-right fs-5"></i>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="modal__remove--comment" tabindex="-1" aria-labelledby="deleteCommentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:34rem">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCommentModalLabel">Xác nhận xóa bình luận</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Bạn có chắc chắn muốn xóa bình luận này?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Xóa</button>
            </div>
        </div>
    </div>
</div>