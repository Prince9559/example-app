<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<h1> Post Start </h1>

<form method="post"action="/end">

@csrf

    <label>Name:
    <input type="text" name="name" required>
    </label><br><br>

    <label>Subject:
    <input type="text" name="subject" required>
    </label><br><br>

    <label>Price:
    <input type="number" name="price" required>
    </label><br><br>

    <input type="submit" value="Submit">
 

</form>

</body>
</html>