<?php if ($profile['gender'] != 'none'): ?>
    <div class="profile__card__txt">
        <i class="bi bi-person-square me-2"></i>
        Giới tính:&nbsp;
        <?= e(($profile['gender'] == 'male') ? 'Nam' : 'Nữ') ?>
    </div>
<?php endif; ?>

<?php if (!empty($profile['address'])): ?>
    <div class="profile__card__txt"><i class="bi bi-house-door-fill me-2"></i>
        Sống tại:&nbsp;
        <?= e($profile['address']) ?>
    </div>
<?php endif; ?>

<?php if (!empty($profile['birth'])): ?>
    <div class="profile__card__txt">
        <i class="bi bi-cake2-fill me-2"></i>
        Ngày sinh:&nbsp;
        <?= e(date('d-m-Y', strtotime($profile['birth']))) ?>
    </div>
<?php endif; ?>

<?php if (!empty($profile['created_at'])): ?>
    <div class="profile__card__txt">
        <i class="bi bi-clock-fill me-2"></i>
        Tham gia vào: Tháng
        <?= e(date('n', strtotime($profile['created_at']))) ?> năm
        <?= e(date('Y', strtotime($profile['created_at']))) ?>
    </div>
<?php endif; ?>

<?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
    <a href="/setting/info">
        <div class="profile__card__btn">Chỉnh sửa chi tiết</div>
    </a>
<?php endif; ?>