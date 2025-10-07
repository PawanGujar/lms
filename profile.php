<?php include('header.php'); ?>
<link rel="stylesheet" href="message_styles.css">
<style>
    .profile-detail {
        margin-top: 20px;
    padding: 10px;
    border-radius: 15px;
    text-align: center;
    background: white;
    height: auto;
    }

    .profile-detail img {
        width: 150px;
        height: auto;
        border-radius: 10px;
    }
    .profile-detail p {
        margin: 10px 0;
        padding: 0px 100px;
        text-align: justify;
        margin-bottom: 20px;
    }

    .profile-detail h2, .profile-detail h4, .profile-detail p {
        margin: 10px 0;
    }

    .back-button {
        margin-top: 20px;
        padding: 10px 20px;
        background-color:rgb(83, 234, 128);
        color: black;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }

    .back-button:hover {
        background-color:rgba(99, 140, 244, 0.83);
        text-decoration: none;
    }
</style>
<body>
    <div class="container">
        <div class="profile-detail">
            <img id="profile-pic" src="<?php echo htmlspecialchars($_GET['img']); ?>" alt="Profile Picture">
            <h2 id="profile-name"><?php echo htmlspecialchars($_GET['name']); ?></h2>
            <h4 id="profile-campus"><?php echo htmlspecialchars($_GET['campus']); ?></h4>
            <h6 id="profile-occupation"><?php echo htmlspecialchars($_GET['occupation']); ?></p>
            <h3>Message</h3>
            <p id="profile-message"><?php echo htmlspecialchars($_GET['message']); ?></p>
            <a href="index.php" class="back-button">Back to Home</a>
        </div>
    </div>
    <?php include('footer.php'); ?>
</body>
</html>