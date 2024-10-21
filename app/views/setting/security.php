<div class="settingUserInfo settingSecurity
            col-12 offset-sm-1 col-sm-6 offset-lg-1 col-lg-6 offset-xl-1 col-xl-7">
    <p class="settingUserInfo__title">Bảo mật</p>

    <div class="settingUserInfo__navWrapper settingSecurity__navWrapper">
        <div class="settingUserInfo__navWrapper__nav settingSecurity_navWrapper__nav" data-bs-toggle="modal"
            data-bs-target="#Model1">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title
                        settingSecurity_navWrapper__nav__title">Đổi mật khẩu</p>
        </div>

        <!-- Modal -->
        <div class="modal" id="Model1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content settingUserInfo__navWrapper__modalBackground">
                    <div class="modal-header">
                        <h1 class="modal-title text-center fs-5 ms-auto">
                            Đổi mật khẩu</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="" method="POST">
                        <div class="modal-body">
                            <div class="row">
                                <label for="oldpass" class="form-label ">
                                    Mật khẩu cũ:</label>
                                <div class="">
                                    <input type="password" name="oldpass" id="oldpass" placeholder="Nhập mật khẩu"
                                        class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground">
                                </div>

                                <label for="newpass" class="form-label"> Mật khẩu mới:</label>
                                <div class="">
                                    <input type="password" name="newpass" id="newpass" placeholder="Nhập mật khẩu"
                                        class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground">
                                </div>

                                <label for="pass_confirm" class="form-label"> Nhập lại mật khẩu:</label>
                                <div class="">
                                    <input type="password" name="pass_confirm" id="pass_confirm"
                                        placeholder="Nhập lại mật khẩu" class="form-control mb-3
                                                settingUserInfo__navWrapper__modalBackground">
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

        <div class="settingUserInfo__navWrapper__nav settingSecurity_navWrapper__nav">
            <i class="fa-solid fa-angle-right settingUserInfo__navWrapper__next"></i>
            <p class="settingUserInfo__navWrapper__nav__title
                        settingSecurity_navWrapper__nav__title">Xác thực 2 bước</p>
        </div>
    </div>
</div>