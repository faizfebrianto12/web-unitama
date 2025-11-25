<?php require 'helper.php' ?>

<?php
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    //Cek User
    $cekUser = getRow("SELECT * FROM user WHERE username = '$username'");
    if ($cekUser) {

        //cek Password
        if (password_verify($password, $cekUser['password'])) {
            $_SESSION['id_user'] = $cekUser['id_user'];
            $_SESSION['role'] = $cekUser['role'];
            $_SESSION['berhasil'] = 'Login Berhasil';
            redirectUrl('admin/dashboard');
        }
    }

    $_SESSION['gagal'] = 'Login Gagal, Username atau password salah';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title><?= $pengaturan['appname']; ?></title>
    <meta content="<?= $pengaturan['description']; ?>" name="description">
    <meta content="<?= $pengaturan['keyword']; ?>" name="keywords">
    <meta content="<?= $pengaturan['author']; ?>" name="keywords">

    <!-- Favicons -->
    <link href="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= $base_url; ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $base_url; ?>assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="<?= $base_url; ?>assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="<?= $base_url; ?>assets/vendor/remixicon/remixicon.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.3/css/buttons.dataTables.css">

    <!-- Template Main CSS File -->
    <link href="<?= $base_url; ?>assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <div id="pesan-berhasil" data-pesan="<?= isset($_SESSION['berhasil']) ? $_SESSION['berhasil'] : ''; ?>"></div>
    <div id="pesan-gagal" data-pesan="<?= isset($_SESSION['gagal']) ? $_SESSION['gagal'] : ''; ?>"></div>

    <?php unset($_SESSION['berhasil']) ?>
    <?php unset($_SESSION['gagal']) ?>

    <main>
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="index.html" class="logo d-flex align-items-center w-auto">
                                    <img src="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" alt="">
                                    <span class="d-none d-lg-block"><?= $pengaturan['appname']; ?></span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                                        <p class="text-center small">Enter your username & password to login</p>
                                    </div>

                                    <form class="row g-3 needs-validation" novalidate method="post" action="">

                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label">Username</label>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text" id="inputGroupPrepend">@</span>
                                                <input type="text" name="username" class="form-control" id="yourUsername" required>
                                                <div class="invalid-feedback">Please enter your username.</div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" id="yourPassword" required>
                                            <div class="invalid-feedback">Please enter your password!</div>
                                        </div>

                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit" name="submit">Login</button>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            <div class="credits">
                                <!-- All the links in the footer should remain intact. -->
                                <!-- You can delete the links only if you purchased the pro version. -->
                                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                                <?= $pengaturan['copyright']; ?>
                            </div>

                        </div>
                    </div>
                </div>

            </section>

        </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js" integrity="sha512-eyHL1atYNycXNXZMDndxrDhNAegH2BDWt1TmkXJPoGf1WLlNYt08CSjkqF5lnCRmdm3IrkHid8s2jOUY4NIZVQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Vendor JS Files -->
    <script src="<?= $base_url; ?>assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/chart.js/chart.umd.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/echarts/echarts.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/quill/quill.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/php-email-form/validate.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src=" https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.0/js/dataTables.bootstrap5.js"></script>

    <script src="https://cdn.datatables.net/buttons/3.2.3/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.print.min.js"></script>


    <!-- Template Main JS File -->
    <script src="<?= $base_url; ?>assets/js/main.js"></script>

    <script>
        new DataTable('#data-table');

        new DataTable('#table-export', {
            layout: {
                topStart: {
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                }
            }
        });

        $('#form').parsley({
            errorClass: 'is-invalid text-red',
            successClass: 'is-valid',
            errorsWrapper: '<span class="invalid-feedback"></span>',
            errorTemplate: '<span></span>',
            trigger: 'change'
        });

        let pesanBerhasil = $('#pesan-berhasil').data('pesan')
        if (pesanBerhasil) {
            Swal.fire({
                title: "Good job!",
                text: pesanBerhasil,
                icon: "success"
            });
        }

        let pesanGagal = $('#pesan-gagal').data('pesan')
        if (pesanGagal) {
            Swal.fire({
                title: "Oopss...",
                text: pesanGagal,
                icon: "error"
            });
        }


        $('#upload').on('change', function(event) {
            $('#preview').attr('src', URL.createObjectURL(event.target.files[0]))
        })

        $('#data-table').on('click', '.btn-delete', function(event) {
            event.preventDefault()
            let href = $(this).attr('href')
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.location.href = href
                }
            });
        })
    </script>

</body>

</html>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

</body>

</html>