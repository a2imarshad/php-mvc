</main>

<footer id="page-footer" class="bg-body-light">
    <div class="content py-0">
        <div class="row fs-sm">
            <div class="col-sm-6 text-center text-sm-start">
                &copy; <?= date('Y') ?> <?= config('app.name') ?>
            </div>
        </div>
    </div>
</footer>

</div>

<script src="<?= asset('js/dashmix.app.min.js') ?>"></script>
<script src="<?= asset('js/lib/jquery.min.js') ?>"></script>

<script src="<?= asset('js/plugins/select2/js/select2.full.min.js') ?>"></script>
<script src="<?= asset('js/plugins/flatpickr/flatpickr.min.js') ?>"></script>
<script src="<?= asset('js/plugins/bootstrap-notify/bootstrap-notify.min.js') ?>"></script>

<script src="<?= asset('js/plugins/datatables/dataTables.min.js') ?>"></script>
<script src="<?= asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= asset('js/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= asset('js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js') ?>"></script>
<script src="<?= asset('js/pages/datatables.min.js') ?>"></script>

<script>
    Dashmix.helpersOnLoad(['jq-notify', 'jq-select2', 'js-flatpickr']);
</script>