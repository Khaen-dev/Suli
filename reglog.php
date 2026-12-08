<?php
    require "required/config.php";
    require "required/functions.php";

    if(isset($_POST['login-btn'])){

        $user = findUser($_POST['email']);
        if($user != 0){

            if(password_verify($_POST['password'], $user['password'])){
                setcookie("id", $user['id'], time()+3600, "/");
                header("Location: index.php");
            }
            else{
                alert("Helytelen jelszó!");
            }
        }
        else{
            alert("Helytelen email!");
        }
    }

    if(isset($_POST['reg-btn'])){
        if($_POST['email'] != 0){
            $user = findUser($_POST['email']);
            if($user == 0){

                if($_POST['pass1'] == $_POST['pass2']){

                    $hash = password_hash($_POST['pass1'], PASSWORD_DEFAULT);
                    $conn->query("INSERT INTO users (email, last_name, first_name, password) VALUES ('$_POST[email]', '$_POST[last_name]', '$_POST[first_name]', '$hash', 0)");
                    
                    header("Location: reglog.php");
                }
                else{
                    alert("Nem egyeznek a jelszavak!");
                }
            }
            else{
                alert("Van már ilyen felhasználó!");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/animations.css">
    <title>Bejelentkezés</title>
</head>
<body>
    <header> <?php require "required/nav.php"; ?></header>

    <form method="post" class="login-form" id="loginForm">
        <label class="header">Bejelentkezés</label>
        <label for="email" class="title">Email</label>
        <input type="email" name="email" id="email" placeholder="valami@vmi.com">
        <label for="password" class="title">Jelszó</label>
        <input type="password" name="password" id="password" placeholder="*****">
        <input type="submit" name="login-btn" value="Bejelentkezés">
        <span>Nincs még fiókod? <a href="#" onclick="showForm('regForm')">Regisztrálj!</a></span>
    </form>

    <form method="post" class="login-form" id="regForm" style="display: none;">
        <label class="header">Regisztráció</label>
        <label class="title">Email</label>
        <input type="email" name="email" placeholder="valami@vmi.com">
        <label class="title">Vezetéknév</label>
        <input type="text" name="last_name" placeholder="Fazekas">
        <label class="title">Keresztnév</label>
        <input type="text" name="first_name" placeholder="Jenő">

        <label class="title">Jelszó</label>
        <input type="password" name="pass1" placeholder="*****">
        <label for="length"></label>
        <label for="upper"></label>
        <label for="number"></label>

        <label class="title">Jelszó megerősítése</label>
        <input type="password" name="pass2" placeholder="*****">
        <input type="submit" name="reg-btn" value="Regisztráció">
        <span>Van már fiókod? <a href="#" onclick="showForm('loginForm')">Jelentkezz be!</a></span>
    </form>
</body>
</html>

<script>
    function showForm(form){
        if(form == "regForm"){
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("regForm").style.display = "block";
        }
        else if(form == "loginForm"){
            document.getElementById("loginForm").style.display = "block";
            document.getElementById("regForm").style.display = "none";
        }
    }
</script>