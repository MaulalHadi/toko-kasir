<?php $t = toko(); ?>
<div class="row justify-content-center"><div class="col-lg-6"><div class="card mb-4"><div class="card-body receipt py-4">
  <div class="text-center">
    <span class="brand-badge mb-2 no-print"><?= e(inisial_toko()) ?></span>
    <div class="font-weight-bolder fs-5"><?= e($t->nama_usaha) ?></div>
    <?php if ($t->alamat): ?><div class="text-xs"><?= e($t->alamat) ?></div><?php endif; ?>
    <?php if ($t->telepon): ?><div class="text-xs"><?= e($t->telepon) ?></div><?php endif; ?>
  </div>
  <hr class="sep">
  <div class="line"><span>No.</span><span><?= e($trx->no_transaksi) ?></span></div>
  <div class="line"><span>Waktu</span><span><?= tgl($trx->tanggal) ?></span></div>
  <div class="line"><span>Kasir</span><span><?= e($trx->kasir) ?></span></div>
  <hr class="sep">
  <?php foreach ($items as $i): ?>
  <div class="item"><div><?= e($i->nama_produk) ?></div>
    <div class="sub"><span><?= (int) $i->jumlah ?> x <?= rupiah($i->harga) ?></span><span><?= rupiah($i->subtotal) ?></span></div></div>
  <?php endforeach; ?>
  <hr class="sep">
  <div class="line"><strong>Total</strong><strong><?= rupiah($trx->total) ?></strong></div>
  <div class="line"><span>Bayar</span><span><?= rupiah($trx->bayar) ?></span></div>
  <div class="line"><span>Kembalian</span><span><?= rupiah($trx->kembalian) ?></span></div>
  <hr class="sep">
  <div class="text-center text-xs">Terima kasih sudah berbelanja.</div>
  <div class="mt-4 d-flex flex-wrap gap-2 justify-content-center no-print">
    <button type="button" class="btn btn-outline-secondary mb-0" onclick="window.print()">Cetak struk</button>
    <a href="<?= site_url('kasir') ?>" class="btn bg-gradient-primary mb-0">Transaksi baru</a>
    <a href="<?= site_url('transaksi') ?>" class="btn btn-outline-secondary mb-0">Riwayat</a>
  </div>
</div></div></div></div>
