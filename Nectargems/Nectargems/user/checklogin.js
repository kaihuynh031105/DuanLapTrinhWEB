function checklogin() {
    if (document.flogin.u.value == '') {  
        alert("Bạn chưa nhập Username"); 
        document.flogin.u.focus(); 
        return false;  
    }
    if (document.flogin.p.value == '') { 
        alert("Bạn chưa nhập Password"); 
        document.flogin.p.focus(); 
        return false; 
    }
    return true;
}
document.addEventListener("DOMContentLoaded", () => {
    const params = new URLSearchParams(window.location.search);
    const err = params.get("error");
    if (err === "sai_mat_khau") {
      alert("Sai mật khẩu!");
    } else if (err === "khong_tontai") {
      alert("Tài khoản không tồn tại!");
    } else if (err === "role_invalid") {
      alert("Quyền không hợp lệ, vui lòng liên hệ quản trị.");
    }
  });
