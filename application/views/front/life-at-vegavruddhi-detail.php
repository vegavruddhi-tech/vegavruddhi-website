<?php include('header.php'); ?>


<section id="detail-section" class="container">

    <!-- LEFT IMAGE -->
    <div class="detail-image">
        <img src="<?=base_url('assets/front/images/'.$lifeat->image);?>" />
    </div>

    <!-- RIGHT TEXT -->
    <div class="detail-content">
        <!-- <span class="category">COMPANY</span> -->
        <h1 class="title"><?=$lifeat->name?></h1>
        <p>
            <?=$lifeat->description?>
        </p>
    </div>

</section>


<section id="gallery-section" class="container">

    <h2 class="gallery-title">Gallery</h2>

    <div class="gallery-grid normal-gallery row">
        <?php foreach(json_decode($lifeat->images) as $img){ ?>
        <div class="g-item col-md-3">
            <img src="<?=base_url('assets/front/images/'.$img);?>" />
        </div>
        <?php } ?>
    </div>

</section>


<!-- ==========================
     CUSTOM LIGHTBOX (NO LINK)
=========================== -->
<div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" id="lightbox-img">
    <div class="lightbox-controls">
        <span class="prev">&#10094;</span>
        <span class="next">&#10095;</span>
    </div>
</div>



<script>
const images = document.querySelectorAll('.g-item img');
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const closeBtn = document.querySelector('.lightbox .close');
const prevBtn = document.querySelector('.lightbox .prev');
const nextBtn = document.querySelector('.lightbox .next');

let currentIndex = 0;

// Open lightbox
images.forEach((img, index) => {
    img.addEventListener('click', () => {
        currentIndex = index;
        lightboxImg.src = img.src;
        lightbox.style.display = "flex";
    });
});

// Close Lightbox
closeBtn.onclick = () => lightbox.style.display = "none";

// Prev Image
prevBtn.onclick = () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    lightboxImg.src = images[currentIndex].src;
};

// Next Image
nextBtn.onclick = () => {
    currentIndex = (currentIndex + 1) % images.length;
    lightboxImg.src = images[currentIndex].src;
};

// Close on background click
lightbox.onclick = (e) => {
    if (e.target === lightbox) {
        lightbox.style.display = "none";
    }
};

// ESC key close
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        lightbox.style.display = "none";
    }
});
</script>

<?php include('footer.php'); ?>