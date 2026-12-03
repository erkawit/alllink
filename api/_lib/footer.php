</main>

<footer class="text-center text-xs text-slate-500 py-5 px-3 flex items-center justify-center gap-2">
    <img src="assets/img/logo-mark.png" alt="" class="w-6 h-6 object-contain opacity-80">
    <span>© <?= date('Y') + 543 ?> <?= h(APP_NAME) ?> · <?= h(APP_SUBTITLE) ?> · v<?= APP_VERSION ?></span>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/common.js?v=<?= APP_VERSION ?>"></script>
<?php foreach (($pageScripts ?? []) as $s): ?>
<script src="<?= h($s) ?>?v=<?= APP_VERSION ?>"></script>
<?php endforeach; ?>
</body>
</html>
