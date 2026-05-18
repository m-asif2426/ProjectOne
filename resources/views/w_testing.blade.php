<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Welcome</h1>



  <table border='1'>
        <tr>
            <td>Name</td>
            <td>Email</td>
            <td>Password</td>
        </tr>
        @foreach ($users as $user)
         <tr>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->password}}</td>
         </tr>
         @endforeach
  </table>



    <!-- <form action='adduser' method='post'>
        @csrf 
        <div>
            <h3> Add Skill </h3>
        <input type='checkbox' name='skills[]' value='C++' id='C++'>
        <label for='C++'>C++</label>
        <input type='checkbox' name='skills[]' value='java' id='Java'>
        <label for='Java'>Java</label>
        <input type='checkbox' name='skills[]' value='Python' id='Python'>
        <label for='Python'>Python</label>
        </div>
        <div>
            <h3> Add Gender </h3>
        <input type='radio' name='gender' value='male' id='male'>
        <label for='male'>Male</label>
        <input type='radio' name='gender' value='female' id='female'>
        <label for='female'>Female</label>
        </div>
        <div>
            <h3> Select City </h3>
            <select name='City'>
                <option value='Lahore'>Lahore</option>
                <option value='Multan'>Multan</option>
                <option value='Karachi'>Karachi</option>
            </select>
        </div>
        <button> Add Form </button>
    </form> -->

<!-- @if($errors->any())
 @foreach($errors->all() as $error)
   <div>
     {{$error}}
     <div>
@endforeach
@endif -->
     

     <!-- <form action="adduser" method="post">
        @csrf
         <div>
            <input type="text" name="Username" placeholder="Username">
            <span>@error('Username'){{ $message }}@enderror</span>
         </div>
         <div>
            <input type="text" name="City" placeholder="City">
            <span>@error('City'){{ $message }}@enderror</span>
         </div>
         <div>
            <input type="text" name="email" placeholder="email">
            <span>@error('email'){{ $message }}@enderror</span>
         </div>
         <div>
            <h3> Add Skill </h3>
        <input type='checkbox' name='skills' value='C++' id='C++'>
        <label for='C++'>C++</label>
        <input type='checkbox' name='skills' value='java' id='Java'>
        <label for='Java'>Java</label>
        <input type='checkbox' name='skills' value='Python' id='Python'>
        <label for='Python'>Python</label>
        <span>@error('skills'){{ $message }}@enderror</span>
        </div>
        <div>
         <div>
            <button> Add Info </button>
         </div>
     </form> -->



    <!-- <x-massagebanner/>
        <style>
            .true{
                background: green;
            }
            </style> -->
   
</body>
</html>