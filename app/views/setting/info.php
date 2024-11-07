<div class="settingUserInfo col-10 col-sm-8 offset-sm-1 offset-lg-1 col-lg-7 offset-xl-1 col-xl-7">
    <p class="settingUserInfo__title">Thông tin cá nhân</p>

    <!-- FLASH MESSAGE -->
    <?php if (!empty($msg)): ?>
        <?php foreach ($msg as $key => $value): ?>
            <div class="alert alert-<?= e($key) ?> text-center">
                <strong><?= e($value) ?></strong>
            </div>
        <?php endforeach; ?>
    <?php endif ?>
    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $fields): ?>
            <?php foreach ($fields as $value): ?>
                <div class="alert alert-danger text-center">
                    <strong><?= e($value) ?></strong>
                </div>
            <?php endforeach ?>
        <?php endforeach ?>
    <?php endif ?>

    <div class="settingUserInfo__navWrapper row">
        <div class="settingUserInfo__navWrapper__nav col-12 col-lg-10 offset-lg-1" data-bs-toggle="modal"
            data-bs-target="#Model1">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title">Thông tin liên lạc</p>
            <p class="settingUserInfo__navWrapper__nav__info mb-0">
                <?php if (isset($dataAccount['email'])) {
                    if ($dataAccount['email_active'] == 0)
                        echo e($dataAccount['email'] . "    (chưa kích hoạt)");
                    else
                        echo e($dataAccount['email']);
                } else
                    echo e("Địa chỉ email") ?>
                </p>
                <p class="settingUserInfo__navWrapper__nav__info">
                <?= isset($dataAccount['phone_number']) ? e($dataAccount['phone_number']) : e("Số điện thoại") ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Thông tin liên lạc</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/setting/storeAccount" method="POST"
                        onsubmit="return formConfirm(['email','phone_number'])">
                        <div class="modal-body">
                            <div class="row">
                                <label for="email" class="form-label ">
                                    Email:</label>
                                <div class="">
                                    <!-- Fix CSRF -->
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                                    <input type="text" name="email" id="email" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground" value="<?= (isset($dataAccount['email'])) ?
                                                    e($dataAccount['email']) :
                                                    e("") ?>" placeholder="Nhập vào email">
                                    <?php if ($dataAccount['email_active'] == 0 && !empty($dataAccount['email']) && !empty($dataAccount)): ?>
                                        <span id="check_active_email" class="text-danger">Kích hoạt email <a
                                                href="/active/email" class="text-danger"><strong>tại đây</strong></a></span>
                                    <?php endif ?>
                                    <span class="mb-3 invalid-feedback" style="display: block">

                                    </span>
                                </div>

                                <label for="phone_number" class="form-label"> Số
                                    điện thoại:</label>
                                <div class="">
                                    <input type="text" name="phone_number" id="phone_number" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        value="<?= isset($dataAccount['phone_number']) ? e($dataAccount['phone_number']) : e("") ?>"
                                        placeholder="Nhập vào số điện thoại">
                                    <span class="mb-3 invalid-feedback" style="display: block">

                                    </span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Hủy
                                bỏ</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="settingUserInfo__navWrapper__nav col-12 col-lg-10 offset-lg-1" data-bs-toggle="modal"
            data-bs-target="#Model2">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title">Tên</p>
            <p class="settingUserInfo__navWrapper__nav__info">
                <?= isset($dataUser['name']) ? e($dataUser['name']) : e("Họ tên") ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model2" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Tên</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/setting/storeUser" method="POST" onsubmit="return formConfirm(['name'])">
                        <div class="modal-body">
                            <div class="row">
                                <label for="name" class="form-label ">
                                    Tên:</label>
                                <div class="">
                                    <!-- Fix CSRF -->
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                                    <input type="text" name="name" id="name" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        value="<?= isset($dataUser['name']) ? e($dataUser['name']) : e("") ?>"
                                        placeholder="Nhập vào họ tên">
                                    <span class="mb-3 invalid-feedback" style="display: block">

                                </div>
                            </div>
                        </div>
                        <div
                            class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Hủy
                                bỏ</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="settingUserInfo__navWrapper__nav col-12 col-lg-10 offset-lg-1" data-bs-toggle="modal"
            data-bs-target="#Model3">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title">Ngày sinh</p>
            <p class="settingUserInfo__navWrapper__nav__info">
                <?= isset($dataUser['birth']) ? e($dataUser['birth']) : e("mm/dd/yy") ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model3" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Ngày sinh</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/setting/storeUser" method="POST" onsubmit="return birthdayValidate('birth')">
                        <div class="modal-body">
                            <div class="row">
                                <label for="birth" class="form-label ">
                                    Ngày:</label>
                                <div class="">
                                    <!-- Fix CSRF -->
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                                    <input type="date" name="birth" id="birth" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        value="<?= isset($dataUser['birth']) ? e($dataUser['birth']) : e("") ?>">
                                    <span class="mb-3 invalid-feedback" style="display: block">
                                </div>
                            </div>
                        </div>
                        <div
                            class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Hủy
                                bỏ</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="settingUserInfo__navWrapper__nav col-12 col-lg-10 offset-lg-1" data-bs-toggle="modal"
            data-bs-target="#Model4">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title">Giới tính</p>
            <p class="settingUserInfo__navWrapper__nav__info">
                <?php if ($dataUser['gender'] == "none")
                    echo e("Giới tính");
                else {
                    echo $dataUser['gender'] == "male" ? e("Nam") : e("Nữ");
                } ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model4" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Giới tính</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/setting/storeUser" method="POST" onsubmit="return genderValidate('gender')">
                        <div class="modal-body">
                            <div class="row">
                                <label for="gender" class="form-label ">
                                    Giới tính:</label>
                                <div class="">
                                    <!-- Fix CSRF -->
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                                    <input type="radio" id="gender" name="gender" class="form-check-input mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        <?= $dataUser['gender'] == "male" ? "checked" : "" ?> value="male"> Nam
                                    <input type="radio" id="gender" name="gender" class="ms-1 form-check-input mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        <?= $dataUser['gender'] == "female" ? "checked" : "" ?> value="female"> Nữ
                                    <span class="mb-3 invalid-feedback" style="display: block"></span>

                                </div>
                            </div>
                        </div>
                        <div
                            class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Hủy
                                bỏ</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="settingUserInfo__navWrapper__nav settingUserInfo__navWrapper__nav--last col-12 col-lg-10 offset-lg-1"
            data-bs-toggle="modal" data-bs-target="#Model5">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title">Quê quán</p>
            <p class="settingUserInfo__navWrapper__nav__info">
                <?= isset($dataUser['address']) ? e($dataUser['address']) : e("Quê quán") ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model5" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Quê quán</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/setting/storeUser" method="POST" onsubmit="return formConfirm(['address'])">
                        <div class="modal-body">
                            <div class="row">
                                <label for="address" class="form-label ">
                                    Quê quán:</label>
                                <div class="">
                                    <!-- Fix CSRF -->
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                    
                                    <input type="text" id="address" name="address" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground"
                                        value="<?= isset($dataUser['address']) ? e($dataUser['address']) : e("") ?>"
                                        placeholder="Nhập vào quê quán">
                                    <span class="mb-3 invalid-feedback" style="display: block">

                                </div>
                            </div>
                        </div>
                        <div
                            class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Hủy
                                bỏ</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>