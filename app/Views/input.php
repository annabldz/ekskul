<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Task</h5>

    <form class="row g-3" action="<?= base_url('/inputsave')?>" method="POST">

      <div class="col-12">
        <label for="nama" class="form-label">Nama Task</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="col-12">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-control" required>
          <option value="">-- Pilih Status --</option>
          <option value="Belum Selesai">Belum Selesai</option>
          <option value="Selesai">Selesai</option>
        </select>
      </div>

      <div class="col-12">
        <label for="prioritas" class="form-label">Prioritas</label>
        <select id="prioritas" name="prioritas" class="form-control" required>
          <option value="">-- Pilih Prioritas --</option>
          <option value="Low">Low</option>
          <option value="Medium">Medium</option>
          <option value="High">High</option>
        </select>
      </div>

      <div class="col-12">
        <label for="tanggal" class="form-label">Deadline</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
      </div>

      <div class="text-center">
        <input type="hidden" name="user" id="user">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>

    </form>

  </div>
</div>
