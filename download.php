<?php
require_once 'header.php';
?>

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', Arial, sans-serif;
}

.judul {
    text-align: center;
    margin: 50px 0 40px;
    font-weight: tahoma;
    font-weight: bold;
    color: #002f6c;
}

.card-download {
    background: #7bd4cb9a;
    border-radius: 55px;
    padding: 80px;
    margin-bottom: 90px;
    box-shadow: 0 5px 10px rgba(0,0,0,0.05);
    transition: 0.9s;
    width: 600px;
    height: 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-left: auto;
    margin-right: auto;
}

.card-download:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
    text-align: center;
}

.card-download h4 {
    color: #002f6c;
    font-weight: bold;
    text-align: center;
}

.btn-download {
    background: #ffd966;
    color: #002f6c;
    font-weight: bold;
    border-radius: 30px;
    text-align: center;
}

.btn-download:hover {
    background: #ffcc00;
}
</style>

<div class="container">
    <h2 class="judul">Download Brosur PKTJ</h2>

    <div class="row">

        <div class="col-md-12">
            <div class="card-download">
                <h4>📘 Brosur PKTJ</h4>
                <p>Unduh brosur resmi Politeknik Keselamatan Transportasi Jalan.</p>
                <a href="brosur_pktj.pdf" class="btn btn-download" download>Download</a>
            </div>
    </div>
</div>

<?php
?>
