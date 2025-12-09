<?php
session_start();
include 'translate.php';

// CSRF token generation
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Language handling
$language = 'en';
$valid_languages = ['en', 'om', 'am'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $valid_languages)) {
    $language = $_GET['lang'];
    $_SESSION['language'] = $language;
} elseif (isset($_SESSION['language'])) {
    $language = $_SESSION['language'];
}

// Default translations
$defaultTranslations = [
    'title' => 'Registration Form',
    'form_description' => 'Please fill in all required fields',
    'full_name' => 'Full Name',
    'phone' => 'Phone',
    'password' => 'Password',
    'gender' => 'Gender',
    'male' => 'Male',
    'female' => 'Female',
    'other' => 'Other',
    'age' => 'Age',
    'role' => 'Role',
    'family_members' => 'Family Members',
    'birth_date' => 'Birth Date',
    'current_address' => 'Current Address',
    'register' => 'Register',
    'change_language' => 'Change language'
];

// Merge translations
$translations = isset($translations) ? $translations : [];
foreach ($valid_languages as $lang) {
    $translations[$lang] = array_merge($defaultTranslations, $translations[$lang] ?? []);
}

// Message handling
$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = htmlspecialchars($_SESSION['message']['text']);
    $message_type = htmlspecialchars($_SESSION['message']['type']);
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($language); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($translations[$language]['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            background-image: url('r1.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .registration-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 2rem;
        }

        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.9);
        }

        .btn-register {
            background: linear-gradient(to right, #dc3545, #e35d6a);
            border: none;
            transition: all 0.3s;
        }

        .btn-register:hover {
            background: linear-gradient(to right, #28a745, #5cb85c);
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error { color: red; background-color: #f8d7da; }
        .success { color: green; background-color: #d4edda; }

        .password-toggle { position: relative; }
        .password-toggle .bi { 
            position: absolute; 
            right: 10px; 
            top: 50%; 
            transform: translateY(-50%); 
            cursor: pointer; 
        }
    </style>
    <script>
        function validateForm() {
            const fields = [
                { id: 'full_name', name: 'Full Name' },
                { id: 'phone', name: 'Phone' },
                { id: 'password', name: 'Password' },
                { id: 'gender', name: 'Gender' },
                { id: 'age', name: 'Age' },
                { id: 'role', name: 'Role' },
                { id: 'family_members', name: 'Family Members' },
                { id: 'birth_date', name: 'Birth Date' },
                { id: 'current_address', name: 'Current Address' },
                { id: 'file_upload', name: 'Photo' }
            ];

            for (let field of fields) {
                const value = document.getElementById(field.id).value.trim();
                if (!value) {
                    alert(`${field.name} is required.`);
                    return false;
                }
            }

            const age = parseInt(document.getElementById('age').value, 10);
            const familyMembers = parseInt(document.getElementById('family_members').value, 10);
            const fullName = document.getElementById('full_name').value.trim();
            const currentAddress = document.getElementById('current_address').value.trim();

            if (fullName.split(/\s+/).length < 3) {
                alert("Full name must contain at least three words.");
                return false;
            }

            if (age <= 0 || age > 120) {
                alert("Age must be between 1 and 120.");
                return false;
            }

            if (familyMembers < 1) {
                alert("Family members must be at least 1.");
                return false;
            }

            if (!/Hermeta/i.test(currentAddress)) {
                alert("Current address must contain 'Hermeta'.");
                return false;
            }

            return true;
        }
    </script>
2345678901234567890
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="registration-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($translations[$language]['title']); ?></h2>
                        <p class="text-muted"><?php echo htmlspecialchars($translations[$language]['form_description']); ?></p>
                    </div>

                    <?php if ($message): ?>
                        <div class="message <?php echo htmlspecialchars($message_type); ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form action="registerbackend.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label"><?php echo htmlspecialchars($translations[$language]['full_name']); ?><span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label"><?php echo htmlspecialchars($translations[$language]['phone']); ?><span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label"><?php echo htmlspecialchars($translations[$language]['password']); ?><span class="text-danger">*</span></label>
                                <div class="password-toggle">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <i class="bi bi-eye" id="togglePassword"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label"><?php echo htmlspecialchars($translations[$language]['gender']); ?><span class="text-danger">*</span></label>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="" disabled selected><?php echo htmlspecialchars($translations[$language]['gender']); ?></option>
                                    <option value="1"><?php echo htmlspecialchars($translations[$language]['male']); ?></option>
                                    <option value="2"><?php echo htmlspecialchars($translations[$language]['female']); ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="age" class="form-label"><?php echo htmlspecialchars($translations[$language]['age']); ?><span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="age" name="age" min="1" max="120" required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label"><?php echo htmlspecialchars($translations[$language]['role']); ?><span class="text-danger">*</span></label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="" disabled selected><?php echo htmlspecialchars($translations[$language]['role']); ?></option>
                                    <option value="1">Employee</option>
                                    <option value="2">Student</option>
                                    <option value="3">Jobless</option>
                                    <option value="4">Trader</option>
                                    <option value="5">Private</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="family_members" class="form-label"><?php echo htmlspecialchars($translations[$language]['family_members']); ?><span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="family_members" name="family_members" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="birth_date" class="form-label"><?php echo htmlspecialchars($translations[$language]['birth_date']); ?><span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date" required>
                            </div>
                            <div class="col-12">
                                <label for="current_address" class="form-label"><?php echo htmlspecialchars($translations[$language]['current_address']); ?><span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="current_address" name="current_address" required>
                            </div>
                            <div class="col-12">
                                <label for="file_upload" class="form-label"><?php echo htmlspecialchars($translations[$language]['file_upload']); ?><span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="file_upload" name="file_upload" accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-register btn-lg w-100 py-3 fw-bold"><?php echo htmlspecialchars($translations[$language]['register']); ?></button>
                            </div>
                        </div>
                    </form>

                    <div class="text-center mt-4 language-switcher">
                        <small class="text-muted"><?php echo htmlspecialchars($translations[$language]['change_language']); ?>:</small>
                        <a href="?lang=en">English</a> |
                        <a href="?lang=om">Oromo</a> |
                        <a href="?lang=am">Amharic</a>
                    </div>
                    <div class="text-center mt-2">
                        <a href="manage_residents.php" class="text-muted">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this;
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    </script>
</body>
</html>