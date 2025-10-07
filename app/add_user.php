<?php

include("../config/db_connect.php");
$errors = array('db-errors' => '', 'firstname' => '', 'lastname' => '', 'username' => '', 'password' => '', 'usertype' => '', 'repo' => '');


if (isset($_POST['submit'])) {
    if (empty($_POST["firstname"])) {
        $errors['firstname'] = "لطفا نام را وارد کنید!";
    } else {
        $firstname = htmlspecialchars($_POST["firstname"]);
    }

    if (empty($_POST["lastname"])) {
        $errors['lastname'] = "لطفا نام خانوادگی را وارد کنید!";
    } else {
        $lastname = htmlspecialchars($_POST["lastname"]);
    }

    if (empty($_POST["username"])) {
        $errors['username'] = "لطفا نام کاربری را وارد کنید!";
    } else {
        $username = htmlspecialchars($_POST["username"]);
    }

    if (empty($_POST["password"])) {
        $errors['password'] = "لطفا رمز عبور را وارد کنید!";
    } else {
        $password = htmlspecialchars($_POST["password"]);
    }

    if (empty($_POST["user-pic"])) {
        $user_pic = "";
    } else {
        $user_pic = htmlspecialchars($_POST["user-pic"]);
    }

    if (empty($_POST["usertype"])) {
        $errors['usertype'] = "لطفا نوع کاربر را وارد کنید!";
    } else {
        $usertype = htmlspecialchars($_POST["usertype"]);
    }

    if (empty($_POST["repo"])) {
        $errors['repo'] = "لطفا مخزن را وارد کنید!";
    } else {
        $repo = htmlspecialchars($_POST["repo"]);
    }

    if ((isset($_POST['submit'])) && (!array_filter($errors))) {
        $sql = "INSERT INTO users (firstname, lastname, username, password, usertype, repo, profile_pic) VALUES ('$firstname', '$lastname', '$username', '$password', '$usertype', '$repo', '$user_pic')";

        if (mysqli_query($conn, $sql)) {
            $errors['db-errors'] = "یک رکورد جدید ثبت شد!";
            header('Location: ../templates/user-manager.php');
        } else {
            $errors['db-errors'] = "Error: " . $sql . "<br>" . $conn->error;
            header('Location: ../templates/user-manager.php');
        }

    }
}
