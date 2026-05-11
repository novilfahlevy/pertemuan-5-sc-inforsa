// Ambil elemen tombol mode gelap
const tombolDarkMode = document.getElementById('tombol-dark-mode');

// Tambahkan event untuk tombol
tombolDarkMode.addEventListener('click', function() {
  // Toggle class 'dark-mode' pada elemen body
  document.body.classList.toggle('dark-mode');

  // Kalau modenya dark mode
  const apakahModeDarkMode = document.body.classList.contains('dark-mode');
  
  if (apakahModeDarkMode === true) {
    // Ubah teks tombol menjadi 'Light Mode'
    tombolDarkMode.textContent = 'Light Mode';
  }

  if (apakahModeDarkMode === false) {
    // Ubah teks tombol menjadi 'Dark Mode'
    tombolDarkMode.textContent = 'Dark Mode';
  }
});