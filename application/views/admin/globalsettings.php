<?php $this->load->view('admin/head'); ?>
<?php $this->load->view('admin/header'); ?>
<div class="container-fluid py-4 mt-5">
    <div class="card">
        <div class="card-header p-0 position-relative mt-n5 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <center>
                    <h5 class="font-weight-bolder text-white">Global Settings</h5>
                </center>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-4 col-sm-4">Name</div>
                <div class="col-4 col-sm-4">Value</div>
                <div class="col-4 col-sm-4">Submit</div>
            </div>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="footercontent" hidden>
                        <h5>Footer Content</h5>
                    </div>
                    <div class="col-4 col-sm-4"><textarea name="value" rows="6" cols="30"><?=strip_tags($footercontent); ?></textarea></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="address" hidden>
                        <h5>Head Office:</h5>
                    </div>
                    <div class="col-4 col-sm-4"><textarea name="value" rows="6" cols="30"><?=strip_tags($address); ?></textarea></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="address2" hidden>
                        <h5>Regional Office:</h5>
                    </div>
                    <div class="col-4 col-sm-4"><textarea name="value" rows="6" cols="30"><?=strip_tags($address2); ?></textarea></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">                    
                        <input type="text" name="name" value="mobile" hidden>
                        <h5>Mobile</h5>
                    </div>

                    <div class="col-4 col-sm-4"><input type="text" name="value" value="<?=($mobile); ?>" id=""></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <!-- <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">                    
                        <input type="text" name="name" value="mobile2" hidden>
                        <h5>Alternate Mobile</h5>
                    </div>

                    <div class="col-4 col-sm-4"><input type="text" name="value" value="<?=($mobile2); ?>" id=""></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form> -->
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                        <input type="text" name="name" value="email" hidden>
                        <h5>Email</h5>
                    </div>
                    <div class="col-4 col-sm-4"><input type="text" name="value" value="<?=($email); ?>" id=""></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                        <input type="text" name="name" value="email2" hidden>
                        <h5>Business Enquiries</h5>
                    </div>
                    <div class="col-4 col-sm-4"><input type="text" name="value" value="<?=($email2); ?>" id=""></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                        <input type="text" name="name" value="email3" hidden>
                        <h5>Careers</h5>
                    </div>
                    <div class="col-4 col-sm-4"><input type="text" name="value" value="<?=($email3); ?>" id=""></div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <h2>Social Links</h2>
            <br>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="facebook" hidden>
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($facebook); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="linkedin" hidden>
                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($linkedin); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="twitter" hidden>
                        <i class="fa fa-twitter" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($twitter); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="instagram" hidden>
                        <i class="fa fa-instagram" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($instagram); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="youtube" hidden>
                        <i class="fa fa-youtube-play" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($youtube); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            <form class="multisteps-form__form" method="post" action="editsettings">
                <div class="row mt-2">
                    <div class="col-4 col-sm-4">
                    <input type="text" name="name" value="whatsapp" hidden>
                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                    </div>
                    <div class="col-4 col-sm-4">
                        <input type="text" name="value" value="<?=($whatsapp); ?>" id="">
                    </div>
                    <div class="col-4 col-sm-4"><button type="submit" name="submit" class="btn btn-primary">Submit</button></div>
                </div>
                <hr style=" color: #000; opacity: 100%;border-style: inset;border-width: 1px;">
            </form>
            


        </div>
    </div>
</div>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<?php $this->load->view('admin/footer'); ?>