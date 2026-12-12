<div class="page-head">
  <div><h3><?= e($sapaan) ?>, <?= e(explode(' ', trim($this->session->userdata('nama')))[0]) ?></h3><p><?= e(tanggal_id()) ?></p></div>
  <?php if (check_access($this->session->userdata("role_id"), 'kasir')): ?><a href="<?= site_url('kasir') ?>" class="btn bg-white text-dark mb-0">Mulai transaksi</a><?php endif; ?>
</div>
<div class="row">
  <div class="col-xl-4 col-sm-6 mb-4">
    <div class="card stat-card"><div class="card-body p-3">
      <div class="row"><div class="col-8">
        <p class="stat-label">Penjualan hari ini</p>
        <h5 class="stat-value"><?= rupiah($hari_ini->omzet) ?></h5>
        <?php if (!$semua_data): ?><span class="text-xs text-muted">Hanya transaksi Anda</span><?php endif; ?>
      </div>
      <div class="col-4 text-end"><div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle"><?= ikon("ni-money-coins", 22, "text-white") ?></div></div></div>
    </div></div>
  </div>
  <div class="col-xl-4 col-sm-6 mb-4">
    <div class="card stat-card"><div class="card-body p-3">
      <div class="row"><div class="col-8">
        <p class="stat-label">Transaksi hari ini</p>
        <h5 class="stat-value"><?= (int) $hari_ini->jml ?></h5>
      </div>
      <div class="col-4 text-end"><div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle"><?= ikon("ni-shop", 22, "text-white") ?></div></div></div>
    </div></div>
  </div>
  <div class="col-xl-4 col-sm-6 mb-4">
    <div class="card stat-card"><div class="card-body p-3">
      <div class="row"><div class="col-8">
        <p class="stat-label">Produk perlu restock</p>
        <h5 class="stat-value"><?= (int) $jml_menipis ?></h5>
      </div>
      <div class="col-4 text-end"><div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle"><?= ikon("ni-box-2", 22, "text-white") ?></div></div></div>
    </div></div>
  </div>
</div>

<div class="row">
  <div class="col-lg-7 mb-4">
    <div class="card"><div class="card-header pb-0"><h6>Penjualan 7 hari terakhir</h6></div>
      <div class="card-body p-3"><div class="chart"><canvas id="grafik" class="chart-canvas" height="300" role="img" aria-label="Grafik batang penjualan 7 hari terakhir"></canvas></div></div>
    </div>
  </div>
  <div class="col-lg-5 mb-4">
    <div class="card h-100"><div class="card-header pb-0"><h6>Perlu restock</h6></div>
      <div class="card-body p-3">
        <?php if (!$menipis): ?><p class="text-sm mb-0">Semua stok masih aman.</p><?php endif; ?>
        <ul class="list-group">
          <?php foreach ($menipis as $p): list($lbl, $warna) = M_produk::status($p); ?>
          <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
            <div><h6 class="mb-1 text-dark text-sm"><?= e($p->nama_produk) ?></h6><span class="text-xs">Sisa <?= (int) $p->stok ?>, minimum <?= (int) $p->stok_minimum ?></span></div>
            <span class="badge badge-sm bg-gradient-<?= $warna ?> align-self-center"><?= e($lbl) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="row"><div class="col-12 mb-4"><div class="card">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center"><h6 class="mb-0">Transaksi terakhir</h6>
    <?php if (check_access($this->session->userdata("role_id"), 'transaksi')): ?><a href="<?= site_url('transaksi') ?>" class="btn btn-sm btn-outline-secondary mb-0">Lihat semua</a><?php endif; ?></div>
  <div class="card-body px-0 pt-2 pb-2"><div class="table-responsive"><table class="table align-items-center mb-0"><tbody>
    <?php foreach ($terakhir as $r): ?>
    <tr><td class="ps-4 text-sm"><?= e($r->no_transaksi) ?><br><span class="text-xs text-muted"><?= tgl($r->tanggal) ?>, <?= e($r->kasir) ?></span></td><td class="text-sm text-end pe-4 font-weight-bold"><?= rupiah($r->total) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$terakhir): ?><tr><td class="text-center text-sm py-4">Belum ada transaksi. Transaksi pertama akan muncul di sini.</td></tr><?php endif; ?>
  </tbody></table></div></div>
</div></div></div>
<?php
$label = []; $nilai = [];
foreach ($harian as $h) { $label[] = date('d/m', strtotime($h['hari'])); $nilai[] = $h['omzet']; }
$scripts = '<script src="' . base_url('assets/js/plugins/chartjs.min.js') . '"></script>
<script>
new Chart(document.getElementById("grafik").getContext("2d"), {
  type: "bar",
  data: { labels: ' . json_encode($label) . ', datasets: [{ label: "Penjualan (Rp)", data: ' . json_encode($nilai) . ', backgroundColor: "#5e72e4", borderRadius: 4, maxBarThickness: 38 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return "Rp" + Number(v).toLocaleString("id-ID"); } } } } }
});
</script>';
$this->load->vars('scripts', $scripts);
?>
