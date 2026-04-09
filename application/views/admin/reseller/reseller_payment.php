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
                                          <b>Reseller Payment</b>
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
                              <div class="muted pull-left">Reseller Payment</div>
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
                                      <label class="control-label">Amount<span class="required">*</span></label>
                                      <div class="controls">
                                          <input autocomplete="off" type="text" name="amount" data-required="1" class="span6 m-wrap" value="<?php echo set_value('amount'); ?>" />
                                          <span class="fred"><?php echo form_error('amount'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="trans_type" />
                                            <option value="">Select One----</option>
                                            <option value="transaction">Payment</option>
                                            <option value="return">Return</option>
                                        </select>
                                        <span class="fred"><?php echo form_error('trans_type'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <textarea class="span6 m-wrap" name="note" rows="5" cols="50"><?php echo set_value('note'); ?></textarea>
                                        <span class="fred"><?php echo form_error('note'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Password<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="password" name="user_password" data-required="1" class="span6 m-wrap" value="<?php //echo set_value('pin'); ?>" />
                                            <span class="fred"><?php echo form_error('user_password'); ?></span>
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