</main><!-- End #main -->

<!-- ======= Footer ======= -->
<footer id="footer" class="footer">
  <div class="copyright fw-bold">
    <?= $pengaturan['copyright']; ?>
  </div>
  <div class="credits">
  </div>
</footer><!-- End Footer -->

<div class="modal fade" id="LogoutModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Logout</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h6>Anda Yakin ingin Logout</h6>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
        <a href="<?= $base_url; ?>logout.php" class="btn btn-primary">Ya, saya ingin logout</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body modal-detail">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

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

  window.Parsley.addMessages("id", {
    defaultMessage: "Input tidak valid.",
    required: "Kolom ini wajib diisi.",
    minlength: "Masukkan minimal %s karakter.",
    maxlength: "Masukkan maksimal %s karakter.",
    email: "Format email tidak valid.",
    number: "Harus berupa angka.",
    url: "URL tidak valid.",
    equalto: "Input tidak sama dengan %s.",
  });

  window.Parsley.setLocale("id");

  $('.btn-detail').on('click', function() {
    let url = $(this).data('url')
    $('.modal-detail').load(url)
  })
</script>

</body>

</html>