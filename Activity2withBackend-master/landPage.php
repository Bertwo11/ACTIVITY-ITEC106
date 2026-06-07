<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="landPage.css">
</head>

<body>
    <?php include('includes/navbar.php'); ?>
    <section class="hero-section text-black" id="home">
        <div class="containersection">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="display-2 fw-bold mb-4">Welcome to Yahoo!</h1>
                    <p class="fs-4 mb-4">Your gateway to news, finance, sports, and more. Discover what matters to you.
                    </p>


                    <div class="mx-auto mb-5" style="max-width: 600px;">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control rounded-pill rounded-end"
                                placeholder="Search the web...">
                            <button class="btn btn-light rounded-pill rounded-start" type="button">
                                <i class="bi bi-search me-2" style="color: #5f01d1; font-size: 20px;"></i>Search
                            </button>
                        </div>
                    </div>

                    <div>
                        <button class="btn btn-outline-light btn-lg rounded-pill px-5 me-3">Get Started</button>
                        <button class="btn btn-outline-light btn-lg rounded-pill px-5 me-3">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Explore Our Services</h2>
            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-newspaper card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Yahoo News</h5>
                            <p class="card-text text-muted">Stay informed with breaking news, trending stories, and
                                in-depth analysis from around the world.</p>
                            <a href="#" class="text-decoration-none fw-semibold" style="color: #5f01d1;">Read News
                                <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-graph-up-arrow card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Yahoo Finance</h5>
                            <p class="card-text text-muted">Track stocks, get market insights, manage your portfolio,
                                and make informed investment decisions.</p>
                            <a href="#finance" class="text-decoration-none fw-semibold" style="color: #5f01d1;">View
                                Markets <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-trophy card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Yahoo Sports</h5>
                            <p class="card-text text-muted">Get live scores, highlights, fantasy sports, and
                                comprehensive coverage of your favorite teams.</p>
                            <a href="#sports" class="text-decoration-none fw-semibold" style="color: #5f01d1;">Check
                                Scores <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-envelope-fill card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Yahoo Mail</h5>
                            <p class="card-text text-muted">Experience powerful email with 1TB of storage, advanced
                                security, and seamless mobile access.</p>
                            <a href="#mail" class="text-decoration-none fw-semibold" style="color: #5f01d1;">Open Mail
                                <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-film card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Entertainment</h5>
                            <p class="card-text text-muted">Discover celebrity news, movie reviews, TV show updates, and
                                the latest in pop culture.</p>
                            <a href="#entertainment" class="text-decoration-none fw-semibold"
                                style="color: #5f01d1;">Explore <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-cloud-sun card-icon mb-3"></i>
                            <h5 class="card-title fw-semibold">Weather</h5>
                            <p class="card-text text-muted">Check accurate forecasts, radar maps, and severe weather
                                alerts for your location.</p>
                            <a href="#weather" class="text-decoration-none fw-semibold" style="color: #5f01d1;">View
                                Forecast <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
            <?php include('includes/footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>