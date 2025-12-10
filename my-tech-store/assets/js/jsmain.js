// click hiện doanh mục
document.addEventListener("DOMContentLoaded", function () {
    const btnDanhMuc = document.getElementById("btn-doanh-muc");
    const danhMuc = document.getElementById("danh-muc");
    const overlay = document.getElementById("overlay");

    // Khi click nút "Doanh Mục"
    btnDanhMuc.addEventListener("click", function (e) {
      e.preventDefault();

      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });

      overlay.style.display = "block";
      danhMuc.classList.add("highlight");
    });

    // Khi click vào overlay → tắt hiệu ứng
    overlay.addEventListener("click", function () {
      overlay.style.display = "none";
      danhMuc.classList.remove("highlight");
    });

    // Ngăn việc click bên trong danh mục làm tắt hiệu ứng
    danhMuc.addEventListener("click", function (e) {
      e.stopPropagation();
    });
});