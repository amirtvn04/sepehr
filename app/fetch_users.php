<?php
session_start();
ob_start();

//include
include("../config/db_connect.php");

//search
$search = isset($_POST['search']) ? $_POST['search'] : '';

//pagination
$records_per_page = isset($_POST['perpage']) ? (int)$_POST['perpage'] : 10;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$offset = ($page - 1) * $records_per_page;

//filters
$usertype = isset($_POST['userType']) ? $_POST['userType'] : '';
$repo = isset($_POST['repo']) ? $_POST['repo'] : '';
$active = isset($_POST['active']) ? $_POST['active'] : '';

//query for filters
$sql = "SELECT * FROM users WHERE 1=1";

//query for counting
$sql_count = "SELECT COUNT(*) FROM users WHERE 1=1";

if ($usertype) {
    $sql .= " AND usertype='$usertype'";
    $sql_count .= " AND usertype='$usertype'";
}

if ($repo) {
    $sql .= " AND repo='$repo'";
    $sql_count .= " AND repo='$repo'";
}

if ($active) {
    $sql .= " AND active='$active'";
    $sql_count .= " AND active='$active'";
}

if (!empty($search)){
    $sql .= " AND (firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR username LIKE '%$search%')";
    $sql_count .= " AND (firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR username LIKE '%$search%')";
}

$sql .= " LIMIT $offset, $records_per_page";

$result = $conn->query($sql);
$result_count = $conn->query($sql_count);

$count = mysqli_fetch_all($result_count);
$total_users = $count[0][0];
$total_pages = ceil($total_users / $records_per_page);

$output = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        switch ($row["usertype"]) {
            case 'user':
                $user_class = 'bg-sky-100 text-sky-600';
                $href_svg = '#user';
                break;
            case 'admin':
                $user_class = 'bg-orange-100 text-orange-600';
                $href_svg = '#admin';
                break;
            case 'superuser':
                $user_class = 'bg-violet-100 text-violet-600';
                $href_svg = '#superuser';
                break;
        }

        switch ($row["active"]) {
            case 'active':
                $active_class = 'bg-emerald-100 text-emerald-600';
                $active = 'فعال';
                break;
            case 'notactive':
                $active_class = 'bg-gray-300 text-gray-700';
                $active = 'غیر فعال';
                break;
        }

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

        $output .=  '<tr class="child:border-l-0 child:border-r-0 text-lg">
                            <td class="border-white/15 border">
                                <div class="flex items-center gap-x-4">
                                    <img class="w-9 h-9 rounded-full '.$profile_pic_class.' " src="'.$row['profile_pic'].'" alt="">
                                    <div class="w-9 h-9 rounded-full flex justify-center items-center '.$bg_class." ".$text_class." ".$profile_text_class.' ">'.$profile_text.'</div>
                                    <div class="inline-block leading-5">
                                        <p>'.$row['firstname']." ".$row['lastname']. '</p>
                                        <span class="inline-block mt-3 text-gray-400 leading-3">'.$row['username'].'</span>
                                    </div>
                                </div>
                            </td>
                            <td class="border-white/15 border">
                                <div class="flex items-center gap-x-4">
                                    <div class="flex justify-center items-center w-8 h-8 rounded-full '.$user_class.'">
                                        <svg class="w-5 h-5">
                                            <use href="'.$href_svg.'"></use>
                                        </svg>
                                    </div>
                                    <span>'.$row['usertype'].'</span>
                                </div>
                            </td>
                            <td class="border-white/15 border">'.$row['repo'].'</td>
                            <td class="border-white/15 border">
                                <span class="text-base '.$active_class.' px-4 rounded">'.$active.'</span>
                            </td>
                            <td class="border-white/15 border">
                                <a class="text-brown2" href="#">
                                    <svg class="w-6 h-6 inline-block ml-3">
                                        <use href="#edit"></use>
                                    </svg>
                                </a>
                                <a class="text-brown2" href="../templates/user-manager.php?delete='.$row['id'].'&username='.$row['username'].'">
                                    <svg class="w-6 h-6 inline-block ml-2">
                                        <use href="#trash"></use>
                                    </svg>
                                </a>
                            </td>
                        </tr>
';
    }
} else {
    $output .= "<tr><td colspan='5'>هیچ کاربری پیدا نشد.</td></tr>";
}

echo json_encode([
    'html' => $output,
    'total_pages' => $total_pages,
    'current_page' => $page,
    'total_users' => $total_users,
    'offset' => $offset,
    'records_per_page' => $records_per_page,
]);


mysqli_free_result($result);
mysqli_close($conn);
ob_end_flush();