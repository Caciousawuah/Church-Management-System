        </div><!-- /content-area -->
    </div><!-- /main-content -->
</div><!-- /cms-wrapper -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- Custom JS -->
<script src="<?= isset($root) ? $root : '' ?>assets/js/app.js"></script>

<!-- Sidebar overlay style -->
<style>
    #sidebarOverlay { transition: opacity 0.3s ease; }
    #sidebarOverlay.show { display: block !important; }
</style>

<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
