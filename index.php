<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Generator - Input</title>
    <style>
        body { 

        font-family: 'Segoe UI', sans-serif; 
        background: #1a252f; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 100vh; 
        margin: 0; }

        .form-container { 
        background: white; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
        width: 400px; 
    }

        h2 { 
        text-align: center; 
        color: #1a252f; 
        margin-bottom: 20px; 
        border-bottom: 3px solid #adff2f; 
        padding-bottom: 10px; }
        input, textarea { 
        width: 100%; 
        padding: 12px; 
        margin: 8px 0; 
        border: 1px solid #ddd; 
        border-radius: 6px; 
        box-sizing: border-box; }
        label { 
        font-size: 12px; 
        color: #666; 
        font-weight: bold; 
    
    }
        button { 
        width: 100%; 
        padding: 15px; 
        background: #adff2f; 
        color: #71591b; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer; 
        font-weight: bold; 
        font-size: 16px; 
        transition: 0.3s; 
        margin-top: 10px;
    
    }
        button:hover { 
            background: #96e026; 
            transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>CV Information</h2>
        <form action="process.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Full Name (e.g. Jackylyn C. Miro)" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address (City, Province)" required>
           <label>Education Details:</label>
            <input list="education-options" name="education" placeholder="Select or type education..." required>
            <datalist id="education-options">
                <option value="Eastern Visayas State University - Ormoc Campus">
                <option value="Visayas State University - Baybay">
                <option value="Ormoc City Night High School">
            </datalist>
            <label>Skills:</label>
            <input list="skills-options" name="skills" placeholder="Select or type skills..." required>
            <datalist id="skills-options">
                <option value="A dedicated professional with a strong blend of technical competence and interpersonal skills. Expert in handling daily operations with focus and efficiency.">
                <option value="Highly skilled in PHP, HTML, and CSS with a focus on creating modern and responsive web applications.">
                <option value="Strong administrative skills, proficient in Microsoft Office and data management.">

            </datalist>
            
            <label>Upload Profile Photo:</label>
            <input type="file" name="photo" accept="image/*" required>
            
            <button type="submit">Generate Modern CV</button>
        </form>
    </div>
</body>
</html>