<?php include('header.php'); ?>

<!-- Contact Section -->
<section class="py-5 bg-light" id="contact">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold">Let’s Connect</h2>
                <p class="text-muted">
                    We’d love to hear from you. Whether you’re a brand looking for growth, a partner seeking
                    collaboration, or a professional exploring new opportunities — Vegavruddhi is just a message away.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="p-4 contact-left-side shadow rounded h-100">
                    <h5 class="fw-bold mb-3">Get in Touch</h5>

                    <p><i class="bi bi-geo-alt text-dark me-2"></i>
                        <strong>Head Office:</strong><br>
                        <?=$address?>
                    </p>

                    <p class="mt-3"><i class="bi bi-geo-alt text-dark me-2"></i>
                        <strong>Regional Office:</strong><br>
                        <?=$address2?>
                    </p>

                    <hr>

                    <p><i class="bi bi-envelope text-dark me-2"></i>
                        <strong>Email:</strong> <?=$email?>
                    </p>

                    <p><i class="bi bi-briefcase text-dark me-2"></i>
                        <strong>Business Enquiries:</strong> <?=$email2?>
                    </p>

                    <p><i class="bi bi-people text-dark me-2"></i>
                        <strong>Careers:</strong> <?=$email3?>
                    </p>
                </div>
            </div>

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
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5" name="message" placeholder="How can we help you?"
                                    required></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-animated px-4">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>


<?php include('footer.php'); ?>