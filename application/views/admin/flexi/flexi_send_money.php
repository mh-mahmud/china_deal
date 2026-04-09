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

                                <!-- BEGIN FORM-->

                                <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                                  <fieldset>
                                    <div class="control-group">
                                      <label class="control-label">Mobile Number<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="number" data-required="1" class="span6 m-wrap" value="<?php echo set_value('number'); ?>" />
                                          <span class="fred"><?php echo form_error('number'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Amount<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="amount" data-required="1" class="span6 m-wrap" value="<?php echo set_value('amount'); ?>" />
                                            <span class="fred"><?php echo form_error('amount'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Service Name<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="service_name">
                                          <option value="">Select...</option>
                                          <?php
                                            $options = $this->db->query("SELECT * FROM service_settings WHERE SERVICE_TYPE = 'flexi_service'")->result();
                                          ?>
                                          <?php foreach($options as $option) : ?>
                                            <option value="<?php echo $option->SERVICE_ID; ?>"><?php echo $option->SERVICE_NAME ?></option>
                                          <?php endforeach; ?>
                                        </select>
                                        <span class="fred"><?php echo form_error('service_name'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="flexi_type" />
                                            <option value="">Select...</option>
                                            <option value="1">Prepaid</option>
                                            <option value="2">Postpaid</option>
                                        </select>
                                        <span class="fred"><?php echo form_error('flexi_type'); ?></span>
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