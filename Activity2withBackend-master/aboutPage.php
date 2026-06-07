<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Yahoo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="landPage.css">
    <link rel="stylesheet" href="aboutPage.css">
</head>

<body>
    <?php include('includes/navbar.php'); ?>
    <section class="hero-about text-white text-center">
        <div class="container">
            <h1 class="aboutYahoo">About Yahoo</h1>
            <p class="fs-5 mt-0">Connecting people with information and services since 1994</p>
        </div>
    </section>

    <!-- Mission -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4" style="color: #5f01d1;">Our Mission</h2>
                    <p class="lead text-muted mb-3">
                        Yahoo's mission is to be the most essential global platform for our users, by creating highly personalized experiences that keep people connected to what matters most to them, anywhere, anytime, and across any device.
                    </p>
                    <p class="text-muted">
                        We believe in the power of human curation combined with machine learning to create engaging, trustworthy, and premium experiences for our consumers and advertisers. From news and finance to sports and entertainment, Yahoo delivers the content and services that matter most.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="img/missimg.png " alt="Mission" class="missionimg">
                </div>
            </div>
        </div>
    </section>

    <!-- Carousel -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Our Journey</h2>
            <div id="historyCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#historyCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#historyCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#historyCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/founding.webp" class="d-block w-100" alt="1994">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                            <h5>The Beginning - 1994</h5>
                            <p>Yahoo was founded by Jerry Yang and David Filo at Stanford University as "Jerry and David's Guide to the World Wide Web".</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/yahoo.png" class="d-block w-100" alt="1996">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                            <h5>Going Public - 1996</h5>
                            <p>Yahoo went public with one of the most successful IPOs of its time, establishing itself as a leader in the internet era.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/mb_yahoo_02.webp" class="d-block w-100" alt="Today">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                            <h5>Innovation Today</h5>
                            <p>Today, Yahoo continues to innovate with personalized content, advanced AI, and premium digital experiences.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#historyCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#historyCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Our Core Values</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-bullseye value-icon mb-3"></i>
                            <h5 class="fw-semibold">Excellence</h5>
                            <p class="text-muted">We strive for excellence in everything we do, delivering premium experiences to our users.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-lightbulb value-icon mb-3"></i>
                            <h5 class="fw-semibold">Innovation</h5>
                            <p class="text-muted">We embrace innovation and continuously evolve to meet the changing needs of our community.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-shield-check value-icon mb-3"></i>
                            <h5 class="fw-semibold">Trust</h5>
                            <p class="text-muted">Building and maintaining trust with our users through transparency and security.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-people value-icon mb-3"></i>
                            <h5 class="fw-semibold">Community</h5>
                            <p class="text-muted">Creating meaningful connections and fostering a sense of community among our users.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h2 class="fw-bold mb-4" style="color: #5f01d1;">Key Milestones</h2>
                    <div class="timeline-item">
                        <h5 class="fw-semibold">1994 - Foundation</h5>
                        <p class="text-muted">Jerry Yang and David Filo created "Jerry and David's Guide to the World Wide Web" while studying at Stanford University.</p>
                    </div>
                    <div class="timeline-item">
                        <h5 class="fw-semibold">1995 - Yahoo! is Born</h5>
                        <p class="text-muted">The service was renamed Yahoo! and incorporated, marking the beginning of an internet revolution.</p>
                    </div>
                    <div class="timeline-item">
                        <h5 class="fw-semibold">1996 - Initial Public Offering</h5>
                        <p class="text-muted">Yahoo went public with a hugely successful IPO, becoming one of the most recognized internet brands.</p>
                    </div>
                    <div class="timeline-item">
                        <h5 class="fw-semibold">2000s - Expansion Era</h5>
                        <p class="text-muted">Yahoo expanded globally and acquired numerous companies including Flickr, Tumblr, and many others.</p>
                    </div>
                    <div class="timeline-item">
                        <h5 class="fw-semibold">Today - Digital Innovation</h5>
                        <p class="text-muted">Yahoo continues to innovate with personalized content, advanced technology, and premium digital experiences worldwide.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="img/timee.jpg" alt="Timeline" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Yahoo by the Numbers</h2>
            <div class="row text-center g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold" style="color: #5f01d1;">900M+</h2>
                        <p class="text-muted fs-5">Monthly Active Users</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold" style="color: #5f01d1;">30+</h2>
                        <p class="text-muted fs-5">Countries Worldwide</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold" style="color: #5f01d1;">20+</h2>
                        <p class="text-muted fs-5">Digital Properties</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4">
                        <h2 class="display-4 fw-bold" style="color: #5f01d1;">30+</h2>
                        <p class="text-muted fs-5">Years of Innovation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Leadership Team</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <img src="img/Jim.jpg" class="card-img-top" alt="CEO">
                        <div class="card-body text-center">
                            <h5 class="fw-semibold">Jim Lanzone</h5>
                            <p class="text-muted mb-2">Chief Executive Officer</p>
                            <div>
                                <a href="#" class="text-decoration-none me-2" style="color: #5f01d1;"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="text-decoration-none" style="color: #5f01d1;"><i class="bi bi-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <img src="img/Lee.jpg" class="card-img-top" alt="CTO">
                        <div class="card-body text-center">
                            <h5 class="fw-semibold">Lee Zen</h5>
                            <p class="text-muted mb-2">Chief Technology Officer</p>
                            <div>
                                <a href="#" class="text-decoration-none me-2" style="color: #5f01d1;"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="text-decoration-none" style="color: #5f01d1;"><i class="bi bi-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <img src="img/Lisa.jpg" class="card-img-top" alt="CPO">
                        <div class="card-body text-center">
                            <h5 class="fw-semibold">Lisa Moore</h5>
                            <p class="text-muted mb-2">Chief People Officer</p>
                            <div>
                                <a href="#" class="text-decoration-none me-2" style="color: #5f01d1;"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="text-decoration-none" style="color: #5f01d1;"><i class="bi bi-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <img src="img/Josh.jpg" class="card-img-top" alt="CMO">
                        <div class="card-body text-center">
                            <h5 class="fw-semibold">Josh Line</h5>
                            <p class="text-muted mb-2">Chief Marketing Officer</p>
                            <div>
                                <a href="#" class="text-decoration-none me-2" style="color: #5f01d1;"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="text-decoration-none" style="color: #5f01d1;"><i class="bi bi-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <?php include('includes/footer.php'); ?>
</body>

</html>