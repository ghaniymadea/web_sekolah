<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Form & Tabel</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Header -->
  <header class="header">
    <h1>Dashboard Admin</h1>
    <div class="user-info">Halo, Admin</div>
  </header>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <nav>
        <ul>
           <li><a href="home.html">Home</a></li>
          <li><a href="profil.html">Profil</a></li>
          <li><a href="akademik.html">Akademik</a></li>
          <li><a href="jurusan.html">Jurusan</a></li>
          <li><a href="kesiswaan.html">Kesiswaan</a></li>
          <li><a href="informasi.html">Informasi</a></li>
          <li><a href="kurikulum.html">Kurikulum</a></li>
          <li><a href="kontak.html">Kontak</a></li>
        </ul>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h2>Form Input Data</h2>
      <form id="dataForm" class="form-box">
        <label for="jenis">BC:</label>
        <input type="text" id="jenis" required>

        <label for="nama">RPL:</label>
        <input type="text" id="nama" required>

        <label for="keterangan">TJKT:</label>
        <textarea id="keterangan" rows="3" required></textarea>

        <label for="keterangan">DKV:</label>
        <textarea id="keterangan" rows="3" required></textarea>

        <button type="submit" class="btn add">Tambah Data</button>
      </form>

      <h2 style="margin-top:30px;">Tabel Data</h2>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>BC</th>
            <th>RPL</th>
            <th>TJKT</th>
            <th>DKV</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <!-- Data otomatis masuk sini -->
        </tbody>
      </table>
    </main>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>© 2025 Dashboard Admin</p>
  </footer>

  <script>
    let counter = 1;
    const form = document.getElementById("dataForm");
    const tableBody = document.getElementById("tableBody");

    form.addEventListener("submit", function(e) {
      e.preventDefault();

      const jenis = document.getElementById("jenis").value;
      const nama = document.getElementById("nama").value;
      const keterangan = document.getElementById("keterangan").value;

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${counter++}</td>
        <td>${jenis}</td>
        <td>${nama}</td>
        <td>${keterangan}</td>
        <td>${keterangan}</td>
        <td>
          <button class="btn edit">Edit</button>
          <button class="btn delete">Hapus</button>
        </td>
      `;
      tableBody.appendChild(row);

      // Reset form
      form.reset();

      // Tambah event hapus
      row.querySelector(".delete").addEventListener("click", () => {
        row.remove();
      });

      // Tambah event edit
      row.querySelector(".edit").addEventListener("click", () => {
        document.getElementById("jenis").value = row.children[1].textContent;
        document.getElementById("nama").value = row.children[2].textContent;
        document.getElementById("keterangan").value = row.children[3].textContent;
        row.remove();
      });
    });
  </script>
</body>
</html>