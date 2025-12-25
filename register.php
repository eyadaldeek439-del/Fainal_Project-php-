<?php
session_start();
include "db.php";

$error = ""; 

if (isset($_POST['register'])) {
    $first_name    = mysqli_real_escape_string($conn, $_POST['first_name']);
    $father_name   = mysqli_real_escape_string($conn, $_POST['father_name']);
    $last_name     = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $password      = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $birthdate     = $_POST['birthdate'];
    $university_id = mysqli_real_escape_string($conn, $_POST['university_id']);

    // Age Validation Logic
    $bday = new DateTime($birthdate);
    $today = new DateTime();
    $age = $today->diff($bday)->y;

    if ($age < 18) {
        $error = "Registration failed. You must be at least 18 years old.";
    } elseif ($age > 50) {
        $error = "Registration failed. Maximum age allowed is 50 years.";
    } else {
        $image = "";
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . "." . $ext;
            if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
        }

        $sql = "INSERT INTO students 
                (first_name, father_name, last_name, email, password, birthdate, university_id, image) 
                VALUES 
                ('$first_name','$father_name','$last_name','$email','$password','$birthdate','$university_id','$image')";

        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "Database error. Please try again later.";
        }
    }
}

// Date constraints for HTML input
$minDate = date('Y-m-d', strtotime('-50 years'));
$maxDate = date('Y-m-d', strtotime('-18 years'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Create Account — Student Forum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .main-container { background: white; border-radius: 30px; box-shadow: 0 25px 50px rgba(0,0,0,0.1); overflow: hidden; width: 100%; max-width: 900px; padding: 40px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; background: #f8fafc; }
        .btn-register { background: linear-gradient(90deg, #0B5D3B, #16A34A); border: none; border-radius: 12px; padding: 15px; color: white; font-weight: 700; width: 100%; transition: 0.3s; }
        .btn-register:hover { opacity: 0.9; transform: translateY(-2px); }
        .alert { border-radius: 12px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Join Student Forum</h2>
        <p class="text-muted">Create your account to connect with peers</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="first_name" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Father Name</label>
                <input type="text" class="form-control" name="father_name" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last_name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">University ID</label>
                <input type="text" class="form-control" name="university_id" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Birthdate (18-50 years old)</label>
                <input type="date" class="form-control" name="birthdate" min="<?php echo $minDate; ?>" max="<?php echo $maxDate; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Profile Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
            </div>
        </div>
        <button type="submit" name="register" class="btn btn-register mt-4">Create Account</button>
        <div class="text-center mt-3">
            <p>Already have an account? <a href="login.php" style="color: #0B5D3B; font-weight: bold; text-decoration: none;">Login here</a></p>
        </div>
    </form>
</div>
</body>
</html>