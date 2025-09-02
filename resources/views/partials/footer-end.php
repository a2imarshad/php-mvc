<?php
$icons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-xmark',
];

foreach (['success', 'danger'] as $type) {
    if ($msg = flash($type)) {
        $icon = "fa fa-fw {$icons[$type]} me-1";
        ?>
        <script>
            Dashmix.helpers('jq-notify', {
                type: <?php echo json_encode($type); ?>,
                icon: <?php echo json_encode($icon); ?>,
                message: <?php echo json_encode($msg); ?>,
                align: 'center'
            });
        </script>
        <?php
        break;
    }
}
?>

</body>

</html>