<?php
require '../template/header.php';
$prodi = get('SELECT prodi.judul, COUNT(pendaftaran.id_pendaftaran) AS jumlah_pendaftar
    FROM pendaftaran
    JOIN prodi ON pendaftaran.id_prodi = prodi.id_prodi
    GROUP BY prodi.id_prodi');
?>

<div class="shadow card p-3">
    <h5>Dashboard</h5>
</div>

<section class="section dashboard">
    <div class="row g-3 mb-3 justify-content-center">

        <div class="col-md-3">
            <div class="card info-card sales-card">

                <div class="card-body">
                    <h5 class="card-title">Jumlah User</span></h5>

                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class='bx bxs-user'></i>
                        </div>
                        <div class="ps-3">
                            <h6><?= count(get('SELECT * FROM user ORDER BY id_user DESC')); ?></h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-3">
            <div class="card info-card sales-card">

                <div class="card-body">
                    <h5 class="card-title">Jumlah Slide</span></h5>

                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class='bx bxs-image'></i>
                        </div>
                        <div class="ps-3">
                            <h6><?= count(get('SELECT * FROM slide')); ?></h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-3">
            <div class="card info-card sales-card">

                <div class="card-body">
                    <h5 class="card-title">Jumlah Fasilitas</span></h5>

                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class='bx bxs-business'></i>
                        </div>
                        <div class="ps-3">
                            <h6><?= count(get('SELECT * FROM fasilitas')); ?></h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-3">
            <div class="card info-card sales-card">

                <div class="card-body">
                    <h5 class="card-title">Jumlah Prodi</span></h5>

                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class='bx bxs-building'></i>
                        </div>
                        <div class="ps-3">
                            <h6><?= count(get('SELECT * FROM prodi')); ?></h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-3">
            <div class="card info-card sales-card">

                <div class="card-body">
                    <h5 class="card-title">Jumlah Berita</span></h5>

                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class='bx bx-news'></i>
                        </div>
                        <div class="ps-3">
                            <h6><?= count(get('SELECT * FROM berita')); ?></h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <card class="p-3">
            <div id="chart" class="card-title justify-content-center">
                Jumlah Pendaftar
            </div>
        </card>
    </div>
</div>

<script>
    let prodi = <?= json_encode($prodi); ?>;
    let nama_prodi = []
    let jumlah_prodi = []

    prodi.forEach(item => {
        nama_prodi.push(item.judul)
        jumlah_prodi.push(item.jumlah_pendaftar)
    })

    var options = {
        series: jumlah_prodi,
        labels: nama_prodi,
        chart: {
            type: 'polarArea',
        },
        stroke: {
            colors: ['#fff']
        },
        fill: {
            opacity: 0.8
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }],
        legend: {
            position: 'bottom'
        }
    };

    document.addEventListener("DOMContentLoaded", function() {
        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    });
</script>

<?php require '../template/footer.php' ?>