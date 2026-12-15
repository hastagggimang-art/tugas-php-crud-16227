<?php
// menyertakan file koneksi
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <style>
      /* scroll halus + offset agar judul tidak tertutup navbar sticky */
      html { scroll-behavior: smooth; }
      section { scroll-margin-top: 56px; }
      .jadwal-card .card-body { font-size: 0.85rem; }
      .jadwal-item + .jadwal-item { margin-top: 1rem; }
      .foto-profil { width: 220px; height: 220px; object-fit: cover; object-position: center 15%; }

      /* tombol Scroll to Top */
      #btn-top {
        position: fixed;
        right: 20px;
        bottom: 20px;
        width: 48px;
        height: 48px;
        display: none;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        z-index: 1050;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      }

      /* tombol theme: ikon rapi */
      .btn-theme { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <!-- theme switcher begin -->
          <div class="d-flex gap-2 ms-lg-3 mb-2 mb-lg-0">
            <button id="btn-dark" class="btn btn-dark btn-theme" type="button" title="Dark" aria-label="Dark theme">
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button id="btn-light" class="btn btn-danger btn-theme" type="button" title="Light" aria-label="Light theme">
              <i class="bi bi-brightness-high-fill"></i>
            </button>
          </div>
          <!-- theme switcher end -->
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="https://picsum.photos/seed/banner/600/450" class="img-fluid" width="300" alt="Banner" />
          <div>
            <h1 class="fw-bold display-4">
              Create Memories, Save Memories, Everyday
            </h1>
            <h4 class="lead display-6">
              Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
            </h4>
            <div id="tanggal" class="mt-3 fw-semibold"></div>
            <div id="jam" class="fw-semibold"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- profile begin -->
    <section id="profile" class="p-5">
      <div class="container">
        <h1 class="fw-bold display-5 pb-3 text-center">Profil Mahasiswa</h1>
        <div class="row align-items-center justify-content-center">

          <!-- foto bulat: di kiri (>= md), di atas nama (< md) -->
          <div class="col-12 col-md-4 text-center mb-3 mb-md-0">
            <img
              src="img/foto.jpg"
              alt="Foto Profil"
              class="rounded-circle foto-profil shadow" 
              onerror="this.onerror=null;this.src='https://placehold.co/220x220?text=Foto';"
            />
          </div>

          <!-- data diri -->
          <div class="col-12 col-md-7">
            <!-- <= 768px: nama di tengah di bawah foto -->
            <h4 class="text-center text-md-start mb-3">Hitra Say Bharast</h4>
            <table class="table table-borderless table-sm align-top mb-0 bg-transparent">
              <tbody>
                <tr>
                  <th scope="row" class="bg-transparent" style="width: 130px">NIM</th>
                  <td class="bg-transparent">: A11.2025.16227</td>
                </tr>
                <tr>
                  <th scope="row" class="bg-transparent">Program Studi</th>
                  <td class="bg-transparent">: Teknik Informatika</td>
                </tr>
                <tr>
                  <th scope="row" class="bg-transparent">Email</th>
                  <td class="bg-transparent">: 111202516227@mhs.dinus.ac.id</td>
                </tr>
                <tr>
                  <th scope="row" class="bg-transparent">Telepon</th>
                  <td class="bg-transparent">: +62 813 9205 6533</td>
                </tr>
                <tr>
                  <th scope="row" class="bg-transparent">Alamat</th>
                  <td class="bg-transparent">: Jl. Puspowarno 6A No. 3, Semarang</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-5 pb-3">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h1>
        <!-- >= md (768px): 4 kartu per baris, rata kiri | < md: 1 kartu per baris -->
        <div class="row row-cols-1 row-cols-md-4 g-3 justify-content-start">

          <div class="col">
            <div class="card jadwal-card h-100 shadow-sm">
              <div class="card-header bg-primary text-white fw-semibold">Senin</div>
              <div class="card-body">
                <div class="jadwal-item">
                  <div class="fw-bold">08.40-10.20</div>
                  <div>Dasar Pemrograman</div>
                  <div class="text-body-secondary small">A11.4110 &bull; 4 SKS</div>
                  <div>Ruang D.3.N</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card jadwal-card h-100 shadow-sm">
              <div class="card-header bg-success text-white fw-semibold">Selasa</div>
              <div class="card-body">
                <div class="jadwal-item">
                  <div class="fw-bold">12.30-15.00</div>
                  <div>Logika Informatika</div>
                  <div class="text-body-secondary small">A11.4302 &bull; 3 SKS</div>
                  <div>Ruang H.3.1</div>
                </div>
                <div class="jadwal-item">
                  <div class="fw-bold">18.30-20.10</div>
                  <div>Pemrograman Berbasis Web</div>
                  <div class="text-body-secondary small">A11.43RPL &bull; 2 SKS</div>
                  <div>Ruang Kulino</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card jadwal-card h-100 shadow-sm">
              <div class="card-header bg-danger text-white fw-semibold">Rabu</div>
              <div class="card-body">
                <div class="jadwal-item">
                  <div class="fw-bold">10.20-12.00</div>
                  <div>Dasar Pemrograman</div>
                  <div class="text-body-secondary small">A11.4110 &bull; 4 SKS</div>
                  <div>Ruang H.4.6</div>
                </div>
                <div class="jadwal-item">
                  <div class="fw-bold">12.30-15.00</div>
                  <div>Kalkulus</div>
                  <div class="text-body-secondary small">A11.4109 &bull; 3 SKS</div>
                  <div>Ruang H.5.10</div>
                </div>
                <div class="jadwal-item">
                  <div class="fw-bold">18.30-20.10</div>
                  <div>Fisika</div>
                  <div class="text-body-secondary small">A11.41RPL &bull; 4 SKS</div>
                  <div>Ruang Kulino</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card jadwal-card h-100 shadow-sm">
              <div class="card-header bg-warning text-dark fw-semibold">Kamis</div>
              <div class="card-body">
                <div class="jadwal-item">
                  <div class="fw-bold">10.20-12.00</div>
                  <div>Keterampilan Interpersonal</div>
                  <div class="text-body-secondary small">A11.4702 &bull; 2 SKS</div>
                  <div>Ruang H.5.5</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card jadwal-card h-100 shadow-sm">
              <div class="card-header bg-info text-dark fw-semibold">Jumat</div>
              <div class="card-body">
                <div class="jadwal-item">
                  <div class="fw-bold">18.30-20.10</div>
                  <div>Fisika</div>
                  <div class="text-body-secondary small">A11.41RPL &bull; 4 SKS</div>
                  <div>Ruang Kulino</div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= htmlspecialchars($row['gambar'] ?? '') ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul'] ?? '') ?>" />
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['judul'] ?? '') ?></h5>
                <p class="card-text"><?= htmlspecialchars($row['isi'] ?? '') ?></p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://picsum.photos/seed/gal1/1000/500" class="d-block w-100" alt="Gallery 1" />
            </div>
            <div class="carousel-item">
              <img src="https://picsum.photos/seed/gal2/1000/500" class="d-block w-100" alt="Gallery 2" />
            </div>
            <div class="carousel-item">
              <img src="https://picsum.photos/seed/gal4/1000/500" class="d-block w-100" alt="Gallery 3" />
            </div>
            <div class="carousel-item">
              <img src="https://picsum.photos/seed/gal5/1000/500" class="d-block w-100" alt="Gallery 4" />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/hastahitra?mdxt=NWh0eHBxcnhrcXM1" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-instagram"></i></a>
        <a href="https://x.com/Rip_ilap" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-twitter"></i></a>
        <a href="https://wa.me/qr/WQ7DXIWO6AE5N1" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-whatsapp"></i></a>
      </div>
      <div>My Daily Journal &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- scroll to top begin -->
    <button id="btn-top" class="btn btn-danger" type="button" title="Kembali ke atas" aria-label="Scroll to top">
      <i class="bi bi-arrow-up"></i>
    </button>
    <!-- scroll to top end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // ===== Tanggal dan Jam =====
      function tampilWaktu() {
        const now = new Date();
        const hari = now.toLocaleDateString("id-ID", {
          weekday: "long", day: "numeric", month: "long", year: "numeric",
        });
        const jam = now.toLocaleTimeString("id-ID", {
          hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: false,
        }).replace(/\./g, ":");
        document.getElementById("tanggal").textContent = hari;
        document.getElementById("jam").textContent = jam;
      }
      tampilWaktu();
      setInterval(tampilWaktu, 1000);

      // ===== Scroll to Top =====
      const btnTop = document.getElementById("btn-top");
      window.addEventListener("scroll", function () {
        btnTop.style.display = window.scrollY > 300 ? "flex" : "none";
      });
      btnTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // ===== Theme Switcher (Dark / Light) =====
      function setTheme(theme) {
        document.documentElement.setAttribute("data-bs-theme", theme);
        try { localStorage.setItem("theme", theme); } catch (e) {}
      }
      document.getElementById("btn-dark").addEventListener("click", function () { setTheme("dark"); });
      document.getElementById("btn-light").addEventListener("click", function () { setTheme("light"); });

      // pulihkan tema terakhir (default: light)
      try { setTheme(localStorage.getItem("theme") || "light"); } catch (e) { setTheme("light"); }
    </script>
  </body>
</html>
