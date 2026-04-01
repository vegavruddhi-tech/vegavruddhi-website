<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vegavruddhi PVT. LTD.</title>
    <link rel="shortcut icon" href="<?=base_url('assets/front/images/logo-full.png');?>" type="image/icon" />

    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?=base_url('assets/front/css/aos.css');?>" type="text/css">
    <!-- <link rel="stylesheet" href="<?=base_url('assets/front/css/animate.min.css');?>" type="text/css"> -->
    <!-- <link rel="stylesheet" href="<?=base_url('assets/front/css/magiczoomplus.css');?>" type="text/css"> -->
    <link rel="stylesheet" href="<?=base_url('assets/front/css/owl.theme.default.min.css');?>" type="text/css">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/owl.carousel.min.css');?>" type="text/css">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/all.min.css');?>" type="text/css">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/bootstrap.min.css');?>" type="text/css">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/style.css');?>" type="text/css">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/responsive.css');?>" type="text/css">
    <!-- Bootstrap Icons (Add in head if not included) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');?>">

    <link rel="stylesheet" href="<?=base_url('assets/front/css/owl.carousel.min.css');?>">
    <link rel="stylesheet" href="<?=base_url('assets/front/css/owl.theme.default.min.css');?>">
</head>

<body>

    <header>
        <div id="myHeader">
            <div class="container">

                <div class="headermn">
                    <nav class="navbar navbar-expand-lg align-items-center">
                        <a class="navbar-brand" data-aos="fade-right" href="<?=base_url()?>"><img
                                src="<?=base_url('assets/front/images/logo-full.png');?>" alt=""></a>

                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                            <span><i class="fa-solid fa-bars"></i></span>
                        </button>

                        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                            aria-labelledby="offcanvasNavbarLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><img
                                        src="<?=base_url('assets/front/images/logo-full.png');?>" alt=""></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>

                            <div class="offcanvas-body align-items-center">

                                <ul class="navbar-nav justify-content-center flex-grow-1" id="main-menu">
                                    <li class="nav-item"><a class="nav-link" aria-current="page"
                                            href="<?=base_url()?>">Home</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="<?=base_url('about')?>">About Us</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="<?=base_url('services')?>"
                                            id="servicesDropdown" role="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            Services
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                                            <?php foreach($services as $headservice){ ?>
                                            <li><a class="dropdown-item"
                                                    href="<?=base_url('service/'.$headservice->slug)?>"><?=$headservice->name?></a>
                                            </li>
                                            <?php } ?>
                                        </ul>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="<?=base_url('career')?>">Career</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="<?=base_url('life-at-vegavruddhi')?>">Life at Vegavruddhi</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?=base_url('projects')?>">Our
                                            Partner</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?=base_url('contact')?>">Contact
                                            Us</a></li>
                                </ul>

                                <ul class="whatsapp list-unstyled d-lg-flex gap-3 m-0" data-aos="fade-left">
                                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Enquiry
                                            Now</a></li>
                                </ul>
                            </div>
                        </div>

                    </nav>
                </div>
            </div>
        </div>
    </header>