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
                                          <b>Single SMS</b>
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
                              <div class="muted pull-left">Single SMS</div>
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
                                  <input type="hidden" name="sms_id" value="<?php if( isset($edit['SMS_ID']) && $edit['SMS_ID']){echo $this->webspice->encrypt_decrypt($edit['SMS_ID'], 'encrypt');} ?>" />
                                  <fieldset>

                                    <div class="control-group">
                                        <label class="control-label">Phone Number<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="number" data-required="1" class="span6 m-wrap" value="<?php echo set_value('number',$edit['NUMBER']); ?>" />
                                            <span class="fred"><?php echo form_error('number'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Message Body<span class="required">*</span></label>
                                        <div class="controls">
                                            <textarea class="span6" rows="5" cols="50" name="sms"><?php echo set_value('sms',$edit['SMS']); ?></textarea>
                                            <span class="fred"><?php echo form_error('sms'); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>send_sms">Cancel</a>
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