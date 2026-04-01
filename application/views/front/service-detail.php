<?php include('header.php'); ?>

<section id="service-detail">
    <div class="container">
        <div class="service-header" data-aos="fade-up">
            <div class="service-text">
                <h2><?=$service->name?></h2>
                <div class="intro">
                    <?=$service->description?>
                </div>
            </div>
            <div class="service-img">
                <img src="<?=base_url('assets/front/images/'.$service->image);?>" alt="Managed Sales Process">
            </div>
        </div>

        <div class="service-capabilities" data-aos="fade-up">
            <h3>Our Capabilities</h3>
            <?=$service->capabilities?>
        </div>

        <div class="service-benefits" data-aos="fade-up">
            <h3>Benefits</h3>
            <?=$service->benefits?>
        </div>

        <div class="industries-served" data-aos="fade-up">
            <h3>Industries Served</h3>
            <?=$service->industriesserved?>
        </div>

        <div class="cta-section" data-aos="fade-up">
            <a href="#" class="cta-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">Empower Your Sales Engine →</a>
        </div>
    </div>
</section>


<?php include('footer.php'); ?>