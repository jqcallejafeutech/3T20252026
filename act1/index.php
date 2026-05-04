<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Template</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $name = "Joseph Q. Calleja";
        $phoneNum = "+63-912-345678";
        $email = "jqcalleja@feutech.edu.ph";
        $location = "Manila, Philippines";
    ?>
    <div class="container">
        <div class="header">
            <h1><?php echo $name; ?></h1>
            <hr>
            <p>Email: <?= $email; ?> | Phone: <?= $phoneNum; ?> | Location: <?= $location; ?></p>
        </div>
        
        <div class="content">
            <!-- Column 1 -->
            <div>
                <div class="section">
                    <h2>Experience</h2>
                    <div class="entry">
                        <h3>Senior Developer</h3>
                        <p><strong>Company Name</strong> | 2020 - Present</p>
                        <p>Led development of key projects and mentored junior developers.</p>
                    </div>
                    <div class="entry">
                        <h3>Developer</h3>
                        <p><strong>Previous Company</strong> | 2018 - 2020</p>
                        <p>Developed and maintained web applications using PHP and JavaScript.</p>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Education</h2>
                    <div class="entry">
                        <h3>Bachelor of Science in Computer Science</h3>
                        <p><strong>University Name</strong> | 2018</p>
                    </div>
                </div>
            </div>
            
            <!-- Column 2 -->
            <div>
                <div class="section">
                    <h2>Skills</h2>
                    <div class="entry">
                        <p><strong>Languages:</strong> PHP, JavaScript, HTML, CSS</p>
                    </div>
                    <div class="entry">
                        <p><strong>Frameworks:</strong> Laravel, React, Bootstrap</p>
                    </div>
                    <div class="entry">
                        <p><strong>Tools:</strong> Git, MySQL, Docker</p>
                    </div>
                </div>
                
                <div class="section">
                    <h2>Certifications</h2>
                    <div class="entry">
                        <h3>PHP Developer Certification</h3>
                        <p>Issued by Tech Organization | 2021</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>