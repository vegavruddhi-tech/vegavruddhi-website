<?php include('header.php'); ?>


<section id="blog-section">
    <div class="container">
        <h2 class="section-title">Our Latest Insights</h2>

        <div class="blog-grid">
            <?php foreach($lifeat as $blog) { ?>
            <article class="blog-post">
                <div class="post-image">
                    <img src="<?=base_url('assets/front/images/'.$blog->image);?>" />
                </div>
                <div class="post-content">
                    <h3 class="post-title"><?=$blog->name?></h3>
                    <p class="post-meta"><?=date('',strtotime($blog->created_at))?></p>
                    <p class="post-excerpt"><?=$blog->description?></p>
                    <a href="<?=base_url('life-at-vegavruddhi/'.$blog->slug)?>" class="read-more">Read More →</a>
                </div>
            </article>
            <?php } ?>
        </div>

    </div>
</section>

<?php include('footer.php'); ?>