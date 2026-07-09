<?php include("header.php"); ?>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>
/* 💡 ជួសជុល៖ កំណត់ Font ឱ្យទៅជា Kantumruy Pro ដែលអ្នកបានភ្ជាប់មក */
body {
    font-family: 'Kantumruy Pro', sans-serif;
    background-color: #fafbfc;
    margin: 0;
}

.about-section {
    background: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
}

.about-container {
    width: 85%;
    max-width: 1200px;
    padding: 80px 0; /* 💡 ជួសជុល៖ បន្ថយពី 160px មក 80px ដើម្បីឱ្យសមល្មមមើលស្រឡះភ្នែក */
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 60px; /* បង្កើនចន្លោះរវាងរូបភាព និងអត្ថបទ */
    flex-wrap: wrap; 
}

.about-image {
    flex: 1;
    min-width: 300px;
    max-width: 500px;
    position: relative;
}

.about-image img {
    width: 100%;
    height: auto;
    border-radius: 20px; /* ធ្វើឱ្យជ្រុងរូបភាពកាន់តែមូលស្អាត */
    box-shadow: 0 10px 30px rgba(0,0,0,0.12); /* បន្ថែមស្រមោលឱ្យរូបភាពអណ្តែតស្អាត */
    transition: transform 0.3s ease;
}

/* 💡 បន្ថែម Effect ពេលយកដៅកណ្ដុរដាក់លើរូបភាព */
.about-image img:hover {
    transform: scale(1.02);
}

.about-text {
    flex: 1;
    min-width: 300px;
    max-width: 550px;
}

/* 💡 រចនាចំណងជើង About Angkor Rice */
.about-text h2 {
    font-family: 'Playfair Display', serif; /* ប្រើ Font បែប Classic សម្រាប់ភាសាអង់គ្លេស */
    font-size: 38px;
    margin-bottom: 20px;
    color: #5d4037; /* ប្ដូរទៅពណ៌ត្នោតចាស់ឱ្យស៊ីគ្នានឹងប្រព័ន្ធហាងលក់អង្ករ */
    position: relative;
}

/* 💡 បន្ថែមបន្ទាត់ពីក្រោមចំណងជើងឱ្យកាន់តែទាក់ទាញ */
.about-text h2::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #27ae60;
    margin-top: 8px;
    border-radius: 2px;
}

.about-text p {
    font-size: 1.05rem;
    line-height: 1.8;
    margin-bottom: 20px;
    color: #4a5568;
    text-align: justify; /* តម្រឹមអក្សរឱ្យស្មើឆ្វេងស្ដាំស្អាត */
}

.about-text strong {
    color: #27ae60; /* ប្ដូរពណ៌ពាក្យស្លោកបេសកកម្មឱ្យលេចធ្លោ */
    font-size: 1.1rem;
}

/* 💡 រចនាប៊ូតុង Read Our Story ឱ្យកាន់តែ Modern */
.read-more {
    font-family: 'Kantumruy Pro', sans-serif;
    font-weight: bold;
    padding: 12px 28px;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 30px; /* ប្ដូរជាប៊ូតុងរាងមូលទាន់សម័យ */
    cursor: pointer;
    font-size: 0.95rem;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    transition: all 0.3s ease;
}

.read-more:hover {
    background: #219150;
    box-shadow: 0 6px 20px rgba(33, 145, 80, 0.4);
    transform: translateY(-2px); /* ពេល Hover ឱ្យប៊ូតុងអណ្ដែតឡើងបន្តិច */
}

/* 💡 ជំនួយបន្ថែម៖ ការពារការបាក់ទម្រង់លើទូរស័ព្ទដៃ */
@media (max-width: 768px) {
    .about-container {
        padding: 40px 0;
        gap: 30px;
    }
    .about-text h2 {
        font-size: 28px;
        text-align: center;
    }
    .about-text h2::after {
        margin: 8px auto 0; /* ឱ្យបន្ទាត់មកនៅកណ្ដាលលើទូរស័ព្ទ */
    }
    .about-text {
        text-align: center;
    }
    .about-image {
        margin: 0 auto;
    }
}
</style>

<section class="about-section" id="about">
    <div class="about-container">
        <div class="about-image">
            <img src="https://d122axpxm39woi.cloudfront.net/images/guides/origin/63c7b0af9ecf2.jpg" alt="Angkor Rice Field">
        </div>
        <div class="about-text">
            <h2>About Angkor Rice</h2>
            <p>អង្ករអង្គរ គឺជាមោទនភាពរបស់កសិករខ្មែរ។ យើងបានសហការជាមួយសហគមន៍កសិកម្មក្នុងស្រុក ដើម្បីនាំយកអង្ករដែលមានគុណភាពខ្ពស់បំផុត គ្មានសារធាតុគីមី និងរក្សានូវរសជាតិធម្មជាតិពិតៗជូនដល់អតិថិជន។</p>
            <p>
                បេសកកម្មរបស់យើងគឺ 
                <strong>"ផ្តល់នូវសុខភាពល្អតាមរយៈការបរិភោគអង្ករដែលល្អបំផុត"</strong>
            </p>
            <button class="read-more" onclick="window.location='story.php'">
                Read Our Story
            </button>
        </div>
    </div>
</section>

<?php include("footer.php")?>