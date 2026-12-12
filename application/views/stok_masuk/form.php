<div class="row"><div class="col-lg-8"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url()) ?>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label" for="produk_id">Produk</label>
        <select class="form-control" id="produk_id" name="produk_id" required><option value="">Pilih produk</option>
          <?php foreach ($produk as $p): ?><option value="<?= (int) $p->id ?>" data-beli="<?= (int) $p->harga_beli ?>" <?= set_select('produk_id', $p->id) ?>><?= e($p->nama_produk) ?> (stok <?= (int) $p->stok ?>)</option><?php endforeach; ?></select></div>
      <div class="col-md-6 mb-3"><label class="form-label" for="supplier_id">Supplier</label>
        <select class="form-control" id="supplier_id" name="supplier_id" required><option value="">Pilih supplier</option>
          <?php foreach ($supplier as $s): ?><option value="<?= (int) $s->id ?>" <?= set_select('supplier_id', $s->id) ?>><?= e($s->nama_supplier) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-4 mb-3"><label class="form-label" for="jumlah">Jumlah masuk</label><input type="number" min="1" class="form-control" id="jumlah" name="jumlah" required value="<?= e(set_value('jumlah')) ?>"></div>
      <div class="col-md-4 mb-3"><label class="form-label" for="harga_beli">Harga beli satuan (Rp)</label><input type="number" min="0" class="form-control" id="harga_beli" name="harga_beli" required value="<?= e(set_value('harga_beli')) ?>"></div>
      <div class="col-md-4 mb-3"><label class="form-label" for="tanggal">Tanggal</label><input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?= e(set_value('tanggal', date('Y-m-d'))) ?>"></div>
      <div class="col-12 mb-3"><label class="form-label" for="keterangan">Keterangan</label><input class="form-control" id="keterangan" name="keterangan" maxlength="200" value="<?= e(set_value('keterangan')) ?>"></div>
    </div>
    <button class="btn bg-gradient-primary mb-0">Simpan stok masuk</button>
    <a href="<?= site_url('stok_masuk') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
<?php $this->load->vars('scripts', '<script>document.getElementById("produk_id").addEventListener("change",function(){var o=this.options[this.selectedIndex],h=document.getElementById("harga_beli");if(o&&o.dataset.beli&&h.value===""){h.value=o.dataset.beli;}});</script>'); ?>
