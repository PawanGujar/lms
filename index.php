<?php include('header.php'); ?>
<link rel="stylesheet" href="message_styles.css">
<style>
    body#login::before {
        content: "";
        background: #00000036;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .slider {
        position: relative;
        width: 50%;
        max-width: 715px;
        margin: auto;
        overflow: hidden;
        border-radius: 10px;
    }

    .slides {
        display: flex;
        transition: transform 0.5s ease-in-out;
    }

    .slides img {
        width: 100%;
        border-radius: 10px;
    }

    .navigation {
        position: absolute;
        width: 100%;
        display: flex;
        justify-content: space-between;
        top: 60%;
        transform: translateY(-50%);
    }

    .navigation button {
        background-color: rgba(0, 0, 0, 0.5);
        border: none;
        color: white;
        padding: 10px;
        cursor: pointer;
        border-radius: 50%;
    }

    .navigation button:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }

    .indicators {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
    }

    .indicators button {
        background-color: rgba(0, 0, 0, 0.5);
        border: none;
        margin: 0 5px;
        padding: 5px;
        cursor: pointer;
        border-radius: 14px;
        width: 30px;
    }

    .indicators button.active {
        background-color: rgba(122, 250, 47, 0.8);
    }

    /* Styles from message_styles.css */
    body {
        font-family: Arial, sans-serif;
        text-align: center;
    }

    .profiles-container {
        position: relative;
        margin-top: 20px;
    }

    .message {
        text-align: left;
        margin-bottom: 10px;
        color: white;
    }

    .profiles {
        display: flex;
        flex-direction: row;
        align-items: flex-end;
        gap: 30px;
    }

    .profile {
        cursor: pointer;
        border: 1px solid #ccc;
        padding: 10px;
        width: 200px;
        background-color: white;
        height: 470px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .profile img {
        width: 100%;
        height: auto;
        border-radius: 10px 10px 0 0;
    }

    .profile:hover {
        transform: translateY(-10px);
        box-shadow: 0px 10px 4px 3px rgb(0 0 0 / 58%);
    }

    .profile-detail {
        margin-top: 20px;
    }

    .profile-detail img {
        width: 150px;
        height: auto;
    }
    .navbar {
        background-color:rgb(255, 255, 255) !important;
        border-radius: 10px;
        height: auto;
    }
    .navbar .nav li a {
        color: #ffffff;
        float: none;
        padding: 10px 15px;
        border-radius: 7px;
        background-color: rgb(16, 69, 133);
        margin-top: 5px;
        margin-bottom: 5px;
        text-decoration: none;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 1);
    }
    
</style>
<body id="login">
    <div class="container" style="position: relative">
        <!-- Image Slider Start -->
        <div class="slider">
            <h3 style="color: white;">LATEST UPDATES</h3>
            <div class="slides">
                <img src="./admin/images/uniprofile.jpg"  alt="Image 1">
                <img src="./admin/images/pvcclass.jpg" alt="Image 2">
                <img src="./admin/images/pvcwaseem.jpg" alt="Image 3">
                <img src="./admin/images/conf1.jpg" alt="Image 4">
                <img src="./admin/images/class.jpg" alt="Image 5">
                <img src="./admin/images/uniprofileindex.jpg" alt="Image 6">
            </div>
            <div class="navigation">
                <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
                <button class="next" onclick="moveSlide(1)">&#10095;</button>
            </div>
            <div class="indicators">
                <button class="indicator" onclick="currentSlide(0)"></button>
                <button class="indicator" onclick="currentSlide(1)"></button>
                <button class="indicator" onclick="currentSlide(2)"></button>
                <button class="indicator" onclick="currentSlide(3)"></button>
                <button class="indicator" onclick="currentSlide(4)"></button>
                <button class="indicator" onclick="currentSlide(5)"></button>
            </div>
        </div>
        <!-- Image Slider End -->
        <br>
        <div class="row-fluid">
            <div class="span6"><div class="title_index"><?php include('title_index.php'); ?></div></div>
            <div class="span6"><div class="pull-right"><?php include('login_form.php'); ?></div></div>
        </div>
        <div class="row-fluid">
            <div class="span12"><div class="index-footer"><?php include('link.php'); ?></div></div>
        </div>

        <!-- Message Profiles Start -->
        <div class="profiles-container">
            <br>
            <h2 class="message">Message By:</h2>
            <div class="profiles">
                <div class="profile" onclick="viewProfile('pvc')">
                    <img src=".\admin\images\pvc2.jpg" alt="PVC">
                    <h3>Dr. Jan Muhammad Mari</h3>
                    <p>Pro Vice Chancellor</p>
                    <h4>SAU Sub Campus, Umerkot</h4>
                </div>
                <div class="profile" onclick="viewProfile('it')">
                    <img src=".\admin\images\nazeer.jpg" alt="It">
                    <h3>Nazeer Ahmed</h3>
                    <p>Coordinator Information Technology Department</p>
                    <h4>SAU Sub Campus, Umerkot</h4>
                </div>
                <div class="profile" onclick="viewProfile('teacher')">
                    <img src=".\admin\images\waseem.jpg" alt="teacher">
                    <h3>Waseem Sajjad Lund</h3>
                    <p>Lecturer Information Technology Department</p>
                    <h4>SAU Sub Campus, Umerkot</h4>
                </div>
            </div>
        </div>

        <?php include('footer.php'); ?>
    </div>
    <?php include('script.php'); ?>
    <script>
        let slideIndex = 0;
        const slides = document.querySelector('.slides');
        const indicators = document.querySelectorAll('.indicator');

        function showSlide(index) {
            if (index >= slides.children.length) {
                slideIndex = 0;
            } else if (index < 0) {
                slideIndex = slides.children.length - 1;
            } else {
                slideIndex = index;
            }
            slides.style.transform = `translateX(${-slideIndex * 100}%)`;
            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('active', i === slideIndex);
            });
        }

        function moveSlide(step) {
            showSlide(slideIndex + step);
        }

        function currentSlide(index) {
            showSlide(index);
        }

        setInterval(() => {
            moveSlide(1);
        }, 5000);

        showSlide(slideIndex);

        // JavaScript functions for profile navigation
        function viewProfile(profile) {
            const profiles = {
                pvc: {
                    name: "Dr. Jan Muhammad Mari",
                    campus: "SAU Sub Campus, Umerkot",
                    occupation: "Pro Vice Chancellor",
                    message: "Welcome to our university. Sindh Agriculture University Sab-Campus Umerkot is the first constituent sub campus of Sindh Agriculture University, Tandojam. The campus is located in Umerkot city. This sub campus initiated its primary functionary in the building of Vocational Training Center (Boys) at Umerkot. Bachelor’s degree program is offered in various disciplines of agriculture (Crop Production and Crop Protection) to impart education to the students coming from all over Sindh. The major beneficiaries are Mirpurkhas, Umerkot, Tharparkar, and Sanghar districts as large number of seats are allocated for these districts. The graduates of this campus after receiving degrees shall serve in various fields related to agriculture in public and private sectors throughout world.",
                    img: "./admin/images/pvc2.jpg"
                },
                teacher: {
                    name: "Waseem Sajjad Lund",
                    campus: "SAU Sub Campus, Umerkot",
                    occupation: "Lecturer IT Department",
                    message: "Our university fosters a culture of innovation and research. Sindh Agriculture University Sub-Campus Umerkot is not just a pioneering institution; it’s a beacon of opportunity and empowerment for all, especially young women in the region. As the first-ever constituent sub-campus of Sindh Agriculture University, Tandojam, located in Umerkot city, this campus is shaping the future of agricultural education. It began its journey in the Vocational Training Center (Boys) building, but today, it serves as a hub of transformation for students across Sindh, offering Bachelor’s degrees in critical agricultural disciplines like Crop Production and Crop Protection.For girls in particular, this campus represents an empowering gateway to a career in agriculture, a traditionally male-dominated field. With a strong focus on inclusivity and gender equality, the campus ensures that female students from districts like Mirpurkhas, Umerkot, Tharparkar, and Sanghar have equal access to education and resources, with a significant number of seats allocated for women. These opportunities open doors for girls to rise as leaders, innovators, and changemakers in the agriculture sector.By providing a platform for women to excel in agriculture, the campus plays a vital role in fostering the growth of future female scientists, entrepreneurs, and professionals who will shape the agricultural landscape of not only Pakistan but the world. The graduates from this campus, armed with cutting-edge knowledge and skills, are set to make impactful contributions in both public and private sectors, paving the way for a more inclusive and sustainable agricultural future.",
                    img: "./admin/images/waseem.jpg"
                },
                it: {
                    name: "Nazeer Ahmed",
                    campus: "SAU Sub Campus, Umerkot",
                    occupation: "Coordinator Information Technology Department",
                    message: "Sindh Agriculture University Sub-Campus Umerkot, the first constituent sub-campus of Sindh Agriculture University, Tandojam, is transforming agricultural education in the region. Offering Bachelor’s degrees in Crop Production and Crop Protection, it serves as a beacon of opportunity for students, particularly women from districts like Mirpurkhas, Umerkot, Tharparkar, and Sanghar. With a strong focus on inclusivity, the campus provides equal access to education, empowering women to pursue careers in agriculture—an area traditionally dominated by men. By equipping female students with cutting-edge knowledge and skills, the campus is nurturing the next generation of leaders, innovators, and changemakers in agriculture, ensuring a more inclusive and sustainable future for the sector.",
                    img: "./admin/images/nazeer.jpg"
                }
            };

            const profileData = profiles[profile];
            const queryString = `?name=${encodeURIComponent(profileData.name)}&campus=${encodeURIComponent(profileData.campus)}&occupation=${encodeURIComponent(profileData.occupation)}&message=${encodeURIComponent(profileData.message)}&img=${encodeURIComponent(profileData.img)}`;
            window.location.href = `profile.php${queryString}`;
        }
    </script>
</body>
</html>