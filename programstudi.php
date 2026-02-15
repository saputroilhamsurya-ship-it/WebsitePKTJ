<?php
require_once 'header.php';
?>

<style>
body {
    background-color: #1e0b8b;
    font-family: 'Segoe UI', Arial, sans-serif;
}

.judul {
    text-align: center;
    margin-top: 40px;   
    margin-bottom: 30px;
    font-weight: bold;
    color: #fafafa;
}

.card-prodi {
    background: #f1f1f1;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    overflow: hidden;
    margin-bottom: 30px;
    transition: 0.3s;
}

.card-prodi:hover {
    transform: translateY(-8px);
}

.card-prodi img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-body {
    padding: 20px;
}

.card-body h3 {
    color: #002f6c;
    font-weight: bold;
}

.btn-detail {
    background-color: #ffd966;
    color: #002f6c;
    font-weight: bold;
}
</style>

<div class="container">
    <h2 class="judul">Program Studi PKTJ</h2>

    <div class="row">

        <!-- RSTJ -->
        <div class="col-md-4">
            <div class="card-prodi">
                <img src="RSTJ.jpeg" alt="RSTJ">
                <div class="card-body">
                    <h3>Rekayasa Sistem Transportasi Jalan (RSTJ)</h3>
                    <p>
                        Program studi yang mempelajari perencanaan, manajemen, 
                        dan rekayasa lalu lintas untuk meningkatkan keselamatan 
                        transportasi jalan.
                    </p>
                    <a href="#" class="btn btn-detail">Selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- TRO -->
        <div class="col-md-4">
            <div class="card-prodi">
                <img src="TRO.jpeg" alt="TRO">
                <div class="card-body">
                    <h3>Teknologi Rekayasa Otomotif (TRO)</h3>
                    <p>
                        Berfokus pada teknologi kendaraan modern, sistem otomotif, 
                        serta keselamatan kendaraan bermotor.
                    </p>
                    <a href="#" class="btn btn-detail">Selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- TO -->
        <div class="col-md-4">
            <div class="card-prodi">
                <img src="TO.jpeg" alt="TO">
                <div class="card-body">
                    <h3>Transportasi Otomotif (TO)</h3>
                    <p>
                        Mempelajari operasional kendaraan, manajemen angkutan jalan, 
                        serta regulasi dan keselamatan transportasi.
                    </p>
                    <a href="#" class="btn btn-detail">Selengkapnya</a>
                </div>
            </div>
        </div>

    </div>
</div>
<?php 
?>