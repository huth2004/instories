// Hide, show Password
var eyeElements = document.querySelectorAll(".pwd-eye");
var inputPassword = document.getElementById("pwd");

eyeElements.forEach((eye) =>
{
    var parent = eye.parentElement;
    eye.onclick = (e) =>
    {
        var passInput = parent.querySelector("input");

        // Ẩn, hiện mật khẩu
        if (passInput.type == "password")
        {
            passInput.type = "text";
            eye.classList.replace("fa-eye", "fa-eye-slash");
        }
        else
        {
            passInput.type = "password";
            eye.classList.replace("fa-eye-slash", "fa-eye");
        }
}})