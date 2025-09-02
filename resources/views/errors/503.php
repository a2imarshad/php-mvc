<?php
partials('guest-start', ['title' => 'Server Unavailable']);
?>

<div id="page-container" class="main-content-boxed">

    <main id="main-container">

        <div class="hero bg-body-extra-light">
            <div class="hero-inner">
                <div class="content content-full">
                    <div class="py-4 text-center">
                        <h1 class="h1 fw-bold mb-2 text-danger">
                            <i class="fa fa-exclamation-triangle opacity-75 me-1"></i> 503
                        </h1>
                        <p class="fs-4 fw-normal text-muted mb-4">Hang tight! We're working on it. Try again later or head home.</p>
                    </div>
                </div>
            </div>
        </div>

    </main>

</div>

<?php partials('guest-end') ?>