<?php
include "layout/header.php";
include "layout/sidebar.php";
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Cek Session</h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Welcome <i><?php echo $_SESSION["username"]; ?></i></h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item">ID Anda adalah <?php echo $_SESSION["user_id"];?></li>
                        <li class="list-group-item">Username Anda adalah <?php echo $_SESSION["username"];?></li>
                    </ul>
                </div>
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