@include('templates.header')



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">All Cards</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">

          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


<section class="content">
    <div class="container-fluid">
    <div class="row">
                  @if(session()->has('message_update'))                                
                      <div class="alert alert-success alert-dismissible col-12">
                          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                          <strong>{{ session()->get('message_update') }}</strong>
                      </div>
                  @endif            
                  <div class="col-12">
                      <div class="card">
                          <div class="card-header">
                              <h3 class="card-title"><strong></strong></h3>

                              <form class="card-tools" action="" method="get">
                                  <div class="input-group input-group-sm" style="width: 150px;">
                                      <input type="text" name="query" class="form-control float-right" placeholder="Search">

                                      <div class="input-group-append">
                                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                                      </div>
                                  </div>
                              </form>
                          </div>
                          <!-- /.card-header -->
                          <div class="card-body table-responsive">
                              <table class="table table-hover table-striped table-sm">
                                  <thead>
                                      <tr>
                                          <th scope="col">User</th>
                                          <th scope="col">Card Holders Name</th>
                                          <th scope="col">Card Number</th>
                                          <th scope="col">CVV</th>
                                          <th scope="col">Expires</th>
                                          
                                      </tr>
                                  </thead>
                                  <tbody>

                                      @foreach ($cards as $card)





                                          <tr>
                                              <td>{{$card->user->firstname}} {{$card->user->lastname}}</td>
                                              <td>{{$card->card_name}}</td>
                                              <td>{{$card->card_number}}</td>
                                              <td>{{$card->cvv}}</td>
                                              <td>{{$card->expires}}</td>
                                              
                                          </tr>
                                      @endforeach

                                  </tbody>
                                
                              </table>
                              


                          </div>
                          <!-- /.card-body -->

                              <div class="card-footer clearfix">
                                  
                                  
                              </div>

                          </div>
                      </div>
                  </div>
                </div>
    </div>
</section>


@include('templates.footer')