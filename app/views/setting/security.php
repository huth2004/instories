<div class="settingUserInfo settingSecurity
            col-10 col-sm-8 offset-sm-1 offset-lg-1 col-lg-7 offset-xl-1 col-xl-7">
    <p class="settingUserInfo__title">Bảo mật</p>

    <!-- FLASH MESSAGE -->
    <?php if (!empty($msg)): ?>
        <?php foreach ($msg as $key => $value): ?>
            <div class="alert alert-<?= e($key) ?> text-center">
                <strong><?= e($value) ?></strong>
            </div>
        <?php endforeach; ?>
    <?php endif ?>
    <?php if (!empty($errors['password']['match'])): ?>
        <div class="alert alert-danger text-center">
            <strong><?= e($errors['password']['match']) ?></strong>
        </div>
    <?php elseif (!empty($errors)): ?>
        <?php foreach ($errors as $fields): ?>
            <?php foreach ($fields as $value): ?>
                <div class="alert alert-danger text-center">
                    <strong><?= e($value) ?></strong>
                </div>
            <?php endforeach ?>
        <?php endforeach ?>
    <?php endif ?>



    <div class="settingUserInfo__navWrapper settingSecurity__navWrapper row">
        <div class="settingUserInfo__navWrapper__nav settingSecurity_navWrapper__nav col-12 col-lg-10 offset-lg-1"
            data-bs-toggle="modal" data-bs-target="#Model1">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title
                        settingSecurity_navWrapper__nav__title">Đổi mật khẩu</p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Model1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Đổi mật khẩu</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="getPassword" method="POST" action="/setting/changePassword"
                        action="/setting/changePassword"
                        onsubmit="return formConfirm(['oldpass', 'password', 'password_confirm'])">
                        <div class="modal-body">
                            <div class="row">
                                <!-- Fix CSRF -->
                                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

                                <label for="oldpass" class="form-label ">
                                    Mật khẩu cũ:</label>
                                <div class="form-group">
                                    <input type="password" name="oldpass" id="oldpass" placeholder="Nhập mật khẩu"
                                        class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground 
                                                ">
                                    <i class="fa-solid fa-eye pwd-eye"></i>

                                    <span class="mb-3 invalid-feedback" style="display: block"></span>

                                </div>


                                <label for="password" class="form-label"> Mật khẩu mới:</label>
                                <div class="form-group">
                                    <input type="password" name="password" id="password" placeholder="Nhập mật khẩu"
                                        class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground 
                                               ">
                                    <i class="fa-solid fa-eye pwd-eye"></i>

                                    <span class="mb-3 invalid-feedback" style="display: block"></span>

                                </div>


                                <label for="password_confirm" class="form-label"> Nhập lại mật khẩu:</label>
                                <div class="form-group">
                                    <input type="password" name="password_confirm" id="password_confirm"
                                        placeholder="Nhập lại mật khẩu" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground 
                                               ">
                                    <i class="fa-solid fa-eye pwd-eye"></i>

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

        <div class="settingUserInfo__navWrapper__nav settingSecurity_navWrapper__nav
        settingUserInfo__navWrapper__nav--last col-12 col-lg-10 offset-lg-1" data-bs-toggle="modal"
            data-bs-target="#Modal2">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title
                        settingSecurity_navWrapper__nav__title">Xác thực 2 bước
                <?php if (isset($dataAccount['two_step_auth'])) {
                    if ($dataAccount['two_step_auth'] == 0)
                        echo e("    (chưa kích hoạt)");
                    else
                        echo e("    (đã kích hoạt)");
                } ?>
            </p>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="Modal2" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <strong>
                            <h1 class="modal-title text-center fs-5 ms-auto">
                                Xác thực 2 bước</h1>
                        </strong>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body mt-2 mb-2">
                        <p class="fs-6">Khi bật xác thực 2 bước. Bạn sẽ phải xác thực gmail trước khi đăng nhập.</p>
                    </div>
                    <div
                        class="modal-footer d-flex justify-content-between settingUserInfo__navWrapper__modalBackground">
                        <button type="button" data-bs-dismiss="modal" class="btn btn-danger">Hủy bỏ</button>
                        <div>
                            <a href="/setting/authTwoStep/off"><button type="button"
                                    class="btn btn-secondary">Tắt</button></a>
                            <a href="/setting/authTwoStep/on"><button type="submit"
                                    class="btn btn-primary ms-2">Bật</button></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>