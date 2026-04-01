<?php include('header.php'); ?>

<!-- =============== core-services section start ===============  -->

<section id="core-services" class="py-5">
    <h2 class="text-center">Our Key <span>Service</span></h2>
    <div class="container">
        <?php $count = 1;
        foreach($services as $service){ ?>
        <div class="row <?=($count++ % 2 == 1)?'core-service-reverse':'';?>">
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

<?php include('footer.php'); ?>