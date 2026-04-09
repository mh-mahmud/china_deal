<?php include(APPPATH."views/admin/admin_header.php"); ?>
        <div class="container">
            <div class="row-fluid">
                <div class="span12" id="content">
                    <div class="row-fluid">

                        <!-- here will goes alert message -->
                        <!-- <div class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <h4>Success</h4>
                            The operation completed successfully
                        </div> -->
                        <!-- alert message end -->

                          <div class="navbar">
                              <div class="navbar-inner">
                                  <ul class="breadcrumb">
                                      <li>
                                          <b>Send Money</b>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>


                      <!-- validation -->
                      <div class="row-fluid">
                        <!-- block -->
                        <div class="block">
                          <div class="navbar navbar-inner block-header">
                              <div class="muted pull-left">Send Money</div>
                          </div>
                          <div class="block-content collapse in" style="overflow: hidden !important;">
                              <div class="span12">

                                <?php if(isset($errors) && count($errors)) : ?>
                                  <div class="alert alert-error alert-block">
                                    <a class="close" data-dismiss="alert" href="#">&times;</a>
                                    <h4 class="alert-heading">Error!</h4>
                                    <?php
                                      foreach($errors as $error) {
                                        echo $error . "<br />";
                                      }
                                    ?>
                                  </div>
                                <?php endif; ?>

                                <!-- BEGIN FORM-->

                                <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">



                                  <fieldset>
                                  <div class="control-group">
                                    <div class="controls">
                                      <div class="new_class">
                                        <p>Number: <?php echo $number ?></p>
                                        <p>Amount: <?php echo $amount; ?>/-</p>
                                        <p>Service Name: <?php echo $service_name; ?></p>
                                        <p>Type: <?php echo ($type==1) ? "Prepaid" : "Postpaid" ?></p>
                                      </div>
                                    </div>
                                  </div>

                                    <div class="control-group">
                                      <label class="control-label">Pin Number<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="pin_number" data-required="1" class="span6 m-wrap" value="<?php echo set_value('pin_number'); ?>" />
                                          <span class="fred"><?php echo form_error('pin_number'); ?></span>
                                      </div>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>manage_flexi_service_setup">Cancel</a>
                                    </div>
                                  </fieldset>

                                </form>

                                <!-- END FORM-->

                              </div>

                          </div>
                          </div>
                          <!-- /block -->
                      </div>
                      <!-- /validation -->



                    
                    
                    
                </div>
        
            </div>
            
<?php include(APPPATH."views/admin/admin_footer.php"); ?>