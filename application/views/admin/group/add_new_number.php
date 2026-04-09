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
                                          <b>Add New Number</b>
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
                              <div class="muted pull-left">Add New Number</div>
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
                                  <input type="hidden" name="group_num_id" value="<?php if( isset($edit['GROUP_NUM_ID']) && $edit['GROUP_NUM_ID']){echo $this->webspice->encrypt_decrypt($edit['GROUP_NUM_ID'], 'encrypt');} ?>" />
                                  <fieldset>

                                    <div class="control-group">
                                      <label class="control-label">Group Name<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="group_id">
                                          <option value="">Select...</option>
                                          <?php
                                            $options = $this->db->query("SELECT * FROM group_data WHERE STATUS = 7")->result();
                                          ?>
                                          <?php foreach($options as $option) : ?>
                                            <option value="<?php echo $option->GROUP_ID; ?>" <?php echo (isset($edit['GROUP_ID']) && $edit['GROUP_ID'] == $option->GROUP_ID) ? "selected" : ""; ?> ><?php echo $option->GROUP_NAME ?></option>
                                          <?php endforeach; ?>
                                        </select>
                                        <span class="fred"><?php echo form_error('group_id'); ?></span>
                                      </div>
                                    </div>

                  									<div class="control-group">
                  									    <label class="control-label">Number<span class="required">*</span></label>
                  									    <div class="controls">
                  									        <input type="text" name="number" data-required="1" class="span6 m-wrap" value="<?php echo set_value('number', $edit['NUMBER']); ?>" />
                  									        <span class="fred"><?php echo form_error('number'); ?></span>
                  									    </div>
                  									</div>

                                    <div class="control-group">
                                      <label class="control-label">Type<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="number_type" />
                                            <option value="">-- Select One --</option>
                                            <option value="1" <?php echo (isset($edit['NUMBER_TYPE']) && $edit['NUMBER_TYPE'] == "1") ? "selected" : ""; ?> >Prepaid</option>
                                            <option value="2" <?php echo (isset($edit['NUMBER_TYPE']) && $edit['NUMBER_TYPE'] == "2") ? "selected" : ""; ?> >Postpaid</option>
                                        </select>
                                        <span class="fred"><?php echo form_error('number_type'); ?></span>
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