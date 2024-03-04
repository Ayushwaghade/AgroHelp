<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="style.css" />
</head>
<style>
.main {
    position: absolute;
    left: 110px;
    width: 100%;
}

.mainbody {

    /* height: 600px; */
    background: blue;
    /* width: 1400px; */
}
</style>

<body>

    <div class="header">
        <div class="main">
            <nav>
                <?php include './navbar.html'?>
            </nav>
            <div class="mainbody">

            </div>
        </div>
        <div class="slide-nav">
            <div class="user">
                <img src="images/user.png" class="user-img" />
                <div>
                    <h2>Anuja Tongse</h2>
                    <p>anujatongse@gmail.com</p>
                </div>
                <img src="images/star.png" class="star-img" />
            </div>
            <ul>
                <li>
                    <img src="images/dashboard.png" />
                    <p>Profile</p>
                </li>
                <li>
                    <img src="images/reports.png" />
                    <p>Home</p>
                </li>
                <li>
                    <img src="images/rewards.png" />
                    <p>Yojna</p>
                </li>
                <li>
                    <img src="images/messages.png" />
                    <p>News</p>
                </li>
                <li>
                    <img src="images/video-chat.png" />
                    <p>Sell</p>
                </li>
                <li>
                    <img src="images/projects.png" />
                    <p>Explore</p>
                </li>
                <li>
                    <img src="images/members.png" />
                    <p>About Us</p>
                </li>
                <li>
                    <img src="images/setting.png" />
                    <p>Dashboard</p>
                </li>
            </ul>

            <ul>
                <li>
                    <img src="images/logout.png" />
                    <p>Logout</p>
                </li>
            </ul>
        </div>
    </div>
</body>

</html>