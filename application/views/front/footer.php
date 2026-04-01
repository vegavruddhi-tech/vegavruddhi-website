<!-- footer -->

<footer id="footer">
    <div class="footertop">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6">
                    <div class="about">
                        <!-- <a href="<?=base_url()?>"><img src="<?=base_url('assets/front/images/logo-full.png');?>" alt=""></a> -->
                        <h3>Vegavruddhi Pvt. Ltd.</h3>
                        <p><?=$footercontent?></p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="<?=base_url()?>">Home</a></li>
                        <li><a href="<?=base_url('about')?>">About Us</a></li>
                        <li><a href="<?=base_url('services')?>">Services</a></li>
                        <li><a href="<?=base_url('career')?>">Career</a></li>
                        <li><a href="<?=base_url('')?>">Life at Vegavruddhi</a></li>
                        <li><a href="<?=base_url('projects')?>">Our Partner</a></li>
                        <li><a href="<?=base_url('contact')?>">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h3>Contact Us</h3>
                    <ul class="addres list-unstyled">
                        <li><i class="fa-solid fa-location-dot"></i> <?=$address?></li>
                        <li><i class="fa-solid fa-location-dot"></i> <?=$address2?></li>

                        <li><i class="fa-solid fa-phone"></i> &nbsp;
                            <a href="tel:<?=$mobile?>"> <?=$mobile?></a>
                        </li>

                        <li class="d-flex gap-3 align-items-center">
                            <i class="fa-solid fa-envelope"></i>
                            <div><a href="mailto: <?=$email?>"> <?=$email?></a></div>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h3>Our Location</h3>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3560.9235615838797!2d75.86849342516498!3d26.81056241447352!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396dc93e91a0788b%3A0xe1d3b06cb021a5e1!2sVinayak%20Enclave!5e0!3m2!1sen!2sin!4v1760266684304!5m2!1sen!2sin"
                        width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                </div>

            </div>
        </div>

        <div class="footerboo">
            <div class="container">
                <ul class="soical list-unstyled align-items-center">
                    <li>
                        <a href="<?=$facebook?>" target="blank"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?=$instagram?>" target="blank"><i class="fa-brands fa-instagram"></i></a>
                        <a href="<?=$youtube?>" target="blank"><i class="fa-brands fa-youtube"></i></a>
                        <a href="<?=$linkedin?>" target="blank"><i class="fa-brands fa-linkedin"></i></a>
                    </li>
                    <li class="text-white">Copyright © <?=date('Y')?>, All Rights Reserved</li>
                    <li>
                        <a href="https://www.gdigitalindia.com/" target="blank">
                        <img src="<?=base_url('assets/front/images/gdilogo.png');?>" alt="">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
</footer>

<!--  -->
<div class="quickcontact">
    <a href="https://wa.me/<?=$whatsapp?>" target="_blank">
        <img src="<?=base_url('assets/front/images/whatsapp.gif');?>">
    </a>
    <a href="tel:<?=$mobile?>" target="_blank">
        <img src="<?=base_url('assets/front/images/call.gif');?>">
    </a>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Vegavruddhi PVT. LTD.</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row" action="<?=base_url('home/form/contact')?>" method="post">

                    <div class="col-12">
                        <input class="form-control" name="name" type="text" placeholder="Name" required />
                    </div>

                    <div class="col-12">
                        <input class="form-control" name="email" type="email" placeholder="Email Address" required />
                    </div>

                    <div class="col-12">
                        <input class="form-control" name="phone" type="number" min="1000000000" max="9999999999999" pattern="[0-9]" maxlength="10" placeholder="Contact No." required />
                    </div>

                    <div class="col-md-12">
                        <textarea class="form-control" name="message" type="message" placeholder="Message"
                            style="height: 5rem;" required></textarea>
                    </div>

                    <div class="d-grid">
                        <button class="submit" type="submit" name="submit">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>




<!-- script -->

<script src="<?=base_url('assets/front/js/jquery-3.7.1.min.js');?>" type="text/javascript"></script>
<script src="<?=base_url('assets/front/js/aos.js');?>" type="text/javascript"></script>
<script src="<?=base_url('assets/front/js/bootstrap.bundle.min.js');?>" type="text/javascript"></script>
<script src="<?=base_url('assets/front/js/owl.carousel.min.js');?>" type="text/javascript"></script>
<!-- <script src="<?=base_url('assets/front/js/magiczoomplus.js');?>" type="text/javascript"></script> -->
<script src="<?=base_url('assets/front/js/jquery.counterup.min.js');?>" type="text/javascript"></script>
<script src="<?=base_url('assets/front/js/custom.js');?>" type="text/javascript"></script>




</body>

</html>