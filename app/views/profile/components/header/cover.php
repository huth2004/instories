<div class="profile__cover">
    <img src="../images/avatar/user.jpg" alt="">
    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button aria-label="add-cover">
            <i class="bi bi-camera-fill fs-6"></i>
            <p class="d-none d-md-flex">Thêm ảnh bìa</p>
        </button>
    <?php endif; ?>
</div>