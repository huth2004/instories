<div class="profile__avt">
    <img src="<?= WEB_ROOT . 'images/avatar/' . $profile['avatar'] ?>" alt=""></img>
    <?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
        <button aria-label="add-avt">
            <i class="bi bi-camera-fill fs-6"></i>
        </button>
    <?php endif; ?>
</div>