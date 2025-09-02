<?php
partials('guest-start', ['title' => 'Server Error']);
?>

<div id="page-container" class="main-content-boxed">

    <main id="main-container">

        <div class="hero bg-body-extra-light">
            <div class="hero-inner">
                <div class="content content-full">
                    <div class="py-4 text-center">
                        <h1 class="h1 fw-bold mb-2 text-danger">
                            <i class="fa fa-exclamation-triangle opacity-75 me-1"></i> 500
                        </h1>
                        <p class="fs-4 fw-normal text-muted mb-4">Something went wrong on our side. Try again later or head back home.</p>
                        <a class="btn btn-lg btn-alt-secondary" href="<?= url('/') ?>">
                            <i class="fa fa-arrow-left opacity-75 me-1"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </main>

</div>

<?php partials('guest-end') ?>