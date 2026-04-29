<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        table {
          border-collapse: collapse;
          border-spacing: 0;
          width: 100%;
          border: 1px solid #ddd;
        }
        
        th, td {
          text-align: left;
          padding: 16px;
        }
        
        td:nth-child(odd) {
          background-color: #666666;
        }
</style>
    </head>
<body>
    <p>DEAR {{$firstname}},</p>
    <p>YOUR ACCOUNT HAS BEEN DEBITED</p>
    <h3><strong>${{$TransactionAmount}}</strong></h3>

    <table class="table table-striped mt-5">
        <tr>
            <th>Wallet Type</th>
            <td>{{$Wallet}}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>{{$Address}}</td>
        </tr>
        
        <tr>
            <th>Transaction Type</th>
            <td>{{TransactionType}}</td>
        </tr>

        <tr>
            <th>Amount</th>
            <td>${{$TransactionAmount}}</td>
        </tr>
        
        <tr>
            <th>Balance</th>
            <td>${{$TransactionBalance}}</td>
        </tr>
        
        <tr>
            <th>Date</th>
            <td>{{$TransactionDate}}</td>
        </tr>
        
    </table>
</body>
</html>