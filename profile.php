<?php
    require "required/config.php";
    require "required/functions.php";

    if(!isset($_COOKIE['id'])){
        header("Location: login.php");
    }

    // változtatások mentése
    if(isset($_POST['save-changes'])){
        $inquiry = "SELECT * FROM users WHERE id=$_COOKIE[id]";
        $found = $conn->query($inquiry);
        $user = $found->fetch_assoc();

        if(isset($_POST['new_ln'])){
            $conn->query("UPDATE users SET last_name = '$_POST[new_ln]' WHERE id=$_COOKIE[id]");
        }
        if(isset($_POST['new_fn'])){
            $conn->query("UPDATE users SET first_name = '$_POST[new_fn]' WHERE id=$_COOKIE[id]");
        }
        if(isset($_POST['new_pw'])){

            if(password_verify($_POST['old_pw'], $user['password'])){
                $hash = password_hash($_POST['new_pw'], PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET first_name = '$hash' WHERE id=$_COOKIE[id]");
            }
        }
        if(isset($_POST['new_email'])){
            $conn->query("UPDATE users SET email = '$_POST[new_email]' WHERE id=$_COOKIE[id]");
        }
    }

    // fiók törlése
    if(isset($_POST['delete-acc'])){
        $inquiry = "SELECT id, email FROM users WHERE id=$_COOKIE[id]";
        $found = $conn->query($inquiry);
        $user = $found->fetch_assoc();


        $kinek = $user['email'];
        $targy = "Fiók törlése";
        $uzenet = '
        <p style="width: 500px; background-color: #81d640; text-align: center; padding: 10px; font-family: Arial, Helvetica, sans-serif;">Favo - Digitális Hűségprogram</p>
        <p style="text-align: left; width: 500px;">
            A fiókodból kaptunk egy fiók-törlési kérést, ha nem te voltál akkor semmi dolgod nincsen ezzel az email-el, ha pedig te voltál akkor a fiókod törlését <a href="localhost/Kert%C3%A9sz%20Dominik/Suli/delprofile.php?userid='.$user['id'].'">ezen</a> a linken keresztül tudod véglegesíteni
        </p>';

        $fejlec = "From: A Favo csapata\r\n";
        $fejlec .= "MIME-Version: 1.0\r\n";
        $fejlec .= "Content-type: text/html; charset=UTF-8\r\n";

        if(mail($kinek, $targy, $uzenet, $fejlec)){
            echo "<script>alert('A fiók törléssel kapcsolatos megerősítő email-t elküldtük')</script>";
        }
        else{
            echo "basszameg";
        }
    }
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/animations.css">
    <title>Profilom</title>

    <!-- REFRESHER -->
    <!-- <meta http-equiv="refresh" content="2"> -->
</head>
<body>
    <header> <?php require "required/nav.php"; ?></header>
    
    <div class="profile">
        <div class="profile-card">
        <?php
        
        $inquiry = "SELECT * FROM users WHERE id=$_COOKIE[id]";
        $found = $conn->query($inquiry);
        $user = $found->fetch_assoc();
        ?>
        <h3>Üdv, <?= $user['last_name']; ?> <?= $user['first_name']; ?>!</h3>
        <form method='post'>
            <label class='profile-info'>Vezetéknév: 
                <input type='text' id='lastname-txt' name='new_ln' placeholder='<?= $user['last_name']; ?>' value="<?= $user['last_name']; ?>">
                <a onclick="showForm('lastname')" id='lastname'><?= $user['last_name']; ?> <i class="fa-solid fa-pen"></i></a>
            </label>
            <label class='profile-info'>Keresztnév: 
                <input type='text' name='new_fn' id='firstname-txt' placeholder='<?= $user['first_name']; ?>' value="<?= $user['first_name']; ?>">
                <a onclick="showForm('firstname')" id='firstname'><?= $user['first_name']; ?> <i class="fa-solid fa-pen"></i></a>
            </label>
            <label class='profile-info'>Jelszó:
                <input type='password' name="new_pw" placeholder="Új jelszó" id="password-txt2">
                <input type='password' name='old_pw' placeholder='Régi jelszó' id="password-txt">
                <a onclick="showForm('password')"id='password'>***** <i class="fa-solid fa-pen"></i></a>
            </label>
            <label class='profile-info'>Email:
                <input type='text' name='new_email' id="email-txt" placeholder='<?= $user['email']; ?>' value="<?= $user['email']; ?>">
                <a onclick="showForm('email')" id='email'><?= $user['email']; ?> <i class="fa-solid fa-pen"></i></a>
            </label>
            <input type="submit" name="save-changes" value="Változtatások mentése" class="savechanges-btn">
            <input type="submit" name="delete-acc" value="Fiók törlése" class="deleteacc-btn">
        </form>
        
        </div>
    </div>
</body>
</html>
<script>
    function showForm(form){
        if(form == "lastname"){
            document.getElementById("lastname-txt").style.display = "inline-block";
            document.getElementById("lastname").style.display = "none";
        }
        else if(form == "firstname"){
            document.getElementById("firstname-txt").style.display = "inline-block";
            document.getElementById("firstname").style.display = "none";
        }
        else if(form == "password"){
            document.getElementById("password-txt").style.display = "inline-block";
            document.getElementById("password-txt2").style.display = "block";
            document.getElementById("password").style.display = "none";
        }
        else if(form == "email"){
            document.getElementById("email-txt").style.display = "inline-block";
            document.getElementById("email").style.display = "none";
        }
    }
</script>