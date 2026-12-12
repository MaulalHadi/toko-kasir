      <footer class="footer pt-3 no-print">
        <div class="text-center text-sm text-muted"><?= e(toko()->nama_usaha) ?>. Sistem kasir dan stok toko.</div>
      </footer>
    </div>
  </main>
  <script src="<?= base_url('assets/js/core/popper.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/plugins/smooth-scrollbar.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/argon-dashboard.min.js') ?>"></script>
  <?php if (isset($scripts)) { echo $scripts; } ?>
</body>
</html>
