<?php
include("../config/db_connect.php");
session_start();

$password = $username = '';
$errors = array('username' => '', 'password' => '', 'verify' => '');

if (isset($_POST["submit"])) {
//    username validation
    if (empty($_POST["username"])) {
        $errors['username'] = "لطفا نام کاربری را وارد کنید!";
    } else {
        $username = htmlspecialchars($_POST["username"]);
    }

//    password validation
    if (empty($_POST["password"])) {
        $errors['password'] = "لطفا رمز عبور را وارد کنید!";
    } else {
        $password = htmlspecialchars($_POST["password"]);
    }

//    verifying account
    if (!array_filter($errors)) {

        $sql = "SELECT id, username, password, repo, usertype, firstname, lastname, repo FROM users where username = '$username' and password = '$password'";
        $result = mysqli_query($conn, $sql);
        $information = mysqli_fetch_assoc($result);

        mysqli_free_result($result);
        mysqli_close($conn);

        if (!empty($information)) {
            $_SESSION['firstname'] = $information['firstname'];
            $_SESSION['lastname'] = $information['lastname'];
            $_SESSION['usertype'] = $information['usertype'];
            $_SESSION['username'] = $information['username'];
            $_SESSION['repo'] = $information['repo'];
            $_SESSION['id'] = $information['id'];
        }

        if (!$information) {
            $errors['verify'] = "نام کاربری یا رمز عبور اشتباه است!";
        } else {
            if ($information["usertype"] == "user") {
                echo $information["usertype"];
                header("location:user.php");
            }
            if ($information["usertype"] == "admin") {
                header("location:admin.php");
            }
            if ($information["usertype"] == "superuser") {
                header("location:superuser.php");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سپهر</title>
    <link rel="stylesheet" href="../styles/final.css">
</head>
<body class="flex justify-center items-center h-screen bg-green relative font-bakhregular">
<!--svgs-->
<svg class="hidden">
    <symbol id="person" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
    </symbol>
    <symbol id="key" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
    </symbol>
    <symbol id="eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
    </symbol>
    <symbol id="eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
    </symbol>
</svg>
<!--circle bg-->
<div class="absolute inset-0 overflow-hidden -z-50">
    <img class="absolute left-0 -top-[500px]" src="../img/Ellipse3.png" alt="">
    <img class="absolute right-0 top-0" src="../img/Ellipse2.png" alt="">
</div>
<!--form-->
<section class="w-[400px] text-white">
    <div class="flex mb-[22px] items-center justify-center">
        <img class="" src="../img/logo-sep.svg" alt="#">
        <img class="" src="../img/Sepehr.svg" alt="">
    </div>
    <div class="w-full bg-grenn2/60 backdrop-blur-sm px-6 pt-6 pb-8 rounded-2xl group">
        <img class="w-[145px] mx-auto mb-5" src="../img/lock1.svg" alt="">
        <h5 class="mb-[14px] text-2xl font-bakhmedium">ورود</h5>
        <span class="text-white/70 leading-7 font-bakhlight">سلام !<br> لطفا نام کاربری و رمز عبور خود را وارد کنید</span>
        <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>">
            <div class="relative input-group mb-6 mt-6">
                <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">نام کاربری</label>
                <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                    <use href="#person"></use>
                </svg>
                <input name="username" type="text" class="custom-input input-field <?php if (!empty($errors['verify']) || !empty($errors['username'])) echo "custom-input-error" ?>" value="<?php echo $username ?>">
            </div>

            <div class="relative input-group mb-6">
                <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">رمز عبور</label>
                <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                    <use href="#key"></use>
                </svg>
                <input name="password" id="password" type="password" class="custom-input input-field <?php if (!empty($errors['verify']) || !empty($errors['password'])) echo "custom-input-error" ?>" value="<?php echo $password ?>">
                <button tabindex="-1" id="togglePassword" type="button" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 hidden input-btn transition-all">
                    <svg id="eyeicon" class="w-6 h-6 hidden">
                        <use href="#eye"></use>
                    </svg>
                    <svg id="eye-slashicon" class="w-6 h-6">
                        <use href="#eye-slash"></use>
                    </svg>
                </button>
            </div>

            <button name="submit" type="submit" class="custom-submit">
                ورود
            </button>

        </form>
    </div>
    <p class="text-gray-400 text-center text-lg mt-10">
        طراحی و کد نویسی توسط
        <span class="text-white mr-1 underline">امیر توانا</span>
    </p>
</section>

<!--for save the position of labels-->
<script>
    const inputs = document.querySelectorAll('.input-field');

    inputs.forEach(input => {
        const parent = input.closest('.input-group');

        input.addEventListener('input', () => {
            if (input.value !== '') {
                parent.classList.add('not-empty');
            } else {
                parent.classList.remove('not-empty');
            }
        });

        if (input.value === '') {
            parent.classList.remove('not-empty');
        } else {
            parent.classList.add('not-empty');
        }
    });

</script>

<!--for toggle input type-->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeicon');
        const eyeslashIcon = document.getElementById('eye-slashicon');

        togglePassword.addEventListener('click', function () {

            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'password') {
                eyeIcon.classList.add('hidden');
                eyeslashIcon.classList.remove('hidden');
            } else {
                eyeIcon.classList.remove('hidden');
                eyeslashIcon.classList.add('hidden');
            }
        });
    });
</script>

<!--for remove custom-error-->
<script>
    const inputFields = document.querySelectorAll('.input-field');

    inputFields.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('custom-input-error');
        });
    });
</script>

<?php if (!empty($errors['username']) || !empty($errors['password']) || !empty($errors['verify'])) { ?>
    <div id="error-popup"
         class="fixed bottom-36 right-12 bg-red-500 text-white rounded-lg shadow-lg hidden overflow-hidden w-80">
        <div class="mx-4 mt-5 flex justify-between">
            <div class="flex items-center gap-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                </svg>
                <span>
                    <?php if ($errors['username'] && $errors['password']) { ?>
                        <span>لطفا نام کاربری و رمز عبور را وارد کنید!</span>
                    <?php } else {
                        echo $errors['username'];
                        echo $errors['password'];
                    } ?>
                    <?php echo $errors['verify'] ?>
                </span>
            </div>
            <button tabindex="-1" id="close-popup"
                    class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="w-[100%] bg-white/20 mt-5">
            <div id="progress" class="w-0 h-[5px] bg-green3 bg-white/50"></div>
        </div>
    </div>
<?php } ?>

<script>
    <?php if (!empty($errors['username']) || !empty($errors['password']) || !empty($errors['verify'])) { ?>
    document.addEventListener("DOMContentLoaded", function () {
        const popup = document.getElementById("error-popup");
        const progress = document.getElementById("progress");
        const closeBtn = document.getElementById("close-popup");
        popup.style.display = "block";
        popup.style.transform = "translateX(120%)";

        setTimeout(() => {
            popup.style.transition = "transform 0.5s ease-in-out";
            popup.style.transform = "translateX(0)";
        }, 100);

        let width = 0;
        let interval;

        function startProgress() {
            interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);
                    exitPopup();
                } else {
                    width++;
                    progress.style.width = width + '%';
                }
            }, 50);
        }

        function exitPopup() {
            popup.style.transition = "transform 0.5s ease-in-out";
            popup.style.transform = "translateX(120%)";
            setTimeout(() => {
                popup.style.display = "none";
            }, 500);
        }

        startProgress();

        closeBtn.addEventListener("click", function () {
            clearInterval(interval);
            exitPopup();
        });

        popup.addEventListener("mouseenter", function () {
            clearInterval(interval);
        });

        popup.addEventListener("mouseleave", function () {
            startProgress();
        });
    });
    <?php } ?>
</script>

</body>
</html>