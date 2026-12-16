<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $page_title?></title>
    <link rel="stylesheet" href="../assets/style/PublicStyle.css">
</head>
<body>
    <header>
        <?php if($current_page!="index"){?>
        <nav class="navigation"> 
            <a href="../public/index.php">Home</a>
            <a href="#">Courses</a>
            <a href="#">Contact</a>
            <a href="#">About</a>
        </nav>
        <?php }?>

        <?php if($current_page=="index"){?>
        <div class="logo">
            EduPlatform
        </div>

        <nav >
            <a href="../public/index.php">Home</a>
            <a href="#">Courses</a>
            <a href="#">Contact</a>
            <a href="#">About</a>
        </nav>

        <div class="auth">   
            <a href="../public/LoginPage.php" class="login-btn">🔓 Login</a>
            <a href="../public/RegPage.php" class="signup-btn">🆕 Sign Up</a>
        </div>
        <?php }?>
    </header>
    