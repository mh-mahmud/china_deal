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
                                          <b>Create Reseller</b>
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
                              <div class="muted pull-left">Create Reseller</div>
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
                                  <input type="hidden" name="reseller_id" value="<?php if( isset($edit['RESELLER_ID']) && $edit['RESELLER_ID'] ){echo $this->webspice->encrypt_decrypt($edit['RESELLER_ID'], 'encrypt');} ?>" />
                                  <input type="hidden" name="user_id" value="<?php if( isset($edit['USER_ID']) && $edit['USER_ID'] ){echo $this->webspice->encrypt_decrypt($edit['USER_ID'], 'encrypt');} ?>" />
                                  <fieldset>

                                    <div class="control-group">
                                      <label class="control-label">Reseller Name<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="user_name" data-required="1" class="span6 m-wrap" value="<?php echo set_value('user_name'); ?>" />
                                          <span class="fred"><?php echo form_error('user_name'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Email<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="user_email" data-required="1" class="span6 m-wrap" value="<?php echo set_value('user_email'); ?>" />
                                          <span class="fred"><?php echo form_error('user_email'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Mobile Number<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="user_phone" data-required="1" class="span6 m-wrap" value="<?php echo set_value('user_phone'); ?>" />
                                            <span class="fred"><?php echo form_error('user_phone'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">PIN<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="password" name="pin" data-required="1" class="span6 m-wrap" value="<?php //echo set_value('pin'); ?>" />
                                            <span class="fred"><?php echo form_error('pin'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Confirm PIN<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="password" name="confirm_pin" data-required="1" class="span6 m-wrap" value="<?php //echo set_value('confirm_pin'); ?>" />
                                            <span class="fred"><?php echo form_error('confirm_pin'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Reseller Permission<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap chzn-select input_m" name="service_permission[]" multiple>
                                          <?php
                                            $options = $this->db->query("SELECT * FROM service_settings WHERE STATUS = 7")->result();
                                          ?>
                                          <?php foreach($options as $option) : ?>
                                            <option value="<?php echo strtolower(str_replace(" ", "_", $option->SERVICE_NAME)); ?>"><?php echo $option->SERVICE_NAME ?></option>
                                          <?php endforeach; ?>
                                        </select>
                                        <span class="fred"><?php echo form_error('service_permission'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="user_type" />
                                            <option value="reseller">Reseller</option>
                                            <option value="user">User</option>
                                        </select>
                                        <span class="fred"><?php echo form_error('user_type'); ?></span>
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