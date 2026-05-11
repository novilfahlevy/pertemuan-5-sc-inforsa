// Ambil dulu elemen input pencariannya
const inputPencarian = document.getElementById('input-pencarian');

// Ambil container dari pengumuman
const daftarPengumuman = document.querySelectorAll('article');

// Tambahkan event untuk input pencariannya
inputPencarian.addEventListener('keyup', function() {
  // Ambil nilai dari input pencarian (ubah menjadi huruf kecil semua)
  const kataKunci = inputPencarian.value.toLowerCase();

  daftarPengumuman.forEach(function(pengumuman) {
    const judulPengumuman = pengumuman.querySelector('h2').textContent.toLowerCase();
    if (judulPengumuman.includes(kataKunci)) {
      pengumuman.style.display = ''; // Tampilkan pengumuman
    } else {
      pengumuman.style.display = 'none'; // Sembunyikan pengumuman
    }
  });
});