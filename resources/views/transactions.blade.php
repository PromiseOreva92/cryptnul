@include('templates.header')



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">All Users</h1>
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
                                          <th scope="col">Firstname</th>
                                          <th scope="col">Lastname</th>
                                          <th scope="col">Amount</th>
                                          <th scope="col">Type</th>
                                          <th scope="col">Status</th>
                                          <th scope="col">Sending Wallet</th>
                                          <th scope="col">Sending Address</th>
                                          <th scope="col">Receiving Wallet</th>
                                          <th scope="col">Receiving Address</th>
                                          <th>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                      @foreach ($transactions as $transaction)

                                       <div class="modal fade" id="modal-{{$transaction->id}}">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h4 class="modal-title">Edit Transaction Details</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                              <div class="modal-body">
                                                  <form role="form" method="post" enctype="multipart/form-data" action="update_transaction">
                                                      {{ csrf_field() }}  
                                                      <div class="row">
                                                          
                                                            <input type="hidden" name="id" value="{{$transaction->id}}">
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Amount</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Amount" name="amount" value="{{$transaction->amount}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Balance</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Balance" name="balance" value="{{$transaction->balance}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Type</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Type" name="type" value="{{$transaction->type}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Source Address</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Source Address" name="source_address" value="{{$transaction->source_address}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Source Wallet</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Source Wallet" name="source_wallet" value="{{$transaction->source_wallet}}">
                                                              </div>
                                                          </div>

                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Destination Address</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Destination Address" name="destination_address" value="{{$transaction->destination_address}}">
                                                              </div>
                                                          </div>
                                                          
                                                          <div class="col-md-6">
                                                              <div class="form-group">
                                                                  <label>Destination Wallet</label>
                                                                  <input type="text" class="form-control" placeholder="Enter Destination Wallet" name="destination_wallet" value="{{$transaction->destination_wallet}}">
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



                                          <tr>
                                              <td>{{$transaction->user->firstname}}</td>
                                              <td>{{$transaction->user->lastname}}</td>
                                              <td>{{$transaction->amount}}</td>
                                              <td>{{$transaction->type}}</td>
                                              <td>
                                                @if($transaction->status == 1)
                                                        <b class="badge bg-success">Approved</b>
                                                @else
                                                        <b class="badge bg-danger">Pending</b>  
                                                @endif
                                            </td>
                                              <td>{{$transaction->source_wallet}}</td>
                                              <td>{{$transaction->source_address}}</td>
                                              <td>{{$transaction->destination_wallet}}</td>
                                              <td>{{$transaction->destination_address}}</td>
                                              <td>
                                                  <a href="delete_transaction/{{$transaction->id}}" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                                  <a href="approve_transaction/{{$transaction->id}}" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-check"></i>
                                                  </a>
                                                  
                                                  <a href="" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modal-{{$transaction->id}}">
                                                    <i class="fas fa-edit"></i>
                                                  </a>

                                                  <a href="deny_transaction/{{$transaction->id}}" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-times"></i>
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


@include('templates.footer')