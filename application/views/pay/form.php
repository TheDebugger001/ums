<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title><?=$page?></title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="ThemeDesign" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <link rel="shortcut icon" href="<?php echo base_url();?>assets1/images/logo.png">

        <link href="<?php echo base_url();?>assets1/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url();?>assets1/css/icons.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url();?>assets1/css/style.css" rel="stylesheet" type="text/css">

    </head> 


    <body class="fixed-left">

        <!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>

        <!-- Begin page -->
        <div class="accountbg">
            
            <div class="content-center">
                <div class="content-desc-center">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5 col-md-8">
                                <div class="card">
                                    <div class="card-body">
                
                                        <h3 class="text-center mt-0 m-b-15">
                                            <a href="index.html" class="logo logo-admin"><img src="<?php echo base_url();?>assets1/images/logo.png" height="100" alt="logo" class="rounded-circle"></a>
                                        </h3>
                
                                        <h4 class="text-muted text-center font-18"><b>Umusanzu wa chorale</b></h4>
                                        <h3 class="text-muted text-center font-18"><?php echo @$error; ?></h3>
                
                                        <div class="p-2">
                                            <form class="form-horizontal m-t-20" action="<?=base_url()?>pay/comfirmPay" method="post">
                
                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <input class="form-control" name="code" style="text-align: center;text-transform:uppercase;" type="text" required="" placeholder="AC000">
                                                    </div>
                                                </div>
                
                                                <div class="form-group text-center row m-t-20">
                                                    <div class="col-12">
                                                        <button class="btn btn-success btn-block waves-effect waves-light" type="submit"><span class="font-12">Ishyura </span><img src="<?=base_url()?>assets1/images/momo.png" height="30" alt=""></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                    </div>
                </div>
            </div>
        </div>

        <!-- jQuery  -->
        <script src="<?php echo base_url();?>assets1/js/jquery.min.js"></script>
        <script src="<?php echo base_url();?>assets1/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo base_url();?>assets1/js/modernizr.min.js"></script>
        <script src="<?php echo base_url();?>assets1/js/detect.js"></script>
        <script src="<?php echo base_url();?>assets1/js/fastclick.js"></script>
        <script src="<?php echo base_url();?>assets1/js/jquery.slimscroll.js"></script>
        <script src="<?php echo base_url();?>assets1/js/jquery.blockUI.js"></script>
        <script src="<?php echo base_url();?>assets1/js/waves.js"></script>
        <script src="<?php echo base_url();?>assets1/js/jquery.nicescroll.js"></script>
        <script src="<?php echo base_url();?>assets1/js/jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="<?php echo base_url();?>assets1/js/app.js"></script>

    </body>
</html>