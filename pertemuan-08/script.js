window.onload = function () {
  console.log("Selamat datang di Liris Mart!");
};

// Efek menu aktif
const menuLinks = document.querySelectorAll("nav a");
menuLinks.forEach((link) => {
  link.addEventListener("click", function () {
    // Hapus kelas aktif dari semua menu
    menuLinks.forEach((item) => item.classList.remove("aktif"));
    // Tambahkan kelas aktif ke menu yang diklik
    this.classList.add("aktif");
  });
});

// Pesan konfirmasi saat formulir dikirim
const form = document.querySelector("form");
if (form) {
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    alert("Terima kasih! Data Anda berhasil dikirim.");
    this.reset();
  });
}

// Tombol kembali ke atas
const btnAtas = document.createElement("button");
btnAtas.textContent = "↑";
btnAtas.style.cssText =
  "position:fixed;bottom:20px;right:20px;padding:10px 15px;background:#2d5016;color:white;border:none;border-radius:50%;cursor:pointer;font-size:18px;";
document.body.appendChild(btnAtas);

btnAtas.addEventListener("click", function () {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
