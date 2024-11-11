<div class="post-card" post-id="upload" viewed="false">
    <div class="post__header">
        <div class="post__author">
            <img class="post__avt rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
            <div class="post__upload" data-bs-toggle="modal" data-bs-target="#modal__upload--post">
                <p>Xin chào, bạn đang nghĩ gì thế?</p>
            </div>
        </div>
    </div>
    <div class="post__footer">
        <div class="post__option">
            <div class="post__item post__item--text">
                <i class="bi bi-card-text me-2 fs-3 text-primary"></i>
                <span>Bài viết</span>
            </div>
            <div class="post__item post__item--image">
                <i class="bi bi-image me-2 fs-3 text-success"></i>
                <span>Hình ảnh</span>
            </div>
            <div class="post__item post__item--video">
                <i class="bi bi-play-btn me-2 fs-3 text-danger"></i>
                <span>Video</span>
            </div>
        </div>
    </div>
</div>

<div class="modal modal__upload modal__upload--post" id="modal__upload--post" tabindex="-1"
    aria-labelledby="modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="/post/upload" method="post" enctype="multipart/form-data" onsubmit="return uploadPost(this)">
            <div class="modal-header">
                <!-- Fix CSRF -->
                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                <h5 class="modal-title" id="modal-label">Tạo bài viết</h5>
                <button type="button" class="modal-close icon-box rounded-circle" id="modal__btn--close"
                    data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-arrow-left fs-5"></i>
                </button>
            </div>
            <div class="modal-body">
            <div class="upload__author">
                    <img class="upload__avt rounded-circle" src="<?= WEB_ROOT . $my_profile['avatar'] ?>" alt="">
                    <div class="upload__info">
                        <div class="upload__name"><?= e($my_profile['name']) ?></div>
                        <div class="upload__privacy">
                            <i class="upload__privacy--public fa-solid fa-earth-americas"></i>
                            <i class="upload__privacy--friends fa-solid fa-user hide"></i>
                            <i class="upload__privacy--private fa-solid fa-lock hide"></i>
                            <select name="post_privacy">
                                <option value="public" selected>Công khai</option>
                                <option value="friends">Bạn bè</option>
                                <option value="private">Riêng tư</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="upload__content">
                    <div class="upload__text">
                        <textarea name="post_text" id="" rows="4"
                            placeholder="Xin chào, bạn đang nghĩ gì thế?"></textarea>
                    </div>
                    <div class="upload__preview upload__preview--image">
                        <img src="" alt="">
                        <button type="button" class="upload__btn--delete icon-box rounded-circle">
                            <i class="bi bi-x fs-5"></i>
                        </button>
                    </div>

                    <div class="upload__preview upload__preview--video">
                        <video src="" alt=""></video>
                        <button type="button" class="upload__btn--play icon-box rounded-circle">
                            <i class="fas fa-play"></i>
                        </button>
                        <button type="button" class="upload__btn--delete icon-box rounded-circle">
                            <i class="bi bi-x fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="upload__option">
                    <div class="upload__item upload__item--image">
                        <i class="bi bi-image me-2 fs-3 text-success"></i>
                        <span>Hình ảnh</span>
                        <input type="file" name="post_image" accept="image/*">
                    </div>
                    <div class="upload__item upload__item--video">
                        <i class="bi bi-play-btn me-2 fs-3 text-danger"></i>
                        <span>Video</span>
                        <input type="file" name="post_video" accept="video/*">
                    </div>
                </div>
                <button type="submit" class="upload__btn upload__btn--primary">Đăng</button>
            </div>
        </form>
    </div>
</div>