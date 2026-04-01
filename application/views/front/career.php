<?php include('header.php'); ?>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        color: #333;
        margin: 0;
    }
    
    .career-banner {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
            url('./assets/front/images/career-bg-img.jpg') center/cover no-repeat;
        height: 70vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #fff;
    }
    
    .career-banner h1 {
        font-size: 2.8rem;
        margin-bottom: 10px;
    }
    
    .career-banner p {
        font-size: 1.2rem;
    }
    
    .banner-btn {
        margin-top: 25px;
        display: inline-block;
        padding: 12px 30px;
        background: #1a7f4a;
        border-radius: 50px;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }
    
    .banner-btn:hover {
        background: #145c37;
    }
    
    .container {
        width: 90%;
        max-width: 1200px;
        margin: auto;
    }
    
    .career-intro {
        text-align: center;
        padding: 60px 0;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
    }
    
    .openings {
        background: #f9f9f9;
        padding: 80px 0;
    }
    
    h2 {
        text-align: center;
        color: #1a7f4a;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    
    .opening-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 20px;
    }
    
    .opening-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        text-align: center;
        transition: 0.3s;
    }
    
    .opening-card:hover {
        transform: translateY(-6px);
        background: #eaf5ec;
    }
    
    .why-join {
        padding: 80px 0;
        background: #fff;
    }
    
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        text-align: center;
    }
    
    .why-item {
        background: #f6f6f6;
        border-radius: 12px;
        padding: 30px 20px;
        transition: 0.3s;
    }
    
    .why-item:hover {
        background: #1a7f4a;
        color: #fff;
    }
    
    .why-item:hover img {
        filter: invert(1);
    }
    
    .why-item img {
        width: 50px;
        margin-bottom: 15px;
    }
    
    .voices {
        background: #eaf5ec;
        padding: 80px 0;
        text-align: center;
    }
    
    .voice-slider {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }
    
    .voice {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        font-style: italic;
    }
    
    .voice span {
        display: block;
        margin-top: 15px;
        color: #1a7f4a;
        font-weight: 600;
    }
    
    .apply-section {
        padding: 80px 0;
        background: #f9f9f9;
    }
    
    .apply-form {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        max-width: 800px;
        margin: auto;
    }
    
    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .form-group {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .form-group.full {
        flex: 100%;
    }
    
    label {
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    input,
    select {
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }
    
    .apply-btn {
        background: #1a7f4a;
        color: #fff;
        border: none;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 600;
        margin-top: 20px;
        cursor: pointer;
        transition: 0.3s;
    }
    
    .apply-btn:hover {
        background: #145c37;
    }
    
    @media (max-width: 768px) {
        .career-banner h1 {
            font-size: 2rem;
        }
    
        .apply-form {
            padding: 25px;
        }
    }
</style>


<section class="career-banner">
    <div class="banner-content">
        <h1>Join the Vegavruddhi Growth Movement</h1>
        <p>If you believe execution is power, you belong here.</p>
        <a href="#apply" class="banner-btn">Explore Opportunities ↓</a>
    </div>
</section>

<section class="career-intro">
    <div class="container">
        <p>
            At Vegavruddhi, growth isn’t just for our clients — it’s for our people.
            We’re always on the lookout for passionate individuals who thrive on challenges,
            love the energy of sales, and find joy in creating measurable impact.
        </p>
    </div>
</section>

<section class="openings">
    <div class="container">
        <h2>Current Openings</h2>
        <div class="opening-grid">
            <?php foreach($openings as $opening){ ?>
            <div class="opening-card" data-bs-toggle="modal" data-bs-target="#careerModel" data-whatever="<?=$opening->designation?>">
                <h4><?=$opening->designation?></h4>
                <p><?=$opening->department?></p>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="why-join">
    <div class="container">
        <h2>Why Work With Us</h2>
        <div class="why-grid">
            <div class="why-item">
                <img src="<?=base_url('assets/front/images/work-img-1.png');?>" alt="">
                <p>Transparent pay + incentives</p>
            </div>
            <div class="why-item">
                <img src="<?=base_url('assets/front/images/work-img-2.png');?>" alt="">
                <p>Structured career growth</p>
            </div>
            <div class="why-item">
                <img src="<?=base_url('assets/front/images/work-img-3.png');?>" alt="">
                <p>Skill-development programs</p>
            </div>
            <div class="why-item">
                <img src="<?=base_url('assets/front/images/work-img-4.png');?>" alt="">
                <p>Work with top fintech & retail brands</p>
            </div>
            <div class="why-item">
                <img src="<?=base_url('assets/front/images/work-img-5.png');?>" alt="">
                <p>Inclusive, supportive culture</p>
            </div>
        </div>
    </div>
</section>

<section class="voices">
    <div class="container">
        <h2>Employee Voices</h2>
        <div class="voice-slider">
            <div class="voice">
                <p>“From trainee to team leader in a year — Vegavruddhi gave me real growth, not just promises.”</p>
                <span>— Field Executive, Jaipur</span>
            </div>
            <div class="voice">
                <p>“Every day feels like I’m contributing to something bigger than my job.”</p>
                <span>— Operations Coordinator, Lucknow</span>
            </div>
        </div>
    </div>
</section>

<section class="apply-section" id="apply">
    <div class="container">
        <h2>Apply Now</h2>
        <form class="apply-form" action="<?=base_url('home/form/career')?>" method="post" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter your name" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" name="email" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" placeholder="Enter your phone number" name="mobile" required>
                </div>
                <div class="form-group">
                    <label>Current Location</label>
                    <input type="text" placeholder="City / State" name="location" required>
                </div>
            </div>
            <div class="form-group full">
                <label>Applying For</label>
                <select class="form-control" required name="role">
                    <option value="">Select Role</option>
                    <option value="Field Sales Executive">Field Sales Executive</option>
                    <option value="Team Leader – Field Sales">Team Leader – Field Sales</option>
                    <option value="Tele-caller / Customer Support">Tele-caller / Customer Support</option>
                    <option value="MIS Executive / Area Coordinator">MIS Executive / Area Coordinator</option>
                    <option value="HR & Training Manager">HR & Training Manager</option>
                </select>
            </div>
            <div class="form-group full">
                <label>Upload Resume</label>
                <input type="file" accept=".pdf,.doc,.docx" required name="resume">
            </div>
            <button type="submit" class="apply-btn">Submit Application →</button>
        </form>
    </div>
</section>


<div class="modal fade" id="careerModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Apply Now</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="apply-form" action="<?=base_url('home/form/career')?>" method="post" enctype="multipart/form-data">
                    <input name="role" type="hidden" id="careerrole">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" placeholder="Enter your name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="Enter your email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" placeholder="Enter your phone number" name="mobile" required>
                        </div>
                        <div class="form-group">
                            <label>Current Location</label>
                            <input type="text" placeholder="City / State" name="location" required>
                        </div>
                    </div>
                    <!--<div class="form-group full">-->
                    <!--    <label>Applying For</label>-->
                    <!--    <select class="form-control" required name="role">-->
                    <!--        <option value="">Select Role</option>-->
                    <!--        <option value="Field Sales Executive">Field Sales Executive</option>-->
                    <!--        <option value="Team Leader – Field Sales">Team Leader – Field Sales</option>-->
                    <!--        <option value="Tele-caller / Customer Support">Tele-caller / Customer Support</option>-->
                    <!--        <option value="MIS Executive / Area Coordinator">MIS Executive / Area Coordinator</option>-->
                    <!--        <option value="HR & Training Manager">HR & Training Manager</option>-->
                    <!--    </select>-->
                    <!--</div>-->
                    <div class="form-group full">
                        <label>Upload Resume</label>
                        <input type="file" accept=".pdf,.doc,.docx" required name="resume">
                    </div>
                    <button type="submit" class="apply-btn">Submit Application →</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include('footer.php'); ?>

<script>
    $('#careerModel').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget)
      var recipient = button.data('whatever')
      var modal = $(this)
      modal.find('#careerrole').val(recipient)
    })
</script>
