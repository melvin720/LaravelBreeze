<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <html lang="en">
<head>
    <style>:root {
    --main-bg-color: #ffffff;
    --primary-color: #4a7dff;
    --secondary-color: #343a40;
    --accent-color: #e6e6fa;
    --font-family: 'Helvetica Neue', Arial, sans-serif;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

body {
    font-family: var(--font-family);
    margin: 0;
    padding: 20px;
    background-color: #f8f9fa;
    color: var(--secondary-color);
    line-height: 1.6;
}

.resume-container {
    max-width: 800px;
    margin: 0 auto;
    background-color: var(--main-bg-color);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
    padding: 0;
}

.header {
    background-color: var(--primary-color);
    color: white;
    padding: 60px 40px 30px;
    text-align: center;
    position: relative;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.profile-image {
    position: absolute;
    top: 10px;
    right: 73%;
    transform: translateX(-50%);
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 5px solid white;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
}

.profile-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.name {
    margin-top: 20px;
    font-size: 2.5em;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.title {
    margin: 5px 0 20px;
    font-size: 1.2em;
    font-weight: 300;
}

.contact-info {
    list-style: none;
    padding: 0;
    margin: 15px 0 0;
    display: flex;
    justify-content: center;
    gap: 20px;
    font-size: 0.95em;
}

.contact-info li {
    margin-bottom: 0;
}

.contact-info li strong {
    font-weight: 500;
}

.main-content {
    display: block;
    padding: 40px;
}

.sidebar, .content {
    width: 100%;
    padding: 0;
    background: transparent;
    border: none;
}

.section {
    margin-bottom: 35px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background-color: var(--main-bg-color);
    animation: slideUp 0.6s ease-out forwards;
    opacity: 0;
    transition: box-shadow 0.3s ease, transform 0.2s ease;
}

.section:nth-child(1) { animation-delay: 0.2s; }
.section:nth-child(2) { animation-delay: 0.4s; }
.section:nth-child(3) { animation-delay: 0.6s; }
.section:nth-child(4) { animation-delay: 0.8s; }

.section:hover {
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.section-title {
    color: var(--primary-color);
    font-size: 1.5em;
    border-bottom: 3px solid var(--primary-color);
    padding-bottom: 5px;
    margin: 0 0 20px 0;
}

.skills-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.skills-list li {
    background-color: var(--accent-color);
    color: var(--secondary-color);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: 500;
    border: 1px solid var(--primary-color);
    transition: background-color 0.3s ease, transform 0.2s ease;
    cursor: pointer;
}

.skills-list li:hover {
    background-color: var(--primary-color);
    color: white;
    transform: scale(1.05);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    font-size: 0.9em;
}

.info-item {
    padding: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.info-item .info-label {
    font-weight: bold;
    color: var(--primary-color);
    display: block;
    margin-bottom: 2px;
}

.education-item, .experience-item, .reference-item {
    margin-bottom: 20px;
    padding: 15px;
    border-left: 5px solid var(--primary-color);
    background-color: #fcfcfc;
    border-radius: 4px;
    transition: background-color 0.3s ease;
    cursor: pointer;
}

.education-item:hover, .experience-item:hover, .reference-item:hover {
    background-color: #f0f8ff;
}

.education-item .year, .experience-item .year {
    font-style: italic;
    color: #6c757d;
    font-size: 0.9em;
}

.education-item .grade, .experience-item .institution, .reference-item .institution {
    font-size: 1.2em;
    font-weight: 600;
    margin-top: 2px;
}

.toggle-content {
    max-height: 0; 
    overflow: hidden; 
    opacity: 0;
    transition: max-height 0.6s ease-in-out, opacity 0.6s ease-in-out, padding 0.6s ease-in-out;
    padding-top: 0;
}

.toggle-content.active {
    max-height: 500px;
    opacity: 1;
    padding-top: 15px;
}

.Projects-item {
    display: flex;
    flex-wrap: wrap;
    
    
    gap: 20px; 
    
   
    margin-top: 10px;
}

.Projects-item a,
.Projects-item button,
.project-link {
    background-color: var(--primary-color);
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.Projects-item a:hover,
.Projects-item button:hover,
.project-link:hover {
    background-color: #3862cc;
    transform: translateY(-1px);
    
}
.Projects-item a:hover,
.Projects-item button:hover,
.project-link:hover {
    background-color: #3862cc;
    transform: translateY(-1px);
}    
@media screen and (min-width: 601px) {
    .Projects-item a,
    .Projects-item button,
    .project-link {
        
        width: calc(33.33% - 14px); 
        text-align: center;
        white-space: nowrap; 
        overflow: hidden;
        text-overflow: ellipsis; 
    }
}

@media screen and (max-width: 600px) {
    .Projects-item a,
    .Projects-item button,
    .project-link {
        width: 100%; 
        text-align: left;
    }
}

.modal-content {
    position: relative;
    padding: 20px;
    background-color: #000;
    margin: 5% auto; 
    width: 90%;
    max-width: 800px;
    border-radius: 8px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.8);
}

#portfolioVideo {
    width: 100%;
    display: block;
    max-height: 80vh;
}

.close-btn {
    color: #fff;
    font-size: 30px;
    font-weight: bold;
    position: absolute;
    top: 5px;
    right: 15px;
    cursor: pointer;
    opacity: 0.8;
    transition: opacity 0.2s;
}

.close-btn:hover,
.close-btn:focus {
    opacity: 1;
    color: #f00;
}

.footer {
    background-color: var(--secondary-color);
    color: rgb(255, 255, 255);
    text-align: center;
    padding: 15px 0;
    font-size: 0.85em;
}

@media screen and (max-width: 600px) {
    .resume-container {
        padding: 0;
    }
    .main-content {
        padding: 20px;
    }
    .contact-info {
        flex-direction: column;
        gap: 5px;
    }
    .info-grid {
        grid-template-columns: 1fr;
    }
}</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Personal Resume</title>


<body>
    <div class="resume-container">
        <div class="header">
            <div class="profile-image">
                <img src="https://lh3.googleusercontent.com/a/ACg8ocLfESIbrYrk1uBuSWr-imgOcjdxdvH8YpK6nh4i--aN5CzP8iA=s288-c-no"/>
            </div>
            <h1 class="name">Rivera, Melvin Bat-ao</h1>
            <p class="title">2nd Year Student</p>
        </div>

        <div class="main-content">
            <div class="sidebar">
                <div class="section">
                    <h2 class="section-title">Contact Information</h2>
                    <ul class="contact-info">
                        <li><strong>Address:</strong> Tugatog, Malabon City 
                            <br></li>
                        <li><strong>Email:</strong>melvinrivera720z@gmail.com</li>
                        <li><strong>Phone:</strong> 0991 954 3438 </li>
                    </ul>
                </div>

                <div class="section">
                    <h2 class="section-title">Skills</h2>
                    <ul class="skills-list">
                        <li>Photo Editing</li>
                         <li>Networking</li>
                          <li>Video Editing</li>
                        <li>Networking</li>
                        <li>Html</li>
                        <li>Css</li>
                        <li>UI/UX Design</li>
                        <li>C#</li>
                    </ul>
                </div>
                 
                  <div class="main-content">
        <div class="sidebar">
            <div class="section">
                <h2 class="section-title">Projects</h2>
                <div class="Projects-item">
                    <a href="https://melvin720.github.io/do-you-loveme/">Rizz Project</a>
                    <a href=" https://melvin720.github.io/gitandGITHUBact1/">Project2</a>
                    <a href="https://drive.google.com/drive/folders/1bV4QEiLUGKUdRtjDl8oNSF_ee9H0wDzD?usp=drive_link">Video Editing</a>
                </div>
            </div>
                    </div>

                        <div class="content">
                     </div>
                  </div>
                <div class="section">
                    <h2 class="section-title">Personal Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Birthday</div>
                            <div>April 25, 2006</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Age</div>
                            <div>19years old</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Religion</div>
                            <div>Roman Catholic</div>
                        </div>  
                        <div class="info-item">
                            <div class="info-label">Height</div>
                            <div>5'6</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Weight</div>
                            <div>165 lbs</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Nickname</div>
                            <div>Vinny</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Nationality</div>
                            <div>Filipino</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="section">
                    <h2 class="section-title">Objective</h2>
                    <p>As a 2nd-year IT student at GRC, I have built a strong foundation in computer science principles and programming languages. The coursework has helped me understand key concepts such as data structures, algorithms, and database management, which are essential for developing efficient software solutions. Through practical labs and projects, I have gained hands-on experience in coding and problem-solving. Additionally, participating in workshops and group assignments has improved my teamwork and communication skills. Studying at GRC has motivated me to stay updated with the latest technology trends and prepared me for a successful career in the IT industry.</p>
</p>
                </div>

                <div class="section">
                    <h2 class="section-title">Education</h2>
                    <div class="education-item">
                        <div class="year">2008 - 2013</div>
                        <div class="grade"><strong>Elementary</strong></div>
                        <div class="institution">Acacia Elementary School</div>
                    </div>
                    <div class="education-item">
                        <div class="year">2015 - 2019</div>
                        <div class="grade"><strong>High School</strong></div>
                        <div class="institution">Malabon High School</div>
                    </div>
                    <div class="education-item">
                        <div class="year">2021 - 2023</div>
                        <div class="grade"><strong>Senior High School</strong></div>
                        <div class="institution">Arellano University Colleges</div>
                    </div>
                    <div class="education-item">
                        <div class="year">2023 - 2025</div>
                        <div class="grade"><strong>College</strong></div>
                        <div class="institution">Global Reciprocal Colleges</div>
                    </div>
                </div>


                <div class="section">
                    <h2 class="section-title">Work Experience</h2>
                    <div class="experience-item">
                        <div class="year">2022 - Present</div>
                        <div class="institution">Technical Support & Cameraman</div>
                        <div class="description">
                            <ul>
                                <li>To troubleshoot and fix technology issues—including hardware, software, and network faults—to minimize downtime and keep users and organizations productive. </li>
                                <li>A Cameraman, also known as a Camera Operator, is responsible for capturing video footage for films, television, news broadcasts, documentaries, or live events. </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

                <div class="section">
                    <h2 class="section-title">Character References</h2>
                    <div class="reference-item">
                        <div class="institution">Mika Salamanca</div>
                        <div class="description">Artist in ABS-CBN</div>
                        <div class="description">Email: mikasalamanca@gmail.com</div>
                        <div class="description">Phone: +639783469125</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Copyright © 2025 Rivera, Melvin All Rights Reserved.</p>
        </div>
    </div>
        
</body>
</html>
</x-app-layout>
