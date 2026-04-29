@include('templates.header')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->

        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <div class="row">
            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                <div class="inner">
                  <h3>{{count($users)}}</h3>

                  <p>Users</p>
                </div>
                <div class="icon">
                  <i class="fa fa-users"></i>
                </div>
                <a href="my-users" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>


            <div class="col-lg-3 col-6">
              <div class="small-box bg-success">
                <div class="inner">
                  <h3>{{count($transactions)}}</h3>

                  <p>Transactions</p>
                </div>
                <div class="icon">
                  <i class="fa fa-hand-holding-usd"></i>
                </div>
                <a href="" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>


            
          
          
        </div>
        <!-- /.row -->

      </div><!-- /.container-fluid -->
    </section>

        <!-- Main content -->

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
                                          <th scope="col">Firstname</th>
                                          <th scope="col">Lastname</th>
                                          <th scope="col">Email</th>
                                          <th scope="col">Phone</th>
                                          <th scope="col">BTC</th>
                                          <th scope="col">ETH</th>
                                          <th scope="col">USD</th>
                                          <th>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                      @foreach ($users as $user)

                                      <div class="modal fade" id="modal-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Edit User Details</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="update_user/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>First Name</label>
                                                                  <input type="text" class="form-control" placeholder="Enter first name" name="firstname" value="{{$user->firstname}}">
                                                              </div>
                                                          </div>

                                                          
                                                          

                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Last Name</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Lastname" name="lastname" value="{{$user->firstname}}">
                                                              </div>
                                                          </div>

                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Email</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Email" name="email" value="{{$user->email}}">
                                                              </div>
                                                          </div>
                                                          

                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Phone</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Phone" name="phone" value="{{$user->phone}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>BTC Address</label>
                                                                  <input type="text" class="form-control" placeholder="Enter BTC Address" name="bitcoin_address" value="{{$user->bitcoin_address}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>ETH Address</label>
                                                                  <input type="text" class="form-control" placeholder="Enter ETH Address" name="ethereum_address" value="{{$user->ethereum_address}}">
                                                              </div>
                                                          </div>
                                                          
                                                          
                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>USDT Address</label>
                                                                  <input type="text" class="form-control" placeholder="Enter USDT Address" name="usdt_address" value="{{$user->usdt_address}}">
                                                              </div>
                                                          </div>
                                                          
                          
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Save Changes</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>


                                      <div class="modal fade" id="modal-fb-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Fund Bitcoin Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="fund_bitcoin/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Pay</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>

                                      <div class="modal fade" id="modal-fe-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Fund Ethereum Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="fund_ethereum/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Pay</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>

                                      <div class="modal fade" id="modal-fu-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Fund USDT Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="fund_usdt/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Pay</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>

                                      <div class="modal fade" id="modal-db-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Deduct Bitcoin Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="deduct_bitcoin/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Debit</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>

                                      <div class="modal fade" id="modal-de-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Deduct Ethereum Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="deduct_ethereum/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Debit</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>

                                      <div class="modal fade" id="modal-du-{{$user->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Deduct USDT Account</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="deduct_usdt/{{$user->id}}">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          

                                                          <div class="col-md-12">
                                                              <div class="form-group">
                                                                  <label>Amount to Pay</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" >
                                                              </div>
                                                          </div>
                          
                                                          <div class="col-9">
                                                              <div class="form-group">
                                                                  <button type="submit" name="create" class="btn btn-primary">Debit</button>
                                                              </div>
                                                          </div>

                                                          <div class="col-3 justify-content-end">
                                                              <div class="form-group">
                                                                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                              </div>
                                                          </div>
                          
                                                          
                          
                          
                                                      </div>
                                                  </form>
                                              </div>
                                          
                                            </div>
                                            <!-- /.modal-content -->
                                          </div>
                                          <!-- /.modal-dialog -->
                                      </div>



                                          <tr>
                                              <td>{{$user->firstname}}</td>
                                              <td>{{$user->lastname}}</td>
                                              <td>{{$user->email}}</td>
                                              <td>{{$user->phone}}</td>
                                              <td>{{$user->bitcoin_bal}}</td>
                                              <td>{{$user->ethereum_bal}}</td>
                                              <td>{{$user->usdt_bal}}</td>
                                              <td>
                                                  <a href="delete_user/{{$user->id}}" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                                  <a href="" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modal-{{$user->id}}">
                                                    <i class="fas fa-edit"></i>
                                                  </a>

                                                  <a href="" class="btn btn-outline-success btn-sm" data-toggle="modal" data-target="#modal-fb-{{$user->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-bitcoin" viewBox="0 0 16 16">
          
                                                      <path d="M5.5 13v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.5v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.084c1.992 0 3.416-1.033 3.416-2.82 0-1.502-1.007-2.323-2.186-2.44v-.088c.97-.242 1.683-.974 1.683-2.19C11.997 3.93 10.847 3 9.092 3H9V1.75a.25.25 0 0 0-.25-.25h-1a.25.25 0 0 0-.25.25V3h-.573V1.75a.25.25 0 0 0-.25-.25H5.75a.25.25 0 0 0-.25.25V3l-1.998.011a.25.25 0 0 0-.25.25v.989c0 .137.11.25.248.25l.755-.005a.75.75 0 0 1 .745.75v5.505a.75.75 0 0 1-.75.75l-.748.011a.25.25 0 0 0-.25.25v1c0 .138.112.25.25.25L5.5 13zm1.427-8.513h1.719c.906 0 1.438.498 1.438 1.312 0 .871-.575 1.362-1.877 1.362h-1.28V4.487zm0 4.051h1.84c1.137 0 1.756.58 1.756 1.524 0 .953-.626 1.45-2.158 1.45H6.927V8.539z"/>

                                                    </svg>
                                                  </a>


                                                  <a href="" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#modal-db-{{$user->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-bitcoin" viewBox="0 0 16 16">
          
                                                      <path d="M5.5 13v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.5v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.084c1.992 0 3.416-1.033 3.416-2.82 0-1.502-1.007-2.323-2.186-2.44v-.088c.97-.242 1.683-.974 1.683-2.19C11.997 3.93 10.847 3 9.092 3H9V1.75a.25.25 0 0 0-.25-.25h-1a.25.25 0 0 0-.25.25V3h-.573V1.75a.25.25 0 0 0-.25-.25H5.75a.25.25 0 0 0-.25.25V3l-1.998.011a.25.25 0 0 0-.25.25v.989c0 .137.11.25.248.25l.755-.005a.75.75 0 0 1 .745.75v5.505a.75.75 0 0 1-.75.75l-.748.011a.25.25 0 0 0-.25.25v1c0 .138.112.25.25.25L5.5 13zm1.427-8.513h1.719c.906 0 1.438.498 1.438 1.312 0 .871-.575 1.362-1.877 1.362h-1.28V4.487zm0 4.051h1.84c1.137 0 1.756.58 1.756 1.524 0 .953-.626 1.45-2.158 1.45H6.927V8.539z"/>

                                                    </svg>
                                                  </a>

                                                  <a href="" class="btn btn-outline-success btn-sm"data-toggle="modal" data-target="#modal-fu-{{$user->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-coin" viewBox="0 0 16 16">
                                                      <path d="M5.5 9.511c.076.954.83 1.697 2.182 1.785V12h.6v-.709c1.4-.098 2.218-.846 2.218-1.932 0-.987-.626-1.496-1.745-1.76l-.473-.112V5.57c.6.068.982.396 1.074.85h1.052c-.076-.919-.864-1.638-2.126-1.716V4h-.6v.719c-1.195.117-2.01.836-2.01 1.853 0 .9.606 1.472 1.613 1.707l.397.098v2.034c-.615-.093-1.022-.43-1.114-.9H5.5zm2.177-2.166c-.59-.137-.91-.416-.91-.836 0-.47.345-.822.915-.925v1.76h-.005zm.692 1.193c.717.166 1.048.435 1.048.91 0 .542-.412.914-1.135.982V8.518l.087.02z"/>
                                                      <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                      <path d="M8 13.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0 .5A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/>
                                                    </svg>
                                                  </a>

                                                  <a href="" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#modal-du-{{$user->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-coin" viewBox="0 0 16 16">
                                                      <path d="M5.5 9.511c.076.954.83 1.697 2.182 1.785V12h.6v-.709c1.4-.098 2.218-.846 2.218-1.932 0-.987-.626-1.496-1.745-1.76l-.473-.112V5.57c.6.068.982.396 1.074.85h1.052c-.076-.919-.864-1.638-2.126-1.716V4h-.6v.719c-1.195.117-2.01.836-2.01 1.853 0 .9.606 1.472 1.613 1.707l.397.098v2.034c-.615-.093-1.022-.43-1.114-.9H5.5zm2.177-2.166c-.59-.137-.91-.416-.91-.836 0-.47.345-.822.915-.925v1.76h-.005zm.692 1.193c.717.166 1.048.435 1.048.91 0 .542-.412.914-1.135.982V8.518l.087.02z"/>
                                                      <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                      <path d="M8 13.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0 .5A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/>
                                                    </svg>
                                                  </a>
                                                  
                                                  <a href="" class="btn btn-outline-success btn-sm" data-toggle="modal" data-target="#modal-fe-{{$user->id}}">
                                                  
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cash" viewBox="0 0 16 16">
                                                          <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                                                          <path d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V4zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2H3z"/>
                                                    </svg>
                                                  </a>

                                                  <a href="" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#modal-de-{{$user->id}}">
                                                  
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cash" viewBox="0 0 16 16">
                                                          <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                                                          <path d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V4zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2H3z"/>
                                                    </svg>
                                                  </a>

                                              </td>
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
        <!-- /.content -->


    @include('templates.footer')

    <script>

    



    </script>
