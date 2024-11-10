<?php $token = "'" . $_SESSION['token'] . "'" ?>
<?php if (!empty($profile['bio'])): ?>
    <div class="profile__card__txt profile__card__txt--bio text-center">
        <?= e($profile['bio']) ?>
    </div>
<?php endif; ?>

<?php if ($profile['user_id'] == $_SESSION['user_id']): ?>
    <div class="profile__card__frm hide">
        <div class="profile__card__input">
            <textarea name="bio" id="" rows="1" cols="1"
                placeholder="Mô tả về bạn"><?= trim(e($profile['bio'])) ?></textarea>
        </div>
        <div class="profile__card__frm-act">
            <button class="profile__card__btn--cancel" type="button">Hủy</button>
            <button class="profile__card__btn--submit" type="button" onclick="updateBio(<?= $token ?>)">Lưu</button>
        </div>
    </div>
    <div class="profile__card__btn profile__card__btn--edit">Chỉnh sửa tiểu sử</div>
<?php endif; ?>