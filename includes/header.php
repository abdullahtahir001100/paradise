<!-- header -->
<header class="ease">
    <div class="topNav">
        <div class="contain">
            <div class="flex">
                <div class="colL">
                    <a href="tel:+351 910 972 427">
                        <div class="img">
                            <img src="images/phone-call-1.png" alt="">
                        </div>
                        <span>+351 910 972 427</span>
                    </a>
                    <a href="">
                        <div class="img">
                            <img src="images/topemail.png" alt="">
                        </div>
                        <span>example@info.com</span>
                    </a>
                </div>
                <div class="colR flex">
                    <ul class="social flex">
                        <li>
                            <a href="">
                                <img src="images\social-facebook.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-instagram.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-twitter.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <img src="images\social-youtube.svg" alt="">
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="contain">
        <div class="logo">
            <a href="">
                <img src="images/logo-3.png" alt="">
            </a>
        </div>
        <div class="toggle"><span></span></div>
        <nav class="ease" nav="">
            <ul id="nav">
                <li class="">
                    <a href="index.php" class="<?= ($page == 'index' || $page == '') ? 'active' : '' ?>">Home</a>
                </li>
                <li class="">
                    <a href="about.php" class="<?= ($page == 'about') ? 'active' : '' ?>">About Us</a>
                </li>
                <li class="">
                    <a href="" class="<?= ($page == '') ? 'active' : '' ?>">Activities</a>
                </li>
                <li class="">
                    <a href="blog.php" class="<?= ($page == '') ? 'active' : 'blog' ?>">Blog</a>
                </li>
                <li class="">
                    <a href="contact.php" class="<?= ($page == 'contact') ? 'active' : '' ?>">Contact Us</a>
                </li>
            </ul>

        </nav>
        <div class="clearfix"></div>
    </div>
</header>