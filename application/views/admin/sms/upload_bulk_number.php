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
                                          <b>Upload Bulk Number</b>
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
                              <div class="muted pull-left">Upload Bulk Number</div>
                          </div>
                          <div class="block-content collapse in" style="overflow: hidden !important;">
                              <div class="span12">

                                <!-- BEGIN FORM-->

                                <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                                  <input type="hidden" name="add_book_num_id" value="<?php if( isset($edit['ADD_BOOK_NUM_ID']) && $edit['ADD_BOOK_NUM_ID']){echo $this->webspice->encrypt_decrypt($edit['ADD_BOOK_NUM_ID'], 'encrypt');} ?>" />

                                  <fieldset>

                                    <div class="control-group">
                                      <label class="control-label">Phone Book Name<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="add_book_id">
                                          <option value="">Select...</option>
                                          <?php
                                            $options = $this->db->query("SELECT * FROM address_book WHERE STATUS = 7")->result();
                                          ?>
                                          <?php foreach($options as $option) : ?>
                                            <option value="<?php echo $option->ADD_BOOK_ID; ?>" <?php echo (isset($edit['ADD_BOOK_ID']) && $edit['ADD_BOOK_ID'] == $option->ADD_BOOK_ID) ? "selected" : ""; ?> ><?php echo $option->BOOK_NAME ?></option>
                                          <?php endforeach; ?>
                                        </select>
                                        <span class="fred"><?php echo form_error('add_book_id'); ?></span>
                                      </div>
                                    </div>

                                    <div class="control-group">
                                      <label class="control-label" for="fileInput">Upload File</label>
                                      <div class="controls">
                                        <input class="input-file uniform_on" name="upload_data_file" id="fileInput" type="file">
                                      </div>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>manage_address_book">Cancel</a>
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