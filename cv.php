<?php
session_start();
if (!isset($_SESSION['cv_data'])) {
    header("Location: index.php");
    exit();
}
$d = $_SESSION['cv_data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?php echo $d['name']; ?></title>
    <style>
        :root {
            --sidebar-bg: #640958; 
            --accent: #619024;    
            --text-main: #333;
            --text-light: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #555;
            padding: 40px 0;
        }

        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        .btn-print { background: var(--accent); color: #000; }
        .btn-back { background: #666; }

        .cv-container {
            width: 800px;
            min-height: 1050px;
            background: #fff; 
            margin: 0 auto;
            display: flex;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .sidebar {
            width: 300px;
            background: var(--sidebar-bg);
            color: var(--text-light);
            padding: 40px 20px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid var(--accent);
            object-fit: cover;
            display: block;
            margin: 0 auto 30px;
        }

        .side-section {
            margin-bottom: 30px;
        }

        .side-title {
            color: var(--accent);
            text-transform: uppercase;
            font-size: 14px;
            border-bottom: 1px solid #444;
            padding-bottom: 5px;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .contact-item {
            margin-bottom: 15px;
            font-size: 13px;
            word-wrap: break-word;
        }

        .contact-item span {
            display: block;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 2px;
        }

        .main-content {
            flex: 1;
            padding: 50px 40px;
            color: var(--text-main);
        }

        .header-name h1 {
            font-size: 40px;
            text-transform: uppercase;
            margin-bottom: 5px;
            color: #111;
        }

        .header-name h3 {
            color: var(--accent);
            background: var(--sidebar-bg);
            display: inline-block;
            padding: 2px 10px;
            font-size: 14px;
            margin-bottom: 40px;
        }

        .section {
            margin-bottom: 35px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .content-body {
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-line;
            color: #444;
        }

        @media print {
            body { background: none; padding: 0; }
            .no-print { display: none; }
            .cv-container { box-shadow: none; margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="index.php" class="btn btn-back">Edit Details</a>
        <button onclick="window.print()" class="btn btn-print">Download / Print PDF</button>
    </div>

    <div class="cv-container">
        <div class="sidebar">
            <img src="<?php echo $d['photo']; ?>" class="profile-img">
            
            <div class="side-section">
                <h2 class="side-title">PERSONAL INFO</h2>
                <div class="contact-item">
                    <span>Phone</span>
                    <?php echo $d['phone']; ?>
                </div>
                <div class="contact-item">
                    <span>Email</span>
                    <?php echo $d['email']; ?>
                </div>
                <div class="contact-item">
                    <span>Address</span>
                    <?php echo $d['address']; ?>
                </div>
            </div>

            <div class="side-section">
                <h2 class="side-title">Skills</h2>
                <div class="content-body" style="color: #ccc;">
                    <?php echo $d['skills']; ?>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="header-name">
                <h1><?php echo $d['name']; ?></h1>
                <h3>PROFESSIONAL CV</h3>
            </div>

            <div class="section">
                <h2 class="section-title">Profile Summary</h2>
                <div class="content-body">
                    Highly motivated and dedicated individual with a strong foundation in my field. 
                    Committed to professional growth and contributing effectively to a dynamic team.
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Education</h2>
                <div class="content-body">
                    <?php echo $d['education']; ?>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Work Experience</h2>
                <div class="content-body">
                    <strong>Assistant</strong> | Printing-shop Ormoc City
                    <em>2020 - 2021</em>
                    - Assistant of the Documents.
                </div>
                 <div class="section">
        
                <div class="content-body">
                    <strong>Call Center Agent</strong> | PCCI
                    <em>2023 - 2024</em>
                    - Helping Customer Service.
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">References</h2>
                <div class="content-body">
                    Available upon request.
                </div>
            </div>
        </div>
    </div>

</body>
</html>