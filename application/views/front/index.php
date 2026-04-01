<?php include('header.php'); ?>

<!-- =============== slider section start ===============  -->

<?php foreach($slider as $slide){ ?>
<section id="automate">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 order-1 order-lg-2">
                <div class="slide-image">
                    <img src="<?=base_url('assets/front/images/'.$slide->image);?>" alt="Home Slide 2"
                        class="active img-fluid">
                </div>
            </div>

            <div class="col-lg-6 order-2 order-lg-1">
                <div class="slider-overlay">
                    <h1><?=$slide->heading?></h1>
                    <h2><?=$slide->paragraph?></h2>
                    <a href="<?=$slide->link1?>" class="btn">Explore Our
                        Services</a>
                    <a href="<?=$slide->link2?>" class="btn">Partner With Us</a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php } ?>


<!-- =============== slider section end ===============  -->


<!-- =============== core-services section start ===============  -->

<section id="core-services" class="py-5">
    <h2 class="text-center">Our Key <span>Service</span></h2>
    <div class="container">
        <?php $count = 1;
        foreach($services as $service){ ?>
        <div class="row <?=($count++ % 2 == 1)?'core-service-reverse flex-row-reverse':'';?>">
            <div class="col-lg-6" data-aos="zoom-out-up">
                <div class="core-service-img">
                    <img src="<?=base_url('assets/front/images/'.$service->image);?>" alt="core-image">
                </div>
            </div>

            <div class="col-lg-6 my-5" data-aos="zoom-in-left">
                <div class="core-service-contant">
                    <h2><b> <?=$service->name?> </b></h2>

                    <?=$service->description?>

                    <a href="<?=base_url('service/'.$service->slug)?>">Know More</a>
                </div>
            </div>
        </div>
        <?php  } ?>
    </div>
</section>

<!-- =============== core-services section end ===============  -->



<!-- =============== counter section start ===============  -->

<!--<section class="counter-section">-->
<!--    <h2 class="section-heading" style="font-size:20px;">Our Impact</h2>-->
<!--    <h2 class="section-heading">We bridge the gap between strategy and execution by delivering measurable outcomes —-->
<!--        higher conversions, stronger channel networks, and consistent customer satisfaction.</h2>-->
<!--    <div class="counter-container">-->
<!--        <?php foreach($impact as $count){ ?>-->
<!--        <div class="counter-box" data-aos="zoom-in-up">-->
<!--            <div class="counter-number " data-target="<?=$count->number?>">0</div>-->
<!--            <div class="counter-title"><?=$count->introtext?></div>-->
<!--        </div>-->
<!--        <?php } ?>-->
<!--    </div>-->
<!--</section>-->

<section class="counter-section">
    <h2 class="section-heading" style="font-size:20px;">Our Impact</h2>
    <h2 class="section-heading">We bridge the gap between strategy and execution by delivering measurable outcomes —
        higher conversions, stronger channel networks, and consistent customer satisfaction.</h2>
    <div class="counter-container">
        <div class="counter-box" data-aos="zoom-in-up">
            <div class="counter-number" data-target="30">0</div>
            <div class="counter-title">Cities</div>
        </div>
        <div class="counter-box" data-aos="zoom-in-up">
            <div class="counter-number" data-target="200">0</div>
            <div class="counter-title">Skilled Professionals </div>
        </div>
        <div class="counter-box" data-aos="zoom-in-up">
            <div class="counter-number cr-text-add" data-target="100">0</div>
            <div class="counter-title">Transaction GMV </div>
        </div>
        <div class="counter-box" data-aos="zoom-in-up">
            <div class="counter-number" data-target="25000">0</div>
            <div class="counter-title">SMEs Onboarded </div>
        </div>
        <div class="counter-box" data-aos="zoom-in-up">
            <div class="counter-number" data-target="100">0</div>
            <div class="counter-title">Daily Merchant Engagement </div>
        </div>
    </div>
</section>

<!-- =============== counter section end ===============  -->

<!-- =============== why-choose section start ===============  -->

<section id="why-choose" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Partner with <span>Vegavruddhi?</span></h2>

        <div class="row g-4 justify-content-center">

            <?php foreach($whypartner as $why){ ?>
            <div class="col-lg-4 col-md-6">
                <div class="why-choose-box">
                    <div class="why-choose-img">
                        <img src="<?=base_url('assets/front/images/'.$why->image);?>" alt="why-choose-img">
                    </div>
                    <h4><?=$why->heading?></h4>
                    <p><?=$why->paragraph?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- =============== why-choose section end ===============  -->

<!-- =============== scale section start ===============  -->

<section id="scale-section" class="my-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="scale-section-cnt">
                    <h2>Ready to Scale?</h2>
                    <p>Let’s design your next growth chapter together.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="scale-section-btn">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn text-dark">Enquiry Now</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =============== scale section end ===============  -->

<!-- =============== testimonials section start ===============  -->

<section id="testimonial" class="testimonial-section py-5" style="background:#f9f9f9;">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold mb-2">What Our Clients Say</h2>
            <p class="text-muted">Real experiences from our satisfied customers</p>
        </div>

        <div class="owl-carousel owl-theme testimonial-carousel" data-aos="fade-up">

            <?php foreach($reviews as $review){ ?>
            <div class="testimonial-item text-center p-4 bg-white rounded shadow-sm">
                <div class="client-img mb-3">
                    <img src="<?=base_url('assets/front/images/'.$review->image);?>" alt="Client 1"
                        class="rounded-circle">
                </div>
                <div class="text-muted fst-italic mb-3"><?=$review->message?></div>
                <h5 class="fw-semibold mb-0"><?=$review->name?></h5>
                <span class="text-secondary small"><?=$review->designation?></span>
            </div>
            <?php } ?>
        </div>
    </div>
</section>


<!-- =============== testimonials section end ===============  -->


<!-- =============== about-vegavruddhi section start ===============  -->

<section id="about-vegavruddhi" class="py-5">
    <div class="container">
        <div class="about-box text-center" data-aos="fade-up">
            <p class="about-text mx-auto">
                Vegavruddhi is the growth partner of choice for brands who want more than just vendor services.
                We bring accountability, agile execution and scale—so you can focus on innovation, while we deliver on
                ground.
            </p>
        </div>
    </div>
</section>

<!-- =============== about-vegavruddhi section end ===============  -->


<!-- =============== industries section start ===============  -->

<section id="industries-section" class="sp-two">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left side -->
            <div class="col-lg-6">
                <div class="industries-left">
                    <h2 class="section-title">Driving Growth Across Sectors</h2>

                    <p>At Vegavruddhi, we partner with brands across diverse industries — helping each of them reach new
                        customers, scale operations, and deliver measurable outcomes.
                        Our execution strength, market intelligence, and technology-driven processes enable us to adapt
                        seamlessly to every business domain.
                    </p>
                    <div class="row my-5">
                        <?php foreach($sectors as $sector){ ?>
                        <div class="col-6 col-md-4">
                            <div class="industry-box">
                                <img src="<?=base_url('assets/front/images/'.$sector->image);?>" alt="">
                                <p><?=$sector->name?></p>
                            </div>
                        </div>
                        <?php } ?>


                    </div>
                </div>
            </div>

            <!-- Right side -->
            <div class="col-lg-6">
                <div class="industries-image text-center">
                    <img src="<?=base_url('assets/front/images/09.jpg');?>" alt="industries" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =============== industries section end ===============  -->



<!-- =============== career section start ===============  -->

<?php 
$count = 0;
foreach($sections as $section){ ?>
<section id="careers-section" class="sp-two">
    <div class="container">
        <div class="row align-items-center <?=($count++ %2 == 1)?'flex-row-reverse':'';?>">
            <!-- Left Content -->
            <div class="col-lg-7" data-aos="fade-right">
                <div class="careers-content">
                    <h2 class="title"><?=$section->heading?></h2>
                    <?=$section->paragraph?>
                    <a href="<?=$section->buttonlink?>" class="theme-btn"><?=$section->buttontext?></a>
                </div>
            </div>

            <!-- Right Image -->
            <div class="col-lg-5 text-center" data-aos="fade-left">
                <div class="careers-image">
                    <img src="<?=base_url('assets/front/images/'.$section->image);?>" alt="Join Vegavruddhi"
                        class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<!-- =============== contact section start ===============  -->


<!-- Contact Section -->
<section class="py-5 bg-light" id="contact">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold">Business Enquiry</h2>
                <p class="text-muted">We’d love to hear from you! Please fill out the form below or reach us directly.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-8 mx-auto">
                <div class="p-4 bg-white shadow rounded">
                    <form action="<?=base_url('home/form/businessenquiry')?>" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Company Name</label>
                                <input type="text" class="form-control" name="companyname" placeholder="Enter your company name">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Need help with</label>
                                <textarea class="form-control" rows="5" name="message" placeholder="Describe how we can help you"></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-animated px-4">Contact Me</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </div>
</section>


<!-- =============== contact section end ===============  -->



<!-- <script>
const slides = document.querySelectorAll(".slides img");
let index = 0;

function showNextSlide() {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
}

setInterval(showNextSlide, 4000); // 4 seconds per slide
</script> -->


<?php include('footer.php'); ?>