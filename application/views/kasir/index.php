<?php
$kat_list = [];
foreach ($produk as $p) { $kat_list[$p->kategori_id] = $p->nama_kategori; }
?>
<div class="page-head">
  <div><h3>Kasir</h3><p>Pilih produk, cek keranjang, lalu simpan transaksi.</p></div>
</div>
<div class="row">
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-body">
        <label class="visually-hidden" for="cari">Cari produk</label>
        <input class="form-control mb-3" id="cari" type="search" placeholder="Cari nama atau kode produk" autocomplete="off">
        <div class="d-flex flex-wrap gap-2 mb-4" id="chips">
          <button type="button" class="chip on" data-kat="0">Semua</button>
          <?php foreach ($kat_list as $kid => $knama): ?><button type="button" class="chip" data-kat="<?= (int) $kid ?>"><?= e($knama) ?></button><?php endforeach; ?>
        </div>
        <div class="row" id="daftar-produk">
          <?php foreach ($produk as $p): list($lbl, $warna) = M_produk::status($p); $habis = (int) $p->stok <= 0; ?>
          <div class="col-md-6 col-xl-4 mb-3 item-produk" data-kat="<?= (int) $p->kategori_id ?>" data-cari="<?= e(strtolower($p->nama_produk . ' ' . $p->kode)) ?>">
            <div class="pcard <?= $habis ? 'habis' : '' ?>">
              <span class="kat"><?= e($p->nama_kategori) ?></span>
              <span class="nama"><?= e($p->nama_produk) ?></span>
              <span class="harga"><?= rupiah($p->harga_jual) ?></span>
              <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="stock">Stok <b><?= (int) $p->stok ?></b></span>
                  <?php if ($warna !== 'success'): ?><span class="badge badge-sm bg-gradient-<?= $warna ?>"><?= e($lbl) ?></span><?php endif; ?>
                </div>
                <button type="button" class="btn btn-sm bg-gradient-primary mb-0 w-100 btn-tambah"
                  data-id="<?= (int) $p->id ?>" data-nama="<?= e($p->nama_produk) ?>" data-harga="<?= (int) $p->harga_jual ?>" data-stok="<?= (int) $p->stok ?>" <?= $habis ? 'disabled' : '' ?>><?= $habis ? 'Stok habis' : 'Tambah' ?></button>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$produk): ?><p class="text-sm">Belum ada produk. Minta Administrator menambahkan produk di menu Produk.</p><?php endif; ?>
          <p class="text-sm d-none" id="kosong">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-4">
    <div class="card cart">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center"><h6 class="mb-0">Keranjang</h6><span class="text-xs text-muted" id="jml-item">0 item</span></div>
      <div class="card-body">
        <div id="keranjang"></div>
        <p class="text-sm" id="keranjang-kosong">Belum ada barang. Pilih produk di sebelah kiri.</p>
        <div class="total-box mt-2"><span class="text-sm">Total</span><strong id="total">Rp0</strong></div>
        <?= form_open('kasir/simpan', ['id' => 'form-bayar']) ?>
          <input type="hidden" name="items" id="items" value="[]">
          <input type="hidden" name="bayar" id="bayar-angka" value="0">
          <label class="form-label mt-3" for="bayar">Uang bayar (Rp)</label>
          <input class="form-control" id="bayar" inputmode="numeric" autocomplete="off" placeholder="0">
          <div class="d-flex flex-wrap gap-2 mt-2" id="cepat"></div>
          <div class="d-flex justify-content-between mt-3 mb-3"><span class="text-sm">Kembalian</span><strong id="kembalian">Rp0</strong></div>
          <p class="text-sm text-danger d-none" id="pesan" role="alert"></p>
          <button type="submit" class="btn bg-gradient-primary w-100 mb-2" id="simpan" disabled>Simpan transaksi</button>
          <button type="button" class="btn btn-outline-secondary w-100 mb-0" id="batal">Kosongkan keranjang</button>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
<?php $this->load->vars('scripts', <<<'JS'
<script>
(function () {
  var keranjang = {};
  var kat = "0";
  var rp = function (n) { return "Rp" + Number(n).toLocaleString("id-ID"); };
  var el = function (id) { return document.getElementById(id); };
  function total() { var t = 0; for (var k in keranjang) { t += keranjang[k].harga * keranjang[k].qty; } return t; }
  function jumlah() { var n = 0; for (var k in keranjang) { n += keranjang[k].qty; } return n; }
  function bayar() { return parseInt((el("bayar").value || "").replace(/\D/g, ""), 10) || 0; }
  function tampil(t) { var p = el("pesan"); p.textContent = t; p.classList.toggle("d-none", !t); }

  function tombolCepat() {
    var t = total(), box = el("cepat"); box.textContent = "";
    if (!t) { return; }
    var opsi = [t], kelipatan = [5000, 10000, 20000, 50000, 100000];
    kelipatan.forEach(function (k) { var v = Math.ceil(t / k) * k; if (opsi.indexOf(v) === -1) { opsi.push(v); } });
    opsi.slice(0, 4).forEach(function (v) {
      var b = document.createElement("button"); b.type = "button"; b.className = "chip";
      b.textContent = v === t ? "Uang pas" : rp(v);
      b.onclick = function () { el("bayar").value = v.toLocaleString("id-ID"); hitung(); };
      box.appendChild(b);
    });
  }

  function gambar() {
    var box = el("keranjang"); box.textContent = "";
    var ids = Object.keys(keranjang);
    el("keranjang-kosong").classList.toggle("d-none", ids.length > 0);
    ids.forEach(function (id) {
      var it = keranjang[id];
      var row = document.createElement("div"); row.className = "cart-row";
      var kiri = document.createElement("div");
      var nama = document.createElement("div"); nama.className = "text-sm font-weight-bold"; nama.textContent = it.nama;
      var sub = document.createElement("div"); sub.className = "text-xs text-muted"; sub.textContent = rp(it.harga) + " x " + it.qty + " = " + rp(it.harga * it.qty);
      kiri.appendChild(nama); kiri.appendChild(sub);
      var qty = document.createElement("div"); qty.className = "qty";
      function tombol(label, aria, fn) { var b = document.createElement("button"); b.type = "button"; b.textContent = label; b.setAttribute("aria-label", aria + " " + it.nama); b.onclick = fn; return b; }
      var angka = document.createElement("span"); angka.textContent = it.qty;
      qty.appendChild(tombol("-", "Kurangi", function () { ubah(id, -1); })); qty.appendChild(angka); qty.appendChild(tombol("+", "Tambah", function () { ubah(id, 1); }));
      row.appendChild(kiri); row.appendChild(qty); box.appendChild(row);
    });
  }

  function ubah(id, d) {
    var it = keranjang[id]; if (!it) { return; }
    var q = it.qty + d;
    if (q < 1) { delete keranjang[id]; }
    else if (q > it.stok) { tampil("Stok " + it.nama + " hanya " + it.stok + "."); return; }
    else { it.qty = q; }
    gambar(); hitung();
  }

  function hitung() {
    var t = total(), b = bayar();
    el("total").textContent = rp(t);
    el("jml-item").textContent = jumlah() + " item";
    el("kembalian").textContent = rp(Math.max(0, b - t));
    el("bayar-angka").value = b;
    var ada = Object.keys(keranjang).length > 0, cukup = b >= t;
    el("simpan").disabled = !(ada && cukup);
    tampil(ada && !cukup && b > 0 ? "Uang bayar kurang " + rp(t - b) + "." : "");
    tombolCepat();
  }

  function saring() {
    var q = el("cari").value.trim().toLowerCase(), ada = false;
    document.querySelectorAll(".item-produk").forEach(function (n) {
      var cocok = n.dataset.cari.indexOf(q) !== -1 && (kat === "0" || n.dataset.kat === kat);
      n.classList.toggle("d-none", !cocok); ada = ada || cocok;
    });
    el("kosong").classList.toggle("d-none", ada);
  }

  document.querySelectorAll(".btn-tambah").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var id = btn.dataset.id, stok = parseInt(btn.dataset.stok, 10);
      var it = keranjang[id] || (keranjang[id] = { id: id, nama: btn.dataset.nama, harga: parseInt(btn.dataset.harga, 10), stok: stok, qty: 0 });
      if (it.qty + 1 > stok) { tampil("Stok " + it.nama + " hanya " + stok + "."); return; }
      it.qty++; tampil(""); gambar(); hitung();
    });
  });
  document.querySelectorAll("#chips .chip").forEach(function (c) {
    c.addEventListener("click", function () {
      document.querySelectorAll("#chips .chip").forEach(function (x) { x.classList.remove("on"); });
      c.classList.add("on"); kat = c.dataset.kat; saring();
    });
  });
  el("cari").addEventListener("input", saring);
  el("bayar").addEventListener("input", function () { var n = bayar(); this.value = n ? n.toLocaleString("id-ID") : ""; hitung(); });
  el("batal").addEventListener("click", function () { keranjang = {}; el("bayar").value = ""; gambar(); hitung(); });
  el("form-bayar").addEventListener("submit", function (e) {
    var items = Object.keys(keranjang).map(function (id) { return { id: parseInt(id, 10), qty: keranjang[id].qty }; });
    if (!items.length || bayar() < total()) { e.preventDefault(); return; }
    el("items").value = JSON.stringify(items);
  });
  gambar(); hitung();
})();
</script>
JS
); ?>
