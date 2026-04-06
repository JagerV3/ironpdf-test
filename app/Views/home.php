<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <meta name="description" content="Join the IronPDF for C++ Beta Program. Get early access and explore powerful PDF tools.">
    <meta name="robots" content="index, follow">

    <title>IronPDF for C++ Beta Program</title>

    <!-- Open Graph (Social Sharing) -->
    <meta property="og:title" content="IronPDF for C++ Beta Program">
    <meta property="og:description" content="Join the beta program and get early access">
    <meta property="og:image" content="<?= base_url('assets/images/cpp-logo.png') ?>">
    <meta property="og:type" content="website">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <!-- navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand text-white" href="#">IRONSOFTWARE</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Products
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                                <li><a class="dropdown-item" href="#">IronPDF</a></li>
                                <li><a class="dropdown-item" href="#">IronOCR</a></li>
                                <li><a class="dropdown-item" href="#">IronXL</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">About Us</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Career</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <!-- hero -->
        <section class="hero-section">
            <div class="container">
                <div class="content-shell">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <p class="hero-logo-text"><?= $hero['subtitle'] ?></p>

                            <p class="hero-subtitle">
                                <?= $hero['description'] ?>
                            </p>
                            <h1 class="hero-title">
                                <?= $hero['title'] ?? 'Default Title' ?><br>
                                <?= $hero['subtitle'] ?>
                            </h1>
                            <p class="hero-coming-soon">Coming soon</p>
                        </div>
                        <div class="col-lg-6">
                            <div class="hero-artwork">
                                <img src="/assets/images/cpp-logo.png" alt="IronPDF for C++ artwork" class="hero-artwork-image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- signup banner -->
        <section class="signup-section">
            <div class="container">
                <div class="content-shell">
                        <div class="signup-box">
                        <h2 class="signup-title"><?= $signup['title'] ?></h2>
                        <p class="signup-text"><?= $signup['description'] ?></p>

                        <form class="signup-form">
                            <div class="signup-form-row">
                                <label for="email" class="visually-hidden">Email address</label>
                                <input type="email" class="signup-input" placeholder="Enter email address">
                                <button type="submit" class="signup-button">Sign up now!</button>
                            </div>
                        </form>

                        <div class="signup-note-row">
                            <span class="signup-note"># Coming Soon</span>
                            <span class="signup-note-text">
                                <span class="signup-note-copy">IronPDF Beta Program also coming soon for</span>
                                <span class="signup-note-langs">Python | NodeJS | Java</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- feature strip -->
        <section class="feature-strip-section">
            <div class="container">
                <div class="content-shell">
                        <div class="feature-strip-header">
                        <h2 class="feature-strip-title">IronPDF for C++</h2>
                        <span class="feature-strip-badge">COMING<br>SOON</span>
                    </div>

                    <div class="feature-strip-list">
                        <div class="feature-strip-item">
                            <span class="feature-hash">#</span>
                            <span>Generate PDFs from HTML in C++</span>
                        </div>

                        <div class="feature-strip-item">
                            <span class="feature-hash">#</span>
                            <span>Combine, split, and modify PDFs quickly in C++</span>
                        </div>

                        <div class="feature-strip-item">
                            <span class="feature-hash">#</span>
                            <span>Extract text and images from PDFs using C++</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- intro text -->
        <section class="intro-section">
            <div class="container">
                <div class="content-shell">
                    <div class="intro-copy">
                        <p>
                            The new <strong>IronPDF library for C++</strong> will enhance the C++ developer’s tool set with robust PDF generation and conversion capabilities. Developers will be able to generate new PDFs from HTML content (from text or from URLs), as well as to combine, split, extract, and modify content from existing PDFs.
                        </p>

                        <p>
                            <strong>IronPDF for C++</strong> will help developers create C++ applications that can do all of these PDF processing tasks and more, with speed, precision, control, and excellence.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- why section -->
        <section class="why-section">
            <div class="container">
                <div class="content-shell">
                    <div class="row align-items-center why-row">
                        <div class="col-lg-4">
                            <div class="why-image-wrap">
                                <img src="/assets/images/html-to-pdf-icon.svg" alt="HTML to PDF icon" class="why-image">
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="why-copy">
                                <h2 class="why-title">Why make a C++ PDF Library</h2>

                                <p>
                                    C++ is one of the most popular, oldest, and important programming languages in use,
                                    being the language of choice in low-level systems and network programming and other
                                    domains where performance is critical.
                                </p>

                                <p>
                                    The release of IronPDF for C++ will aid developers in building performant applications
                                    that can carry out PDF-related processing tasks
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- early access -->
        <section class="early-access-section">
            <div class="container">
                <div class="content-shell">
                    <div class="early-access-copy">
                        <h2 class="early-access-title">Early Access to C++ PDF Library</h2>

                        <p class="early-access-text">
                            Joining the early access program will allow you to collaborate closely with our engineering team.
                            You will be playing a key role in the development process as you share your early experiences using
                            the C++ PDF library before its official launch. Your continual feedback after we release the library
                            will be immensely helpful as we release new features and improve on existing features.
                        </p>
                    </div>

                    <div class="early-access-pills">
                        <div class="access-pill">
                            <span class="access-pill-badge released"># Released</span>
                            <span class="access-pill-text">
                                <span class="pill-title">
                                    <span class="pill-iron">IRON</span><span class="pill-pdf">PDF</span>
                                </span>
                                <span class="pill-sub">for Java</span>
                            </span>
                        </div>

                        <div class="access-pill">
                            <span class="access-pill-badge coming-soon"># Coming Soon</span>
                            <span class="access-pill-text">
                                <span class="pill-title">
                                    <span class="pill-iron">IRON</span><span class="pill-pdf">PDF</span>
                                </span>
                                <span class="pill-sub">for Python</span>
                            </span>
                        </div>

                        <div class="access-pill">
                            <span class="access-pill-badge coming-soon"># Coming Soon</span>
                            <span class="access-pill-text">
                                <span class="pill-title">
                                    <span class="pill-iron">IRON</span><span class="pill-pdf">PDF</span>
                                </span>
                                <span class="pill-sub">for NodeJS</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- bottom signup -->
        <section class="bottom-signup-section">
            <div class="container">
                <div class="content-shell">
                    <div class="bottom-signup-box">
                        <h2 class="bottom-signup-title">
                            Sign up to our <span class="highlight">Beta Program</span>
                        </h2>
                        <form class="bottom-signup-form">
                            <div class="bottom-signup-form-row">
                                <input type="email" class="bottom-signup-input" placeholder="Enter email address">
                                <button type="submit" class="bottom-signup-button">
                                    Sign up now
                                    <span class="arrow">›</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>