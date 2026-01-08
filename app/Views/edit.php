<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Task</h5>

    <form class="row g-3" action="<?= base_url('/editsave') ?>" method="POST">

      <div class="col-12">
        <label class="form-label">Nama</label>
<input type="text" class="form-control" name="nama" value="<?= $love['nama'] ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label">Status</label>
        <select class="form-control" name="status" required>
          <option value="Belum Selesai" <?= $love['status'] == 'Belum Selesai' ? 'selected' : '' ?>>
Belum Selesai</option>
          <option value="Selesai" <?= $love['status'] == 'Selesai' ? 'selected' : '' ?>>
Selesai</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Prioritas</label>
        <select class="form-control" name="prioritas" required>
          <option value="Low" <?= $love['prioritas'] == 'Low' ? 'selected' : '' ?>>
>Low</option>
          <option value="Medium" <?= $love['prioritas'] == 'Medium' ? 'selected' : '' ?>>
Medium</option>
          <option value="High" <?= $love['prioritas'] == 'High' ? 'selected' : '' ?>>
High</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Tanggal</label>
<input type="date" class="form-control" name="tanggal" value="<?= $love['tanggal'] ?>" required>
      </div>

<input type="hidden" name="id" value="<?= $love['id'] ?>">

      <div class="text-center">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('/task') ?>" class="btn btn-secondary">Batal</a>
      </div>

    </form>
  </div>
</div>
