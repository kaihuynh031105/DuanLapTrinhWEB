function checkregister() {
    var form = document.fregister;

    if (form.hoten.value.trim() === "") {
        alert("Vui lòng nhập Họ tên");
        return false;
    }
    if (form.sdt.value.trim() === "") {
        alert("Vui lòng nhập SĐT");
        return false;
    }
    if (form.email.value.trim() === "") {
        alert("Vui lòng nhập Email");
        return false;
    }
    if (form.u.value.trim() === "") {
        alert("Vui lòng nhập Username");
        return false;
    }
    if (form.p.value.trim() === "") {
        alert("Vui lòng nhập Password");
        return false;
    }
    if (form.confirm_password.value.trim() === "") {
        alert("Vui lòng nhập lại mật khẩu");
        return false;
    }
    if (form.p.value !== form.confirm_password.value) {
        alert("Mật khẩu nhập lại không trùng khớp");
        return false;
    }
    return true;
}
