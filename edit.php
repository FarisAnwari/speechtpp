<?php
include "layout/header.php";
include "layout/sidebar.php";

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM tpp_entri WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data not found.");
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Edit Entri</h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <form method="POST" action="update.php">

                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                            <div class="mb-3">
                                <textarea id="box" name="description" rows="5"
                                    class="form-control"><?= htmlspecialchars($data["description"]) ?></textarea>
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
                                    Update
                                </button>
                                <!-- <button type="submit" class="btn btn-success">Update</button> -->
                            </div>
                            <div class="mb-3">
                                <p id="status" class="form-text">Status: Idle</p>
                            </div>
                        </form>
                    </div>
                    <a href="history.php">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include "layout/footer.php";
?>