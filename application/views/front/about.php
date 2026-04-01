<?php include('header.php'); ?>
<style>

</style>

<?php 
foreach($pages as $page){ 
if($page->slug == 'about'){
?>
<section class="our-story">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="story-text">
                    <h2><?=$page->name?></h2>
                    <?=$page->content?>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up">
                <div class="story-img">
                    <img src="<?=base_url('assets/front/images/'.$page->image);?>" alt="Our Story">
                </div>
            </div>

        </div>
    </div>
</section>
<?php }} ?>

<section class="mission-vision" data-aos="fade-up">
    <div class="container">
        <div class="mv-cards">
            <?php 
            foreach($pages as $page){ 
            if($page->slug == 'mission'){
            ?>
            <div class="mv-card">
                <img src="<?=base_url('assets/front/images/'.$page->image);?>" alt="">
                <h3><?=$page->name?></h3>
                <?=$page->content?>
            </div>
            <?php } } ?>
            <?php 
            foreach($pages as $page){ 
            if($page->slug == 'vision'){
            ?>
            <div class="mv-card">
                <img src="<?=base_url('assets/front/images/'.$page->image);?>" alt="">
                <h3><?=$page->name?></h3>
                <?=$page->content?>
            </div>
            <?php } }?>
        </div>
    </div>
</section>

<section class="core-values" data-aos="fade-up">
    <div class="container">
        <h2>Our Core Values</h2>
        <div class="values-grid">
            <?php foreach($corevalues as $value){ ?>
            <div class="value-item">
                <img src="<?=base_url('assets/front/images/'.$value->image);?>" alt="core-image" />
                <h4><?=$value->heading?></h4>
                <?=$value->paragraph?>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php 
    foreach($pages as $page){ 
    if($page->slug == 'team'){
?>
<section class="team-culture" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="team-img">
                    <img src="<?=base_url('assets/front/images/'.$page->image);?>" alt="Team">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="">
                    <h2><?=$page->name?></h2>
                    <?=$page->content?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php } }
    foreach($pages as $page){ 
    if($page->slug == 'social-impact'){
?>
<section class="social-impact" data-aos="fade-up">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="impact-content">
                    <h2><?=$page->name?></h2>
                    <?=$page->content?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="impact-image">
                    <img src="<?=base_url('assets/front/images/'.$page->image);?>" alt="social-image" />
                </div>
            </div>
        </div>
    </div>
</section>
<?php } } ?>

<!-- =============== about section end ===============  -->

<?php include('footer.php'); ?>