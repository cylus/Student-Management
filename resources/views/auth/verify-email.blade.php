<!DOCTYPE html>
<html lang="en">
<head>
    <title>Verify you Email</title>
</head>
<body>
    <h3>Eamil Verification</h3>
    <p>This is Email Sent from Student Management System,
         To make sure that You Verify Your Account</p>
         @if(session('success'))
         <div>
            {{session('success')}}
         </div>
         @endif
         @if(session('status') == 'verification-link-sent')
         <div>
            <p> verification Link sent </p>
         </div>
         @endif

         <form action="{{route(verification.send)}}" method="post">
            $csrf 
            <button type="submit">Resend Email</button>
         </form>
         <p>Already Verified
            <a href="{{route('login')}}"></a>
         </p>

</body>
</html>