# 🌿 VeggieGuide: DSS for Vegetarian Restaurants

**VeggieGuide** adalah sebuah aplikasi berbasis web yang berfungsi sebagai **Sistem Pendukung Keputusan (SPK)** untuk memberikan rekomendasi restoran vegetarian terbaik, khususnya di kawasan Batam Center. 

Aplikasi ini menggunakan algoritma **Simple Additive Weighting (SAW)** untuk melakukan perankingan restoran berdasarkan kriteria-kriteria spesifik yang disesuaikan dengan preferensi pengguna. Selain itu, platform ini juga menyediakan modul edukasi interaktif mengenai 7 jenis gaya hidup vegetarian.

---

## 🚀 Fitur Utama

### 👨‍💻 Halaman Pengguna (User)
* **Edukasi Vegetarian:** Informasi komprehensif mengenai 7 klasifikasi vegetarian (Vegan, Lacto, Ovo, Lacto-Ovo, Fruitarian, Partial, dan Semi-Vegetarian).
* **Sistem Rekomendasi (SAW):** Menampilkan perankingan restoran vegetarian terbaik secara otomatis berdasarkan perhitungan matematis yang objektif.
* **Formulir Feedback:** Fitur bagi pengguna untuk mengirimkan saran, kritik, atau rekomendasi restoran baru langsung ke pihak administrator.

### 🔐 Halaman Administrator (Admin)
* **Autentikasi Aman:** Sistem *login* admin yang dilindungi dengan enkripsi *password* MD5.
* **Manajemen Data (CRUD):** Admin dapat menambah, mengubah, dan menghapus data restoran beserta nilai kriterianya.
* **Transparansi Perhitungan SAW:** Admin dapat melihat detail matriks keputusan dan matriks normalisasi dari algoritma SAW.
* **Manajemen Feedback:** Membaca dan mengelola pesan/saran yang masuk dari pengguna.

---

## 🧮 Algoritma & Kriteria (SAW)

Sistem ini menggunakan metode *Simple Additive Weighting* (SAW) dengan 5 kriteria utama:
1. **Harga (C1)** - Atribut *Benefit*
2. **Kualitas Makanan (C2)** - Atribut *Benefit*
3. **Pelayanan (C3)** - Atribut *Benefit*
4. **Lokasi (C4)** - Atribut *Benefit*
5. **Variasi Menu (C5)** - Atribut *Benefit*

---

## 🛠️ Teknologi yang Digunakan

* **Bahasa Pemrograman:** PHP (Native) 
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript, jQuery
* **Framework CSS:** Bootstrap
* **Ikon & Animasi:** FontAwesome, Owl Carousel

---

## ⚙️ Panduan Instalasi (Cara Menjalankan di Localhost)

Ikuti langkah-langkah berikut untuk menjalankan proyek VeggieGuide di komputer Anda:

1. **Persiapan Aplikasi:** Pastikan Anda telah menginstal [XAMPP](https://www.apachefriends.org/index.html) (Apache & MySQL).
2. **Clone Repositori:**
   ```bash
   git clone [https://github.com/maitriyanamettallia/veggieguide.git](https://github.com/maitriyanamettallia/veggieguide.git)
