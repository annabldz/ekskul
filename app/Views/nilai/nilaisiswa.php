<div class="pagetitle">
  <h1>Ekskul Saya</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Ekskul</li>
      <li class="breadcrumb-item active">Ekskul Saya</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">

<?php if(session()->getFlashdata('error')): ?>
<div class="alert alert-danger">
  <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success">
  <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<?php foreach ($ekskul_saya as $e) { ?>
<div class="card mb-2">
  <div class="card-body">
    <h5><?= $e->nama_ekskul ?></h5>
    <small>Instruktur: <?= $e->nama ?></small>

    <!-- tombol lihat & cetak nilai -->
    <div class="accordion mt-2" id="ekskul<?= $e->id_ekskul ?>">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tanggal<?= $e->id_ekskul ?>">
            Lihat Nilai
          </button>
        </h2>

        <div id="tanggal<?= $e->id_ekskul ?>" class="accordion-collapse collapse">
          <div class="accordion-body">

            <button class="btn btn-success btn-sm"
              onclick="openLihatNilai(<?= $e->id_ekskul ?>)"
              data-bs-toggle="modal"
              data-bs-target="#modalLihatNilai">
              Lihat Nilai
            </button>

            <a href="<?= base_url('nilai/cetak/'.$e->id_ekskul) ?>" 
               class="btn btn-danger btn-sm" 
               target="_blank">
               Cetak PDF Nilai
            </a>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php } ?>

<!-- Modal Lihat Nilai -->
<div class="modal fade" id="modalLihatNilai">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Data Nilai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="bodyLihatNilai">
      </div>

    </div>
  </div>
</div>

  </div>
</div>
</section>

<script>
function openLihatNilai(id) {
  fetch('<?= base_url("nilai/list") ?>/' + id)
    .then(r => r.text())
    .then(html => {
      document.getElementById('bodyLihatNilai').innerHTML = html;
    });
}
</script>
