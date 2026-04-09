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
                                          <b>Service Setup</b>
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
                              <div class="muted pull-left">Service Setup</div>
                          </div>
                          <div class="block-content collapse in" style="overflow: hidden !important;">
                              <div class="span12">
                                <!-- BEGIN FORM-->
                                <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                  <input type="hidden" name="service_id" value="<?php if( isset($edit['SERVICE_ID']) && $edit['SERVICE_ID'] ){echo $this->webspice->encrypt_decrypt($edit['SERVICE_ID'], 'encrypt');} ?>" />
                                  <fieldset>

                                    <div class="control-group">
                                      <label class="control-label">Service Name<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="service_name" data-required="1" class="span6 m-wrap" value="<?php echo set_value('service_name',$edit['SERVICE_NAME']); ?>" />
                                          <span class="fred"><?php echo form_error('service_name'); ?></span>
                                      </div>
                                    </div>

                                    <!-- static drop down field -->
                                    <div class="control-group">
                                      <label class="control-label">Service Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="service_type" />
                                          <option value="">--- Select One ---</option>
                                          <option value="flexi_service" <?php echo (isset($edit['SERVICE_TYPE']) && $edit['SERVICE_TYPE'] == "flexi_service") ? "selected" : ""; ?> >Flexi Service</option>
                                          <option value="mobile_banking" <?php echo (isset($edit['SERVICE_TYPE']) && $edit['SERVICE_TYPE'] == "mobile_banking") ? "selected" : ""; ?> >Mobile Banking</option>
                                          <option value="online_banking" <?php echo (isset($edit['SERVICE_TYPE']) && $edit['SERVICE_TYPE'] == "online_banking") ? "selected" : ""; ?> >Online Banking</option>
                                        </select>
                                        <span class="fred"><?php echo form_error('service_type'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label">Service Code<span class="required">*</span></label>
                                      <div class="controls">
                                          <input type="text" name="service_code" data-required="1" class="span6 m-wrap" value="<?php echo set_value('service_code',$edit['SERVICE_CODE']); ?>" />
                                          <span class="fred"><?php echo form_error('service_code'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Prefix</label>
                                        <div class="controls">
                                            <input type="text" name="prefix" data-required="1" class="span6 m-wrap" value="<?php echo set_value('prefix',$edit['PREFIX']); ?>" />
                                            <span class="fred"><?php echo form_error('prefix'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Minimum Amount<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="min_amount" data-required="1" class="span6 m-wrap" value="<?php echo set_value('min_amount',$edit['MIN_AMOUNT']); ?>" />
                                            <span class="fred"><?php echo form_error('min_amount'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Maximum Amount<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="max_amount" data-required="1" class="span6 m-wrap" value="<?php echo set_value('max_amount',$edit['MAX_AMOUNT']); ?>" />
                                            <span class="fred"><?php echo form_error('max_amount'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label">Bulk Limit<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" name="bulk_limit" data-required="1" class="span6 m-wrap" value="<?php echo set_value('bulk_limit',$edit['BULK_LIMIT']); ?>" />
                                            <span class="fred"><?php echo form_error('bulk_limit'); ?></span>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label" for="image">Logo</label>
                                      <div class="controls">
                                        <input type="file" name="image" class="input-file uniform_on" id="image" <?php //if(set_value('image',$edit['IMAGE']))echo '';else echo 'required';?>>
                                      </div>
                                      <span class="fred"><?php echo form_error('image'); ?></span>
                                    </div>
                                    <?php if( file_exists($this->webspice->get_path('service_full').$edit['LOGO']) ): ?>
                                      <div class="personnel-thm-img" style="padding-top:20px;margin-left:180px;">
                                        <img src="<?php echo $this->webspice->get_path('service').$edit['LOGO']; ?>"  alt="" class="img-responsive" width="100" />
                                      </div>
                                    <?php endif;  ?>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>manage_service">Cancel</a>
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