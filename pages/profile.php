<!-- pages/profile.php -->

<!-- CSS langsung -->
<style>
  body {
    background: #f4f6f9;
  }

  .profile-container {
    max-width: 600px;
    margin: 30px auto;
  }

  .profile-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-top: 4px solid #007bff;
  }

  .profile-title {
    text-align: center;
    font-weight: 700;
    font-size: 1.7rem;
    margin-bottom: 5px;
  }

  .profile-subtitle {
    text-align: center;
    color: #6c757d;
    font-size: 1rem;
    margin-bottom: 20px;
  }

  .profile-section-title {
    font-weight: 600;
    margin-top: 15px;
    color: #333;
  }

  .profile-section-title i {
    margin-right: 6px;
    color: #007bff;
  }

  hr {
    border-top: 1px solid #e0e0e0;
  }

  .profile-text {
    color: #555;
    margin-bottom: 10px;
  }
</style>


<div class="content-wrapper">

  <section class="content">
    <div class="container-fluid">

      <!-- Profile Box -->
      <div class="profile-container">
        <div class="profile-card">

          <h3 class="profile-title">Nabila Khalilah Sabrina</h3>
          <p class="profile-subtitle">Mahasiswa Teknologi Informasi</p>

          <hr>

          <h5 class="profile-section-title">
            <i class="fas fa-book"></i> Pendidikan
          </h5>
          <p class="profile-text">Universitas Sari Mulia, Jurusan Teknologi Informasi.</p>

          <h5 class="profile-section-title">
            <i class="fas fa-map-marker-alt"></i> Lokasi
          </h5>
          <p class="profile-text">Banjarmasin, Kalimantan Selatan</p>

          <h5 class="profile-section-title">
            <i class="far fa-file-alt"></i> Catatan
          </h5>
          <p class="profile-text">Sedang belajar membuat sistem web dengan AdminLTE dan PHP.</p>

        </div>
      </div>

    </div>
  </section>

</div>
