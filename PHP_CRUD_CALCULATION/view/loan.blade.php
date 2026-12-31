<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/store/loan" method="POST">
        @csrf
        customer name :
        <input type="text" name="cname" ><br><br>
        Loan amounmt :
        <input type="text" name="loanamt" ><br><br>
        interest rate :
        <input type="text" name="interestrate" ><br><br>
        tenure in month:
        <input type="text" name="tenure" ><br><br>
        processing fee :
        <input type="text" name="processingfee" ><br><br>
        loan start date :
        <input type="date" name="loanstartdate" ><br><br>
        <button type="Submit">Add Loan</button>
    </form>
</body>
</html>