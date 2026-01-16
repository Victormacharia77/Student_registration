<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student registration </title>
   
</head>
<body>
   
    <div class="registration_form">

    <form action="save_student.php" method="post">
   

    <label for = "firstname">First Name</label>
    <input type="text" name="firstname" required>
<br>
    <label for ="lastname">Last Name</label>
    <input type="text" name="lastname" required>
<br>

    <label for ="email">Email</label>
    <input type="email" name="email" required>
<br>
    <label for ="gender">Gender</label>
<br>

<label>Male</label>
<input type="radio" name="gender" value="Male" required>

<label>Female</label>
<input type="radio" name="gender" value="Female" required>



   <br>
    <button type='submit' name='create'>Register student</button>

    </form>

    </div>
   
</body>
</html>