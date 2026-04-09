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
                                          <b>View Rate Module Settings</b>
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
                              <div class="muted pull-left">View Rate Module Settings</div>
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

                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th>Service Name</th>
                                                <th>Image</th>
                                                <th>Service Code</th>
                                                <th>Prefix</th>
                                                <th>Comission (%)</th>
                                                <th>Charge (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach($get_record as $list) : ?>
                                          <tr class="odd gradeX">
                                            <td><?php echo $list->SERVICE_NAME; ?></td>
                                            <td>
                                              <?php if( file_exists($this->webspice->get_path('service_full').$list->LOGO) ): ?>
                                                  <img src="<?php echo $this->webspice->get_path('service').$list->LOGO; ?>"  alt="" class="img-responsive" width="70px;"/>
                                              <?php endif;  ?>
                                            </td>
                                            <td><?php echo $list->SERVICE_CODE; ?></td>
                                            <td><?php echo $list->PREFIX; ?></td>
                                            <td>
                                              <input type="text" class="span12 m-wrap" name="comission[<?php echo $list->SERVICE_ID; ?>]" value="<?php echo $list->COMISSION; ?>">
                                            </td>
                                            <td>
                                              <input type="text" class="span12 m-wrap" name="charge[<?php echo $list->SERVICE_ID; ?>]" value="<?php echo $list->CHARGE; ?>">
                                            </td>
                                          </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Update Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>manage_reseller">Cancel</a>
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