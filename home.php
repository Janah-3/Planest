<?php
$pageName = 'home';
include 'connect.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Fetch user information
    $sel = "SELECT * FROM `user` 
            JOIN `avatar` ON `user`.`avatar_id` = `avatar`.`avatar_id` 
            WHERE `user_id` = '$user_id'";
    $run = mysqli_query($connect, $sel);
    $rows = mysqli_num_rows($run);
    if ($rows > 0) {
        $fetch = mysqli_fetch_assoc($run);
        $user_name = $fetch['user_name'];
    }

    // Fetch tasks
    $select_task = "SELECT task.*, 
                            priority.priority_name,
                            status.status_name, 
                            reporter.user_name AS reporter_name, 
                            assignee.user_name AS assignee_name, 
                            reporter_avatar.avatar_image AS reporter_avatar_image,
                            sprint.sprint_name,    
                            project.project_name   
                          FROM `task` 
                          JOIN `user` AS reporter ON `task`.`reporter_id` = reporter.user_id  
                          JOIN `user` AS assignee ON `task`.`assignee_id` = assignee.user_id 
                          JOIN `priority` ON `task`.`prio_id` = `priority`.`priority_id`
                          JOIN `status` ON `task`.`status_id` = `status`.`status_id`
                          JOIN `avatar` AS reporter_avatar ON `reporter`.`avatar_id` = reporter_avatar.avatar_id  
                          JOIN `sprint` ON `task`.`sprint_id` = `sprint`.`sprint_id`   
                          JOIN `project` ON `sprint`.`project_id` = `project`.`project_id` 
                          WHERE `assignee_id` = '$user_id'";
    $run_tasks = mysqli_query($connect, $select_task);
    $total_tasks = mysqli_num_rows($run_tasks);

   
    $select_status = "SELECT * FROM `status`";
    $runselect = mysqli_query($connect, $select_status);

    $status = "";
    $run_select_search = $run_tasks; 

    if (isset($_POST['submit'])) {
        $text = $_POST['text'];
        $status = $_POST['status'] ?? '';

        
        // $select_search = "SELECT task.*, 
        //                     priority.priority_name,
        //                     reporter.user_name AS reporter_name, 
        //                     assignee.user_name AS assignee_name, 
        //                     reporter_avatar.avatar_image AS reporter_avatar_image 
        //                   FROM `task` 
        //                   JOIN `user` AS reporter ON `task`.`reporter_id` = reporter.user_id  
        //                   JOIN `user` AS assignee ON `task`.`assignee_id` = assignee.user_id 
        //                   JOIN `priority` ON `task`.`prio_id` = `priority`.`priority_id`
        //                   JOIN `avatar` AS reporter_avatar ON `reporter`.`avatar_id` = reporter_avatar.avatar_id  
        //                   WHERE `assignee_id` = '$user_id'";



$select_search = "SELECT task.*, 
                            priority.priority_name,
                            status.status_name, 
                            reporter.user_name AS reporter_name, 
                            assignee.user_name AS assignee_name, 
                            reporter_avatar.avatar_image AS reporter_avatar_image,
                            sprint.sprint_name,    
                            project.project_name   
                          FROM `task` 
                          JOIN `user` AS reporter ON `task`.`reporter_id` = reporter.user_id  
                          JOIN `user` AS assignee ON `task`.`assignee_id` = assignee.user_id 
                          JOIN `priority` ON `task`.`prio_id` = `priority`.`priority_id`
                           JOIN `status` ON `task`.`status_id` = `status`.`status_id`
                          JOIN `avatar` AS reporter_avatar ON `reporter`.`avatar_id` = reporter_avatar.avatar_id  
                          JOIN `sprint` ON `task`.`sprint_id` = `sprint`.`sprint_id`   
                          JOIN `project` ON `sprint`.`project_id` = `project`.`project_id` 
                          WHERE `assignee_id` = '$user_id'";

       
        if (!empty($text)) {
            $select_search .= " AND (`name` LIKE '%$text%' OR `label` LIKE '%$text%')";
        }
        if (!empty($status)) {
            $select_search .= " AND `task`.`status_id` = '$status'";
        }

        $run_tasks = mysqli_query($connect, $select_search);
    }

    if (isset($_POST['sort_submit'])) {
        $sort_time = $_POST['sort_time'] ?? '';
        $sort_priority = $_POST['sort_priority'] ?? '';
    
        $select_sort = "SELECT task.*, 
                            priority.priority_name,
                            status.status_name, 
                            reporter.user_name AS reporter_name, 
                            assignee.user_name AS assignee_name, 
                            reporter_avatar.avatar_image AS reporter_avatar_image,
                            sprint.sprint_name,    
                            project.project_name   
                          FROM `task` 
                          JOIN `user` AS reporter ON `task`.`reporter_id` = reporter.user_id  
                          JOIN `user` AS assignee ON `task`.`assignee_id` = assignee.user_id 
                          JOIN `priority` ON `task`.`prio_id` = `priority`.`priority_id`
                          JOIN `avatar` AS reporter_avatar ON `reporter`.`avatar_id` = reporter_avatar.avatar_id  
                          JOIN `sprint` ON `task`.`sprint_id` = `sprint`.`sprint_id`   
                            JOIN `status` ON `task`.`status_id` = `status`.`status_id`
                          JOIN `project` ON `sprint`.`project_id` = `project`.`project_id` 
                          WHERE `assignee_id` = '$user_id'";
    
        if (!empty($sort_time)) {
            $select_sort .= " ORDER BY `task`.`end_date` $sort_time";
        } elseif (!empty($sort_priority)) {
            $select_sort .= " ORDER BY `priority`.`priority_id` $sort_priority";
        }
    
        $run_tasks = mysqli_query($connect, $select_sort);
    }
}
// include ('sidebar.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>plaNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/thehome.css">
</head>

<body>

    <div class="home-container">

        <?php include('theside.php'); ?>


        <div class="restHome" id="mainDiv">

            <div class="all-inputs">
                <form class="search-sort" method="POST">
                    <div class="search">
                        <input placeholder="Search Now..." type="text" name="text" value="<?php if (isset($_POST['submit'])) {
                            echo $text;
                        } ?>">
                        <button class="go-button" type="submit" name="submit">Go</button>
                    </div>

                    <div class="forms">
                        <select name="status" id="filter-dropdown">
                            <option selected disabled value="">Filter By</option>
                            <?php foreach ($runselect as $data) { ?>
                                <option value="<?php echo $data['status_id'] ?>">
                                    <?php echo $data['status_name'] ?>
                                </option>
                            <?php } ?>
                        </select>
                        
                        <button class="filter-btn" name="submit" type="submit"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.6" d="M6.75 12h10.5M3.75 6.75h16.5M9.75 17.25h4.5"></path>
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="sort-strap">
                    <ul class="nav nav-pills " id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">Sort by time</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                                aria-selected="false">Sort by priority </button>
                        </li>
                    </ul>
                    <form method="POST">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab">
                                <select name="sort_time" id="sort_time_dropdown" class="sort-dropdown">
                                    <option disabled selected value="">Sort</option>
                                    <option value="asc">Nearest Deadline</option>
                                    <option value="desc">Latest Deadline</option>
                                </select>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab">
                                <select name="sort_priority" id="sort_priority_dropdown" class="sort-dropdown">
                                    <option disabled selected value="">Sort</option>
                                    <option value="asc"> From High To Low</option>
                                    <option value="desc"> From Low To High</option>
                                </select>
                            </div>
                            <button class="sort-btn" name="sort_submit" type="submit"> <svg height="22px" width="22px"
                                    version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.998 511.998"
                                    xml:space="preserve" fill="#000000">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path style="fill:#wblac;"
                                            d="M271.44,308.729H183.3V69.214c0-17.121-13.88-31.001-31.001-31.001s-31.001,13.88-31.001,31.001 v239.515H33.157c-12.679,0-22.957,10.279-22.957,22.957c0,6.089,2.418,11.928,6.724,16.233l119.141,119.142 c4.483,4.483,10.358,6.724,16.233,6.724c5.875,0,11.751-2.242,16.233-6.724l119.142-119.142c4.305-4.305,6.724-10.144,6.724-16.233 C294.397,319.008,284.119,308.729,271.44,308.729z">
                                        </path>
                                        <g>
                                            <path style="fill:#black;"
                                                d="M152.298,483.985c-8.857,0-17.183-3.449-23.445-9.711L9.711,355.132 C3.449,348.87,0,340.543,0,331.686c0-18.283,14.873-33.157,33.157-33.157h77.941V69.214c0-22.718,18.482-41.201,41.201-41.201 s41.201,18.483,41.201,41.201V298.53h77.941c18.283,0,33.157,14.874,33.157,33.157c0,8.856-3.448,17.182-9.711,23.445 L175.745,474.274C169.481,480.535,161.155,483.985,152.298,483.985z M33.157,318.928c-7.035,0-12.758,5.724-12.758,12.758 c0,3.409,1.327,6.612,3.737,9.022l119.141,119.141c2.409,2.41,5.614,3.737,9.021,3.737c3.409,0,6.612-1.327,9.022-3.737 l119.141-119.141c2.409-2.409,3.737-5.615,3.737-9.022c0-7.034-5.723-12.758-12.758-12.758H183.3 c-5.632,0-10.199-4.567-10.199-10.199V69.214c0-11.471-9.331-20.802-20.802-20.802c-11.47,0-20.802,9.331-20.802,20.802v239.515 c0,5.632-4.567,10.199-10.199,10.199H33.157z">
                                            </path>
                                            <path style="fill:#black;"
                                                d="M228.462,374.31c-2.611,0-5.22-0.996-7.212-2.987c-3.983-3.983-3.983-10.441,0-14.425l2.008-2.008 c3.984-3.982,10.44-3.982,14.425,0c3.983,3.983,3.983,10.441,0,14.425l-2.008,2.008C233.682,373.313,231.073,374.31,228.462,374.31 z">
                                            </path>
                                            <path style="fill:#black;"
                                                d="M154.008,448.764c-2.611,0-5.22-0.996-7.212-2.987c-3.983-3.983-3.983-10.441,0-14.425 l52.867-52.867c3.984-3.982,10.44-3.982,14.425,0c3.983,3.983,3.983,10.441,0,14.425l-52.867,52.867 C159.228,447.767,156.619,448.764,154.008,448.764z">
                                            </path>
                                        </g>
                                        <path style="fill:#wblac;"
                                            d="M240.56,203.269H328.7v239.515c0,17.121,13.88,31.001,31.001,31.001 c17.121,0,31.001-13.88,31.001-31.001V203.269h88.139c12.679,0,22.957-10.279,22.957-22.957c0-6.089-2.418-11.928-6.724-16.233 L375.935,44.937c-4.483-4.483-10.358-6.724-16.233-6.724s-11.75,2.242-16.233,6.724L224.326,164.078 c-4.305,4.305-6.724,10.144-6.724,16.233C217.603,192.99,227.881,203.269,240.56,203.269z">
                                        </path>
                                        <path style="fill:#black;"
                                            d="M359.702,483.985c-22.718,0-41.201-18.483-41.201-41.201V213.468H240.56 c-18.283,0-33.157-14.873-33.157-33.157c0-8.856,3.448-17.182,9.711-23.445L336.255,37.724c6.263-6.262,14.59-9.711,23.446-9.711 s17.183,3.449,23.445,9.711l119.141,119.141c6.262,6.263,9.711,14.59,9.711,23.446c0,18.283-14.874,33.157-33.157,33.157H400.9 v229.316C400.902,465.502,382.42,483.985,359.702,483.985z M359.702,48.412c-3.409,0-6.612,1.327-9.022,3.737L231.539,171.29 c-2.409,2.409-3.737,5.615-3.737,9.022c0,7.034,5.723,12.758,12.758,12.758h88.141c5.632,0,10.199,4.567,10.199,10.199v239.515 c0,11.471,9.331,20.802,20.802,20.802c11.47,0,20.802-9.331,20.802-20.802V203.269c0-5.632,4.567-10.199,10.199-10.199h88.141 c7.034,0,12.758-5.723,12.758-12.758c0-3.409-1.327-6.612-3.737-9.022L368.723,52.149C366.314,49.738,363.11,48.412,359.702,48.412z ">
                                        </path>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>



            <div class="your-name">
                <h2>Welcome Back, <?php echo $user_name; ?>!</h2>
            </div>
            <!-- Task List -->
            <?php if ($total_tasks > 0) {
               
                    foreach ($run_tasks as $key) { ?>
                        <div class="main-div">
                            <div class="task">
                                <p class="task-title">Task Name: <?php echo $key['name']; ?></p>
                                <p class="from-to">Description: <?php echo $key['descreption']; ?></p>
                                <p class="from-to">From: <?php echo $key['reporter_name']; ?></p>
                                <p>Priority: <?php echo $key['priority_name']; ?></p>
                                <p class="from-to">Status:  <?php echo $key['status_name']; ?></p>
                                <p class="from-to">Project: <?php echo $key['project_name']; ?></p>

                            </div>
                            <div class="time">
                                <p>Deadline: <?php echo $key['end_date']; ?>
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </p>
                            </div>
                        </div>
                    <?php }
                }
             else {

                echo "<h1> There is No Assigned Tasks</h1>";
            } ?>
        </div>

    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/thside.js"></script>

</body>

</html>