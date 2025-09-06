<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Student</title>
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
            width: 350px;
        }

        .form-container h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus {
            border-color: #6105a7cb;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #5a0799cb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #02414bff;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007BFF;
            text-decoration: none;
            font-size: 14px;
        }

        .link:hover {
            text-decoration: underline
        }
    </style>
</head>

<body>
    <div class="form-container">

        <h1>CSC 282 Registration</h1>

        <form method="post" action="process.php">
            <div class="form-group">
                <label for="full_name">Name</label>
                <input type="text" name="full_name" placeholder="full name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email"  required>
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" name="department" required>
            </div>
            <div class="form-group">
                <label for="matric_number">Matric Number</label>
                <input type="text" name="matric_number"  required>
            </div>
            <button>Register</button>
        </form>
    </div>
</body>

</html>