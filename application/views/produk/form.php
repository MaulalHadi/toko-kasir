<?php $v = function ($f, $d = '') use ($row) { return e(set_value($f, $row ? $row->$f : $d)); }; ?>
<div class="row"><div class="col-lg-8"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url()) ?>
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label" for="kode">Kode produk</label><input class="form-control" id="kode" name="kode" maxlength="20" required value="<?= $v('kode') ?>"></div>
      <div class="col-md-8 mb-3"><label class="form-label" for="nama_produk">Nama produk</label><input class="form-control" id="nama_produk" name="nama_produk" maxlength="120" required value="<?= $v('nama_produk') ?>"></div>
      <div class="col-md-6 mb-3"><label class="form-label" for="kategori_id">Kategori</label>
        <select class="form-control" id="kategori_id" name="kategori_id" required><option value="">Pilih kategori</option>
          <?php $sel = set_value('kategori_id', $row ? $row->kategori_id : ''); foreach ($kategori as $k): ?>
            <option value="<?= (int) $k->id ?>" <?= (string) $sel === (string) $k->id ? 'selected' : '' ?>><?= e($k->nama_kategori) ?></option>
          <?php endforeach; ?></select></div>
      <div class="col-md-3 mb-3"><label class="form-label" for="harga_beli">Harga beli (Rp)</label><input type="number" min="0" class="form-control" id="harga_beli" name="harga_beli" required value="<?= $v('harga_beli', '0') ?>"></div>
      <div class="col-md-3 mb-3"><label class="form-label" for="harga_jual">Harga jual (Rp)</label><input type="number" min="1" class="form-control" id="harga_jual" name="harga_jual" required value="<?= $v('harga_jual') ?>"></div>
      <div class="col-md-6 mb-3"><label class="form-label" for="stok">Stok</label><input type="number" min="0" class="form-control" id="stok" name="stok" required value="<?= $v('stok', '0') ?>"></div>
      <div class="col-md-6 mb-3"><label class="form-label" for="stok_minimum">Stok minimum</label><input type="number" min="0" class="form-control" id="stok_minimum" name="stok_minimum" required value="<?= $v('stok_minimum', '5') ?>"></div>
    </div>
    <button class="btn bg-gradient-primary mb-0">Simpan produk</button>
    <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
