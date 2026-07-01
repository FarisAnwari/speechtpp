<?php
include "layout/header.php";
include "layout/sidebar.php";

$text = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $text = $_POST["description"] ?? "";
}
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Sistem Pengisian Deskripsi Kegiatan TPP Berbasis Speech-to-Text</h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        Selamat datang, <i><?php echo $_SESSION["username"]; ?></i>. Pengguna dapat mengisi deskripsi
                        kegiatan dengan mengetik secara manual atau menggunakan fitur speech-to-text melalui mikrofon.
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-3">
                            <a class="btn" type="button" data-bs-toggle="collapse" href="#caraPenggunaan" role="button"
                                aria-expanded="false" aria-controls="caraPenggunaan">
                                Cara Penggunaan
                                <i id="iconcollapse" class="bi bi-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row m-2">
                        <div class="collapse col-7" id="caraPenggunaan">
                            <ol class="list-group list-group-numbered list-group-flush">
                                <li class="list-group-item">Klik tombol "Mulai Transkripsi"</li>
                                <li class="list-group-item">Ucapkan deskripsi kegiatan</li>
                                <li class="list-group-item">Klik "Hentikan Transkripsi"</li>
                                <li class="list-group-item">Periksa hasil transkripsi</li>
                                <li class="list-group-item">Bila sudah yakin, maka Klik "Submit Data"</li>
                            </ol>
                        </div>
                    </div>
                    <div class="row">
                        <form method="POST" action="inc/submitentri.php">
                            <div class="mb-3">
                                <textarea id="box" name="description" rows="5" class="form-control"
                                    placeholder="Pagi ini zoom dari jam 7 hingga jam 8"><?php echo htmlspecialchars($text); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <button id="speechButton" type="button" class="btn btn-outline-secondary"
                                    onclick="toggleSpeech()">
                                    <i class="bi bi-mic-fill"></i>
                                    Mulai Transkripsi
                                </button>
                                <button type="button" class="btn btn-outline-danger" onclick="clearEntry()">
                                    <i class="bi bi-trash-fill"></i>
                                    Hapus Entri
                                </button>
                                <button type="submit" class="btn btn-outline-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Submit Data
                                </button>
                                <!-- <button type="button" class="btn btn-outline-secondary" onclick="startSpeech()">🎤 Mulai
                                    Transkripsi</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="stopSpeech()">⏹
                                    Hentikan Transkripsi</button> -->
                            </div>
                            <div class="mb-3">
                                <p id="status" class="form-text">Status: Idle</p>
                            </div>

                        </form>
                    </div>

                    <!-- <div class="row">
                        <ul class="list-group">
                        <li class="list-group-item">ID Anda adalah <?php echo $_SESSION["user_id"];?></li>
                        <li class="list-group-item">Username Anda adalah <?php echo $_SESSION["username"];?></li>
                        </ul>
                    </div> -->

                </div>
                <!-- cek session asli -->
                <!-- <?php
                echo "<p>";
                print_r($_SESSION);

                echo $_SESSION["user_id"];
                echo "<br>";
                echo $_SESSION["username"];
                echo "</p>";

                ?> -->
            </div>
        </div>
    </div>
</main>

<?php
include "layout/footer.php";
?>