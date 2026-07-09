<?php include("header.php"); ?>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">

<style>
/* ===== Global Style សម្រាប់ទំព័រនេះ ===== */
body {
    font-family: 'Kantumruy Pro', Arial, sans-serif;
    background: #fafbfc;
    margin: 0;
}

/* ===== Story Section ===== */
.story-section {
    padding: 60px 0; /* 💡 ជួសជុល៖ បន្ថយពី 150px មក 60px ដើម្បីកុំឱ្យធ្លាក់ចុះក្រោមពេក */
    background: #f8f9fa;
}

.story-container {
    width: 85%;
    max-width: 900px;
    margin: 5rem auto;
}

.story-container h1 {
    font-size: 2.3rem;
    text-align: center;
    margin-bottom: 30px;
    color: #5d4037; /* 💡 ប្ដូរពណ៌ចំណងជើងឱ្យស៊ីគ្នានឹងប្រព័ន្ធអង្កររបស់អ្នក */
    position: relative;
}

.story-container h1::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: #27ae60;
    margin: 10px auto 0;
    border-radius: 2px;
}

.story-container p {
    line-height: 1.9;
    color: #4a5568;
    margin-bottom: 22px;
    font-size: 16px;
    text-align: justify; /* តម្រឹមអក្សរឆ្វេងស្ដាំឱ្យស្មើគ្នាស្អាត */
}

.story-image {
    text-align: center;
    margin-bottom: 35px;
}

.story-image img {
    width: 100%;
    max-width: 750px;
    border-radius: 20px; /* ធ្វើឱ្យជ្រុងរូបភាពកាន់តែមូលស្អាត */
    box-shadow: 0 10px 25px rgba(0,0,0,0.08); /* ស្រមោលទន់ជាងមុន */
    transition: transform 0.3s;
}
.story-image img:hover {
    transform: scale(1.01);
}

.back-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 12px 28px;
    background: #27ae60;
    color: white;
    text-decoration: none;
    border-radius: 30px; /* ប្ដូររាងមូលទាន់សម័យ */
    font-weight: bold;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.2);
    transition: 0.3s;
}

.back-btn:hover {
    background: #219150;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(33, 145, 80, 0.3);
}

/* ===== Rice Process Section ===== */
.section-title {
    text-align: center; 
    margin-top: 60px; 
    color: #5d4037;
    font-size: 2rem;
}

.rice-process {
    width: 85%;
    max-width: 900px;
    margin: 30px auto 50px;
}

.step {
    background: #fff;
    padding: 20px 25px;
    margin-bottom: 20px;
    border-left: 5px solid #27ae60;
    border-radius: 0 12px 12px 0; /* កែជ្រុងខាងស្ដាំឱ្យមូលស្អាត */
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    transition: transform 0.3s ease;
}

.step:hover {
    transform: translateX(5px); /* ពេល Hover ឱ្យរំកិលទៅខាងស្ដាំបន្តិច */
    background: #fdfefe;
}

.step h3 {
    margin: 0 0 10px 0;
    color: #2c3e50;
    font-size: 1.2rem;
}

.step p {
    color: #555;
    line-height: 1.7;
    margin: 0;
}

/* ===== Gallery Section ===== */
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* បង្កើនទំហំតូចបំផុតរបស់រូបភាព */
    gap: 20px;
    margin: 30px auto 60px;
    width: 85%;
    max-width: 1200px;
}

.gallery img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 15px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.gallery img:hover {
    transform: scale(1.04);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

/* ===== Video Section ===== */
.video-wrap-box {
    width: 85%;
    max-width: 800px;
    margin: 0 auto 80px;
    text-align: center;
}

.video-container {
    width: 100%;
    position: relative;
    padding-bottom: 56.25%; /* 16:9 ratio */
    height: 0;
    margin-top: 20px;
}

.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border: none;
}
</style>

<section class="story-section">
    <div class="story-container">
        <h1> Our Story</h1>

        <div class="story-image">
            <img src="https://volunteering.org.au/wp-content/uploads/2016/04/green-lion-28-day-cambodia3.jpg" alt="Rice Farm">
        </div>

        <p>
            អង្ករអង្គរ បានចាប់ផ្តើមពីក្តីស្រមៃរបស់កសិករខ្មែរ ដែលចង់នាំយកអង្ករដែលមានគុណភាពល្អបំផុតទៅកាន់ទីផ្សារ។ 
            យើងបានធ្វើការជាមួយសហគមន៍កសិកម្មក្នុងស្រុក ដើម្បីធានាថា អង្ករទាំងអស់មានសុវត្ថិភាព និងគ្មានសារធាតុគីមី។
        </p>

        <p>
            ដោយមានការយកចិត្តទុកដាក់លើគុណភាព និងសុខភាពរបស់អតិថិជន 
            យើងបានអភិវឌ្ឍន៍ប្រព័ន្ធផ្គត់ផ្គង់ដែលមានប្រសិទ្ធភាព 
            ដើម្បីនាំយកអង្ករពិតប្រាកដពីស្រែទៅដល់ផ្ទះរបស់អ្នក។
        </p>

        <p>
            យើងជឿជាក់ថា អង្ករមិនមែនគ្រាន់តែជាអាហារប៉ុណ្ណោះទេ 
            ប៉ុន្តែវាជាផ្នែកមួយនៃវប្បធម៌ និងជីវិតប្រចាំថ្ងៃរបស់ប្រជាជនខ្មែរ។
        </p>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="back-btn">⬅ Back to Home</a>
        </div>
    </div>
</section>

<h2 class="section-title">🌾 Rice Farming Process</h2>
<div class="rice-process">
    <div class="step">
        <h3>1️⃣ រៀបចំដី (Land Preparation)</h3>
        <p>ជំហានដំបូងគឺការរៀបចំដី ដោយកសិករធ្វើការស្រោចទឹក និងកិនដី ដើម្បីអោយដីទន់ និងសមស្របសម្រាប់ការដាំអង្ករ។</p>
    </div>

    <div class="step">
        <h3>2️⃣ បន្តពូជ (Planting Seeds)</h3>
        <p>បន្ទាប់មក កសិករបន្តពូជអង្ករទៅក្នុងស្រែ។ អាចធ្វើដោយការចាក់ពូជដោយដៃ ឬប្រើម៉ាស៊ីនbox។</p>
    </div>

    <div class="step">
        <h3>3️⃣ ថែទាំដំណាំ (Growing & Care)</h3>
        <p>ក្នុងអំឡុងពេលនេះ ត្រូវការទឹកគ្រប់គ្រាន់ និងការថែរក្សា ដូចជាការកម្ចាត់ស្មៅ និងការពារពីសត្វល្អិត។</p>
    </div>

    <div class="step">
        <h3>4️⃣ 出ផ្កា (Flowering Stage)</h3>
        <p>អង្ករចាប់ផ្តើមចេញផ្កា និងបង្កើតគ្រាប់។ ជាដំណាក់កាលសំខាន់ដែលត្រូវការការថែទាំយ៉ាងម៉ត់ចត់។</p>
    </div>

    <div class="step">
        <h3>5️⃣ ប្រមូលផល (Harvesting)</h3>
        <p>នៅពេលអង្ករចាស់ល្អ កសិករធ្វើការកាត់ និងប្រមូលផល ដើម្បីយកទៅសម្រួល និងលក់។</p>
    </div>
</div>

<h2 class="section-title">📸 Our Farmers & Rice Fields</h2>
<div class="gallery">
    <img src="https://images.openai.com/static-rsc-1/mn9GKz7svSTyFHl_35u1Gz66izvKO98TH7DY_BdcY6nE0gtGdtzATANHxX9wa4BapwCRV1tZRGyy1ARLuRkpfK6MI4ym4VFerNdF-Ftlvm74dv_bNiDk4gFqGzCPe0HXjARuUIpaeT5jOSyOrAFuVA" alt="Farmer">
    <img src="https://blogs.worldbank.org/content/dam/sites/blogs/img/detail/mgr/vietnam_rice.jpg" alt="Rice Field">
    <img src="https://api.kopernik.info/pictures/blognews/52.jpg" alt="Rice Farm">
    <img src="https://shaktivardhakhspl.com/media/xnmisjwm/farmer-working-farm-with-sunset.jpg" alt="Farmer Sunset">
    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=600" alt="Rice Field">
    <img src="https://www.usarice.com/images/default-source/think-rice/site-design/split-banner/harvest.jpg?sfvrsn=3d3d38d_2" alt="Rice Harvest">
    <img src="https://images.openai.com/static-rsc-1/ejl4RzyBr3RAXwZMAdkirGRBgJJug7LLfECL8DwEms5e8k9rUZZMLqBVrS8ryR3DZ1-SeNP7CeLYzNJaFI9nQDHVm5eOjTs-khaXCB6fARuyXEmdgW6-qz9s0MUJAKd5isZiKmtIOO3W-VhVaqrEuQ" alt="Rice Process">
</div>

<div class="video-wrap-box">
    <h2 class="section-title" style="margin-top:0;">🎥 Rice Farming Process Video</h2>
    <p style="color:#666; font-size: 0.95rem; margin-bottom: 10px;">
        សូមទស្សនាដំណើរការដាំអង្ករពីដំណាក់កាលដំបូងរហូតដល់ការប្រមូលផល 🌾
    </p>
    <div class="video-container">
        <iframe src="https://www.youtube.com/embed/lcufIzL65o8?si=CLld2EiWzgESmpuP"
            title="Rice Farming Process"
            allowfullscreen>
        </iframe>
    </div>
</div>

<?php include("footer.php"); ?>