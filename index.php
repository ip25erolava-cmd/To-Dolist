<?php
session_start();
$message = "";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);

    $password = trim($_POST['password']);

    if(!empty($username) && !empty($password)){
        $hashedPassword =
        password_hash($password, PASSWORD_DEFAULT);

        file_put_contents(

            "users.txt",

            $username . "|" . $hashedPassword . "\n",

            FILE_APPEND
        );

        $message = "Reģistrācija veiksmīga!";
    }
}

if(isset($_POST['login'])){

    $username = trim($_POST['username']);

    $password = trim($_POST['password']);

    if(file_exists("users.txt")){

        $users = file(
            "users.txt",
            FILE_IGNORE_NEW_LINES
        );

        foreach($users as $user){

            $parts = explode("|", $user);

            if(count($parts) < 2){
                continue;
            }

            $savedUsername = $parts[0];

            $savedPassword = $parts[1];

            if(

                $savedUsername === $username &&

                password_verify(
                    $password,
                    $savedPassword
                )
            ){
                $_SESSION['username'] = $username;

                $message = "Login veiksmīgs!";
            }
        }
    }
}


if(isset($_POST['logout'])){

    session_destroy();

    header("Location: index.php");

    exit();
}


if(isset($_POST['save'])){


    $task1 = $_POST['task1'];
    $task2 = $_POST['task2'];
    $task3 = $_POST['task3'];
    $task4 = $_POST['task4'];
    $task5 = $_POST['task5'];
    $task6 = $_POST['task6'];


    $allTasks =
        $task1 . "\n" .
        $task2 . "\n" .
        $task3 . "\n" .
        $task4 . "\n" .
        $task5 . "\n" .
        $task6 . "\n";

    file_put_contents(

        "tasks.txt",

        $allTasks,

        FILE_APPEND
    );

    $message = "Tasks saved!";
}

?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="modal" id="loginModal">

    <div class="modal-content">

        <span class="close" id="closeBtn">

            &times;

        </span>

        <h2>To-Do Login</h2>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Username">
            <input type="password"
                   name="password"
                   placeholder="Password">
            <button type="submit"
                    name="login">
                LOGIN
            </button>

        </form>

        <p><?php echo $message; ?></p>

    </div>

</div>

<div class="modal" id="historyModal">
    <div class="modal-content">

        <span class="close"
              id="closeHistory">

            &times;

        </span>
        <h2>History</h2>
        <?php

        if(file_exists("tasks.txt")){

            $tasks = file("tasks.txt");

            foreach($tasks as $task){

                echo "<p>$task</p>";
            }
        }

        ?>

    </div>

</div>

<div class="logo-to-do">

    <div class="button-login">

        <?php if(isset($_SESSION['username'])): ?>

            <form method="POST">

                <button type="submit"
                        name="logout">

                    LOG OUT
                </button>
            </form>

        <?php else: ?>
            <button id="loginBtn">
                LOG IN
            </button>

        <?php endif; ?>

    </div>

    <div class="logo-name">

        <img src="https://static.vecteezy.com/system/resources/thumbnails/010/658/195/small_2x/to-do-list-black-ink-lettering-isolated-on-white-background-calligraphy-design-element-for-organizers-planners-schedule-list-template-vector.jpg"
             alt="To Do Logo">

    </div>
    <div class="search-box">
        <input type="text"
               placeholder="Search...">
    </div>
    <div class="button-history">
        <button id="historyBtn">
            HISTORY
        </button>
    </div>
</div>
<div class="content">
    <div class="container-lapa">
        <form method="POST">
            <div class="box">
                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task1"
                           placeholder="Write task...">
                </div>
                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task2"
                           placeholder="Write task...">
                </div>
                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task3"
                           placeholder="Write task...">
                </div>
                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task4"
                           placeholder="Write task...">
                </div>
                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task5"
                           placeholder="Write task...">
                </div>

                <div class="task">
                    <input type="checkbox">
                    <input class="task-input"
                           type="text"
                           name="task6"
                           placeholder="Write task...">
                </div>
            </div>
            <div class="button-container">
                <button type="submit"
                        name="save">
                    SAVE
                </button>
                <button type="reset">
                    DELETE
                </button>

            </div>

        </form>

    </div>

    <div class="container1">
        <div class="container-notes">
            <h1>NOTES</h1>
        </div>

    </div>

</div>

<script src="script.js"></script>

</body>


</html>


