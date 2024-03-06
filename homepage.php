<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Side Navigation Bar</title>
    <link rel="stylesheet" href="./css/homepage.css" />
    <script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
</head>

<body>
    <div class="wrapper">
        <div class="sidebar">
            <img src="./assets/logo.png" alt="Image" width="100" height="100" />
            <ul>
                <li style="background-color: #118253">
                    <a href="#" style="color: aliceblue"><i class="fas fa-home"></i>Home</a>
                </li>
                <li>
                    <a href="./profile/profile.html"><i class="fas fa-user"></i>Profile</a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-address-card"></i>About</a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-address-book"></i>Contact Us</a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-map-pin"></i>Location</a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-blog"></i>Services</a>
                </li>
                <li>
                    <a href="#"><i class="fas fa-project-diagram"></i>Share</a>
                </li>
            </ul>
            <div class="social_media">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="main_content">
            <div class="header">Welcome!! Have a nice day.</div>
            <div class="info">
                <div class="card_viwe">
                    <div class="search_problem">
                        <input type="text" placeholder="Search your Problem" />
                    </div>
                    <div class="Add_prblem">
                        <input type="text" placeholder="Add your Problem" />
                    </div>
                </div>
                <div class="main">
                    <div class="Problems">
                        <?php include './postPage/fetchPosts.php'; ?>
                    </div>
                    <div class="update">
                        <div style="display: flex">
                            <h3>Leatest News</h3>
                            <h3 class="share">
                                Share&nbsp;
                                <i class="fa fa-share-alt" style="font-size: 18px"></i>
                            </h3>
                        </div>
                        <img style="margin-top: 10px; border-radius: 5px" src="./assets/news_1.png" alt="image"
                            width="350" height="200" />
                        <h3 style="color: #4a4747; margin-top: 5px">
                            Headline: predicted onion shortage is set to pinch consumers
                        </h3>
                        <p>
                            India may face a significant onion supply shortage, leading to a
                            potential price surge in early March. Despite stable prices due
                            to a supply glut, industry representatives warn of a 30% drop in
                            the rabi harvest. Deficient rainfall in 2023 led to a price
                            increase, prompting the government to ban onion exports until
                            March 2024.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>