<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<style>
    html {
        scroll-behavior: smooth;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .reveal {
        opacity: 0;
        transform: translateY(60px);
        transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
    body{
        overflow-x: hidden;
        background-color: rgb(220, 219, 219);
        display: flex;
        flex-wrap:wrap;
        align-items:center;
        justify-content: center;
        
    }
    a{
        text-decoration: none;
    }
    .button{
        color: black;
        margin-right: 10px;
        transition: color 0.3s ease, transform 0.3s ease;
        display: inline-block;
    }
    .button:hover{
        color: blue;
        transform: translateY(-2px);
    }
    .nav{
        width: 100%;
    }
    .nav1{
        gap:10px;
    }
    .beranda{
        background-image: url('/images/beranda.png');
        width: 100%;
        height:95vh;
        background-size: cover;
        background-position: bottom; 
        align-items: center;
        display: flex;
    }
    .welcome{
        margin: 0 0 0 50px;
        color: white;
        animation: fadeIn 1s ease-out;
    }
    .ucapan{
        font-size: 45px;
        font-family: 'Poppins', sans-serif;
        margin: 0 0 3px 0;
        font-weight: 600;
        height: 55;
        animation: fadeInUp 1s ease-out;
    }
    .ucapan1{
        font-size: 45px;
        font-family: 'Poppins', sans-serif;
        margin: 0 0 3px 0;
        font-weight: 600;
        height: 55;
        animation: fadeInUp 1s ease-out 0.2s both;
    }
    .button1{
        background-color: rgb(74, 170, 170);
        padding: 0 15px 0 15px;
        justify-content:center;
        display: flex;
        width: 8rem;
        height: 35px;
        color: white;
        border-radius: 10px;
        align-items: center;
        position: absolute;
        transition: all 0.3s ease;
    }
    .button1:hover{
        background-color: white;
        padding: 0 15px 0 15px;
        justify-content:center;
        display: flex;
        width: 8rem;
        height: 35px;
        color: rgb(74, 170, 170);
        border-radius: 10px;
        align-items: center;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .button2{
        background-color: white;
        padding: 0 15px 0 15px;
        justify-content:center;
        display: flex;
        width: 8rem;
        height: 35px;
        color: rgb(74, 170, 170);
        border-radius: 10px;
        align-items: center;
        position: absolute;
        margin: 0 0 0 10.5rem;
        transition: all 0.3s ease;
    }
    .button2:hover{
        background-color: rgb(74, 170, 170);
        padding: 0 15px 0 15px;
        justify-content:center;
        display: flex;
        width: 8rem;
        height: 35px;
        color: white;
        border-radius: 10px;
        align-items: center;
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .card-button{
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        animation: fadeInUp 1s ease-out 0.6s both;
    }
    .informasi{
        height: 38vh;
        background-color: white;
        border-radius: 20px;
        padding:20px;
        width: 80%;
        font-family: 'Poppins', sans-serif;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .informasi:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .antrian-kapal{
        height: 38vh;
        border-radius: 20px;
        width: 83%;
        font-family: 'Poppins', sans-serif;
        margin: 30vh 0 0 0;
    }
    .statistik{
        height: 38vh;
        border-radius: 20px;
        width: 83%;
        font-family: 'Poppins', sans-serif;
        margin: 0 0 0 0;
    }   
    .event-maps{
        height: 38vh;
        border-radius: 20px;
        width: 83%;
        font-family: 'Poppins', sans-serif;
        margin: 0 0 0 0;
    }
    h2{
        width:100%;
        margin:0 0 10px 0;
    }
    .antrian{
        width:100%;
        margin:20px 0 10px 0;
    }
    .img-informasi{
        width: 405px;
        height: 33vh;
        border-radius: 20px;
    }
    .content-informasi{
        display:flex;
        gap:18px;
        font-size: 20px;
    }
    h5{
        margin:15px 0 0 0;
    }
    .describsi{
        margin: 15px 0 10px 0;
    }
    .jam{
        margin:0;
        font-size: 12px;
    }
    .info{
        display:flex;
        gap:  60px;
    }
    .container-antrian{
        display: flex;
        gap:30px;
        justify-content: center;
    }
    .card-antrian{
        background-color: white;
        width: 25%;
        height: 18rem;
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-antrian:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .card-header{
        background-color: rgb(110, 188, 202);
        border-radius: 10px 10px 0 0;
        display:flex;
        justify-content:center;
    }
    h3{
        display: flex;
        margin: 0;
        height: 40px;
        align-items:center;
    }
    .tambah-jam{
        border-radius: 50%;
        margin:0 0 0 10px
    }
    .data-kapal{
        margin: 0 10px 0 10px;
    }
    .container {
    display: flex;
    gap: 20px;  
    margin: 3vh 0 0 0;
    }

    /* Card */
    .card {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    width: 50%;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }

    /* Header */
    .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    }

    .card-header h3 {
    font-size: 16px;
    color: #2c3e50;
    }

    .card-header a {
    font-size: 12px;
    text-decoration: none;
    color: #3498db;
    }

    /* Event Item */
    .event-item {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    }

    .event-item img {
    width: 80px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
    }

    .event-content h4 {
    font-size: 14px;
    margin-bottom: 5px;
    }

    .event-content p {
    font-size: 12px;
    color: #666;
    margin-bottom: 5px;
    }

    .event-content span {
    font-size: 12px;
    color: #888;
    }

    /* Map */
    .map {
    position: relative;
    }

    .map img {
    width: 100%;
    border-radius: 10px;
    }

    .map-btn {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: #3498db;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.3s ease;
    }

    .map-btn:hover {
    background: #2980b9;
    transform: scale(1.05);
    }
    
    .stats-card {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    margin: 8vh 0 0 0;
    }

    .stats-header {
    margin-bottom: 15px;
    }

    .stats-header h3 {
    font-size: 16px;
    color: #2c3e50;
    }

    /* Container */
    .stats-container {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    }

    /* Box */
    .stat-box {
    flex: 1;
    min-width: 180px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
    }
    .stat-box:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        background-color: #fff;
    }

    /* Icon */
    .icon {
    font-size: 24px;
    }

    /* Text */
    .stat-box h4 {
    font-size: 16px;
    margin-bottom: 3px;
    color: #2c3e50;
    }

    .stat-box p {
    font-size: 12px;
    color: #666;
    }

    .stat-box span {
    font-size: 11px;
    color: #999;
    }
    .lokasi{
        font-size: 12px;
    }
    .card-jam{
        width:20%;
    }
    .tracking{
        width: 100%;
        display: flex;
        gap:5%;
        justify-content: center;
    }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            max-width: 500px;
            margin: 50px auto;
        }

        .day {
            background: #f5f5f5;
            border-radius: 10px;
            padding: 10px;
            height: 30px;
            position: relative;
            width: 15%;
        }

        .date {
            font-weight: bold;
        }

        .badge {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #1976d2;
            color: white;
            font-size: 12px;
            padding: 3px 6px;
            border-radius: 10px;
        }
        .kalender{
            width: 45%;
            height: 240px;
            overflow-y: scroll;           
        }
</style>
<nav class="nav">
    <ul>
        <div class="nav1">
            <a href="">
                <img src="" alt="">
            </a>
            <a class="button" href="">Beranda</a>
            <a class="button" href="#antrian-kapal">Antrian Kapal</a>
            <a class="button" href="#event&maps">Peta Lokasi</a>
        </div>
    </ul>
</nav>
<div class="beranda">
    <div class="welcome">
        <p class="ucapan">Selamat Datang  Di Sistem</p>
        <p class="ucapan1">Informasi Wisata Hiu Paus</p>
        <p style="animation: fadeInUp 1s ease-out 0.4s both;">Nikmati keindahan laut, berinteraksi secara langsung dengan hiu paus</p>
        <div class="card-button">
            <a class="button1" href="#informasi">Lihat Informasi</a>
            <a class="button2" href="#antrian-kapal">Cek Antrian Kapal</a>
        </div>
    </div>
</div>
<div id="informasi" class="informasi reveal">
    @include('public.informasi')
</div>
<div id="event&maps" class="event-maps reveal">
    @include('public.event')
</div>
<div id="statistik" class="statistik reveal">
    @include('public.statistik')
</div>
<div id="antrian-kapal" class="antrian-kapal reveal">
    @include('public.antrian')
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const reveals = document.querySelectorAll(".reveal");

        const revealObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                } else {
                    entry.target.classList.remove("active");
                }
            });
        }, {
            threshold: 0.15
        });

        reveals.forEach(function(reveal) {
            revealObserver.observe(reveal);
        });
    });
</script>
