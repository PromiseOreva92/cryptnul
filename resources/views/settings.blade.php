@include('templates.header')
  
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">My Settings</h1>
          </div><!-- /.col -->
          <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->

        <div class="row">
          @if(session()->has('message'))                                
              <div class="alert alert-warning alert-dismissible col">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <strong>{{ session()->get('message') }}</strong>
              </div>
          @endif 
        </div>
        <div class="row">
          <div class="col-12">
              <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Change Your Password</h3>
                  </div>
                  
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form role="form" method="post" action="{{route('update_password')}}">
                    
                    {{ csrf_field() }} 
                    <div class="card-body">
                      <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" class="form-control" name="newpassword" id="oldpassword" placeholder="New Password" required>
                      </div>

                      <div class="form-group">
                        <label for="password">Confirm Password</label>
                        <input type="password" class="form-control" name="repassword" id="newpassord" placeholder="Confirm Password" required>
                      </div>
                    </div>
                    <!-- /.card-body -->
    
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                  </form>
                </div>                
          </div>
        </div>
        <!-- /.row -->
        <!-- Main row -->

        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

  @include('templates.footer')