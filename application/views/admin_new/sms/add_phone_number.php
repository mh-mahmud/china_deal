<?php include(APPPATH."views/admin_new/header_form.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Add Phone Number</h3>
              </div>

              <div class="title_right">
                <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search for...">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button">Go!</button>
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div class="clearfix"></div>

            <!-- start form -->
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Add Phone Number</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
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
                    <br />
                    <form id="demo-form2"  method="post" action=""  enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">

                      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                      <input type="hidden" name="add_book_num_id" value="<?php if( isset($edit['ADD_BOOK_NUM_ID']) && $edit['ADD_BOOK_NUM_ID']){echo $this->webspice->encrypt_decrypt($edit['ADD_BOOK_NUM_ID'], 'encrypt');} ?>" />

                      <div class="form-group">
                      <label class="control-label col-md-3 col-sm-3 col-xs-12">Address Book Name</label>
                      <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="add_book_id" class=" form-control" tabindex="-1">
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

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" name="name" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('name', $edit['NAME']); ?>">
                          <span class="fred"><?php echo form_error('name'); ?></span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Number<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" name="number" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('number', $edit['NUMBER']); ?>">
                          <span class="fred"><?php echo form_error('number'); ?></span>
                        </div>
                      </div>

                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="<?php echo $url_prefix; ?>manage_address_book" class="btn btn-primary">Cancel</a>
                          <input type="submit" name="submit" value="Submit" class="btn btn-success" />
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
            </div>
            <!-- end form -->

          </div>
        </div>
        <!-- /page content -->

<?php include(APPPATH."views/admin_new/footer_form.php"); ?>