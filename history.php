<?php
include "layout/header.php";
include "layout/sidebar.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM tpp_entri
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Riwayat Entri Deskripsi Kegiatan TPP</h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        Berikut adalah riwayat entri deskripsi kegiatan TPP milik
                        <i><?php echo $_SESSION["username"];?></i>,
                        yang dapat pengguna periksa dan ubah sesuai kebutuhan. Bila pengguna ingin mengedit entri, harap
                        klik
                        [Edit] pada entri yang hendak diubah
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row gy-4">
                        <?php while ($row = $result->fetch_assoc()): ?>

                        <div class="card">
                            <div class="card-body">

                                <dl class="row">
                                    <dt class="col-sm-2">Time</dt>
                                    <dd class="col-sm-10"><?= $row["created_at"] ?></dd>

                                    <dt class="col-sm-2">Description</dt>
                                    <dd class="col-sm-10">
                                        <?= nl2br(htmlspecialchars($row["description"])) ?>
                                    </dd>
                                </dl>

                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <a href="edit.php?id=<?= $row["id"] ?>">
                                        Edit
                                    </a>

                                    |

                                    <a href="delete.php?id=<?= $row["id"] ?>"
                                        onclick="return confirm('Apakah Anda yakin menghapus entri ini?')">
                                        Delete
                                    </a>
                                </li>

                            </ul>
                        </div>

                        <?php endwhile; ?>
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


<!-- // 1st iteration -->
<!-- <?php while ($row = $result->fetch_assoc()): ?>
    <div style="margin-bottom: 15px;">
        <b>ID:</b> <?= $row["id"] ?><br>
        <b>Time:</b> <?= $row["created_at"] ?><br>
        <b>Description:</b><br>
        <?= htmlspecialchars($row["description"]) ?>
    </div>
    <hr>
<?php endwhile; ?> -->