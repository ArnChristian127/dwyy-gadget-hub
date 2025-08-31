<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image" href="logo/dwyy-tab-logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>Dwyy Gadget Hub</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-bg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="logo/dwyy-logo.png" width="100" height="30" alt="dwyy-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav fw-bold ms-auto">
                    <li class="nav-item">
                        <a class="nav-link me-3" href="#home">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-3" href="#gadgets">Gadget</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <form class="d-flex ms-auto" role="search" method="GET" action="index.php">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="query">
                    <button class="btn btn-dark fw-bold" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <section class="home-bg" id="home">
        <div class="container mt-5 pt-5 py-5 overflow-hidden">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-12 col-md-6 col-lg-6 ease-up">
                    <span class="fw-bold color-white fs-custom">Welcome in Dwyy Gadget Hub!</span><br>
                    <span class="fs-5 color-white lead">
                        Dwyy Gadget Hub is your go-to store for premium iPhone products, offering the latest models, accessories, and expert services.
                        We provide top-quality gadgets at competitive prices, ensuring a seamless shopping experience for Apple enthusiasts.
                        Whether you need a new iPhone, reliable accessories, or tech support, Dwyy Gadget Hub has you covered!
                    </span>
                </div>
                <div class="col-12 col-md-6 col-lg-4 ms-auto ease-up">
                    <img src="images/dwyy-iphone.jpg" alt="dwyy-iphones" class="img-fluid">
                </div>
            </div>
        </div>
    </section>
    <section id="gadgets">
        <div class="container py-5 overflow-hidden">
            <div class="row d-flex">
                <div class="col-auto pt-5">
                    <span class="fw-bold fs-custom">Gadgets</span>
                </div>
            </div>
            <div class="row gy-2 d-flex py-5">
                <?php include 'index-functions.php'; echo gadgetList($conn);?>
            </div>
            <div class="row d-flex">
                <div class="col-auto staggering">
                    <?php echo getGadgetDataTitle();?>
                </div>
            </div>
            <div class="row d-flex py-5">
                <div class="col-12 col-md-12 col-lg-12 d-flex flex-wrap gap-5 staggering">
                    <?php echo getGadgetData($conn);?>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-bg" id="contact">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 d-flex justify-content-center pt-5">
                    <p class="fs-custom fw-bold">Contacts Us</p>
                </div>
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 pt-5 pb-5">
                        <form class="contact-box p-5 d-flex flex-column">
                            <p class="fw-bold fs-3">Email me</p>
                            <div class="mb-3">
                                <input type="text" class="form-control form-control-lg" placeholder="Username" aria-label="Username">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control form-control-lg" placeholder="Gmail">
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control form-control-lg" placeholder="Message here" rows="3"></textarea>
                            </div>
                            <button class="btn btn-dark">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer style="background: linear-gradient(to right, rgb(37, 37, 37), rgb(29, 29, 29));">
        <div class="container py-5">
            <div class="row d-flex justify-content-center align-items-center flex-column">
                <div class="col-12 col-md-6 col-lg-6 pt-5 d-flex justify-content-center">
                    <p class="fw-bold color-white fs-custom">Social Media Platform</p>
                </div>
                <form class="d-flex justify-content-center gap-3">
                    <a href="https://www.facebook.com/arnchristian.rosales.9/">
                        <img src="logo/facebook.png" class="icons img-fluid">
                    </a>
                    <a href="https://x.com/HikawaRaye">
                        <img src="logo/twitter.png" class="icons img-fluid">
                    </a>
                    <a href="https://l.facebook.com/l.php?u=https%3A%2F%2Fwww.instagram.com%2Fasah.irei%2Fprofilecard%2F%3Figsh%3DMXc3b2NpODZlMjR0cQ%253D%253D%26fbclid%3DIwZXh0bgNhZW0CMTAAAR15QuacpkV2M4kl3Wno7rp7yeP2DsEsEStb431CjIG2bFb_JggHRqZAtsU_aem_lxEFHqyQxzMQoutsjiuKFQ&h=AT2k3x6ZntrJ518iauid8iVxVTMsWmBYMiVHBhrBZ6hnXQlj-9GjFWFI-owq59kMDXF01HnYDjoW8t_wZBFjXuz7RFUbhs7paDW9iQOFnBxDpGo6-Zv9vR3tZvbslH4-AfI74zOiGkQeOc7yH8kMsQ">
                        <img src="logo/instagram.png" class="icons img-fluid">
                    </a>
                </form>
                <div class="col-auto pt-5">
                    <p class="lead color-white fs-6">&copy; 2025 ArnDev. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="animations.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>