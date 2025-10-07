<?php
if (isset($_SESSION['firstname'])) {
    $firstname = ($_SESSION['firstname']);
    $lastname = ($_SESSION['lastname']);
    $usertype = ($_SESSION['usertype']);
}

include ("../config/db_connect.php");

$sql = "SELECT * FROM users WHERE usertype='$usertype'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$bg_class = '';
$text_class = '';
$profile_text_class = "hidden";
$profile_text = "";
$profile_pic_class = "";
if (!$row['profile_pic']){

    $colors = ['1' => 'bg-emerald-500 , text-emerald-900', '2' => 'bg-sky-500 , text-sky-900', '3' => 'bg-orange-500 , text-orange-900', '5' => 'bg-rose-500 , text-rose-900', '6' => 'bg-pink-500 , text-pink-900', '7' => 'bg-purple-500 , text-purple-900', '8' => 'bg-indigo-500 , text-indigo-900' , '9' => 'bg-cyan-500 , text-cyan-900'];

    $randomKey = array_rand($colors);
    $selectedColor = $colors[$randomKey];
    list($bg_class, $text_class) = explode(' , ', $colors[$randomKey]);

    $profile_text = substr($row['firstname'], 0, 2) ." ". substr($row['lastname'], 0, 2);
    $profile_pic_class = 'hidden';
    $profile_text_class = "";
}


mysqli_free_result($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>افتخار توس</title>
    <link rel="stylesheet" href="../styles/final.css">
    <link rel="stylesheet" href="../styles/swiper-bundle.min.css">
</head>
<body class="bg-green relative font-bakhregular text-base text-white pt-24">
<!--svgs-->
<svg class="hidden">
    <symbol id="out-rec" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15"/>
    </symbol>
    <symbol id="arrow-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
    </symbol>
    <symbol id="user" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
    </symbol>
    <symbol id="admin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
    </symbol>
    <symbol id="superuser" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
    </symbol>
    <symbol id="edit2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z"/>
        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z"/>
    </symbol>
    <symbol id="edit" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </symbol>
    <symbol id="trash" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
    </symbol>
    <symbol id="check" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
    </symbol>
    <symbol id="remove" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
    </symbol>
    <symbol id="person" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
    </symbol>
    <symbol id="key" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
    </symbol>
</svg>
<!--circle bg-->
<div class="absolute inset-0 overflow-hidden -z-50">
    <img class="absolute left-0 -top-[500px]" src="../img/Ellipse3.png" alt="">
    <img class="absolute right-0 top-0" src="../img/Ellipse2.png" alt="">
    <img class="-z-50 absolute left-0 top-[500px]" src="../img/Ellipse3.png" alt="">
    <img class="-z-50 absolute right-0 top-[1100px]" src="../img/Ellipse2.png" alt="">
    <img class="-z-50 absolute left-0 top-[1500px]" src="../img/Ellipse3.png" alt="">
</div>

<!--header-->
<header id="header"
        class="z-50 fixed top-8 right-0 left-0 flex items-center w-[95%] h-24 bg-black/40 px-10 py-5 mx-auto rounded-[20px] backdrop-blur-[6px] text-xl">
    <div class="flex justify-between items-center w-full">
        <!-- logo & navbar  -->
        <nav class="flex gap-x-5 lg:gap-x-9 items-center tracking-tighter">
            <div class="shrink-0 flex items-center">
                <a tabindex="-1" href="login.php"><img class="w-[42px] h-[54px] ml-9" src="../img/logo-sep.svg"></a>
                <div class="flex items-center">
                    <div class="avatar">
                        <img class="w-9 h-9 rounded-full ml-3 <?php echo $profile_pic_class ?> " src="<?php echo $row['profile_pic'] ?>" alt="">
                        <div class="w-9 h-9 rounded-full ml-3 flex justify-center items-center <?php echo $bg_class ." ".  $text_class ." ".  $profile_text_class;  ?>"> <?php echo $profile_text ?> </div>
                    </div>
                    <span class="text-nowrap text-white">سلام
                    <span class="text-brown2 mr-1">
                        <?php
                        echo $firstname . " " . $lastname;
                        ?>
                    </span>
                    </span>
                </div>
            </div>
            <div class="border-t border-white/15 w-[200px]"></div>

            <!-- navbar  -->
            <nav class="flex gap-x-7 text-xl">
                <a tabindex="-1" href="#" class="hover:text-brown2 transition-all">صفحه ورود</a>
                <a tabindex="-1" href="#" class="hover:text-brown2 transition-all">ارتباط با مدیریت</a>
                <a tabindex="-1" href="#" class="hover:text-brown2 transition-all">دیکشنری</a>
            </nav>
        </nav>
        <div class="border-t border-white/15 w-[200px]"></div>
        <!-- logout -->
        <a tabindex="-1" href="login.php"
           class="flex items-center text-brown2 rounded-[20px] h-[62px] px-[30px] font-bakhregular hover:bg-white/20 transition-all">
            <svg class="w-8 h-8 ml-[8px]">
                <use href="#out-rec"></use>
            </svg>
            خروج از حساب کاربری
        </a>
    </div>
</header>
