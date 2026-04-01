<?php include('header.php'); ?>

<section id="partner-hero">
    <div class="partner-container">
        <h1>Growth Partner</h1>
        <h2>Join the Vegavruddhi Network</h2>
        <p>Be part of India’s fastest-growing business execution ecosystem. Whether you’re an agency, staffing firm, or
            activation specialist — partner with us to deliver projects for top brands.</p>
        <a href="#partner-form" class="partner-btn">Register as a Partner →</a>
    </div>
</section>


<section id="partner-opportunities">
    <h2>Partnership Opportunities</h2>

    <div class="op-grid">
        <?php foreach($opportunities as $opportunity){ ?>
        <div class="op-box">
            <a href="#partner-form">
                <h3><?=$opportunity->heading?></h3>
            </a>
            <a href="#partner-form">
                <p><?=$opportunity->paragraph?></p>
            </a>
        </div>
        <?php } ?>
    </div>
</section>


<section id="why-collab">
    <h2>Why Collaborate With Us</h2>
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="why-item">
                    <img src="<?=base_url('assets/front/images/why-img-1.png');?>" />

                    <p>Pan-India project pipeline</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="why-item">
                    <img src="<?=base_url('assets/front/images/why-img-2.png');?>" />

                    <p>Transparent payout structure</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="why-item">
                    <img src="<?=base_url('assets/front/images/why-img-3.png');?>" />

                    <p>Real-time project tracking portal</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="why-item">
                    <img src="<?=base_url('assets/front/images/why-img-4.png');?>" />

                    <p>Dedicated partner support team</p>
                </div>
            </div>
        </div>
    </div>

</section>

<section id="how-work">
    <div class="container">
        <h2 class="section-title">How It Works</h2>

        <div class="steps">
            <div class="step-box">
                <div class="icon-circle">1</div>
                <h4>Submit your details</h4>
                <p>Fill out our Partner Registration Form with basic info.</p>
            </div>

            <div class="step-box">
                <div class="icon-circle">2</div>
                <h4>Team evaluation & onboarding</h4>
                <p>Our team will connect with you for verification & next steps.</p>
            </div>

            <div class="step-box">
                <div class="icon-circle">3</div>
                <h4>Start executing projects</h4>
                <p>Get assignments and begin earning from day one.</p>
            </div>
        </div>
    </div>
</section>

<section id="partner-form">
    <h2>Partner Form</h2>

    <form action="<?=base_url('home/form/partnerform')?>" method="post">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" placeholder="Enter your name" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label>Phone Number:</label>
            <input type="text" placeholder="Enter phone number" required pattern="[7896][0-9]{9}">
        </div>

        <div class="form-group">
            <label>Current Location:</label>
            <input type="text" placeholder="Enter your location" required>
        </div>

        <button type="submit" name="submit" class="form-bottom-btn submit-btn">Register as Partner →</button>
    </form>
</section>


<?php include('footer.php'); ?>